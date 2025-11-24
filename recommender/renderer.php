<?php
// File: local/recommender/renderer.php

defined('MOODLE_INTERNAL') || die();

/**
 * Renderer for local_recommender.
 *
 * @package   local_recommender
 */
class local_recommender_renderer extends plugin_renderer_base {

    /**
     * Render course recommendations using the Mustache template.
     *
     * @param array $courses
     * @return string
     */
    public function render_recommendations(array $courses): string {
        return $this->render_from_template('local_recommender/recommendations', [
            'hascourses' => !empty($courses),
            'courses'    => $courses
        ]);
    }
}
