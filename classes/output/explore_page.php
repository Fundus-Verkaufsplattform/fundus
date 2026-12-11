<?php

namespace local_fundus\output;

use renderable;
use renderer_base;
use stdClass;
use templatable;

defined('MOODLE_INTERNAL') || die();

/**
 * Data for the Explore page.
 *
 * @package local_fundus
 */
class explore_page implements renderable, templatable {

    /**
     * Exports the Explore page data for its Mustache template.
     *
     * @param renderer_base $output Renderer used to generate output data.
     * @return stdClass
     */
    public function export_for_template(renderer_base $output): stdClass {
        global $CFG;

        $data = new stdClass();
        $data->wwwroot = $CFG->wwwroot;
        $data->logo = $output->image_url('fundus_logo', 'local_fundus')->out(false);
        $data->logoalt = get_string('logoalt', 'local_fundus');
        $data->explore = get_string('explore', 'local_fundus');

        return $data;
    }
}
