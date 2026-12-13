<?php
namespace local_fundus\privacy;

/**
 * Privacy provider of local_fundus.
 *
 * The plugin does not store personal data yet. Replace this provider
 * when listings or user-related tables are added.
 *
 * @package    local_fundus
 */
class provider implements \core_privacy\local\metadata\null_provider {

    /**
     * Returns the language string key that explains why no data is stored.
     *
     * @return string
     */
    public static function get_reason(): string {
        return 'privacy:metadata';
    }
}
