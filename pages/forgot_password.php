<?php
require(__DIR__ . '/../../../../config.php');

$authpage = new \local_fundus\output\auth_page();
$context = $authpage->configure('forgot_password');
$renderer = $PAGE->get_renderer('local_fundus');

echo $renderer->header();
echo $renderer->render_from_template('local_fundus/forgot_password', $context);
echo $renderer->footer();