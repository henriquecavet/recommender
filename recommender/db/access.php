<?php
// File: local/recommender/db/access.php

defined('MOODLE_INTERNAL') || die();

/**
 * Capabilities for local_recommender.
 *
 * @package   local_recommender
 */

$capabilities = [
    'local/recommender:view' => [
        'captype'      => 'read',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes'   => [
            'user'    => CAP_ALLOW,
            'manager' => CAP_ALLOW
        ]
    ]
];
