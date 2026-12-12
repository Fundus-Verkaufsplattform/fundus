<?php
require(__DIR__ . '/../../../config.php');

$title = get_string('sell', 'local_fundus');
$PAGE->set_url(new moodle_url('/local/fundus/sell.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title($title);
$PAGE->set_heading('');
$PAGE->add_body_class('fundus-sales-page');
$PAGE->requires->css(new moodle_url('/local/fundus/styles/style_explore.css'));

$renderer = $PAGE->get_renderer('local_fundus');

echo $renderer->header();
echo $renderer->render(new \local_fundus\output\sales_page());
echo $renderer->footer();
