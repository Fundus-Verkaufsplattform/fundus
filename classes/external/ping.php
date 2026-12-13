<?php
namespace local_fundus\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;

/**
 * Health check function of the Fundus API.
 *
 * @package    local_fundus
 */
class ping extends external_api {

    /**
     * Describes the parameters of execute().
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([]);
    }

    /**
     * Returns the API status and the server time.
     *
     * Requires a logged-in user with the local/fundus:viewlistings capability.
     *
     * @return array Status and server time as Unix timestamp.
     */
    public static function execute(): array {
        self::validate_parameters(self::execute_parameters(), []);

        $context = \context_system::instance();
        self::validate_context($context);
        require_capability('local/fundus:viewlistings', $context);

        return ['status' => 'ok', 'time' => time()];
    }

    /**
     * Describes the return value of execute().
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'status' => new external_value(PARAM_TEXT, 'Status of the API'),
            'time' => new external_value(PARAM_INT, 'Server time as Unix timestamp'),
        ]);
    }
}
