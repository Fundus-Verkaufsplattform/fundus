<?php
namespace local_fundus\output;

defined('MOODLE_INTERNAL') || die();

/**
 * Renders Fundus plugin pages.
 *
 * @package local_fundus
 */
class renderer extends \plugin_renderer_base {
    /**
     * Render the login UI prototype.
     *
     * @param array $context Template context.
     * @return string Rendered login template.
     */
    public function render_login_page(array $context): string {
        return $this->render_from_template('local_fundus/login', $context);
    }

    /**
     * Render the registration UI prototype.
     *
     * @param array $context Template context.
     * @return string Rendered registration template.
     */
    public function render_register_page(array $context): string {
        return $this->render_from_template('local_fundus/register', $context);
    }
}
