<?php

namespace local_fundus\output;

use plugin_renderer_base;

defined('MOODLE_INTERNAL') || die();

/**
 * Renderer for the Fundus plugin.
 *
 * @package local_fundus
 */
class renderer extends plugin_renderer_base {

    /**
     * Renders the Fundus landing page.
     *
     * @param landing_page $page Landing page data.
     * @return string HTML output.
     */
    public function render_landing_page(landing_page $page): string {
        $data = $page->export_for_template($this);

        return parent::render_from_template('local_fundus/landing_page', $data);
    }

    /**
     * Renders the Explore page.
     *
     * @param explore_page $page Explore page data.
     * @return string HTML output.
     */
    public function render_explore_page(explore_page $page): string {
        $data = $page->export_for_template($this);

        return parent::render_from_template('local_fundus/explore_page', $data);
    }

    /**
     * Renders the sales page.
     *
     * @param sales_page $page Sales page data.
     * @return string HTML output.
     */
    public function render_sales_page(sales_page $page): string {
        $data = $page->export_for_template($this);

        return parent::render_from_template('local_fundus/sales_page', $data);
    }
}
