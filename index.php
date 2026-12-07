<?php
require(__DIR__ . '/../../../config.php');

require_login();

$title = get_string('pluginname', 'local_fundus');
$PAGE->set_url(new moodle_url('/local/fundus/index.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title($title);
$PAGE->set_heading($title);

$templatecontext = [
    'wwwroot' => $CFG->wwwroot,
    'logo' => $OUTPUT->image_url('fundus_logo', 'local_fundus')->out(false),
    'searchplaceholder' => get_string('searchplaceholder', 'local_fundus'),
    'login' => get_string('login', 'local_fundus'),
    'signup' => get_string('signup', 'local_fundus'),
    'home' => get_string('home', 'local_fundus'),
    'explore' => get_string('explore', 'local_fundus'),
    'sell' => get_string('sell', 'local_fundus'),
    'myitems' => get_string('myitems', 'local_fundus'),
    'myprofile' => get_string('myprofile', 'local_fundus'),
    'popularcategories' => get_string('popularcategories', 'local_fundus'),
    'recentlistings' => get_string('recentlistings', 'local_fundus'),
    'logoalt' => get_string('logoalt', 'local_fundus'),
    'navigationlabel' => get_string('navigationlabel', 'local_fundus'),
];


$PAGE->requires->css(new moodle_url('/local/fundus/styles/style_landingpage.css'));
echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_fundus/landing_page', $templatecontext);
echo $OUTPUT->footer();
