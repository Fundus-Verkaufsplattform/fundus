<?php
require(__DIR__ . '/../../../../config.php');

$authpage = new \local_fundus\output\auth_page();
$context = $authpage->configure('login');

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_fundus/login', $context);
echo $OUTPUT->footer();
