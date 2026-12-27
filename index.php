<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Landing page for the Fundus plugin.
 *
 * @package    local_fundus
 * @copyright  2026 Fundus
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:ignore moodle.Files.RequireLogin.Missing -- Public landing page.
require(__DIR__ . '/../../../config.php');

$title = get_string('pluginname', 'local_fundus');
$PAGE->set_url(new moodle_url('/local/fundus/index.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title($title);
$PAGE->set_heading('');
$PAGE->add_body_class('fundus-landing-page');

$PAGE->requires->css(new moodle_url('/local/fundus/styles/styles.css'));
$renderer = $PAGE->get_renderer('local_fundus');

echo $renderer->header();
echo $renderer->render(new \local_fundus\output\landing_page());
echo $renderer->footer();
