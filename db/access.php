<?php
// Capability definitions for local_fundus.

defined('MOODLE_INTERNAL') || die();

$capabilities = [
    'local/fundus:viewlistings' => [
        'captype' => 'read',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => [
            'user' => CAP_ALLOW,
        ],
    ],
];
