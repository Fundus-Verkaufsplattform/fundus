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
 * Authentication page helper for local_fundus.
 *
 * @package    local_fundus
 * @copyright  2026 Fundus
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_fundus\output;

use coding_exception;
use context_system;
use moodle_url;

/**
 * Configures Fundus authentication pages and builds their template context.
 *
 * @package    local_fundus
 * @copyright  2026 Fundus
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class auth_page {
    /**
     * Configuration map for supported authentication pages.
     *
     * @var array<string, array{title: string, url: string, activekey?: string}>
     */
    private const PAGE_CONFIG = [
        'login' => [
            'title' => 'loginpagetitle',
            'url' => '/local/fundus/login.php',
            'activekey' => 'is_login_active',
        ],
        'register' => [
            'title' => 'registerpagetitle',
            'url' => '/local/fundus/register.php',
            'activekey' => 'is_register_active',
        ],
        'forgot_password' => [
            'title' => 'forgotpasswordtitle',
            'url' => '/local/fundus/forgot_password.php',
        ],
        'reset_password' => [
            'title' => 'resetpasswordtitle',
            'url' => '/local/fundus/reset_password.php',
        ],
    ];

    /**
     * Configure an authentication page and build its template context.
     *
     * @param string $page Authentication page name.
     * @return array Template context.
     * @throws coding_exception If the page name is unsupported.
     */
    public function configure(string $page): array {
        global $PAGE;

        if (!array_key_exists($page, self::PAGE_CONFIG)) {
            throw new coding_exception('Unsupported authentication page: ' . $page);
        }

        $config = self::PAGE_CONFIG[$page];
        $title = get_string($config['title'], 'local_fundus');
        $PAGE->set_url(new moodle_url($config['url']));
        $PAGE->set_context(context_system::instance());
        $PAGE->set_pagelayout('embedded');
        $PAGE->set_title($title);
        $PAGE->set_heading($title);
        $PAGE->requires->css(new moodle_url('/local/fundus/styles/styles.css'));
        $renderer = $PAGE->get_renderer('local_fundus');

        $context = [
            'home_url' => (new moodle_url('/local/fundus/index.php'))->out(false),
            'login_url' => (new moodle_url('/local/fundus/login.php'))->out(false),
            'register_url' => (new moodle_url('/local/fundus/register.php'))->out(false),
            'forgot_password_url' => (new moodle_url('/local/fundus/forgot_password.php'))->out(false),
            'moodle_login_url' => (new moodle_url('/local/fundus/moodle_login.php'))->out(false),
            'logo_url' => $renderer->image_url('fundus_logo', 'local_fundus')->out(false),
        ];
        if (isset($config['activekey'])) {
            $context[$config['activekey']] = true;
        }

        return $context;
    }
}
