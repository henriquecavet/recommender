<?php
// File: local/recommender/settings.php

defined('MOODLE_INTERNAL') || die();

/**
 * Admin settings for local_recommender.
 *
 * @package   local_recommender
 */

if ($hassiteconfig) {
    $settings = new admin_settingpage(
        'local_recommender',
        get_string('pluginname', 'local_recommender')
    );

    // API URL.
    $settings->add(new admin_setting_configtext(
        'local_recommender/apiurl',
        get_string('setting_apiurl', 'local_recommender'),
        get_string('setting_apiurl_desc', 'local_recommender'),
        '',
        PARAM_URL
    ));

    // API Key.
    $settings->add(new admin_setting_configpasswordunmask(
        'local_recommender/apikey',
        get_string('setting_apikey', 'local_recommender'),
        get_string('setting_apikey_desc', 'local_recommender'),
        ''
    ));

    // AI Model.
    $settings->add(new admin_setting_configtext(
        'local_recommender/apimodel',
        get_string('setting_apimodel', 'local_recommender'),
        get_string('setting_apimodel_desc', 'local_recommender'),
        '',
        PARAM_TEXT
    ));

    // Prompt template.
    $defaultprompt =
        'You are an AI system that recommends Moodle courses. ' .
        'You will receive: (1) a JSON with user profile data, and (2) a JSON list of existing Moodle courses. ' .
        'You must ONLY recommend courses from the provided list. ' .
        'Your response MUST be valid JSON in the format: {"courses":[{"id":123},{"id":456}]}';

    $settings->add(new admin_setting_configtextarea(
        'local_recommender/prompttemplate',
        get_string('setting_prompttemplate', 'local_recommender'),
        get_string('setting_prompttemplate_desc', 'local_recommender'),
        $defaultprompt,
        PARAM_RAW
    ));

    // Max courses.
    $settings->add(new admin_setting_configtext(
        'local_recommender/maxcourses',
        get_string('setting_maxcourses', 'local_recommender'),
        get_string('setting_maxcourses_desc', 'local_recommender'),
        5,
        PARAM_INT
    ));

    // Botão/link para teste da IA.
    $settings->add(new admin_setting_heading(
        'local_recommender/testlink',
        '',
        html_writer::link(
            new moodle_url('/local/recommender/test_ai.php'),
            get_string('testai', 'local_recommender'),
            ['class' => 'btn btn-primary', 'style' => 'margin-top: 15px; display: inline-block;']
        )
    ));

    $ADMIN->add('localplugins', $settings);
}
