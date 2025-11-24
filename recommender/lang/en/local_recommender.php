<?php
// File: local/recommender/lang/en/local_recommender.php

defined('MOODLE_INTERNAL') || die();

/**
 * English language strings for local_recommender.
 *
 * @package   local_recommender
 */

$string['pluginname'] = 'Course Recommender';

$string['recommender:view'] = 'View recommended courses';

// Privacy.
$string['privacy:metadata'] = 'This plugin does not store any additional personal data.';

// Settings.
$string['setting_apiurl'] = 'AI API URL';
$string['setting_apiurl_desc'] = 'HTTP endpoint of the AI API (e.g. OpenAI chat completions URL).';

$string['setting_apikey'] = 'API Key';
$string['setting_apikey_desc'] = 'Authentication key (token) used to access the AI API.';

$string['setting_apimodel'] = 'AI Model';
$string['setting_apimodel_desc'] = 'AI model name (e.g. gpt-4o-mini, gpt-4o, etc.).';

$string['setting_prompttemplate'] = 'Prompt template';
$string['setting_prompttemplate_desc'] = 'Base text sent to the AI. The user profile JSON and course list will be appended automatically.';

$string['setting_maxcourses'] = 'Maximum number of courses';
$string['setting_maxcourses_desc'] = 'Maximum number of recommended courses returned by the AI (used as a hint in the prompt).';

// Profile category and fields.
$string['catname'] = 'AI Recommender';

$string['field_learning_interest'] = 'Main learning interest';
$string['field_learning_interest_desc'] = 'What subject are you most interested in learning?';

$string['field_experience_level'] = 'Experience level';
$string['field_experience_level_desc'] = 'Select your approximate experience level.';

$string['field_professional_area'] = 'Professional area';
$string['field_professional_area_desc'] = 'Which area best describes your professional field?';

$string['field_learning_goal'] = 'Learning goal';
$string['field_learning_goal_desc'] = 'Describe your current learning goals.';

// Errors.
$string['aiapicallfailed'] = 'Failed to call the AI API.';
$string['aiemptyresponse'] = 'The AI API returned an empty response.';

// Test AI.
$string['testai'] = 'Test AI';
$string['aitestpage'] = 'AI Test Page';
$string['aitestrun'] = 'AI Test Result:';

// Superior menu
$string['recommendedcourses'] = 'Recommended courses';