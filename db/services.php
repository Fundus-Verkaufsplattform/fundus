<?php
// Web service definitions for local_fundus.

defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_fundus_ping' => [
        'classname' => 'local_fundus\external\ping',
        'description' => 'Health check of the Fundus API.',
        'type' => 'read',
        'ajax' => true,
        'capabilities' => 'local/fundus:viewlistings',
    ],
];

$services = [
    'Fundus API' => [
        'functions' => ['local_fundus_ping'],
        'restrictedusers' => 0,
        'enabled' => 1,
        'shortname' => 'fundus_api',
    ],
];
