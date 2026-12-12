<?php
namespace local_fundus\output;

defined('MOODLE_INTERNAL') || die();

/**
 * Configures Fundus authentication pages and builds their template context.
 *
 * @package local_fundus
 */
class auth_page {
    /** @var array<string, array{title: string, url: string, activekey?: string}> */
    private const PAGE_CONFIG = [
        'login' => [
            'title' => 'loginpagetitle',
            'url' => '/local/fundus/pages/login.php',
            'activekey' => 'is_login_active',
        ],
        'register' => [
            'title' => 'registerpagetitle',
            'url' => '/local/fundus/pages/register.php',
            'activekey' => 'is_register_active',
        ],
        'forgot_password' => [
            'title' => 'forgotpasswordtitle',
            'url' => '/local/fundus/pages/forgot_password.php',
        ],
        'reset_password' => [
            'title' => 'resetpasswordtitle',
            'url' => '/local/fundus/pages/reset_password.php',
        ],
    ];

    /**
     * Configure an authentication page and build its template context.
     *
     * @param string $page Authentication page name.
     * @return array Template context.
     * @throws \coding_exception If the page name is unsupported.
     */
    public function configure(string $page): array {
        global $PAGE;

        if (!array_key_exists($page, self::PAGE_CONFIG)) {
            throw new \coding_exception('Unsupported authentication page: ' . $page);
        }

        $config = self::PAGE_CONFIG[$page];
        $title = get_string($config['title'], 'local_fundus');
        $PAGE->set_url(new \moodle_url($config['url']));
        $PAGE->set_context(\context_system::instance());
        $PAGE->set_pagelayout('embedded');
        $PAGE->set_title($title);
        $PAGE->set_heading($title);
        $PAGE->requires->css(new \moodle_url('/local/fundus/css/style.css'));
        $PAGE->requires->css(new \moodle_url('/local/fundus/css/login.css'));
        $renderer = $PAGE->get_renderer('local_fundus');

        $context = [
            'home_url' => (new \moodle_url('/local/fundus/index.php'))->out(false),
            'login_url' => (new \moodle_url('/local/fundus/pages/login.php'))->out(false),
            'register_url' => (new \moodle_url('/local/fundus/pages/register.php'))->out(false),
            'forgot_password_url' => (new \moodle_url('/local/fundus/pages/forgot_password.php'))->out(false),
            'logo_url' => $renderer->pix_url('fundus_logo', 'local_fundus')->out(false),
        ];
        if (isset($config['activekey'])) {
            $context[$config['activekey']] = true;
        }

        return $context;
    }
}
