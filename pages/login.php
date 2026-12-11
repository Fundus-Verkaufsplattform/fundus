<?php
require(__DIR__ . '/../../../../config.php');

$authpage = new \local_fundus\output\auth_page();
$context = $authpage->configure('login');
$renderer = $PAGE->get_renderer('local_fundus');

echo $OUTPUT->header();
echo $renderer->render_login_page($context);
echo $OUTPUT->footer();
