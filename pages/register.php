<?php
require(__DIR__ . '/../../../../config.php');

$title = get_string('registerpagetitle', 'local_fundus');
$PAGE->set_url(new moodle_url('/local/fundus/pages/register.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('embedded');
$PAGE->set_title($title);
$PAGE->set_heading($title);
$PAGE->requires->css(new moodle_url('/local/fundus/css/style.css'));
$PAGE->requires->css(new moodle_url('/local/fundus/css/login.css'));

$renderer = $PAGE->get_renderer('local_fundus');
$context = [
    'home_url' => (new moodle_url('/local/fundus/index.php'))->out(false),
    'login_url' => (new moodle_url('/local/fundus/pages/login.php'))->out(false),
    'register_url' => (new moodle_url('/local/fundus/pages/register.php'))->out(false),
    'logo_url' => (new moodle_url('/local/fundus/images/Logo.png'))->out(false),
    'is_register_active' => true,
];

echo $OUTPUT->header();
echo $renderer->render_register_page($context);
echo $OUTPUT->footer();
