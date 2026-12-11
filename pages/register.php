<?php
require(__DIR__ . '/../../../../config.php');

$authpage = new \local_fundus\output\auth_page();
$context = $authpage->configure('register');
$renderer = $PAGE->get_renderer('local_fundus');

echo $renderer->header();
echo $renderer->render_from_template('local_fundus/register', $context);
echo $renderer->footer();
