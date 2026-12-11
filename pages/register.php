<?php
require(__DIR__ . '/../../../../config.php');

$authpage = new \local_fundus\output\auth_page();
$context = $authpage->configure('register');
$renderer = $PAGE->get_renderer('local_fundus');

echo $OUTPUT->header();
echo $renderer->render_register_page($context);
echo $OUTPUT->footer();
