<?php

namespace local_fundus\output;

use renderable;
use renderer_base;
use stdClass;
use templatable;

defined('MOODLE_INTERNAL') || die();

/**
 * Data for the sales page.
 *
 * @package local_fundus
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
