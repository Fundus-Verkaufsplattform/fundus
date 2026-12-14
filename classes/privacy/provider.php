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
 * Privacy provider of local_fundus.
 *
 * @package    local_fundus
 * @copyright  2026 Fundus
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_fundus\privacy;

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\transform;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Privacy provider of local_fundus.
 *
 * All personal data belongs to the user context of the person it describes.
 *
 * @package    local_fundus
 * @copyright  2026 Fundus
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /**
     * Describes the personal data stored by the plugin.
     *
     * @param collection $collection
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table('local_fundus_profile', [
            'userid' => 'privacy:metadata:local_fundus_profile:userid',
            'nickname' => 'privacy:metadata:local_fundus_profile:nickname',
            'timecreated' => 'privacy:metadata:local_fundus_profile:timecreated',
            'timemodified' => 'privacy:metadata:local_fundus_profile:timemodified',
        ], 'privacy:metadata:local_fundus_profile');

        $collection->add_database_table('local_fundus_consent', [
            'userid' => 'privacy:metadata:local_fundus_consent:userid',
            'purpose' => 'privacy:metadata:local_fundus_consent:purpose',
            'version' => 'privacy:metadata:local_fundus_consent:version',
            'timegiven' => 'privacy:metadata:local_fundus_consent:timegiven',
            'timewithdrawn' => 'privacy:metadata:local_fundus_consent:timewithdrawn',
        ], 'privacy:metadata:local_fundus_consent');

        $collection->add_database_table('local_fundus_block', [
            'userid' => 'privacy:metadata:local_fundus_block:userid',
            'blockeduserid' => 'privacy:metadata:local_fundus_block:blockeduserid',
            'timecreated' => 'privacy:metadata:local_fundus_block:timecreated',
        ], 'privacy:metadata:local_fundus_block');

        return $collection;
    }

    /**
     * Returns the user context if the plugin stores data about the user.
     *
     * @param int $userid
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();
        if (self::has_data($userid)) {
            $contextlist->add_user_context($userid);
        }
        return $contextlist;
    }

    /**
     * Adds the owner of a user context if the plugin stores data about them.
     *
     * @param userlist $userlist
     */
    public static function get_users_in_context(userlist $userlist): void {
        $context = $userlist->get_context();
        if ($context instanceof \context_user && self::has_data($context->instanceid)) {
            $userlist->add_user($context->instanceid);
        }
    }

    /**
     * Exports the user's profile, consents, and blocked users.
     *
     * @param approved_contextlist $contextlist
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
        global $DB;

        $userid = (int) $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if (!self::is_context_of_user($context, $userid)) {
                continue;
            }

            $root = get_string('pluginname', 'local_fundus');
            $writer = writer::with_context($context);

            $profile = $DB->get_record('local_fundus_profile', ['userid' => $userid]);
            if ($profile) {
                $writer->export_data([$root, get_string('privacy:path:profile', 'local_fundus')], (object) [
                    'nickname' => $profile->nickname,
                    'timecreated' => transform::datetime($profile->timecreated),
                    'timemodified' => transform::datetime($profile->timemodified),
                ]);
            }

            $consents = [];
            foreach ($DB->get_records('local_fundus_consent', ['userid' => $userid], 'timegiven, id') as $consent) {
                $consents[] = (object) [
                    'purpose' => $consent->purpose,
                    'version' => $consent->version,
                    'timegiven' => transform::datetime($consent->timegiven),
                    'timewithdrawn' => $consent->timewithdrawn === null ? null : transform::datetime($consent->timewithdrawn),
                ];
            }
            if ($consents) {
                $writer->export_data(
                    [$root, get_string('privacy:path:consents', 'local_fundus')],
                    (object) ['consents' => $consents]
                );
            }

            // Export the pseudonym only, because a user ID would reveal who is behind it.
            $sql = "SELECT b.id, b.timecreated, p.nickname
                      FROM {local_fundus_block} b
                 LEFT JOIN {local_fundus_profile} p ON p.userid = b.blockeduserid
                     WHERE b.userid = :userid
                  ORDER BY b.timecreated, b.id";
            $blocks = [];
            foreach ($DB->get_records_sql($sql, ['userid' => $userid]) as $block) {
                $blocks[] = (object) [
                    'nickname' => $block->nickname,
                    'timecreated' => transform::datetime($block->timecreated),
                ];
            }
            if ($blocks) {
                $writer->export_data(
                    [$root, get_string('privacy:path:blocks', 'local_fundus')],
                    (object) ['blocks' => $blocks]
                );
            }
        }
    }

    /**
     * Deletes the data of the person a user context belongs to.
     *
     * @param \context $context
     */
    public static function delete_data_for_all_users_in_context(\context $context): void {
        if ($context instanceof \context_user) {
            self::delete_user_data((int) $context->instanceid);
        }
    }

    /**
     * Deletes the user's data in the approved contexts.
     *
     * @param approved_contextlist $contextlist
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        $userid = (int) $contextlist->get_user()->id;
        foreach ($contextlist->get_contexts() as $context) {
            if (self::is_context_of_user($context, $userid)) {
                self::delete_user_data($userid);
            }
        }
    }

    /**
     * Deletes the data of the approved users in a context.
     *
     * @param approved_userlist $userlist
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
        foreach ($userlist->get_userids() as $userid) {
            if (self::is_context_of_user($userlist->get_context(), (int) $userid)) {
                self::delete_user_data((int) $userid);
            }
        }
    }

    /**
     * Checks whether a context is the user context of the given user.
     *
     * @param \context $context
     * @param int $userid
     * @return bool
     */
    private static function is_context_of_user(\context $context, int $userid): bool {
        return $context instanceof \context_user && (int) $context->instanceid === $userid;
    }

    /**
     * Checks whether the plugin stores data about a user.
     *
     * @param int $userid
     * @return bool
     */
    private static function has_data(int $userid): bool {
        global $DB;

        return $DB->record_exists('local_fundus_profile', ['userid' => $userid])
            || $DB->record_exists('local_fundus_consent', ['userid' => $userid])
            || $DB->record_exists('local_fundus_block', ['userid' => $userid])
            || $DB->record_exists('local_fundus_block', ['blockeduserid' => $userid]);
    }

    /**
     * Deletes all data about a user, including blocks set by other users.
     *
     * @param int $userid
     */
    private static function delete_user_data(int $userid): void {
        global $DB;

        $DB->delete_records('local_fundus_profile', ['userid' => $userid]);
        $DB->delete_records('local_fundus_consent', ['userid' => $userid]);
        $DB->delete_records('local_fundus_block', ['userid' => $userid]);
        $DB->delete_records('local_fundus_block', ['blockeduserid' => $userid]);
    }
}
