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

namespace local_fundus\privacy;

use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;
use core_privacy\tests\provider_testcase;

/**
 * Tests for the privacy provider of local_fundus.
 *
 * @package    local_fundus
 * @copyright  2026 Fundus
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(provider::class)]
final class provider_test extends provider_testcase {
    /**
     * Creates a user with one consent.
     *
     * @return \stdClass
     */
    private function create_fundus_user(): \stdClass {
        global $DB;

        $user = $this->getDataGenerator()->create_user();
        $DB->insert_record('local_fundus_consent', (object) [
            'userid' => $user->id,
            'purpose' => 'termsofuse',
            'version' => '1.0',
            'timegiven' => 100,
        ]);
        return $user;
    }

    /**
     * Lets one user block another.
     *
     * @param \stdClass $user
     * @param \stdClass $blockeduser
     */
    private function block_user(\stdClass $user, \stdClass $blockeduser): void {
        global $DB;

        $DB->insert_record('local_fundus_block', (object) [
            'userid' => $user->id,
            'blockeduserid' => $blockeduser->id,
            'timecreated' => 100,
        ]);
    }

    /**
     * Adds a seller or buyer entry for a user.
     *
     * @param string $table local_fundus_seller or local_fundus_buyer
     * @param \stdClass $user
     */
    private function add_role(string $table, \stdClass $user): void {
        global $DB;

        $DB->insert_record($table, (object) ['userid' => $user->id]);
    }

    /**
     * Asserts that only the second user's consent remains.
     *
     * @param \stdClass $deleted
     * @param \stdClass $kept
     */
    private function assert_only_first_user_deleted(\stdClass $deleted, \stdClass $kept): void {
        global $DB;

        $this->assertFalse($DB->record_exists('local_fundus_consent', ['userid' => $deleted->id]));
        $this->assertTrue($DB->record_exists('local_fundus_consent', ['userid' => $kept->id]));
        $this->assertEquals(0, $DB->count_records('local_fundus_block'));
    }

    /**
     * Users are found even if they have only been blocked by someone else.
     */
    public function test_finds_users_with_data(): void {
        $this->resetAfterTest();
        $anna = $this->create_fundus_user();
        $blocked = $this->getDataGenerator()->create_user();
        $unrelated = $this->getDataGenerator()->create_user();
        $this->block_user($anna, $blocked);

        $seller = $this->getDataGenerator()->create_user();
        $buyer = $this->getDataGenerator()->create_user();
        $this->add_role('local_fundus_seller', $seller);
        $this->add_role('local_fundus_buyer', $buyer);

        $cases = [[$anna, true], [$blocked, true], [$seller, true], [$buyer, true], [$unrelated, false]];
        foreach ($cases as [$user, $hasdata]) {
            $context = \context_user::instance($user->id);
            $contextids = provider::get_contexts_for_userid($user->id)->get_contextids();
            $this->assertEquals($hasdata ? [$context->id] : [], $contextids);

            $userlist = new userlist($context, 'local_fundus');
            provider::get_users_in_context($userlist);
            $this->assertEquals($hasdata ? [$user->id] : [], $userlist->get_userids());
        }
    }

    /**
     * The export contains the user's consents and the full names of blocked users.
     */
    public function test_export_user_data(): void {
        $this->resetAfterTest();
        $anna = $this->create_fundus_user();
        $ben = $this->create_fundus_user();
        $this->block_user($anna, $ben);

        $context = \context_user::instance($anna->id);
        $this->export_context_data_for_user($anna->id, $context, 'local_fundus');

        $writer = writer::with_context($context);
        $root = get_string('pluginname', 'local_fundus');

        $consents = $writer->get_data([$root, get_string('privacy:path:consents', 'local_fundus')])->consents;
        $this->assertCount(1, $consents);
        $this->assertEquals('1.0', $consents[0]->version);
        $this->assertNull($consents[0]->timewithdrawn);

        $blocks = $writer->get_data([$root, get_string('privacy:path:blocks', 'local_fundus')])->blocks;
        $this->assertCount(1, $blocks);
        $this->assertEquals(fullname($ben), $blocks[0]->blockeduser);
        $this->assertEqualsCanonicalizing(['blockeduser', 'timecreated'], array_keys((array) $blocks[0]));
    }

    /**
     * Deleting a user removes their seller and buyer entries and keeps those of other users.
     */
    public function test_delete_seller_and_buyer(): void {
        global $DB;

        $this->resetAfterTest();
        $anna = $this->create_fundus_user();
        $ben = $this->create_fundus_user();
        foreach (['local_fundus_seller', 'local_fundus_buyer'] as $table) {
            $this->add_role($table, $anna);
            $this->add_role($table, $ben);
        }

        provider::delete_data_for_all_users_in_context(\context_user::instance($anna->id));

        foreach (['local_fundus_seller', 'local_fundus_buyer'] as $table) {
            $this->assertFalse($DB->record_exists($table, ['userid' => $anna->id]));
            $this->assertTrue($DB->record_exists($table, ['userid' => $ben->id]));
        }
    }

    /**
     * Deleting one user removes blocks in both directions and keeps other users.
     */
    public function test_delete_data_for_user(): void {
        $this->resetAfterTest();
        $anna = $this->create_fundus_user();
        $ben = $this->create_fundus_user();
        $this->block_user($anna, $ben);
        $this->block_user($ben, $anna);

        $contextids = [\context_user::instance($anna->id)->id, \context_user::instance($ben->id)->id];
        provider::delete_data_for_user(new approved_contextlist($anna, 'local_fundus', $contextids));

        $this->assert_only_first_user_deleted($anna, $ben);
    }

    /**
     * Only the owner of the user context is deleted from a list of users.
     */
    public function test_delete_data_for_users(): void {
        $this->resetAfterTest();
        $anna = $this->create_fundus_user();
        $ben = $this->create_fundus_user();
        $this->block_user($ben, $anna);

        $context = \context_user::instance($anna->id);
        provider::delete_data_for_users(new approved_userlist($context, 'local_fundus', [$anna->id, $ben->id]));

        $this->assert_only_first_user_deleted($anna, $ben);
    }

    /**
     * Deleting a context affects only its owner, and other contexts are ignored.
     */
    public function test_delete_data_for_all_users_in_context(): void {
        global $DB;

        $this->resetAfterTest();
        $anna = $this->create_fundus_user();
        $ben = $this->create_fundus_user();
        $this->block_user($anna, $ben);

        provider::delete_data_for_all_users_in_context(\context_system::instance());
        $this->assertEquals(2, $DB->count_records('local_fundus_consent'));

        provider::delete_data_for_all_users_in_context(\context_user::instance($anna->id));
        $this->assert_only_first_user_deleted($anna, $ben);
    }
}
