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
 * Sales page output data for local_fundus.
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

defined('MOODLE_INTERNAL') || die();

/**
 * Data for the sales page.
 *
 * @package    local_fundus
 * @copyright  2026 Fundus
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class sales_page implements renderable, templatable {
    /**
     * Exports the sales page data for its Mustache template.
     *
     * @param renderer_base $output Renderer used to generate output data.
     * @return stdClass
     */
    #[\Override]
    public function export_for_template(renderer_base $output): stdClass {
        global $CFG;

        $data = new stdClass();
        $data->wwwroot = $CFG->wwwroot;
        $data->pageheading = get_string('sell', 'local_fundus');
        $data->salesgeneraltitle = get_string('salesgeneraltitle', 'local_fundus');
        $data->saleslistingtitle = get_string('saleslistingtitle', 'local_fundus');
        $data->saleslistingtitleplaceholder = get_string('saleslistingtitleplaceholder', 'local_fundus');
        $data->salesdescription = get_string('salesdescription', 'local_fundus');
        $data->salesdescriptionplaceholder = get_string('salesdescriptionplaceholder', 'local_fundus');
        $data->salesproducttitle = get_string('salesproducttitle', 'local_fundus');
        $data->salescategory = get_string('salescategory', 'local_fundus');
        $data->salescategoryplaceholder = get_string('salescategoryplaceholder', 'local_fundus');
        $data->salescondition = get_string('salescondition', 'local_fundus');
        $data->salesconditionplaceholder = get_string('salesconditionplaceholder', 'local_fundus');
        $data->salesbrand = get_string('salesbrand', 'local_fundus');
        $data->salesbrandplaceholder = get_string('salesbrandplaceholder', 'local_fundus');
        $data->salesprice = get_string('salesprice', 'local_fundus');
        $data->salesimagestitle = get_string('salesimagestitle', 'local_fundus');
        $data->salesimageuploadlabel = get_string('salesimageuploadlabel', 'local_fundus');
        $data->logo = $output->image_url('fundus_logo', 'local_fundus')->out(false);
        $data->logoalt = get_string('logoalt', 'local_fundus');
        $data->searchplaceholder = get_string('searchplaceholder', 'local_fundus');
        $data->chat = get_string('chat', 'local_fundus');
        $data->login = get_string('login', 'local_fundus');
        $data->signup = get_string('signup', 'local_fundus');
        $data->home = get_string('home', 'local_fundus');
        $data->explore = get_string('explore', 'local_fundus');
        $data->sell = get_string('sell', 'local_fundus');
        $data->myitems = get_string('myitems', 'local_fundus');
        $data->myprofile = get_string('myprofile', 'local_fundus');
        $data->navigationlabel = get_string('navigationlabel', 'local_fundus');

        return $data;
    }
}
