<?php
namespace FlexaUnsubscribe\Engine;

use FlexaUnsubscribe\Utils\SingletonTrait;

if (!defined('ABSPATH')) exit;

/**
 * Wires the reusable Deactivation Intelligence client SDK into Flexa Unsubscribe.
 *
 * The SDK is a thin, best-effort feedback client that runs only on the Plugins
 * screen. It shows a short survey when the user deactivates the plugin, sends
 * the result to the central platform, then continues the deactivation. It
 * never blocks or delays deactivation.
 *
 * The bundled SDK lives outside the PSR-4 namespace, so it is required
 * explicitly rather than autoloaded.
 */
final class DeactivationSurvey {

    use SingletonTrait;

    /** Central platform base URL (no trailing slash). */
    private const API_URL = 'https://product-intelligence.flexacommerce.com';

    private function __construct() {
        // Let a site turn the survey off entirely (e.g. privacy-conscious hosts).
        if (!apply_filters('flexa_unsubscribe/deactivation_survey/enabled', true)) {
            return;
        }

        $sdk = FLEXA_TECH_SU_PATH . 'libraries/deactivation-intelligence/src/class-deactivation-intelligence.php';
        if (!is_readable($sdk)) {
            return;
        }
        require_once $sdk;

        if (!class_exists(\Deactivation_Intelligence::class)) {
            return;
        }

        \Deactivation_Intelligence::init(
            apply_filters(
                'flexa_unsubscribe/deactivation_survey/config',
                array(
                    'product'     => 'flexa-unsubscribe',
                    'tier'        => 'free',
                    'version'     => FLEXA_TECH_SU_VERSION,
                    'plugin_file' => plugin_basename(FLEXA_TECH_SU_PATH . 'flexa-unsubscribe.php'),
                    'api_url'     => self::API_URL,
                )
            )
        );
    }
}
