<?php
require(__DIR__ . '/../../../config.php');

require_login();

$title = get_string('pluginname', 'local_fundus');
$PAGE->set_url(new moodle_url('/local/fundus/index.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title($title);
$PAGE->set_heading($title);

$PAGE->requires->css(new moodle_url('/local/fundus/styles/styles.css'));
$renderer = $PAGE->get_renderer('local_fundus');

echo $renderer->header();
echo $renderer->render(new \local_fundus\output\landing_page());
echo $renderer->footer();
