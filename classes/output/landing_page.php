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
 * Landing page renderable for local_fundus.
 *
 * @package    local_fundus
 * @copyright  2026 Fundus
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_fundus\output;

use renderable;
use renderer_base;
use stdClass;
use templatable;

/**
 * Data for the Fundus landing page.
 *
 * @package    local_fundus
 * @copyright  2026 Fundus
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class landing_page implements renderable, templatable {
    /**
     * Exports the landing page data for its Mustache template.
     *
     * @param renderer_base $output Renderer used to generate output data.
     * @return stdClass
     */
    #[\Override]
    public function export_for_template(renderer_base $output): stdClass {
        global $CFG;

        $data = new stdClass();
        $data->wwwroot = $CFG->wwwroot;
        $data->pageheading = get_string('pluginname', 'local_fundus');
        $data->logo = $output->image_url('fundus_logo', 'local_fundus')->out(false);
        $data->searchplaceholder = get_string('searchplaceholder', 'local_fundus');
        $data->chat = get_string('chat', 'local_fundus');
        $data->login = get_string('login', 'local_fundus');
        $data->signup = get_string('signup', 'local_fundus');
        $data->home = get_string('home', 'local_fundus');
        $data->explore = get_string('explore', 'local_fundus');
        $data->sell = get_string('sell', 'local_fundus');
        $data->myitems = get_string('myitems', 'local_fundus');
        $data->myprofile = get_string('myprofile', 'local_fundus');
        $data->popularcategories = get_string('popularcategories', 'local_fundus');
        $data->recentlistings = get_string('recentlistings', 'local_fundus');
        $data->logoalt = get_string('logoalt', 'local_fundus');
        $data->navigationlabel = get_string('navigationlabel', 'local_fundus');

        return $data;
    }
}
