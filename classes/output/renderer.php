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
 * Plugin renderer for local_fundus.
 *
 * @package    local_fundus
 * @copyright  2026 Fundus
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_fundus\output;

use plugin_renderer_base;

/**
 * Renderer for the Fundus plugin.
 *
 * @package    local_fundus
 * @copyright  2026 Fundus
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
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
