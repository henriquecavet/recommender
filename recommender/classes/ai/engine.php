<?php
// File: local/recommender/classes/ai/engine.php

namespace local_recommender\ai;

defined('MOODLE_INTERNAL') || die();

use moodle_exception;

/**
 * AI Engine - integrates Moodle with OpenAI ChatGPT API.
 *
 * Recommends ONLY courses that exist in Moodle and returns:
 * - id
 * - name
 * - summary
 * - image URL
 * - course URL
 *
 * @package   local_recommender
 */
class engine {

    /**
     * Returns recommendations for a user based on profile fields and available Moodle courses.
     */
    public function get_recommendations(int $userid): array {
        global $DB;

        $config = get_config('local_recommender');

        if (empty($config->apiurl) || empty($config->apikey) || empty($config->apimodel)) {
            debugging('local_recommender: API not properly configured.', DEBUG_DEVELOPER);
            return [];
        }

        // Fetch custom profile fields
        $userdata = $DB->get_records('user_info_data', ['userid' => $userid]);
        $profile = [];
        foreach ($userdata as $data) {
            $profile["field_{$data->fieldid}"] = $data->data;
        }

        // Fetch Moodle courses
        $courses = $DB->get_records_sql("
            SELECT id, fullname, summary
            FROM {course}
            WHERE id > 1
            ORDER BY fullname ASC
        ");

        $availablecourses = [];
        foreach ($courses as $c) {
            $availablecourses[] = [
                'id'      => $c->id,
                'name'    => $c->fullname,
                'summary' => trim($c->summary) !== '' ? strip_tags($c->summary) : 'Sem descrição disponível.',
                'image'   => $this->get_course_image_url($c->id)
            ];
        }

        if (empty($availablecourses)) {
            return [];
        }

        // Build prompt
        $prompt = $this->build_prompt($profile, $availablecourses, $config);

        // Call GPT
        try {
            $apiresponse = $this->call_openai_api($prompt, $config);
        } catch (\Exception $e) {
            debugging("local_recommender: API ERROR: " . $e->getMessage(), DEBUG_DEVELOPER);
            return [];
        }

        // Parse and return final result
        return $this->parse_openai_response($apiresponse, $availablecourses);
    }

    /**
     * Builds GPT prompt
     */
    public function build_prompt(array $profile, array $courses, \stdClass $config): string {
        $template = !empty($config->prompttemplate)
            ? $config->prompttemplate
            : 'You are an AI that recommends Moodle courses. Only return IDs from the course list below.';

        $profilejson = json_encode($profile, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $coursesjson = json_encode($courses, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        return $template . "

USER PROFILE DATA (JSON):
$profilejson

AVAILABLE COURSES (JSON):
$coursesjson

RULES:
- Only recommend course IDs from AVAILABLE COURSES.
- Answer ONLY with JSON in this exact format:
{\"courses\":[{\"id\":10},{\"id\":20}]}
";
    }

    /**
     * Calls OpenAI ChatGPT API.
     */
    public function call_openai_api(string $prompt, \stdClass $config): string {
        global $CFG;

        require_once($CFG->libdir . '/filelib.php');

        $curl = new \curl();

        $headers = [
            'Content-Type: application/json',
            'Authorization: ' . 'Bearer ' . trim($config->apikey)
        ];

        $body = [
            'model' => trim($config->apimodel),
            'messages' => [
                ['role' => 'user', 'content' => $prompt]
            ],
            'temperature' => 0.2
        ];

        $options = [
            'CURLOPT_HTTPHEADER' => $headers,
            'RETURNTRANSFER' => true,
            'TIMEOUT' => 40
        ];

        $response = $curl->post(trim($config->apiurl), json_encode($body), $options);

        if ($curl->get_errno()) {
            throw new moodle_exception("OpenAI error: " . $curl->error);
        }

        if (empty($response)) {
            throw new moodle_exception("Empty response from OpenAI");
        }

        return $response;
    }

    /**
     * Parse OpenAI response and return full card data
     */
    public function parse_openai_response(string $responsejson, array $availablecourses): array {
        $data = json_decode($responsejson, true);

        if (!$data || empty($data['choices'][0]['message']['content'])) {
            return [];
        }

        $content = trim($data['choices'][0]['message']['content']);
        $content = preg_replace('/```json/i', '', $content);
        $content = str_replace('```', '', $content);

        $json = json_decode($content, true);

        if (!$json || empty($json['courses'])) {
            return [];
        }

        // Extract course IDs
        $ids = array_map(fn($c) => (int)$c['id'], $json['courses']);

        // Map Moodle courses
        $indexed = [];
        foreach ($availablecourses as $c) {
            $indexed[$c['id']] = $c;
        }

        $result = [];
        foreach ($ids as $id) {
            if (isset($indexed[$id])) {
                $result[] = [
                    'id'      => $id,
                    'name'    => $indexed[$id]['name'],
                    'summary' => $indexed[$id]['summary'],
                    'image'   => $indexed[$id]['image'],
                    'url'     => "/course/view.php?id={$id}"
                ];
            }
        }

        return $result;
    }

    /**
     * Returns course image URL (your server requires NO itemid)
     */
    private function get_course_image_url(int $courseid): string {
        global $CFG;

        require_once($CFG->libdir . '/filelib.php');

        $context = \context_course::instance($courseid);
        $fs = get_file_storage();

        // Get course overviewfiles
        $files = $fs->get_area_files(
            $context->id,
            'course',
            'overviewfiles',
            false,
            'filename',
            false
        );

        foreach ($files as $file) {
            if ($file->is_valid_image()) {

                // URL WITHOUT ITEMID (your Moodle requires this)
                return \moodle_url::make_pluginfile_url(
                    $file->get_contextid(),   // 15
                    $file->get_component(),   // course
                    $file->get_filearea(),    // overviewfiles
                    null,                     // IMPORTANT: remove itemid (0)
                    $file->get_filepath(), 
                    $file->get_filename()
                )->out(false);
            }
        }

        // fallback
        return $CFG->wwwroot . '/pix/course/defaultcoursepic.png';
    }

    /*
     * ========== Métodos usados pelo test_ai.php ==========
     */

    public function build_prompt_for_test(array $profile, array $courses, \stdClass $config): string {
        return $this->build_prompt($profile, $courses, $config);
    }

    public function call_openai_api_for_test(string $prompt, \stdClass $config): string {
        return $this->call_openai_api($prompt, $config);
    }

    public function parse_openai_response_for_test(string $responsejson, array $availablecourses): array {
        return $this->parse_openai_response($responsejson, $availablecourses);
    }
}
