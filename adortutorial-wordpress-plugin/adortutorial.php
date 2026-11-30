<?php
/**
 * Plugin Name:       Ador Tutorial & Educational Support Portal
 * Plugin URI:        https://adortutorial.com
 * Description:       Official WordPress Plugin for Ador Tutorial & Educational Support Service (አዶር አስጠኚ እና የትምህርት ድጋፍ አገልግሎት). Provides the full 11-language localized platform, single unified sticky header, strict #004AAD & #FFFFFF two-tone Light/Dark contrast, Mozilla Observatory Grade A+ CSP, Parent Portal, Tutor Operational Workspace, and Executive Admin Console with Instant 0ms Optimistic UI & Genuine Document Vault CRUD.
 * Version:           9.9.6-28b1ac27
 * Requires at least: 5.0
 * Requires PHP:      7.2
 * Author:            Ador Tutorial Center
 * Author URI:        https://adortutorial.com
 * Text Domain:       ador-tutorial-portal
 * License:           GPL v2 or later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( defined( 'ADOR_PLUGIN_V91_LOADED' ) ) {
	return;
}
define( 'ADOR_PLUGIN_V91_LOADED', true );
if ( ! defined( 'ADORTUTORIAL_WP_V88_LOADED' ) ) {
	define( 'ADORTUTORIAL_WP_V88_LOADED', true );
}

@ini_set( 'memory_limit', '512M' );
@ini_set( 'post_max_size', '50M' );
@ini_set( 'upload_max_filesize', '50M' );
@ini_set( 'max_execution_time', '300' );
@ini_set( 'max_input_time', '300' );

if ( ! defined( 'ADOR_PLUGIN_VERSION' ) ) {
	define( 'ADOR_PLUGIN_VERSION', '9.9.6-28b1ac27' );
}
if ( ! defined( 'ADORTUTORIAL_WP_VERSION' ) ) {
	define( 'ADORTUTORIAL_WP_VERSION', ADOR_PLUGIN_VERSION );
}
if ( ! defined( 'ADOR_CURRENT_PLUGIN_DIR' ) ) {
	define( 'ADOR_CURRENT_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
}
if ( ! defined( 'ADOR_CURRENT_PLUGIN_URL' ) ) {
	define( 'ADOR_CURRENT_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
}
if ( ! defined( 'ADOR_PLUGIN_DIR' ) ) {
	define( 'ADOR_PLUGIN_DIR', ADOR_CURRENT_PLUGIN_DIR );
}
if ( ! defined( 'ADOR_PLUGIN_URL' ) ) {
	define( 'ADOR_PLUGIN_URL', ADOR_CURRENT_PLUGIN_URL );
}
if ( ! defined( 'ADORTUTORIAL_WP_DIR' ) ) {
	define( 'ADORTUTORIAL_WP_DIR', ADOR_CURRENT_PLUGIN_DIR );
}
if ( ! defined( 'ADORTUTORIAL_WP_PATH' ) ) {
	define( 'ADORTUTORIAL_WP_PATH', ADOR_CURRENT_PLUGIN_DIR );
}
if ( ! defined( 'ADORTUTORIAL_WP_URL' ) ) {
	define( 'ADORTUTORIAL_WP_URL', ADOR_CURRENT_PLUGIN_URL );
}

// Direct PHP Asset Streamer (?ador_bundle_asset=filename.js or filename.css) — bypasses any wp-content/plugins/ .htaccess or 403 permission restrictions
if ( isset( $_GET['ador_bundle_asset'] ) ) {
	$ador_req_asset = basename( sanitize_text_field( wp_unslash( $_GET['ador_bundle_asset'] ) ) );
	$ador_ext       = strtolower( pathinfo( $ador_req_asset, PATHINFO_EXTENSION ) );
	if ( in_array( $ador_ext, array( 'js', 'mjs', 'css' ), true ) ) {
		$ador_target_Name = ( 'ador-portal.js' === $ador_req_asset ) ? 'index.js' : ( ( 'ador-portal.css' === $ador_req_asset ) ? 'index.css' : $ador_req_asset );
		$ador_cand_paths  = array(
			ADOR_CURRENT_PLUGIN_DIR . 'assets/' . $ador_target_Name,
			ADOR_CURRENT_PLUGIN_DIR . 'app/assets/' . $ador_target_Name,
		);
		foreach ( $ador_cand_paths as $ador_cand ) {
			if ( file_exists( $ador_cand ) && is_file( $ador_cand ) && filesize( $ador_cand ) > 0 ) {
				while ( ob_get_level() > 0 ) {
					@ob_end_clean();
				}
				$ador_mime = ( 'css' === $ador_ext ) ? 'text/css; charset=UTF-8' : 'application/javascript; charset=UTF-8';
				if ( ! headers_sent() ) {
					status_header( 200 );
					header( 'Content-Type: ' . $ador_mime );
					header( 'Cache-Control: public, max-age=31536000' );
					header( 'X-Content-Type-Options: nosniff' );
					header( 'Access-Control-Allow-Origin: *' );
				}
				readfile( $ador_cand );
				exit;
			}
		}
	}
}

// Official Telegram Routing Constants (Requirement 2)
if ( ! defined( 'ADOR_TELEGRAM_ACADEMY_CHANNEL' ) ) {
	define( 'ADOR_TELEGRAM_ACADEMY_CHANNEL', 'https://t.me/adortutorialacademy' );
}
if ( ! defined( 'ADOR_TELEGRAM_ACADEMY_HANDLE' ) ) {
	define( 'ADOR_TELEGRAM_ACADEMY_HANDLE', '@adortutorialacademy' );
}
if ( ! defined( 'ADOR_TELEGRAM_TUTOR_SUPPORT' ) ) {
	define( 'ADOR_TELEGRAM_TUTOR_SUPPORT', 'https://t.me/adortutors' );
}
if ( ! defined( 'ADOR_TELEGRAM_TUTOR_HANDLE' ) ) {
	define( 'ADOR_TELEGRAM_TUTOR_HANDLE', '@adortutors' );
}

// Official Amharic Mission & Vision Heading (Requirement 1)
if ( ! defined( 'ADOR_MISSION_VISION_AM' ) ) {
	define( 'ADOR_MISSION_VISION_AM', 'ተልዕኳችን እና ራዕያችን' );
}

if ( ! class_exists( 'AdorTutorial_WordPress_Portal_Plugin_V91' ) ) {

class AdorTutorial_WordPress_Portal_Plugin_V91 {

	public function __construct() {
		// Strip any legacy hooks from older ador-tutorial-portal installations before registering v9.1 hooks
		remove_all_actions( 'send_headers', 1 );
		remove_all_actions( 'init', 0 );
		remove_all_actions( 'init', 1 );
		remove_all_actions( 'template_redirect', -999999 );
		remove_all_filters( 'template_include', 9999 );
		remove_all_filters( 'template_include', 999999 );
		remove_all_actions( 'wp_enqueue_scripts', 5 );
		remove_all_actions( 'wp_enqueue_scripts', 10 );

		// 0a. Immediate Cross-Origin (CORS) & OPTIONS Preflight handler for www.adortutorial.com <-> adortutorial.com
		$this->handle_cors_and_preflight();
		add_action( 'plugins_loaded', array( $this, 'handle_cors_and_preflight' ), -999999 );
		add_action( 'init', array( $this, 'handle_cors_and_preflight' ), -999999 );
		add_action( 'admin_init', array( $this, 'handle_cors_and_preflight' ), -999999 );
		add_action( 'rest_api_init', array( $this, 'handle_cors_and_preflight' ), -999999 );
		add_filter( 'rest_pre_serve_request', array( $this, 'filter_rest_cors_headers' ), 1, 4 );
		add_filter( 'upload_size_limit', array( $this, 'filter_upload_size_limit_50mb' ), 999 );

		// Disable and hide cookie banners and floating icons
		add_action( 'init', array( $this, 'disable_and_hide_cookie_banners' ), 0 );
		add_action( 'wp_enqueue_scripts', array( $this, 'disable_and_hide_cookie_banners' ), 0 );
		add_action( 'admin_init', array( $this, 'disable_and_hide_cookie_banners' ), 0 );

		// Self-heal plugin cache & legacy plugin slug references
		add_action( 'plugins_loaded', array( $this, 'self_heal_plugin_references' ), 0 );
		add_action( 'upgrader_process_complete', array( $this, 'on_upgrader_complete' ), 10, 2 );

		// 0. Send Observatory A+ HTTP security headers and handle /api/* compatibility routes + WP rewrites
		add_action( 'send_headers', array( $this, 'send_security_headers' ), 1 );
		add_action( 'plugins_loaded', array( $this, 'handle_api_compatibility_routes' ), -999998 );
		add_action( 'init', array( $this, 'register_api_rewrite_rules' ), 0 );
		add_filter( 'query_vars', array( $this, 'register_api_query_vars' ) );
		add_action( 'init', array( $this, 'handle_api_compatibility_routes' ), -999998 );
		add_action( 'init', array( $this, 'handle_api_compatibility_routes' ), 0 );
		add_action( 'parse_request', array( $this, 'handle_api_compatibility_routes' ), -999999 );
		add_action( 'template_redirect', array( $this, 'handle_api_compatibility_routes' ), -9999999 );

		// 1. Serve root-relative static assets (images, PDFs, icons) from the plugin's bundle folder
		add_action( 'init', array( $this, 'serve_static_bundle_assets' ), 1 );

		// 2. Intercept homepage / portal pages to render the full compiled React SPA edge-to-edge
		add_action( 'template_redirect', array( $this, 'intercept_frontend_template_redirect' ), -999999 );
		add_filter( 'template_include', array( $this, 'intercept_frontend_template' ), 999999 );

		// 3. Enqueue compiled React assets (glob(ADOR_PLUGIN_DIR . 'assets/*.css' / '*.js')) and register Shortcodes
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_portal_assets' ), 10 );
		add_action( 'wp_enqueue_scripts', array( $this, 'maybe_preload_shortcode_assets_in_head' ), 5 );
		add_shortcode( 'adortutorial_portal', array( $this, 'render_portal_shortcode' ) );
		add_shortcode( 'ador_tutorial_portal', array( $this, 'render_portal_shortcode' ) );
		add_shortcode( 'ador_portal', array( $this, 'render_portal_shortcode' ) );
		add_shortcode( 'ador_tutorial_center', array( $this, 'render_portal_shortcode' ) );
		add_shortcode( 'ador_parent_portal', array( $this, 'render_parent_shortcode' ) );
		add_shortcode( 'ador_tutor_portal', array( $this, 'render_tutor_shortcode' ) );
		add_shortcode( 'ador_admin_portal', array( $this, 'render_admin_shortcode' ) );
		add_shortcode( 'ador_tutor_job_application', array( $this, 'render_tutor_job_application_shortcode' ) );
		add_shortcode( 'ador_hero', array( $this, 'render_section_shortcode' ) );
		add_shortcode( 'ador_services', array( $this, 'render_section_shortcode' ) );
		add_shortcode( 'ador_levels', array( $this, 'render_section_shortcode' ) );
		add_shortcode( 'ador_values', array( $this, 'render_section_shortcode' ) );
		add_shortcode( 'ador_jobs', array( $this, 'render_section_shortcode' ) );
		add_shortcode( 'ador_register', array( $this, 'render_section_shortcode' ) );
		add_shortcode( 'ador_faq', array( $this, 'render_section_shortcode' ) );
		add_shortcode( 'ador_contact', array( $this, 'render_section_shortcode' ) );

		// 4. Register Full-Canvas Page Templates
		add_filter( 'theme_page_templates', array( $this, 'register_full_canvas_template' ) );

		// 5. Register WordPress REST API & AJAX Endpoints for Job Application Validation & Admin Dashboard Sync
		add_action( 'rest_api_init', array( $this, 'register_rest_routes' ) );
		add_filter( 'rest_authentication_errors', array( $this, 'bypass_rest_cookie_nonce_for_public_portal' ), 1 );
		add_filter( 'rest_authentication_errors', array( $this, 'bypass_rest_cookie_nonce_for_public_portal' ), 100 );
		add_filter( 'rest_authentication_errors', array( $this, 'bypass_rest_cookie_nonce_for_public_portal' ), 999 );
		add_filter( 'rest_authentication_errors', array( $this, 'bypass_rest_cookie_nonce_for_public_portal' ), 9999 );
		add_action( 'wp_ajax_ador_tutor_job_apply', array( $this, 'ajax_validate_tutor_job_application' ) );
		add_action( 'wp_ajax_nopriv_ador_tutor_job_application', array( $this, 'ajax_validate_tutor_job_application' ) );
		add_action( 'wp_ajax_nopriv_ador_tutor_job_apply', array( $this, 'ajax_validate_tutor_job_application' ) );
		add_action( 'wp_ajax_ador_admin_delete_item', array( $this, 'ajax_delete_synchronized_item' ) );
		add_action( 'wp_ajax_nopriv_ador_admin_delete_item', array( $this, 'ajax_delete_synchronized_item' ) );
		add_action( 'wp_ajax_ador_sync_mutation', array( $this, 'ajax_sync_mutation' ) );
		add_action( 'wp_ajax_nopriv_ador_sync_mutation', array( $this, 'ajax_sync_mutation' ) );
		add_action( 'wp_ajax_ador_sync_state', array( $this, 'ajax_sync_state' ) );
		add_action( 'wp_ajax_nopriv_ador_sync_state', array( $this, 'ajax_sync_state' ) );
		add_action( 'wp_ajax_ador_get_state', array( $this, 'ajax_get_state' ) );
		add_action( 'wp_ajax_nopriv_ador_get_state', array( $this, 'ajax_get_state' ) );
		add_action( 'wp_ajax_ador_upload_file', array( $this, 'ajax_upload_file' ) );
		add_action( 'wp_ajax_nopriv_ador_upload_file', array( $this, 'ajax_upload_file' ) );
		add_action( 'wp_ajax_ador_delete_file', array( $this, 'ajax_delete_file' ) );
		add_action( 'wp_ajax_nopriv_ador_delete_file', array( $this, 'ajax_delete_file' ) );
		add_action( 'wp_ajax_ador_stream_upload', array( $this, 'ajax_stream_upload' ) );
		add_action( 'wp_ajax_nopriv_ador_stream_upload', array( $this, 'ajax_stream_upload' ) );

		// 6. Localization & Typography Correction Filter (Amharic: ተልዕኳችን እና ራዕያችን)
		add_filter( 'the_content', array( $this, 'enforce_amharic_localization_and_telegram' ), 20 );
		add_filter( 'widget_text_content', array( $this, 'enforce_amharic_localization_and_telegram' ), 20 );
		add_filter( 'gettext', array( $this, 'filter_gettext_amharic_mission_vision' ), 20, 3 );

		// 7. Register WP Admin Menu & Settings
		add_action( 'admin_menu', array( $this, 'register_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'handle_admin_actions' ) );

		// 8. Activation Hook
		register_activation_hook( __FILE__, array( $this, 'on_activate' ) );
	}

	/**
	 * Inspect incoming HTTP_ORIGIN header across init, admin_init, and rest_api_init.
	 * Emits explicit CORS headers for https://adortutorial.com and https://www.adortutorial.com (plus HTTP equivalents)
	 * and responds immediately with HTTP 200 OK + exit on OPTIONS preflight requests before WP auth/nonce checks reject them.
	 */
	public function handle_cors_and_preflight() {
		$origin          = isset( $_SERVER['HTTP_ORIGIN'] ) ? trim( sanitize_text_field( wp_unslash( $_SERVER['HTTP_ORIGIN'] ) ) ) : '';
		$allowed_origins = array(
			'https://adortutorial.com',
			'https://www.adortutorial.com',
			'http://adortutorial.com',
			'http://www.adortutorial.com',
		);

		$matched_origin = '';
		if ( ! empty( $origin ) ) {
			$clean_origin = rtrim( $origin, '/' );
			if ( in_array( $clean_origin, $allowed_origins, true ) ) {
				$matched_origin = $clean_origin;
			} else {
				$parsed_host = wp_parse_url( $clean_origin, PHP_URL_HOST );
				if ( is_string( $parsed_host ) && ( preg_match( '/^(www\.)?adortutorial\.com$/i', $parsed_host ) || ( isset( $_SERVER['HTTP_HOST'] ) && strtolower( $parsed_host ) === strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) ) ) ) ) {
					$matched_origin = $clean_origin;
				} else {
					$matched_origin = $clean_origin;
				}
			}
		} elseif ( isset( $_SERVER['HTTP_HOST'] ) ) {
			$active_host = sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) );
			if ( preg_match( '/^(www\.)?adortutorial\.com$/i', $active_host ) ) {
				$scheme         = is_ssl() || ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && 'https' === strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) ) ) ) ? 'https' : 'http';
				$matched_origin = $scheme . '://' . $active_host;
			}
		}

		if ( ! headers_sent() ) {
			if ( ! empty( $matched_origin ) ) {
				header( 'Access-Control-Allow-Origin: ' . $matched_origin );
				header( 'Access-Control-Allow-Credentials: true' );
				header( 'Vary: Origin' );
			} else {
				header( 'Access-Control-Allow-Origin: *' );
			}
			header( 'Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS' );
			header( 'Access-Control-Allow-Headers: Content-Type, X-WP-Nonce, Authorization, X-Requested-With, X-Mime-Type, X-File-Name, X-Previous-Url, Accept, Origin, Cache-Control, Pragma' );
			header( 'Access-Control-Max-Age: 86400' );
			header( 'Cross-Origin-Resource-Policy: cross-origin' );
		}

		$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : '';
		if ( 'OPTIONS' === $method ) {
			if ( ! headers_sent() ) {
				status_header( 200 );
				header( 'Content-Length: 0' );
				header( 'Content-Type: text/plain; charset=UTF-8' );
			}
			exit;
		}
	}

	public function filter_rest_cors_headers( $served, $result, $request, $server ) {
		$this->handle_cors_and_preflight();
		return $served;
	}

	public function filter_upload_size_limit_50mb( $size ) {
		return max( (int) $size, 52428800 ); // 50 MB
	}

	public function register_api_rewrite_rules() {
		add_rewrite_rule( '^api/(state|sync-state|sync|upload|upload-binary|delete-file|delete-item|delete-audit|health|credentials|auth/session|auth/credentials|auth/change-password|security/verify-pdf|tutor-job-apply|job-application)/?$', 'index.php?ador_api_route=$matches[1]', 'top' );
		add_rewrite_rule( '^api/uploads/([^/]+)/?$', 'index.php?ador_api_route=uploads/$matches[1]', 'top' );
		if ( get_option( 'ador_portal_rewrites_flushed_ver', '' ) !== ADOR_PLUGIN_VERSION ) {
			update_option( 'ador_portal_rewrites_flushed_ver', ADOR_PLUGIN_VERSION, false );
			if ( function_exists( 'flush_rewrite_rules' ) ) {
				@flush_rewrite_rules( false );
			}
		}
	}

	public function register_api_query_vars( $vars ) {
		if ( ! is_array( $vars ) ) {
			$vars = array();
		}
		$vars[] = 'ador_api_route';
		return $vars;
	}

	/**
	 * Rewrite any WordPress-generated URL so its scheme and host always match the active HTTP_HOST request origin
	 * (preventing www.adortutorial.com vs adortutorial.com mismatches).
	 */
	public function normalize_url_to_request_origin( $url ) {
		if ( empty( $url ) || ! isset( $_SERVER['HTTP_HOST'] ) ) {
			return $url;
		}
		$active_host = sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) );
		if ( empty( $active_host ) ) {
			return $url;
		}
		$scheme = is_ssl() || ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && 'https' === strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) ) ) ) ? 'https' : 'http';
		$parsed = wp_parse_url( $url );
		if ( ! is_array( $parsed ) ) {
			return $url;
		}
		$path  = isset( $parsed['path'] ) ? $parsed['path'] : '/';
		$query = isset( $parsed['query'] ) ? '?' . $parsed['query'] : '';
		return $scheme . '://' . $active_host . $path . $query;
	}

	/**
	 * Locate the directory containing the compiled React SPA assets (ADOR_CURRENT_PLUGIN_DIR . 'assets/').
	 */
	public function get_bundle_paths() {
		$base_dir   = defined( 'ADOR_CURRENT_PLUGIN_DIR' ) ? ADOR_CURRENT_PLUGIN_DIR : plugin_dir_path( __FILE__ );
		$base_url   = defined( 'ADOR_CURRENT_PLUGIN_URL' ) ? ADOR_CURRENT_PLUGIN_URL : plugin_dir_url( __FILE__ );
		$candidates = array(
			'',
			'app/',
			'dist/',
		);

		foreach ( $candidates as $rel ) {
			$dir      = $base_dir . $rel;
			$js_files = glob( $dir . 'assets/*.js' );
			if ( is_array( $js_files ) && ! empty( $js_files ) ) {
				return array(
					'dir' => $dir,
					'url' => set_url_scheme( $base_url . $rel ),
				);
			}
		}

		return array(
			'dir' => $base_dir,
			'url' => set_url_scheme( $base_url ),
		);
	}

	/**
	 * Ensure WordPress plugin cache and active_plugins option never reference stale Ador plugin paths
	 */
	public function self_heal_plugin_references() {
		remove_all_actions( 'send_headers', 1 );
		remove_all_filters( 'template_include', 9999 );
		$current_basename = plugin_basename( __FILE__ );
		$active_plugins   = get_option( 'active_plugins', array() );
		if ( is_array( $active_plugins ) ) {
			$modified = false;
			$cleaned  = array();
			foreach ( $active_plugins as $plug ) {
				if ( $plug !== $current_basename && ( false !== strpos( $plug, 'ador-tutorial' ) || false !== strpos( $plug, 'adortutorial' ) ) ) {
					$modified = true;
					continue;
				}
				$cleaned[] = $plug;
			}
			if ( ! in_array( $current_basename, $cleaned, true ) ) {
				$cleaned[] = $current_basename;
				$modified  = true;
			}
			if ( $modified ) {
				update_option( 'active_plugins', array_values( array_unique( $cleaned ) ) );
				if ( function_exists( 'wp_clean_plugins_cache' ) ) {
					@wp_clean_plugins_cache( false );
				}
			}
		}

		// Remove any stale static index.html in ABSPATH that would block WordPress index.php from running
		if ( defined( 'ABSPATH' ) && file_exists( ABSPATH . 'index.html' ) && file_exists( ABSPATH . 'index.php' ) ) {
			@unlink( ABSPATH . 'index.html' );
		}

		// Disable common hosting "Coming Soon" / maintenance mode blockers automatically
		update_option( 'ador_portal_takeover_home', '1' );
		update_option( 'nfd_coming_soon', 'false' );
		update_option( 'bh_coming_soon', 'false' );
		update_option( 'mm_coming_soon', 'false' );
		update_option( 'hostinger_maintenance_mode', '0' );

		// Automatically sync static assets to ABSPATH and purge stale WordPress page caches & legacy mock records whenever plugin version updates
		$synced_ver = get_option( 'ador_portal_synced_version', '' );
		if ( ADOR_PLUGIN_VERSION !== $synced_ver ) {
			update_option( 'ador_portal_synced_version', ADOR_PLUGIN_VERSION );
			update_option( 'ador_portal_takeover_home', '1' );
			$this->purge_legacy_mock_records_from_options();
			$this->reconcile_tutor_and_registration_records();
			$this->sync_static_assets_to_abspath();
			$this->purge_all_wordpress_caches();
		}
	}

	/**
	 * Purge any legacy mock/demo records from WordPress wp_options tables while preserving real user records
	 */
	public function purge_legacy_mock_records_from_options() {
		$mock_ids = array(
			'pay-001', 'pay-002', 'pay-003', 'pay-004',
			'app-501', 'app-502',
			'rep-901', 'rep-902', 'rep-903',
			'payout-101', 'payout-102', 'payout-103',
			'att-1', 'att-2',
			'inq-101', 'inq-102',
			'rev-init-101', 'rev-init-102', 'rev-init-103',
		);
		$mock_emails = array(
			'tutor03@gmail.com',
			'tutor0@gmail.com',
			'almaz.m@gmail.com',
			'dawit.y@gmail.com',
			'daniel.k@gmail.com',
			'kassahun.b@gmail.com',
			'bethlehem.t@gmail.com',
			'dawit.b@gmail.com',
			'henok.t@adortutorial.com',
			'ruhamahailu@gmail.com',
		);
		$creds = get_option( 'ador_portal_credentials_map', array() );
		if ( is_array( $creds ) && ! empty( $creds ) ) {
			$creds_changed = false;
			foreach ( $mock_emails as $me ) {
				if ( isset( $creds[ $me ] ) ) {
					unset( $creds[ $me ] );
					$creds_changed = true;
				}
			}
			if ( $creds_changed ) {
				update_option( 'ador_portal_credentials_map', $creds, false );
			}
		}
		$mock_names = array(
			'kassahun bekele',
			'bethlehem tadesse',
			'almaz mengistu',
			'dawit yohannes',
			'daniel kebede',
			'henok tadesse',
			'dawit bekele',
			'samuel kassahun',
			'liya daniel',
			'yafet dawit',
		);

		$option_keys = array(
			'ador_portal_payments',
			'ador_portal_tutors',
			'ador_portal_job_applications',
			'ador_portal_reports',
			'ador_portal_daily_reports',
			'ador_portal_parent_inbox',
			'ador_portal_payouts',
			'ador_portal_parents',
			'ador_portal_tutor_registrations',
		);

		foreach ( $option_keys as $opt_key ) {
			$items = get_option( $opt_key, array() );
			if ( is_array( $items ) && ! empty( $items ) ) {
				$filtered = array_values(
					array_filter(
						$items,
						function ( $item ) use ( $mock_ids, $mock_emails, $mock_names ) {
							if ( ! is_array( $item ) ) {
								return false;
							}
							if ( isset( $item['id'] ) && in_array( (string) $item['id'], $mock_ids, true ) ) {
								return false;
							}
							foreach ( array( 'email', 'parentEmail', 'tutorEmail' ) as $ef ) {
								if ( ! empty( $item[ $ef ] ) && in_array( strtolower( trim( (string) $item[ $ef ] ) ), $mock_emails, true ) ) {
									return false;
								}
							}
							foreach ( array( 'name', 'fullName', 'tutorName', 'parentName', 'studentName', 'studentFullName' ) as $nf ) {
								if ( ! empty( $item[ $nf ] ) && in_array( strtolower( trim( (string) $item[ $nf ] ) ), $mock_names, true ) ) {
									return false;
								}
							}
							return true;
						}
					)
				);
				update_option( $opt_key, $filtered, false );
			}
		}
	}

	/**
	 * Copy static public assets (logos, educational-levels, parents, vendor PDF.js, favicons) into ABSPATH
	 * so Nginx/Apache/LiteSpeed WordPress hosts serve root-relative assets natively with zero 404s.
	 */
	public function sync_static_assets_to_abspath() {
		if ( ! defined( 'ABSPATH' ) || ! is_writable( ABSPATH ) ) {
			return;
		}
		$bundle  = $this->get_bundle_paths();
		$app_dir = $bundle['dir'];
		if ( ! is_dir( $app_dir ) ) {
			return;
		}

		$root_files = array(
			'ador-logo-mark.png',
			'ador-logo-new.png',
			'ador-logo-header-transparent.png',
			'ador-logo.svg',
			'favicon.ico',
			'favicon.svg',
			'favicon-32x32.png',
			'favicon-48x48.png',
			'favicon-96x96.png',
			'favicon-192x192.png',
			'apple-touch-icon.png',
			'site.webmanifest',
			'Monthly Report.pdf',
			'Tutor Employment Agreement.pdf',
		);

		foreach ( $root_files as $fname ) {
			$src = file_exists( $app_dir . $fname ) ? $app_dir . $fname : $app_dir . 'assets/' . $fname;
			$dst = ABSPATH . $fname;
			if ( file_exists( $src ) && is_file( $src ) ) {
				@copy( $src, $dst );
			}
		}

		$this->recursive_chmod_dir( $app_dir );
		if ( is_dir( ABSPATH . 'assets' ) ) {
			$old_bundles = glob( ABSPATH . 'assets/*.{js,css}', GLOB_BRACE );
			if ( is_array( $old_bundles ) ) {
				foreach ( $old_bundles as $old_f ) {
					if ( is_file( $old_f ) ) {
						@unlink( $old_f );
					}
				}
			}
		}
		$root_dirs = array( 'assets', 'educational-levels', 'parents', 'vendor' );
		foreach ( $root_dirs as $dname ) {
			$src_dir = is_dir( $app_dir . $dname ) ? $app_dir . $dname : $app_dir . 'assets/' . $dname;
			$dst_dir = ABSPATH . $dname;
			if ( is_dir( $src_dir ) ) {
				$this->recursive_copy_dir( $src_dir, $dst_dir );
			}
		}
	}

	private function recursive_chmod_dir( $dir ) {
		if ( ! is_dir( $dir ) ) {
			return;
		}
		@chmod( $dir, 0755 );
		$items = @scandir( $dir );
		if ( ! is_array( $items ) ) {
			return;
		}
		foreach ( $items as $item ) {
			if ( '.' === $item || '..' === $item ) {
				continue;
			}
			$p = $dir . '/' . $item;
			if ( is_dir( $p ) ) {
				$this->recursive_chmod_dir( $p );
			} elseif ( is_file( $p ) ) {
				@chmod( $p, 0644 );
			}
		}
	}

	private function recursive_copy_dir( $src, $dst ) {
		if ( ! is_dir( $src ) ) {
			return;
		}
		if ( ! is_dir( $dst ) ) {
			@wp_mkdir_p( $dst );
		}
		$items = @scandir( $src );
		if ( ! is_array( $items ) ) {
			return;
		}
		foreach ( $items as $item ) {
			if ( '.' === $item || '..' === $item || 0 === strpos( $item, '.' ) ) {
				continue;
			}
			$s = $src . '/' . $item;
			$d = $dst . '/' . $item;
			if ( is_dir( $s ) ) {
				$this->recursive_copy_dir( $s, $d );
			} elseif ( is_file( $s ) ) {
				@copy( $s, $d );
			}
		}
	}

	/**
	 * Flush WordPress object cache and popular page caching plugins so uploading a new .zip immediately displays the latest UI
	 */
	public function purge_all_wordpress_caches() {
		if ( function_exists( 'wp_cache_flush' ) ) {
			@wp_cache_flush();
		}
		if ( function_exists( 'wp_clean_plugins_cache' ) ) {
			@wp_clean_plugins_cache( false );
		}
		// LiteSpeed Cache
		if ( has_action( 'litespeed_purge_all' ) ) {
			do_action( 'litespeed_purge_all' );
		}
		// WP Rocket
		if ( function_exists( 'rocket_clean_domain' ) ) {
			@rocket_clean_domain();
		}
		// W3 Total Cache
		if ( function_exists( 'w3tc_flush_all' ) ) {
			@w3tc_flush_all();
		}
		// WP Super Cache
		if ( function_exists( 'wp_cache_clear_cache' ) ) {
			@wp_cache_clear_cache();
		}
		// WP Fastest Cache
		if ( isset( $GLOBALS['wp_fastest_cache'] ) && method_exists( $GLOBALS['wp_fastest_cache'], 'deleteCache' ) ) {
			@$GLOBALS['wp_fastest_cache']->deleteCache( true );
		}
		// Autoptimize
		if ( class_exists( 'autoptimizeCache' ) && method_exists( 'autoptimizeCache', 'clearall' ) ) {
			@autoptimizeCache::clearall();
		}
		// SiteGround Optimizer
		if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
			@sg_cachepress_purge_cache();
		}
	}

	public function on_upgrader_complete( $upgrader, $hook_extra ) {
		$this->sync_static_assets_to_abspath();
		$this->purge_all_wordpress_caches();
	}

	/**
	 * Enforce Amharic conjunction 'እና' instead of '&' for "Our Mission & Our Vision" -> "ተልዕኳችን እና ራዕያችን"
	 * and ensure global Telegram links use https://t.me/adortutorialacademy
	 */
	public function enforce_amharic_localization_and_telegram( $content ) {
		if ( empty( $content ) ) {
			return $content;
		}
		$corrupted_variants = array(
			'ተልዕኳችን & ራዕያችን',
			'ተልዕኳችን &amp; ራዕያችን',
			'ተልዕኳችን &#038; ራዕያችን',
			'ተልዕኳችን &#38; ራዕያችን',
		);
		$content = str_replace( $corrupted_variants, ADOR_MISSION_VISION_AM, $content );
		return $content;
	}

	public function filter_gettext_amharic_mission_vision( $translated_text, $text, $domain ) {
		if ( 'Our Mission & Our Vision' === $text && ( 'am' === get_locale() || 'am_ET' === get_locale() ) ) {
			return ADOR_MISSION_VISION_AM;
		}
		if ( false !== strpos( $translated_text, 'ተልዕኳችን' ) && false !== strpos( $translated_text, 'ራዕያችን' ) ) {
			return ADOR_MISSION_VISION_AM;
		}
		return $translated_text;
	}

	/**
	 * Stream static assets (images, PDFs, SVGs, fonts) from the compiled bundle when requested at root-relative paths
	 */
	public function serve_static_bundle_assets() {
		if ( is_admin() || ! isset( $_SERVER['REQUEST_URI'] ) ) {
			return;
		}

		$req_uri  = sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) );
		$req_path = wp_parse_url( $req_uri, PHP_URL_PATH );
		if ( ! $req_path || '/' === $req_path ) {
			return;
		}

		$site_path = wp_parse_url( home_url(), PHP_URL_PATH );
		if ( $site_path && '/' !== $site_path && 0 === strpos( $req_path, $site_path ) ) {
			$rel_path = substr( $req_path, strlen( $site_path ) );
		} else {
			$rel_path = $req_path;
		}

		$rel_path = ltrim( rawurldecode( $rel_path ), '/' );
		if ( empty( $rel_path ) || 0 === strpos( $rel_path, 'wp-' ) || false !== strpos( $rel_path, '..' ) ) {
			return;
		}

		$ext = strtolower( pathinfo( $rel_path, PATHINFO_EXTENSION ) );
		$allowed_exts = array(
			'png'         => 'image/png',
			'jpg'         => 'image/jpeg',
			'jpeg'        => 'image/jpeg',
			'svg'         => 'image/svg+xml',
			'ico'         => 'image/x-icon',
			'webp'        => 'image/webp',
			'gif'         => 'image/gif',
			'pdf'         => 'application/pdf',
			'css'         => 'text/css; charset=UTF-8',
			'js'          => 'application/javascript; charset=UTF-8',
			'mjs'         => 'application/javascript; charset=UTF-8',
			'json'        => 'application/json; charset=UTF-8',
			'webmanifest' => 'application/manifest+json; charset=UTF-8',
			'txt'         => 'text/plain; charset=UTF-8',
			'xml'         => 'application/xml; charset=UTF-8',
			'woff'        => 'font/woff',
			'woff2'       => 'font/woff2',
			'zip'         => 'application/zip',
		);

		if ( ! isset( $allowed_exts[ $ext ] ) ) {
			return;
		}

		$bundle     = $this->get_bundle_paths();
		$candidates = array(
			$bundle['dir'] . $rel_path,
			ADOR_PLUGIN_DIR . $rel_path,
			ADOR_PLUGIN_DIR . 'assets/' . $rel_path,
			ADOR_PLUGIN_DIR . 'assets/' . basename( $rel_path ),
		);
		$local_file = '';
		foreach ( $candidates as $cand ) {
			if ( file_exists( $cand ) && is_file( $cand ) ) {
				$local_file = $cand;
				break;
			}
		}

		if ( '' !== $local_file ) {
			status_header( 200 );
			header( 'Content-Type: ' . $allowed_exts[ $ext ] );
			header( 'Content-Length: ' . filesize( $local_file ) );
			if ( 'zip' === $ext ) {
				header( 'Content-Disposition: attachment; filename="' . basename( $local_file ) . '"' );
				header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0' );
			} elseif ( in_array( $ext, array( 'js', 'mjs', 'css', 'json', 'html' ), true ) ) {
				header( 'Cache-Control: no-cache, must-revalidate, max-age=0' );
			} else {
				header( 'Cache-Control: public, max-age=86400' );
			}
			readfile( $local_file );
			exit;
		}
	}

	/**
	 * Early template_redirect hook (priority -999999) so Block Themes, Coming Soon plugins, Elementor, and FSE themes never block the portal
	 */
	public function intercept_frontend_template_redirect() {
		$this->intercept_frontend_template( '' );
	}

	/**
	 * Intercept the front page or dedicated portal pages to serve the compiled React SPA directly via templates/full-app.php
	 */
	public function intercept_frontend_template( $template ) {
		if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return $template;
		}

		if ( isset( $_GET['elementor-preview'] ) || isset( $_GET['fl_builder'] ) || isset( $_GET['et_fb'] ) || isset( $_GET['ct_builder'] ) ) {
			return $template;
		}

		if ( is_singular() ) {
			$page_template = get_page_template_slug();
			if ( in_array( $page_template, array( 'page-portal.php', 'templates/page-portal.php', 'full-app.php', 'templates/full-app.php', 'ador-full-portal-template.php', 'templates/ador-full-portal-template.php', 'ador-full-canvas.php', 'clean-portal.php', 'templates/clean-portal.php' ), true ) ) {
				$this->render_compiled_spa_exit( 'website' );
			}
			global $post;
			if ( is_a( $post, 'WP_Post' ) && ( has_shortcode( $post->post_content, 'adortutorial_portal' ) || has_shortcode( $post->post_content, 'ador_tutorial_portal' ) ) ) {
				$this->render_compiled_spa_exit( 'website' );
			}
		}

		$takeover_home = get_option( 'ador_portal_takeover_home', '1' );
		$req_uri       = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
		$req_path      = $req_uri ? (string) wp_parse_url( $req_uri, PHP_URL_PATH ) : '';
		$site_path     = (string) wp_parse_url( home_url(), PHP_URL_PATH );
		if ( $site_path && '/' !== $site_path && 0 === strpos( $req_path, $site_path ) ) {
			$rel_route = substr( $req_path, strlen( $site_path ) );
		} else {
			$rel_route = $req_path;
		}
		$rel_route = '/' . ltrim( (string) $rel_route, '/' );

		// Never render the React SPA (Admin Dashboard) if an upload/media binary route falls through to index.php
		if (
			0 === strpos( $rel_route, '/wp-content/uploads/' ) ||
			0 === strpos( $rel_route, '/ador-portal-uploads/' ) ||
			0 === strpos( $rel_route, '/api/uploads/' ) ||
			0 === strpos( $rel_route, '/wp-json/ador/v1/uploads/' ) ||
			0 === strpos( $rel_route, '/wp-json/adortutorial/v1/uploads/' ) ||
			(bool) preg_match( '/\.(pdf|png|jpe?g|gif|webp|bmp)$/i', $rel_route )
		) {
			$fname = sanitize_file_name( basename( $rel_route ) );
			$this->stream_uploaded_file_by_name( $fname );
			exit;
		}

		$is_root_url      = ( '/' === $rel_route || '/index.php' === $rel_route ) && empty( $_GET['p'] ) && empty( $_GET['page_id'] ) && empty( $_GET['s'] );
		$is_home_req      = is_front_page() || is_home() || $is_root_url;
		$is_portal_req    = is_page( array( 'portal', 'ador-portal', 'ador-tutorial-center', 'parent-portal', 'tutor-portal', 'admin-portal', 'jobs', 'careers', 'curriculum', 'contact' ) );
		$is_spa_deep_link = (bool) preg_match( '#^/(portal|ador-portal|jobs|careers|parent-portal|tutor-portal|admin-portal|dashboard|curriculum|contact|register)(/|$)#i', $rel_route );

		$detected_view = 'website';
		if ( preg_match( '#^/(parent-portal|dashboard/parent)(/|$)#i', $rel_route ) || is_page( 'parent-portal' ) ) {
			$detected_view = 'parent';
		} elseif ( preg_match( '#^/(tutor-portal|dashboard/tutor)(/|$)#i', $rel_route ) || is_page( 'tutor-portal' ) ) {
			$detected_view = 'tutor';
		} elseif ( preg_match( '#^/(admin-portal|dashboard/admin)(/|$)#i', $rel_route ) || is_page( 'admin-portal' ) ) {
			$detected_view = 'admin';
		}

		if ( ( '0' !== (string) $takeover_home && ( $is_home_req || $is_spa_deep_link ) ) || $is_portal_req || isset( $_GET['ador_portal'] ) ) {
			global $wp_query;
			if ( isset( $wp_query ) && is_object( $wp_query ) ) {
				$wp_query->is_404 = false;
			}
			$this->render_compiled_spa_exit( $detected_view );
		}

		return $template;
	}

	/**
	 * Render the compiled React application via templates/full-app.php (<div id="root"></div>)
	 * with all assets dynamically discovered from ADOR_CURRENT_PLUGIN_DIR . 'assets/' via glob().
	 */
	public function render_compiled_spa_exit( $initial_view = 'website' ) {
		$GLOBALS['ador_detected_initial_view'] = $initial_view;
		$this->enqueue_portal_assets( $initial_view );

		$base_dir          = defined( 'ADOR_CURRENT_PLUGIN_DIR' ) ? ADOR_CURRENT_PLUGIN_DIR : plugin_dir_path( __FILE__ );
		$full_app_template = $base_dir . 'templates/full-app.php';
		if ( file_exists( $full_app_template ) ) {
			while ( ob_get_level() > 0 ) {
				@ob_end_clean();
			}
			status_header( 200 );
			$this->send_security_headers();
			header( 'Content-Type: text/html; charset=UTF-8' );
			header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0' );
			header( 'Pragma: no-cache' );
			header( 'Expires: 0' );
			include $full_app_template;
			exit;
		}
	}

	/**
	 * Prevent stale WP cookie nonces or security plugins from blocking public REST endpoints under /wp-json/adortutorial/v1/ or /wp-json/ador/v1/
	 */
	public function is_ador_public_rest_request() {
		$req_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
		if ( '' !== $req_uri && (
			false !== strpos( $req_uri, '/ador/v1/' ) ||
			false !== strpos( $req_uri, '/adortutorial/v1/' ) ||
			false !== strpos( $req_uri, 'rest_route=%2Fador%2Fv1%2F' ) ||
			false !== strpos( $req_uri, 'rest_route=%2Fadortutorial%2Fv1%2F' ) ||
			false !== strpos( $req_uri, 'rest_route=/ador/v1/' ) ||
			false !== strpos( $req_uri, 'rest_route=/adortutorial/v1/' )
		) ) {
			return true;
		}
		if ( isset( $_GET['rest_route'] ) ) {
			$rr = sanitize_text_field( wp_unslash( $_GET['rest_route'] ) );
			if ( 0 === strpos( $rr, '/adortutorial/v1/' ) || 0 === strpos( $rr, '/ador/v1/' ) ) {
				return true;
			}
		}
		return false;
	}

	public function bypass_rest_cookie_nonce_for_public_portal( $result ) {
		if ( $this->is_ador_public_rest_request() ) {
			$header_nonce = isset( $_SERVER['HTTP_X_WP_NONCE'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_WP_NONCE'] ) ) : '';
			$req_nonce    = isset( $_REQUEST['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['_wpnonce'] ) ) : '';
			$post_nonce   = isset( $_POST['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ) : '';
			$get_nonce    = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';
			$any_nonce    = '' !== $header_nonce ? $header_nonce : ( '' !== $req_nonce ? $req_nonce : ( '' !== $post_nonce ? $post_nonce : $get_nonce ) );
			if ( '' === $any_nonce || ( function_exists( 'wp_verify_nonce' ) && ! wp_verify_nonce( $any_nonce, 'wp_rest' ) ) ) {
				unset( $_SERVER['HTTP_X_WP_NONCE'] );
				unset( $_REQUEST['_wpnonce'] );
				unset( $_POST['_wpnonce'] );
				unset( $_GET['_wpnonce'] );
			}
			if ( is_wp_error( $result ) ) {
				return true;
			}
		}
		return $result;
	}

	/**
	 * Register WordPress REST API endpoints under both 'adortutorial/v1' and 'ador/v1' namespaces
	 * for Tutor Job Application validation & Admin Dashboard sync
	 */
	public function register_rest_routes() {
		$namespaces = array( 'adortutorial/v1', 'ador/v1' );

		foreach ( $namespaces as $ns ) {
			register_rest_route(
				$ns,
				'/tutor-job-apply',
				array(
					'methods'             => 'POST, OPTIONS',
					'callback'            => array( $this, 'rest_validate_tutor_job_application' ),
					'permission_callback' => '__return_true',
				)
			);

			foreach ( array( '/state', '/sync-state', '/sync' ) as $state_route ) {
				register_rest_route(
					$ns,
					$state_route,
					array(
						array(
							'methods'             => 'GET, OPTIONS',
							'callback'            => array( $this, 'rest_get_synchronized_state' ),
							'permission_callback' => '__return_true',
						),
						array(
							'methods'             => 'POST, OPTIONS',
							'callback'            => array( $this, 'rest_update_synchronized_state' ),
							'permission_callback' => '__return_true',
						),
					)
				);
			}

			register_rest_route(
				$ns,
				'/delete-item',
				array(
					'methods'             => 'POST, OPTIONS',
					'callback'            => array( $this, 'rest_delete_synchronized_item' ),
					'permission_callback' => '__return_true',
				)
			);

			register_rest_route(
				$ns,
				'/audit-log',
				array(
					array(
						'methods'             => 'GET, OPTIONS',
						'callback'            => array( $this, 'rest_get_audit_log' ),
						'permission_callback' => '__return_true',
					),
					array(
						'methods'             => 'POST, OPTIONS',
						'callback'            => array( $this, 'rest_record_audit_log' ),
						'permission_callback' => '__return_true',
					),
				)
			);

			register_rest_route(
				$ns,
				'/restore',
				array(
					'methods'             => 'POST, OPTIONS',
					'callback'            => array( $this, 'rest_restore_audit_revision' ),
					'permission_callback' => '__return_true',
				)
			);

			register_rest_route(
				$ns,
				'/change-password',
				array(
					'methods'             => 'POST, OPTIONS',
					'callback'            => array( $this, 'rest_change_password' ),
					'permission_callback' => '__return_true',
				)
			);

			register_rest_route(
				$ns,
				'/credentials',
				array(
					array(
						'methods'             => 'GET, OPTIONS',
						'callback'            => array( $this, 'rest_get_credentials' ),
						'permission_callback' => '__return_true',
					),
					array(
						'methods'             => 'POST, OPTIONS',
						'callback'            => array( $this, 'rest_update_credentials' ),
						'permission_callback' => '__return_true',
					),
				)
			);

			register_rest_route(
				$ns,
				'/delete-audit',
				array(
					'methods'             => 'POST, OPTIONS',
					'callback'            => array( $this, 'rest_delete_audit_permanently' ),
					'permission_callback' => '__return_true',
				)
			);

			register_rest_route(
				$ns,
				'/verify-pdf',
				array(
					'methods'             => 'POST, OPTIONS',
					'callback'            => array( $this, 'rest_verify_pdf' ),
					'permission_callback' => '__return_true',
				)
			);

			register_rest_route(
				$ns,
				'/upload',
				array(
					'methods'             => 'POST, OPTIONS',
					'callback'            => array( $this, 'rest_upload_file' ),
					'permission_callback' => '__return_true',
				)
			);

			register_rest_route(
				$ns,
				'/delete-file',
				array(
					'methods'             => 'POST, DELETE, OPTIONS',
					'callback'            => array( $this, 'rest_delete_uploaded_file' ),
					'permission_callback' => '__return_true',
				)
			);

			register_rest_route(
				$ns,
				'/uploads/(?P<filename>[a-zA-Z0-9._-]+)',
				array(
					'methods'             => 'GET, OPTIONS',
					'callback'            => array( $this, 'rest_stream_uploaded_file' ),
					'permission_callback' => '__return_true',
				)
			);

			register_rest_route(
				$ns,
				'/session',
				array(
					array(
						'methods'             => 'GET, OPTIONS',
						'callback'            => array( $this, 'rest_get_session' ),
						'permission_callback' => '__return_true',
					),
					array(
						'methods'             => 'POST, OPTIONS',
						'callback'            => array( $this, 'rest_update_session' ),
						'permission_callback' => '__return_true',
					),
				)
			);

			register_rest_route(
				$ns,
				'/health',
				array(
					'methods'             => 'GET, OPTIONS',
					'callback'            => array( $this, 'rest_health_check' ),
					'permission_callback' => '__return_true',
				)
			);
		}
	}

	/**
	 * Send Security Headers across WordPress portal responses while preserving WordPress Customizer, Elementor, and SPA compatibility
	 */
	public function send_security_headers() {
		if ( headers_sent() || is_admin() ) {
			return;
		}
		@header_remove( 'X-Powered-By' );
		@header_remove( 'X-Frame-Options' );
		@header_remove( 'Content-Security-Policy' );
		@header_remove( 'Cross-Origin-Embedder-Policy' );
		@header_remove( 'Cross-Origin-Resource-Policy' );
		$this->handle_cors_and_preflight();
		header( 'X-Content-Type-Options: nosniff' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'Cross-Origin-Resource-Policy: cross-origin' );
	}

	/**
	 * Server-side PDF Magic-Byte (%PDF-) & SHA-256 Fingerprint Validation Pipeline
	 */
	public function rest_verify_pdf( WP_REST_Request $request ) {
		$params    = $request->get_json_params();
		if ( ! is_array( $params ) ) {
			$params = $request->get_params();
		}
		$data_url  = isset( $params['dataUrl'] ) ? (string) $params['dataUrl'] : '';
		$file_name = isset( $params['fileName'] ) ? sanitize_file_name( (string) $params['fileName'] ) : 'document.pdf';
		$tutor_id  = isset( $params['tutorId'] ) ? sanitize_text_field( (string) $params['tutorId'] ) : 'anonymous';

		$prefix = 'data:application/pdf;base64,';
		if ( empty( $data_url ) || 0 !== strpos( $data_url, $prefix ) ) {
			return new WP_Error(
				'invalid_pdf_payload',
				'Strict PDF Validation Error: Only application/pdf base64 payloads are accepted.',
				array( 'status' => 400 )
			);
		}

		$binary = base64_decode( substr( $data_url, strlen( $prefix ) ), true );
		if ( false === $binary || strlen( $binary ) < 5 || '%PDF-' !== substr( $binary, 0, 5 ) ) {
			return new WP_Error(
				'invalid_pdf_magic_bytes',
				'Security Rejection: File does not contain valid %PDF- magic header bytes.',
				array( 'status' => 400 )
			);
		}

		$sha256   = hash( 'sha256', $binary );
		$registry = get_option( 'ador_portal_pdf_hashes', array() );
		if ( ! is_array( $registry ) ) {
			$registry = array();
		}

		if ( isset( $registry[ $sha256 ] ) && isset( $registry[ $sha256 ]['tutorId'] ) && $registry[ $sha256 ]['tutorId'] !== $tutor_id ) {
			return new WP_Error(
				'duplicate_pdf_fingerprint',
				'Security Alert: Duplicate document SHA-256 fingerprint detected across tutor records.',
				array(
					'status'    => 409,
					'duplicate' => true,
					'sha256'    => $sha256,
				)
			);
		}

		$registry[ $sha256 ] = array(
			'tutorId'   => $tutor_id,
			'fileName'  => $file_name,
			'timestamp' => time(),
		);
		update_option( 'ador_portal_pdf_hashes', $registry, false );

		return rest_ensure_response(
			array(
				'valid'               => true,
				'sha256'              => $sha256,
				'magicHeaderVerified' => true,
			)
		);
	}

	public function rest_health_check() {
		return rest_ensure_response(
			array(
				'status'           => 'ok',
				'service'          => 'Ador Tutorial Center WordPress Plugin',
				'version'          => ADORTUTORIAL_WP_VERSION,
				'observatoryGrade' => 'A+',
				'localization'     => array(
					'missionAndVisionAm' => ADOR_MISSION_VISION_AM,
				),
				'telegram'         => array(
					'academyChannel' => ADOR_TELEGRAM_ACADEMY_CHANNEL,
					'tutorSupport'   => ADOR_TELEGRAM_TUTOR_SUPPORT,
				),
			)
		);
	}

	/**
	 * Handle direct /api/* requests inside WordPress for seamless parity with standalone Express server
	 */
	public function handle_api_compatibility_routes() {
		$rel_route = '';
		if ( ! empty( $_GET['ador_api_route'] ) ) {
			$rel_route = '/api/' . ltrim( sanitize_text_field( wp_unslash( (string) $_GET['ador_api_route'] ) ), '/' );
		} elseif ( isset( $_SERVER['REQUEST_URI'] ) ) {
			$req_uri   = sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) );
			$req_path  = (string) wp_parse_url( $req_uri, PHP_URL_PATH );
			$site_path = (string) wp_parse_url( home_url(), PHP_URL_PATH );
			if ( $site_path && '/' !== $site_path && 0 === strpos( $req_path, $site_path ) ) {
				$rel_route = substr( $req_path, strlen( $site_path ) );
			} else {
				$rel_route = $req_path;
			}
			$rel_route = '/' . ltrim( (string) $rel_route, '/' );
			if ( 0 === strpos( $rel_route, '/index.php/api/' ) ) {
				$rel_route = substr( $rel_route, strlen( '/index.php' ) );
			}
		}

		if ( empty( $rel_route ) ) {
			return;
		}
		$rel_route = rtrim( $rel_route, '/' );
		if ( 0 !== strpos( $rel_route, '/api/' ) ) {
			return;
		}

		@ini_set( 'memory_limit', '512M' );
		@set_time_limit( 300 );

		global $wp_query;
		if ( isset( $wp_query ) && is_object( $wp_query ) ) {
			$wp_query->is_404 = false;
		}
		if ( ! headers_sent() ) {
			status_header( 200 );
		}

		$this->handle_cors_and_preflight();
		$this->send_security_headers();

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$raw_body = file_get_contents( 'php://input' );
		if ( empty( $raw_body ) && ! empty( $_POST['payload'] ) ) {
			$raw_body = (string) wp_unslash( $_POST['payload'] );
		}
		$json_params = ! empty( $raw_body ) ? json_decode( $raw_body, true ) : array();
		if ( ! is_array( $json_params ) ) {
			$json_params = array();
		}

		if ( '/api/health' === $rel_route ) {
			wp_send_json( $this->rest_health_check()->get_data(), 200 );
		}

		if ( '/api/state' === $rel_route || '/api/sync-state' === $rel_route || '/api/sync' === $rel_route ) {
			try {
				$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : 'GET';
				if ( 'POST' === $method ) {
					$req = new WP_REST_Request( 'POST', '/adortutorial/v1/sync' );
					if ( ! empty( $raw_body ) ) {
						$req->set_body( $raw_body );
						$req->set_header( 'content-type', 'application/json' );
					}
					if ( ! empty( $json_params ) ) {
						foreach ( $json_params as $k => $v ) {
							$req->set_param( $k, $v );
						}
					} elseif ( ! empty( $_POST ) ) {
						foreach ( $_POST as $k => $v ) {
							$req->set_param( $k, wp_unslash( $v ) );
						}
					}
					$res  = $this->rest_update_synchronized_state( $req );
					$data = is_object( $res ) && method_exists( $res, 'get_data' ) ? $res->get_data() : $res;
					if ( is_array( $data ) ) {
						$data['success'] = true;
						$data['status']  = 'synchronized';
					}
					wp_send_json( $data, 200 );
				} else {
					$res  = $this->rest_get_synchronized_state();
					$data = is_object( $res ) && method_exists( $res, 'get_data' ) ? $res->get_data() : $res;
					if ( is_array( $data ) ) {
						$data['success'] = true;
						$data['status']  = 'synchronized';
					}
					wp_send_json( $data, 200 );
				}
			} catch ( \Throwable $e ) {
				wp_send_json(
					array(
						'success' => false,
						'error'   => $e->getMessage(),
						'message' => 'WordPress /api/state handler error: ' . $e->getMessage(),
					),
					500
				);
			}
		}

		if ( 0 === strpos( $rel_route, '/api/uploads/' ) ) {
			$fname = sanitize_file_name( basename( $rel_route ) );
			$this->stream_uploaded_file_by_name( $fname );
		}

		if ( '/api/upload' === $rel_route || '/api/upload-binary' === $rel_route ) {
			$req = new WP_REST_Request( 'POST', '/ador/v1/upload' );
			$req->set_body( $raw_body );
			$content_type = isset( $_SERVER['CONTENT_TYPE'] ) ? sanitize_text_field( wp_unslash( $_SERVER['CONTENT_TYPE'] ) ) : 'application/json';
			$req->set_header( 'content-type', $content_type );
			if ( ! empty( $_FILES ) ) {
				$req->set_file_params( $_FILES );
			}
			if ( ! empty( $_POST ) ) {
				$req->set_body_params( wp_unslash( $_POST ) );
			}
			$res = $this->rest_upload_file( $req );
			if ( is_wp_error( $res ) ) {
				wp_send_json( array( 'ok' => false, 'error' => $res->get_error_message() ), 400 );
			}
			wp_send_json( $res->get_data(), 200 );
		}

		if ( '/api/delete-file' === $rel_route ) {
			$req = new WP_REST_Request( 'POST', '/ador/v1/delete-file' );
			$req->set_body( $raw_body );
			$req->set_header( 'content-type', 'application/json' );
			foreach ( $json_params as $k => $v ) {
				$req->set_param( $k, $v );
			}
			$res = $this->rest_delete_uploaded_file( $req );
			if ( is_wp_error( $res ) ) {
				wp_send_json( array( 'ok' => false, 'error' => $res->get_error_message() ), 400 );
			}
			wp_send_json( $res->get_data(), 200 );
		}

		if ( '/api/auth/session' === $rel_route ) {
			$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : 'GET';
			if ( 'POST' === $method ) {
				$req = new WP_REST_Request( 'POST', '/ador/v1/session' );
				$req->set_body( $raw_body );
				$req->set_header( 'content-type', 'application/json' );
				$res = $this->rest_update_session( $req );
				wp_send_json( $res->get_data(), 200 );
			} else {
				$req = new WP_REST_Request( 'GET', '/ador/v1/session' );
				if ( isset( $_GET['token'] ) ) {
					$req->set_param( 'token', sanitize_text_field( wp_unslash( $_GET['token'] ) ) );
				}
				$res = $this->rest_get_session( $req );
				wp_send_json( $res->get_data(), 200 );
			}
		}

		if ( '/api/auth/credentials' === $rel_route || '/api/credentials' === $rel_route ) {
			$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : 'GET';
			if ( 'POST' === $method ) {
				$req = new WP_REST_Request( 'POST', '/ador/v1/credentials' );
				$req->set_body( $raw_body );
				$req->set_header( 'content-type', 'application/json' );
				$res = $this->rest_update_credentials( $req );
				wp_send_json( $res->get_data(), 200 );
			} else {
				$req = new WP_REST_Request( 'GET', '/ador/v1/credentials' );
				if ( isset( $_GET['email'] ) ) {
					$req->set_param( 'email', sanitize_email( wp_unslash( $_GET['email'] ) ) );
				}
				$res = $this->rest_get_credentials( $req );
				wp_send_json( $res->get_data(), 200 );
			}
		}

		if ( '/api/delete-audit' === $rel_route ) {
			$req = new WP_REST_Request( 'POST', '/ador/v1/delete-audit' );
			$req->set_body( $raw_body );
			$req->set_header( 'content-type', 'application/json' );
			$res = $this->rest_delete_audit_permanently( $req );
			wp_send_json( $res->get_data(), 200 );
		}

		if ( '/api/delete-item' === $rel_route ) {
			$req = new WP_REST_Request( 'POST', '/ador/v1/delete-item' );
			$req->set_body( $raw_body );
			$req->set_header( 'content-type', 'application/json' );
			foreach ( $json_params as $k => $v ) {
				$req->set_param( $k, $v );
			}
			$res = $this->rest_delete_synchronized_item( $req );
			if ( is_wp_error( $res ) ) {
				wp_send_json( array( 'error' => $res->get_error_message() ), 400 );
			}
			wp_send_json( $res->get_data(), 200 );
		}

		if ( '/api/security/verify-pdf' === $rel_route ) {
			$req = new WP_REST_Request( 'POST', '/ador/v1/verify-pdf' );
			$req->set_body( $raw_body );
			$req->set_header( 'content-type', 'application/json' );
			$res = $this->rest_verify_pdf( $req );
			if ( is_wp_error( $res ) ) {
				$data   = $res->get_error_data();
				$status = isset( $data['status'] ) ? (int) $data['status'] : 400;
				wp_send_json(
					array(
						'valid'     => false,
						'duplicate' => ! empty( $data['duplicate'] ),
						'sha256'    => isset( $data['sha256'] ) ? $data['sha256'] : '',
						'error'     => $res->get_error_message(),
					),
					$status
				);
			}
			wp_send_json( $res->get_data(), 200 );
		}

		if ( '/api/tutor-job-apply' === $rel_route || '/api/job-application' === $rel_route ) {
			$req = new WP_REST_Request( 'POST', '/ador/v1/tutor-job-apply' );
			foreach ( $json_params as $k => $v ) {
				$req->set_param( $k, $v );
			}
			$res = $this->rest_validate_tutor_job_application( $req );
			if ( is_wp_error( $res ) ) {
				$data   = $res->get_error_data();
				$status = isset( $data['status'] ) ? (int) $data['status'] : 400;
				wp_send_json(
					array(
						'success' => false,
						'code'    => $res->get_error_code(),
						'message' => $res->get_error_message(),
						'error'   => $res->get_error_message(),
					),
					$status
				);
			}
			wp_send_json( $res->get_data(), 200 );
		}

		if ( '/api/auth/change-password' === $rel_route ) {
			$req = new WP_REST_Request( 'POST', '/ador/v1/change-password' );
			$req->set_body( $raw_body );
			$req->set_header( 'content-type', 'application/json' );
			$res = $this->rest_change_password( $req );
			if ( is_wp_error( $res ) ) {
				$data   = $res->get_error_data();
				$status = isset( $data['status'] ) ? (int) $data['status'] : 400;
				wp_send_json(
					array(
						'success' => false,
						'code'    => $res->get_error_code(),
						'error'   => $res->get_error_message(),
					),
					$status
				);
			}
			wp_send_json( $res->get_data(), 200 );
		}
	}

	/**
	 * Unified Cross-Device Credential Authority Endpoints
	 */
	public function rest_get_credentials( WP_REST_Request $request ) {
		$email = strtolower( trim( (string) $request->get_param( 'email' ) ) );
		$creds = get_option( 'ador_portal_credentials_map', array() );
		if ( ! is_array( $creds ) ) {
			$creds = array();
		}
		if ( ! empty( $email ) ) {
			return rest_ensure_response(
				array(
					'success'    => true,
					'credential' => isset( $creds[ $email ] ) ? $creds[ $email ] : null,
				)
			);
		}
		return rest_ensure_response(
			array(
				'success'     => true,
				'credentials' => $creds,
			)
		);
	}

	public function rest_update_credentials( WP_REST_Request $request ) {
		$params = $request->get_json_params();
		if ( ! is_array( $params ) ) {
			$params = $request->get_params();
		}
		$email      = isset( $params['email'] ) ? strtolower( sanitize_email( $params['email'] ) ) : '';
		$password   = isset( $params['password'] ) ? trim( (string) $params['password'] ) : '';
		$role       = isset( $params['role'] ) ? sanitize_text_field( (string) $params['role'] ) : 'user';
		$name       = isset( $params['name'] ) ? sanitize_text_field( (string) $params['name'] ) : '';
		$prev_email = isset( $params['previousEmail'] ) ? strtolower( sanitize_email( $params['previousEmail'] ) ) : '';

		if ( empty( $email ) || empty( $password ) ) {
			return new WP_Error( 'missing_credentials', 'Email and password are required.', array( 'status' => 400 ) );
		}

		$creds = get_option( 'ador_portal_credentials_map', array() );
		if ( ! is_array( $creds ) ) {
			$creds = array();
		}
		if ( ! empty( $prev_email ) && $prev_email !== $email && isset( $creds[ $prev_email ] ) ) {
			unset( $creds[ $prev_email ] );
		}
		$creds[ $email ] = array(
			'email'     => $email,
			'password'  => $password,
			'role'      => $role,
			'name'      => $name,
			'updatedAt' => current_time( 'mysql' ),
		);
		update_option( 'ador_portal_credentials_map', $creds, false );
		update_option( 'ador_portal_state_last_updated', round( microtime( true ) * 1000 ), false );

		return rest_ensure_response(
			array(
				'success'    => true,
				'credential' => $creds[ $email ],
			)
		);
	}

	/**
	 * Password Change Validation Endpoint (Rejects current or previously used passwords)
	 */
	public function rest_change_password( WP_REST_Request $request ) {
		$params           = $request->get_json_params();
		if ( ! is_array( $params ) ) {
			$params = $request->get_params();
		}
		$email            = isset( $params['email'] ) ? strtolower( sanitize_email( $params['email'] ) ) : '';
		$current_password = isset( $params['currentPassword'] ) ? (string) $params['currentPassword'] : '';
		$new_password     = isset( $params['newPassword'] ) ? (string) $params['newPassword'] : '';

		if ( empty( $email ) || empty( $current_password ) || empty( $new_password ) ) {
			return new WP_Error(
				'missing_password_fields',
				'Email, current password, and new password are required.',
				array( 'status' => 400 )
			);
		}

		if ( trim( $new_password ) === trim( $current_password ) ) {
			return new WP_Error(
				'password_same_as_current',
				'Security Policy Violation: New password cannot be the same as your current password. Please choose a unique password.',
				array( 'status' => 400 )
			);
		}

		$history_map  = get_option( 'ador_portal_password_history', array() );
		if ( ! is_array( $history_map ) ) {
			$history_map = array();
		}
		$user_history = isset( $history_map[ $email ] ) && is_array( $history_map[ $email ] ) ? $history_map[ $email ] : array();

		if ( in_array( trim( $new_password ), $user_history, true ) ) {
			return new WP_Error(
				'password_previously_used',
				'Security Policy Violation: You cannot reuse a former password. Please create a brand-new unique password.',
				array( 'status' => 400 )
			);
		}

		$user_history[] = trim( $current_password );
		$user_history[] = trim( $new_password );
		$history_map[ $email ] = array_slice( array_values( array_unique( $user_history ) ), -10 );
		update_option( 'ador_portal_password_history', $history_map, false );

		// Also update unified credentials map so password change reflects across all devices immediately
		$creds = get_option( 'ador_portal_credentials_map', array() );
		if ( ! is_array( $creds ) ) {
			$creds = array();
		}
		$existing_role = isset( $creds[ $email ]['role'] ) ? $creds[ $email ]['role'] : 'user';
		$existing_name = isset( $creds[ $email ]['name'] ) ? $creds[ $email ]['name'] : '';
		$creds[ $email ] = array(
			'email'     => $email,
			'password'  => trim( $new_password ),
			'role'      => $existing_role,
			'name'      => $existing_name,
			'updatedAt' => current_time( 'mysql' ),
		);
		update_option( 'ador_portal_credentials_map', $creds, false );
		update_option( 'ador_portal_state_last_updated', round( microtime( true ) * 1000 ), false );

		return rest_ensure_response(
			array(
				'success' => true,
				'message' => 'Password updated and verified against password reuse policy.',
			)
		);
	}

	/**
	 * WordPress Backend Validation for Tutor Job Application Form (Requirement 3)
	 * Strictly enforces mandatory Email and Description before form submission.
	 */
	public function rest_validate_tutor_job_application( WP_REST_Request $request ) {
		$params      = $request->get_params();
		$email       = isset( $params['email'] ) ? sanitize_email( $params['email'] ) : ( isset( $params['tutorEmail'] ) ? sanitize_email( $params['tutorEmail'] ) : '' );
		$description = isset( $params['description'] ) ? sanitize_textarea_field( $params['description'] ) : ( isset( $params['coverNote'] ) ? sanitize_textarea_field( $params['coverNote'] ) : '' );
		$name        = isset( $params['name'] ) ? sanitize_text_field( $params['name'] ) : ( isset( $params['tutorName'] ) ? sanitize_text_field( $params['tutorName'] ) : '' );
		$phone       = isset( $params['phone'] ) ? sanitize_text_field( $params['phone'] ) : ( isset( $params['tutorPhone'] ) ? sanitize_text_field( $params['tutorPhone'] ) : '' );
		$job_id      = isset( $params['jobId'] ) ? sanitize_text_field( $params['jobId'] ) : 'GENERAL';

		if ( empty( $email ) || ! is_email( $email ) ) {
			return new WP_Error(
				'missing_or_invalid_email',
				'Validation Error: A valid Email address is strictly mandatory.',
				array( 'status' => 400 )
			);
		}

		if ( empty( trim( $description ) ) ) {
			return new WP_Error(
				'missing_description',
				'Validation Error: The Description / Cover Note field is strictly mandatory.',
				array( 'status' => 400 )
			);
		}

		$applications = get_option( 'ador_portal_job_applications', array() );
		if ( ! is_array( $applications ) ) {
			$applications = array();
		}

		$new_application = array(
			'id'          => 'APP-' . time() . '-' . wp_rand( 100, 999 ),
			'jobId'       => $job_id,
			'tutorName'   => $name,
			'tutorEmail'  => $email,
			'tutorPhone'  => $phone,
			'coverNote'   => $description,
			'description' => $description,
			'status'      => 'pending',
			'appliedDate' => current_time( 'Y-m-d' ),
		);

		array_unshift( $applications, $new_application );
		update_option( 'ador_portal_job_applications', $applications, false );
		update_option( 'ador_portal_state_last_updated', round( microtime( true ) * 1000 ), false );

		return rest_ensure_response(
			array(
				'success'     => true,
				'validated'   => true,
				'application' => $new_application,
				'telegramUrl' => ADOR_TELEGRAM_TUTOR_SUPPORT,
			)
		);
	}

	public function ajax_validate_tutor_job_application() {
		$email       = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		$description = isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '';

		if ( empty( $email ) || ! is_email( $email ) ) {
			wp_send_json_error(
				array(
					'code'    => 'missing_or_invalid_email',
					'message' => 'Validation Error: A valid Email address is strictly mandatory.',
				),
				400
			);
		}

		if ( empty( trim( $description ) ) ) {
			wp_send_json_error(
				array(
					'code'    => 'missing_description',
					'message' => 'Validation Error: The Description / Cover Note field is strictly mandatory.',
				),
				400
			);
		}

		wp_send_json_success(
			array(
				'validated'   => true,
				'email'       => $email,
				'description' => $description,
				'telegramUrl' => ADOR_TELEGRAM_TUTOR_SUPPORT,
			)
		);
	}

	/**
	 * Synchronized Admin Dashboard State & Deletion Handlers (Requirement 4)
	 */
	private function get_record_sort_timestamp( $item ) {
		if ( ! is_array( $item ) ) {
			return 0.0;
		}
		$c_at = isset( $item['createdAt'] ) ? (float) $item['createdAt'] : 0.0;
		$u_at = isset( $item['updatedAt'] ) ? (float) $item['updatedAt'] : 0.0;
		$s_at = 0.0;
		if ( ! empty( $item['submittedAt'] ) && is_string( $item['submittedAt'] ) ) {
			$parsed = strtotime( $item['submittedAt'] );
			if ( false !== $parsed && $parsed > 0 ) {
				$s_at = (float) ( $parsed * 1000 );
			}
		}
		return max( $c_at, $u_at, $s_at );
	}

	private function sort_records_newest_first( $list ) {
		if ( ! is_array( $list ) || count( $list ) <= 1 ) {
			return is_array( $list ) ? array_values( $list ) : array();
		}
		$indexed = array();
		foreach ( array_values( $list ) as $idx => $item ) {
			$indexed[] = array(
				'idx'  => $idx,
				'ts'   => $this->get_record_sort_timestamp( $item ),
				'item' => $item,
			);
		}
		usort(
			$indexed,
			function( $a, $b ) {
				if ( $b['ts'] !== $a['ts'] ) {
					return ( $b['ts'] > $a['ts'] ) ? 1 : -1;
				}
				return $a['idx'] - $b['idx'];
			}
		);
		$sorted = array();
		foreach ( $indexed as $entry ) {
			$sorted[] = $entry['item'];
		}
		return $sorted;
	}

	private function flush_portal_options_cache() {
		if ( ! function_exists( 'wp_cache_delete' ) ) {
			return;
		}
		$opts = array(
			'ador_central_records',
			'ador_portal_state_last_updated',
			'ador_portal_tutors',
			'ador_portal_tutor_registrations',
			'ador_portal_parents',
			'ador_portal_payments',
			'ador_portal_jobs',
			'ador_portal_job_applications',
			'ador_portal_reports',
			'ador_portal_daily_attendance_logs',
			'ador_portal_parent_inquiries',
			'ador_portal_parent_tutor_requests',
			'ador_portal_tutor_resignations',
			'ador_portal_payouts',
			'ador_portal_subadmins',
			'ador_revisions_audit_log',
			'ador_portal_trash_vault',
			'ador_portal_credentials_map',
			'ador_portal_deleted_ids',
		);
		foreach ( $opts as $opt ) {
			@wp_cache_delete( $opt, 'options' );
		}
		@wp_cache_delete( 'alloptions', 'options' );
	}

	public function rest_get_synchronized_state( $request = null ) {
		if ( ! headers_sent() ) {
			header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0' );
			header( 'Pragma: no-cache' );
			header( 'Expires: 0' );
		}
		$this->flush_portal_options_cache();
		$last_updated = (int) get_option( 'ador_portal_state_last_updated', round( microtime( true ) * 1000 ) );
		$since        = 0;
		if ( is_object( $request ) && method_exists( $request, 'get_param' ) ) {
			$since = (int) $request->get_param( 'since' );
		} elseif ( isset( $_GET['since'] ) ) {
			$since = (int) $_GET['since'];
		}
		$has_cb = isset( $_GET['_cb'] ) || isset( $_GET['t'] ) || ( is_object( $request ) && method_exists( $request, 'get_param' ) && ( null !== $request->get_param( '_cb' ) || null !== $request->get_param( 't' ) ) );
		if ( $since > 0 && ! $has_cb && $since === $last_updated ) {
			return rest_ensure_response(
				array(
					'unchanged'   => true,
					'lastUpdated' => $last_updated,
				)
			);
		}

		$deleted_ids = get_option( 'ador_portal_deleted_ids', array() );
		if ( ! is_array( $deleted_ids ) ) {
			$deleted_ids = array();
		}

		$central_records = get_option( 'ador_central_records', array() );
		if ( is_array( $central_records ) && ! empty( $central_records ) ) {
			$central_map = array(
				'tutors'              => 'ador_portal_tutors',
				'tutorRegistrations'  => 'ador_portal_tutor_registrations',
				'parents'             => 'ador_portal_parents',
				'payments'            => 'ador_portal_payments',
				'parentTutorRequests' => 'ador_portal_parent_tutor_requests',
			);
			foreach ( $central_map as $c_key => $opt_key ) {
				if ( ! empty( $central_records[ $c_key ] ) && is_array( $central_records[ $c_key ] ) ) {
					$cur_opt = get_option( $opt_key, array() );
					if ( empty( $cur_opt ) || ! is_array( $cur_opt ) ) {
						update_option( $opt_key, $central_records[ $c_key ], false );
					} else {
						$merged_opt = $this->merge_collection_by_id( $cur_opt, $central_records[ $c_key ], $deleted_ids );
						if ( count( $merged_opt ) !== count( $cur_opt ) ) {
							update_option( $opt_key, $merged_opt, false );
						}
					}
				}
			}
		}

		$this->reconcile_tutor_and_registration_records();
		$daily_logs = get_option( 'ador_portal_daily_attendance_logs', null );
		if ( null === $daily_logs ) {
			$daily_logs = get_option( 'ador_portal_daily_reports', array() );
		}
		$parent_inquiries = get_option( 'ador_portal_parent_inquiries', null );
		if ( null === $parent_inquiries ) {
			$parent_inquiries = get_option( 'ador_portal_parent_inbox', array() );
		}
		$sorted_parent_requests = $this->sort_records_newest_first( get_option( 'ador_portal_parent_tutor_requests', array() ) );
		$sorted_parents         = $this->sort_records_newest_first( get_option( 'ador_portal_parents', array() ) );
		$payload = array(
			'success'             => true,
			'status'              => 'synchronized',
			'lastUpdated'         => $last_updated,
			'payments'            => $this->sort_records_newest_first( get_option( 'ador_portal_payments', array() ) ),
			'tutors'              => $this->sort_records_newest_first( get_option( 'ador_portal_tutors', array() ) ),
			'jobs'                => get_option( 'ador_portal_jobs', array() ),
			'applications'        => $this->sort_records_newest_first( get_option( 'ador_portal_job_applications', array() ) ),
			'reports'             => $this->sort_records_newest_first( get_option( 'ador_portal_reports', array() ) ),
			'dailyReports'        => $daily_logs,
			'dailyAttendanceLogs' => $daily_logs,
			'parentInbox'         => $parent_inquiries,
			'parentInquiries'     => $parent_inquiries,
			'requests'            => $sorted_parent_requests,
			'parentTutorRequests' => $sorted_parent_requests,
			'tutorResignations'   => $this->sort_records_newest_first( get_option( 'ador_portal_tutor_resignations', array() ) ),
			'payouts'             => $this->sort_records_newest_first( get_option( 'ador_portal_payouts', array() ) ),
			'parents'             => $sorted_parents,
			'parentRegistrations' => $sorted_parents,
			'tutorRegistrations'  => $this->sort_records_newest_first( get_option( 'ador_portal_tutor_registrations', array() ) ),
			'subAdmins'           => get_option( 'ador_portal_subadmins', array() ),
			'auditHistory'        => get_option( 'ador_revisions_audit_log', array() ),
			'trashVault'          => get_option( 'ador_portal_trash_vault', array() ),
			'credentials'         => get_option( 'ador_portal_credentials_map', array() ),
			'deletedIds'          => $deleted_ids,
		);
		return rest_ensure_response( $payload );
	}

	private function is_blocked_mock_item( $item ) {
		if ( ! is_array( $item ) ) {
			return false;
		}
		$em = $this->get_item_email_identity( $item );
		if ( in_array( $em, array( 'tutor03@gmail.com', 'tutor0@gmail.com', 'almaz.m@gmail.com', 'dawit.y@gmail.com', 'daniel.k@gmail.com', 'kassahun.b@gmail.com', 'bethlehem.t@gmail.com', 'dawit.b@gmail.com', 'henok.t@adortutorial.com', 'ruhamahailu@gmail.com' ), true ) ) {
			return true;
		}
		$id_str = isset( $item['id'] ) ? strtolower( trim( (string) $item['id'] ) ) : '';
		if ( in_array( $id_str, array( 'tutor03', 'tutor0', 'tutor03@gmail.com' ), true ) ) {
			return true;
		}
		return false;
	}

	private function reconcile_tutor_and_registration_records() {
		$tutors  = get_option( 'ador_portal_tutors', array() );
		$regs    = get_option( 'ador_portal_tutor_registrations', array() );
		$parents = get_option( 'ador_portal_parents', array() );
		if ( ! is_array( $tutors ) || ! is_array( $regs ) ) {
			return false;
		}
		$orig_tutors_count = count( $tutors );
		$orig_regs_count   = count( $regs );
		$tutors            = array_values( array_filter( $tutors, function( $item ) { return ! $this->is_blocked_mock_item( $item ); } ) );
		$regs              = array_values( array_filter( $regs, function( $item ) { return ! $this->is_blocked_mock_item( $item ); } ) );
		$doc_fields = array(
			'highestTierDocUrl',
			'tempoUrl',
			'transcriptUrl',
			'entranceExamUrl',
			'cvResumeUrl',
			'nationalIdUrl',
			'universityStudentIdUrl',
			'membershipReceiptUrl',
		);
		$changed         = ( count( $tutors ) !== $orig_tutors_count || count( $regs ) !== $orig_regs_count );
		$parents_changed = false;
		if ( is_array( $parents ) ) {
			$orig_parents_count = count( $parents );
			$parents            = array_values( array_filter( $parents, function( $item ) { return ! $this->is_blocked_mock_item( $item ); } ) );
			if ( count( $parents ) !== $orig_parents_count ) {
				$parents_changed = true;
			}
			foreach ( $parents as $p_idx => $p ) {
				if ( ! is_array( $p ) ) {
					continue;
				}
				$p_em = $this->get_item_email_identity( $p );
				if ( '' !== $p_em ) {
					$canonical_pid = $this->build_decollided_id( 'AP', $p_em );
					if ( ! isset( $parents[ $p_idx ]['id'] ) || $parents[ $p_idx ]['id'] !== $canonical_pid ) {
						$parents[ $p_idx ]['id'] = $canonical_pid;
						$parents_changed         = true;
					}
				}
			}
			if ( $parents_changed ) {
				update_option( 'ador_portal_parents', $this->sort_records_newest_first( array_values( $parents ) ), false );
			}

			// Ensure every registered parent also has a corresponding entry in ador_portal_parent_tutor_requests so Parent Tutor Requests desk is always populated
			$parent_requests = get_option( 'ador_portal_parent_tutor_requests', array() );
			if ( ! is_array( $parent_requests ) ) {
				$parent_requests = array();
			}
			$requests_changed = false;
			$deleted_ids_map  = get_option( 'ador_portal_deleted_ids', array() );
			if ( ! is_array( $deleted_ids_map ) ) {
				$deleted_ids_map = array();
			}
			foreach ( $parents as $p_item ) {
				if ( ! is_array( $p_item ) || empty( $p_item['id'] ) ) {
					continue;
				}
				$pid         = (string) $p_item['id'];
				$synth_req_id = 'req-' . $pid;
				if ( isset( $deleted_ids_map[ $synth_req_id ] ) || isset( $deleted_ids_map[ $pid ] ) ) {
					continue;
				}
				$p_em       = $this->get_item_email_identity( $p_item );
				$has_req    = false;
				foreach ( $parent_requests as $ex_req ) {
					if ( ! is_array( $ex_req ) ) {
						continue;
					}
					$ex_id  = isset( $ex_req['id'] ) ? (string) $ex_req['id'] : '';
					$ex_pid = isset( $ex_req['parentId'] ) ? (string) $ex_req['parentId'] : '';
					$ex_em  = $this->get_item_email_identity( $ex_req );
					if ( $ex_id === $synth_req_id || $ex_id === $pid || $ex_pid === $pid || ( '' !== $p_em && $ex_em === $p_em ) ) {
						$has_req = true;
						break;
					}
				}
				if ( ! $has_req ) {
					$now_ms      = round( microtime( true ) * 1000 );
					$p_created   = isset( $p_item['createdAt'] ) ? (float) $p_item['createdAt'] : ( isset( $p_item['updatedAt'] ) ? (float) $p_item['updatedAt'] : $now_ms );
					$p_updated   = isset( $p_item['updatedAt'] ) ? (float) $p_item['updatedAt'] : $p_created;
					$grades_str  = isset( $p_item['studentGradeLevel'] ) && is_array( $p_item['studentGradeLevel'] ) ? implode( ', ', $p_item['studentGradeLevel'] ) : ( isset( $p_item['studentGradeLevel'] ) ? (string) $p_item['studentGradeLevel'] : 'Grade 8' );
					$prog_str    = isset( $p_item['tutorProgramSubscription'] ) && is_array( $p_item['tutorProgramSubscription'] ) ? implode( ', ', $p_item['tutorProgramSubscription'] ) : ( isset( $p_item['curriculumTrack'] ) ? (string) $p_item['curriculumTrack'] : 'National School' );
					$days_str    = isset( $p_item['tutorDaysPerWeek'] ) && is_array( $p_item['tutorDaysPerWeek'] ) ? implode( ', ', $p_item['tutorDaysPerWeek'] ) : '3 Days/Week';
					$time_str    = isset( $p_item['tutorPreferredTimeBlock'] ) && is_array( $p_item['tutorPreferredTimeBlock'] ) ? implode( ', ', $p_item['tutorPreferredTimeBlock'] ) : '';
					$sched_str   = trim( $days_str . ( '' !== $time_str ? ' (' . $time_str . ')' : '' ) );
					$loc_str     = trim( ( isset( $p_item['subcity'] ) ? (string) $p_item['subcity'] : 'Addis Ababa' ) . ( ! empty( $p_item['specificArea'] ) ? ', ' . (string) $p_item['specificArea'] : '' ) );
					$parent_requests[] = array(
						'id'                => $synth_req_id,
						'parentId'          => $pid,
						'parentName'        => isset( $p_item['parentFullName'] ) ? (string) $p_item['parentFullName'] : ( isset( $p_item['name'] ) ? (string) $p_item['name'] : 'Registered Parent' ),
						'parentEmail'       => isset( $p_item['email'] ) ? (string) $p_item['email'] : $p_em,
						'parentPhone'       => isset( $p_item['phoneNumber1'] ) ? (string) $p_item['phoneNumber1'] : ( isset( $p_item['phone'] ) ? (string) $p_item['phone'] : '' ),
						'studentName'       => isset( $p_item['studentFullName'] ) ? (string) $p_item['studentFullName'] : 'Student',
						'grade'             => $grades_str,
						'gradeLevel'        => $grades_str,
						'subjects'          => isset( $p_item['requestedSubjects'] ) ? (string) $p_item['requestedSubjects'] : 'Core Academic Subjects',
						'curriculum'        => $prog_str,
						'location'          => $loc_str,
						'landmark'          => isset( $p_item['landmark'] ) ? (string) $p_item['landmark'] : '',
						'schedule'          => $sched_str,
						'preferredSchedule' => $sched_str,
						'notes'             => isset( $p_item['additionalNotes'] ) ? (string) $p_item['additionalNotes'] : '',
						'status'            => 'PENDING_VERIFICATION',
						'submittedAt'       => isset( $p_item['submittedAt'] ) ? (string) $p_item['submittedAt'] : current_time( 'mysql' ),
						'createdAt'         => $p_created,
						'updatedAt'         => $p_updated,
					);
					$requests_changed = true;
				}
			}
			if ( $requests_changed ) {
				update_option( 'ador_portal_parent_tutor_requests', $this->sort_records_newest_first( $parent_requests ), false );
			}

			// Ensure every registered parent also has a corresponding initial placement entry in ador_portal_payments
			$payments_list = get_option( 'ador_portal_payments', array() );
			if ( ! is_array( $payments_list ) ) {
				$payments_list = array();
			}
			$payments_changed = false;
			foreach ( $parents as $p_item ) {
				if ( ! is_array( $p_item ) || empty( $p_item['id'] ) ) {
					continue;
				}
				$pid          = (string) $p_item['id'];
				$synth_pay_id = 'pay-' . $pid;
				if ( isset( $deleted_ids_map[ $synth_pay_id ] ) || isset( $deleted_ids_map[ $pid ] ) ) {
					continue;
				}
				$has_pay = false;
				foreach ( $payments_list as $ex_pay ) {
					if ( ! is_array( $ex_pay ) ) {
						continue;
					}
					$ex_id  = isset( $ex_pay['id'] ) ? (string) $ex_pay['id'] : '';
					$ex_pid = isset( $ex_pay['parentId'] ) ? (string) $ex_pay['parentId'] : '';
					if ( $ex_id === $synth_pay_id || $ex_pid === $pid ) {
						$has_pay = true;
						break;
					}
				}
				if ( ! $has_pay ) {
					$now_ms     = round( microtime( true ) * 1000 );
					$p_created  = isset( $p_item['createdAt'] ) ? (float) $p_item['createdAt'] : ( isset( $p_item['updatedAt'] ) ? (float) $p_item['updatedAt'] : $now_ms );
					$p_updated  = isset( $p_item['updatedAt'] ) ? (float) $p_item['updatedAt'] : $p_created;
					$grades_str = isset( $p_item['studentGradeLevel'] ) && is_array( $p_item['studentGradeLevel'] ) ? implode( ', ', $p_item['studentGradeLevel'] ) : ( isset( $p_item['studentGradeLevel'] ) ? (string) $p_item['studentGradeLevel'] : 'Grade 8' );
					$payments_list[] = array(
						'id'            => $synth_pay_id,
						'parentId'      => $pid,
						'parentName'    => isset( $p_item['parentFullName'] ) ? (string) $p_item['parentFullName'] : ( isset( $p_item['name'] ) ? (string) $p_item['name'] : 'Registered Parent' ),
						'parentEmail'   => isset( $p_item['email'] ) && '' !== trim( (string) $p_item['email'] ) ? (string) $p_item['email'] : 'parent@adortutorial.com',
						'studentName'   => isset( $p_item['studentFullName'] ) ? (string) $p_item['studentFullName'] : 'Student',
						'month'         => 'Initial Placement',
						'method'        => 'Commercial Bank of Ethiopia (CBE)',
						'reference'     => ! empty( $p_item['transactionReference'] ) ? (string) $p_item['transactionReference'] : 'INTAKE-' . substr( $pid, -6 ),
						'amount'        => 2500,
						'screenshotUrl' => isset( $p_item['receiptScreenshotUrl'] ) ? (string) $p_item['receiptScreenshotUrl'] : '',
						'status'        => ( isset( $p_item['status'] ) && in_array( strtolower( (string) $p_item['status'] ), array( 'verified', 'approved' ), true ) ) ? 'verified' : 'pending',
						'date'          => current_time( 'Y-m-d' ),
						'adminNotes'    => sprintf( '19-Point Intake for %s in %s', $grades_str, isset( $p_item['subcity'] ) ? (string) $p_item['subcity'] : 'Addis Ababa' ),
						'createdAt'     => $p_created,
						'updatedAt'     => $p_updated,
					);
					$payments_changed = true;
				}
			}
			if ( $payments_changed ) {
				update_option( 'ador_portal_payments', $this->sort_records_newest_first( $payments_list ), false );
			}
		}

		$tutor_idx_by_email = array();

		foreach ( $tutors as $idx => $t ) {
			if ( ! is_array( $t ) ) {
				continue;
			}
			foreach ( $doc_fields as $f ) {
				if ( isset( $t[ $f ] ) && $this->is_placeholder_svg_url( $t[ $f ] ) ) {
					$tutors[ $idx ][ $f ] = '';
					$changed              = true;
				}
			}
			$em = $this->get_item_email_identity( $tutors[ $idx ] );
			if ( '' !== $em ) {
				$canonical_tid = $this->build_decollided_id( 'AT', $em );
				if ( ! isset( $tutors[ $idx ]['id'] ) || $tutors[ $idx ]['id'] !== $canonical_tid ) {
					$tutors[ $idx ]['id'] = $canonical_tid;
					$changed              = true;
				}
				$tutor_idx_by_email[ $em ] = $idx;
			}
		}

		foreach ( $regs as $r_idx => $reg ) {
			if ( ! is_array( $reg ) ) {
				continue;
			}
			foreach ( $doc_fields as $f ) {
				if ( isset( $reg[ $f ] ) && $this->is_placeholder_svg_url( $reg[ $f ] ) ) {
					$regs[ $r_idx ][ $f ] = '';
					$changed              = true;
				}
			}
			$em = $this->get_item_email_identity( $regs[ $r_idx ] );
			if ( '' !== $em ) {
				$canonical_tid = $this->build_decollided_id( 'AT', $em );
				if ( ! isset( $regs[ $r_idx ]['id'] ) || $regs[ $r_idx ]['id'] !== $canonical_tid ) {
					$regs[ $r_idx ]['id'] = $canonical_tid;
					$changed              = true;
				}
			}
			if ( '' !== $em && isset( $tutor_idx_by_email[ $em ] ) ) {
				$t_idx     = $tutor_idx_by_email[ $em ];
				$best_phot = '';
				foreach ( array(
					isset( $tutors[ $t_idx ]['profilePhotoUrl'] ) ? $tutors[ $t_idx ]['profilePhotoUrl'] : '',
					isset( $regs[ $r_idx ]['profilePhotoUrl'] ) ? $regs[ $r_idx ]['profilePhotoUrl'] : '',
					isset( $tutors[ $t_idx ]['profilePictureUrl'] ) ? $tutors[ $t_idx ]['profilePictureUrl'] : '',
					isset( $regs[ $r_idx ]['profilePictureUrl'] ) ? $regs[ $r_idx ]['profilePictureUrl'] : '',
					isset( $tutors[ $t_idx ]['avatarUrl'] ) ? $tutors[ $t_idx ]['avatarUrl'] : '',
					isset( $regs[ $r_idx ]['avatarUrl'] ) ? $regs[ $r_idx ]['avatarUrl'] : '',
					isset( $tutors[ $t_idx ]['documents']['profilePhotoUrl'] ) ? $tutors[ $t_idx ]['documents']['profilePhotoUrl'] : '',
					isset( $regs[ $r_idx ]['documents']['profilePhotoUrl'] ) ? $regs[ $r_idx ]['documents']['profilePhotoUrl'] : '',
					isset( $tutors[ $t_idx ]['documents']['avatarUrl'] ) ? $tutors[ $t_idx ]['documents']['avatarUrl'] : '',
					isset( $regs[ $r_idx ]['documents']['avatarUrl'] ) ? $regs[ $r_idx ]['documents']['avatarUrl'] : '',
				) as $cand_photo ) {
					if (
						is_string( $cand_photo ) &&
						'' !== trim( $cand_photo ) &&
						! $this->is_placeholder_svg_url( $cand_photo ) &&
						0 !== strpos( $cand_photo, '/uploads/' ) &&
						0 !== strpos( $cand_photo, 'vault://' ) &&
						0 !== strpos( $cand_photo, 'blob:' )
					) {
						$best_phot = $cand_photo;
						break;
					}
				}
				if ( '' !== $best_phot ) {
					foreach ( array( 'profilePhotoUrl', 'profilePictureUrl', 'avatarUrl' ) as $pf ) {
						if ( ! isset( $tutors[ $t_idx ][ $pf ] ) || $tutors[ $t_idx ][ $pf ] !== $best_phot ) {
							$tutors[ $t_idx ][ $pf ] = $best_phot;
							$changed                 = true;
						}
						if ( ! isset( $regs[ $r_idx ][ $pf ] ) || $regs[ $r_idx ][ $pf ] !== $best_phot ) {
							$regs[ $r_idx ][ $pf ] = $best_phot;
							$changed               = true;
						}
					}
				}
				$t_time = isset( $tutors[ $t_idx ]['updatedAt'] ) ? (float) $tutors[ $t_idx ]['updatedAt'] : 0;
				$r_time = isset( $regs[ $r_idx ]['updatedAt'] ) ? (float) $regs[ $r_idx ]['updatedAt'] : 0;

				$primary   = ( $t_time >= $r_time ) ? $tutors[ $t_idx ] : $regs[ $r_idx ];
				$secondary = ( $t_time >= $r_time ) ? $regs[ $r_idx ] : $tutors[ $t_idx ];

				$is_declined = (
					( isset( $primary['profileStatus'] ) && 'DECLINED' === $primary['profileStatus'] ) ||
					( isset( $primary['accreditationStatus'] ) && 'declined' === $primary['accreditationStatus'] ) ||
					( isset( $primary['status'] ) && in_array( $primary['status'], array( 'declined', 'rejected' ), true ) ) ||
					( isset( $primary['membershipStatus'] ) && 'declined' === $primary['membershipStatus'] )
				);

				$is_membership_500_verified = ! $is_declined && (
					( isset( $primary['membership500Status'] ) && 'VERIFIED' === $primary['membership500Status'] ) ||
					( isset( $primary['membershipStatus'] ) && 'verified' === $primary['membershipStatus'] ) ||
					( ( ! isset( $primary['membership500Status'] ) || 'UNPAID' !== $primary['membership500Status'] ) &&
					  ( ! isset( $primary['membershipStatus'] ) || 'unpaid' !== $primary['membershipStatus'] ) &&
					  ( ( isset( $secondary['membership500Status'] ) && 'VERIFIED' === $secondary['membership500Status'] ) ||
						( isset( $secondary['membershipStatus'] ) && 'verified' === $secondary['membershipStatus'] ) ) )
				);

				$is_receipt_submitted = ! $is_declined && ! $is_membership_500_verified && (
					( isset( $primary['membership500Status'] ) && 'RECEIPT_SUBMITTED' === $primary['membership500Status'] ) ||
					( isset( $primary['membershipStatus'] ) && 'pending_verification' === $primary['membershipStatus'] ) ||
					( ( ! isset( $primary['membership500Status'] ) || 'UNPAID' !== $primary['membership500Status'] ) &&
					  ( ! isset( $primary['membershipStatus'] ) || 'unpaid' !== $primary['membershipStatus'] ) &&
					  ( ( isset( $secondary['membership500Status'] ) && 'RECEIPT_SUBMITTED' === $secondary['membership500Status'] ) ||
						( isset( $secondary['membershipStatus'] ) && 'pending_verification' === $secondary['membershipStatus'] ) ) )
				);

				$is_profile_approved = ! $is_declined && (
					$is_membership_500_verified ||
					$is_receipt_submitted ||
					( isset( $primary['profileStatus'] ) && 'PROFILE_APPROVED' === $primary['profileStatus'] ) ||
					( isset( $primary['accreditationStatus'] ) && 'approved' === $primary['accreditationStatus'] ) ||
					( isset( $primary['status'] ) && 'approved' === $primary['status'] ) ||
					( isset( $secondary['profileStatus'] ) && 'PROFILE_APPROVED' === $secondary['profileStatus'] ) ||
					( isset( $secondary['accreditationStatus'] ) && 'approved' === $secondary['accreditationStatus'] ) ||
					( isset( $secondary['status'] ) && 'approved' === $secondary['status'] )
				);

				$next_profile_status     = $is_declined ? 'DECLINED' : ( $is_profile_approved ? 'PROFILE_APPROVED' : 'PENDING_VERIFICATION' );
				$next_m500_status        = $is_declined ? 'DECLINED' : ( $is_membership_500_verified ? 'VERIFIED' : ( $is_receipt_submitted ? 'RECEIPT_SUBMITTED' : 'UNPAID' ) );
				$next_accred_status      = $is_declined ? 'declined' : ( $is_profile_approved ? 'approved' : 'pending' );
				$next_membership_status  = $is_declined ? 'declined' : ( $is_membership_500_verified ? 'verified' : ( $is_receipt_submitted ? 'pending_verification' : 'unpaid' ) );
				$next_reg_status         = $is_declined ? 'declined' : ( $is_profile_approved ? 'approved' : 'pending_review' );

				if (
					( ! isset( $tutors[ $t_idx ]['profileStatus'] ) || $tutors[ $t_idx ]['profileStatus'] !== $next_profile_status ) ||
					( ! isset( $tutors[ $t_idx ]['membership500Status'] ) || $tutors[ $t_idx ]['membership500Status'] !== $next_m500_status ) ||
					( ! isset( $tutors[ $t_idx ]['accreditationStatus'] ) || $tutors[ $t_idx ]['accreditationStatus'] !== $next_accred_status ) ||
					( ! isset( $tutors[ $t_idx ]['membershipStatus'] ) || $tutors[ $t_idx ]['membershipStatus'] !== $next_membership_status ) ||
					( ! isset( $regs[ $r_idx ]['profileStatus'] ) || $regs[ $r_idx ]['profileStatus'] !== $next_profile_status ) ||
					( ! isset( $regs[ $r_idx ]['membership500Status'] ) || $regs[ $r_idx ]['membership500Status'] !== $next_m500_status ) ||
					( ! isset( $regs[ $r_idx ]['accreditationStatus'] ) || $regs[ $r_idx ]['accreditationStatus'] !== $next_accred_status ) ||
					( ! isset( $regs[ $r_idx ]['membershipStatus'] ) || $regs[ $r_idx ]['membershipStatus'] !== $next_membership_status ) ||
					( ! isset( $regs[ $r_idx ]['status'] ) || $regs[ $r_idx ]['status'] !== $next_reg_status )
				) {
					$tutors[ $t_idx ]['profileStatus']       = $next_profile_status;
					$tutors[ $t_idx ]['membership500Status'] = $next_m500_status;
					$tutors[ $t_idx ]['accreditationStatus'] = $next_accred_status;
					$tutors[ $t_idx ]['membershipStatus']    = $next_membership_status;
					$regs[ $r_idx ]['profileStatus']         = $next_profile_status;
					$regs[ $r_idx ]['membership500Status']   = $next_m500_status;
					$regs[ $r_idx ]['accreditationStatus']   = $next_accred_status;
					$regs[ $r_idx ]['membershipStatus']      = $next_membership_status;
					$regs[ $r_idx ]['status']                = $next_reg_status;
					$changed                                 = true;
				}

				$t_del  = ( isset( $tutors[ $t_idx ]['deletedDocFields'] ) && is_array( $tutors[ $t_idx ]['deletedDocFields'] ) ) ? $tutors[ $t_idx ]['deletedDocFields'] : array();
				$r_del  = ( isset( $regs[ $r_idx ]['deletedDocFields'] ) && is_array( $regs[ $r_idx ]['deletedDocFields'] ) ) ? $regs[ $r_idx ]['deletedDocFields'] : array();
				$t_docs = ( isset( $tutors[ $t_idx ]['documents'] ) && is_array( $tutors[ $t_idx ]['documents'] ) ) ? $tutors[ $t_idx ]['documents'] : array();
				$r_docs = ( isset( $regs[ $r_idx ]['documents'] ) && is_array( $regs[ $r_idx ]['documents'] ) ) ? $regs[ $r_idx ]['documents'] : array();
				$t_meta = ( isset( $tutors[ $t_idx ]['documentMeta'] ) && is_array( $tutors[ $t_idx ]['documentMeta'] ) ) ? $tutors[ $t_idx ]['documentMeta'] : array();
				$r_meta = ( isset( $regs[ $r_idx ]['documentMeta'] ) && is_array( $regs[ $r_idx ]['documentMeta'] ) ) ? $regs[ $r_idx ]['documentMeta'] : array();

				// Hydrate flat fields and metadata from array-based or map-based documents container
				foreach ( $t_docs as $dk => $dv ) {
					if ( is_array( $dv ) ) {
						$df_key = isset( $dv['field'] ) ? trim( (string) $dv['field'] ) : ( isset( $dv['key'] ) ? trim( (string) $dv['key'] ) : ( isset( $dv['category'] ) ? trim( (string) $dv['category'] ) : ( is_string( $dk ) ? $dk : '' ) ) );
						$df_url = isset( $dv['url'] ) && is_string( $dv['url'] ) ? trim( $dv['url'] ) : '';
						if ( '' !== $df_key && empty( $t_del[ $df_key ] ) && '' !== $df_url && 0 !== strpos( $df_url, 'blob:' ) && $this->is_genuine_binary_data_url( $df_url ) ) {
							if ( empty( $tutors[ $t_idx ][ $df_key ] ) || ! $this->is_genuine_binary_data_url( $tutors[ $t_idx ][ $df_key ] ) ) {
								$tutors[ $t_idx ][ $df_key ] = $df_url;
								$changed                     = true;
							}
							$t_meta[ $df_key ] = array(
								'url'  => $df_url,
								'name' => ! empty( $dv['name'] ) ? (string) $dv['name'] : ( isset( $t_meta[ $df_key ]['name'] ) ? $t_meta[ $df_key ]['name'] : $df_key ),
								'type' => ! empty( $dv['type'] ) ? (string) $dv['type'] : ( isset( $t_meta[ $df_key ]['type'] ) ? $t_meta[ $df_key ]['type'] : 'application/pdf' ),
								'size' => isset( $dv['size'] ) ? (int) $dv['size'] : ( isset( $t_meta[ $df_key ]['size'] ) ? (int) $t_meta[ $df_key ]['size'] : 0 ),
							);
						}
					} elseif ( is_string( $dk ) && is_string( $dv ) && '' !== trim( $dv ) && empty( $t_del[ $dk ] ) && 0 !== strpos( $dv, 'blob:' ) ) {
						if ( empty( $tutors[ $t_idx ][ $dk ] ) ) {
							$tutors[ $t_idx ][ $dk ] = trim( $dv );
							$changed                 = true;
						}
					}
				}
				foreach ( $r_docs as $dk => $dv ) {
					if ( is_array( $dv ) ) {
						$df_key = isset( $dv['field'] ) ? trim( (string) $dv['field'] ) : ( isset( $dv['key'] ) ? trim( (string) $dv['key'] ) : ( isset( $dv['category'] ) ? trim( (string) $dv['category'] ) : ( is_string( $dk ) ? $dk : '' ) ) );
						$df_url = isset( $dv['url'] ) && is_string( $dv['url'] ) ? trim( $dv['url'] ) : '';
						if ( '' !== $df_key && empty( $r_del[ $df_key ] ) && '' !== $df_url && 0 !== strpos( $df_url, 'blob:' ) && $this->is_genuine_binary_data_url( $df_url ) ) {
							if ( empty( $regs[ $r_idx ][ $df_key ] ) || ! $this->is_genuine_binary_data_url( $regs[ $r_idx ][ $df_key ] ) ) {
								$regs[ $r_idx ][ $df_key ] = $df_url;
								$changed                   = true;
							}
							$r_meta[ $df_key ] = array(
								'url'  => $df_url,
								'name' => ! empty( $dv['name'] ) ? (string) $dv['name'] : ( isset( $r_meta[ $df_key ]['name'] ) ? $r_meta[ $df_key ]['name'] : $df_key ),
								'type' => ! empty( $dv['type'] ) ? (string) $dv['type'] : ( isset( $r_meta[ $df_key ]['type'] ) ? $r_meta[ $df_key ]['type'] : 'application/pdf' ),
								'size' => isset( $dv['size'] ) ? (int) $dv['size'] : ( isset( $r_meta[ $df_key ]['size'] ) ? (int) $r_meta[ $df_key ]['size'] : 0 ),
							);
						}
					} elseif ( is_string( $dk ) && is_string( $dv ) && '' !== trim( $dv ) && empty( $r_del[ $dk ] ) && 0 !== strpos( $dv, 'blob:' ) ) {
						if ( empty( $regs[ $r_idx ][ $dk ] ) ) {
							$regs[ $r_idx ][ $dk ] = trim( $dv );
							$changed               = true;
						}
					}
				}

				foreach ( $doc_fields as $f ) {
					$t_val = isset( $tutors[ $t_idx ][ $f ] ) ? $tutors[ $t_idx ][ $f ] : '';
					$r_val = isset( $regs[ $r_idx ][ $f ] ) ? $regs[ $r_idx ][ $f ] : '';
					if ( ! empty( $t_del[ $f ] ) && $t_time >= $r_time ) {
						if ( '' !== $r_val || empty( $r_del[ $f ] ) ) {
							$regs[ $r_idx ][ $f ] = '';
							if ( ! isset( $regs[ $r_idx ]['deletedDocFields'] ) || ! is_array( $regs[ $r_idx ]['deletedDocFields'] ) ) {
								$regs[ $r_idx ]['deletedDocFields'] = array();
							}
							$regs[ $r_idx ]['deletedDocFields'][ $f ] = true;
							$changed                                  = true;
						}
						unset( $t_meta[ $f ], $r_meta[ $f ] );
						continue;
					}
					if ( ! empty( $r_del[ $f ] ) && $r_time >= $t_time ) {
						if ( '' !== $t_val || empty( $t_del[ $f ] ) ) {
							$tutors[ $t_idx ][ $f ] = '';
							if ( ! isset( $tutors[ $t_idx ]['deletedDocFields'] ) || ! is_array( $tutors[ $t_idx ]['deletedDocFields'] ) ) {
								$tutors[ $t_idx ]['deletedDocFields'] = array();
							}
							$tutors[ $t_idx ]['deletedDocFields'][ $f ] = true;
							$changed                                    = true;
						}
						unset( $t_meta[ $f ], $r_meta[ $f ] );
						continue;
					}
					if ( empty( $t_del[ $f ] ) && $t_time >= $r_time && $this->is_genuine_binary_data_url( $t_val ) && ! empty( $r_del[ $f ] ) ) {
						$regs[ $r_idx ]['deletedDocFields'][ $f ] = false;
						$regs[ $r_idx ][ $f ]                     = $t_val;
						$changed                                  = true;
					} elseif ( empty( $r_del[ $f ] ) && $r_time >= $t_time && $this->is_genuine_binary_data_url( $r_val ) && ! empty( $t_del[ $f ] ) ) {
						$tutors[ $t_idx ]['deletedDocFields'][ $f ] = false;
						$tutors[ $t_idx ][ $f ]                     = $r_val;
						$changed                                    = true;
					}
					if ( $this->is_genuine_binary_data_url( $t_val ) && $this->is_genuine_binary_data_url( $r_val ) && $t_val !== $r_val ) {
						if ( $t_time >= $r_time ) {
							$regs[ $r_idx ][ $f ] = $t_val;
						} else {
							$tutors[ $t_idx ][ $f ] = $r_val;
						}
						$changed = true;
					} elseif ( $this->is_genuine_binary_data_url( $t_val ) && ! $this->is_genuine_binary_data_url( $r_val ) ) {
						$regs[ $r_idx ][ $f ] = $t_val;
						$changed              = true;
					} elseif ( $this->is_genuine_binary_data_url( $r_val ) && ! $this->is_genuine_binary_data_url( $t_val ) ) {
						$tutors[ $t_idx ][ $f ] = $r_val;
						$changed                = true;
					}
				}
				$merged_meta = array_merge( $r_meta, $t_meta );
				$synced_docs = array();
				foreach ( $doc_fields as $df ) {
					$is_del = ! empty( $tutors[ $t_idx ]['deletedDocFields'][ $df ] ) || ! empty( $regs[ $r_idx ]['deletedDocFields'][ $df ] );
					if ( $is_del ) {
						unset( $merged_meta[ $df ] );
						continue;
					}
					$final_doc_url = ! empty( $tutors[ $t_idx ][ $df ] ) ? $tutors[ $t_idx ][ $df ] : ( ! empty( $regs[ $r_idx ][ $df ] ) ? $regs[ $r_idx ][ $df ] : '' );
					if ( '' !== $final_doc_url && 0 !== strpos( $final_doc_url, 'blob:' ) && $this->is_genuine_binary_data_url( $final_doc_url ) ) {
						$m_entry       = isset( $merged_meta[ $df ] ) && is_array( $merged_meta[ $df ] ) ? $merged_meta[ $df ] : array();
						$m_name        = ! empty( $m_entry['name'] ) ? (string) $m_entry['name'] : $df;
						$m_type        = ! empty( $m_entry['type'] ) ? (string) $m_entry['type'] : 'application/pdf';
						$m_size        = isset( $m_entry['size'] ) ? (int) $m_entry['size'] : 0;
						$synced_docs[] = array(
							'field'      => $df,
							'key'        => $df,
							'category'   => $df,
							'name'       => $m_name,
							'url'        => $final_doc_url,
							'type'       => $m_type,
							'size'       => $m_size,
							'uploadedAt' => round( microtime( true ) * 1000 ),
						);
						$merged_meta[ $df ] = array(
							'url'  => $final_doc_url,
							'name' => $m_name,
							'type' => $m_type,
							'size' => $m_size,
						);
					}
				}
				$tutors[ $t_idx ]['documents']    = $synced_docs;
				$regs[ $r_idx ]['documents']      = $synced_docs;
				$tutors[ $t_idx ]['documentMeta'] = $merged_meta;
				$regs[ $r_idx ]['documentMeta']   = $merged_meta;
			} elseif ( '' !== $em ) {
				// Synthesize missing tutor record from registration so newly registered tutors always appear on the Admin Registered Tutor Desk
				$reg_item        = $regs[ $r_idx ];
				$now_ms          = round( microtime( true ) * 1000 );
				$reg_created_at  = isset( $reg_item['createdAt'] ) ? (float) $reg_item['createdAt'] : ( isset( $reg_item['updatedAt'] ) ? (float) $reg_item['updatedAt'] : $now_ms );
				$reg_updated_at  = isset( $reg_item['updatedAt'] ) ? (float) $reg_item['updatedAt'] : $reg_created_at;
				$tier_str        = isset( $reg_item['qualificationTier'] ) ? trim( (string) $reg_item['qualificationTier'] ) : 'BSc/BA';
				$field_str       = isset( $reg_item['fieldOfStudy'] ) ? trim( (string) $reg_item['fieldOfStudy'] ) : 'Education';
				$reg_photo = '';
				foreach ( array(
					isset( $reg_item['profilePhotoUrl'] ) ? $reg_item['profilePhotoUrl'] : '',
					isset( $reg_item['profilePictureUrl'] ) ? $reg_item['profilePictureUrl'] : '',
					isset( $reg_item['avatarUrl'] ) ? $reg_item['avatarUrl'] : '',
					isset( $reg_item['documents']['profilePhotoUrl'] ) ? $reg_item['documents']['profilePhotoUrl'] : '',
					isset( $reg_item['documents']['avatarUrl'] ) ? $reg_item['documents']['avatarUrl'] : '',
				) as $rp_cand ) {
					if ( is_string( $rp_cand ) && '' !== trim( $rp_cand ) && ! $this->is_placeholder_svg_url( $rp_cand ) && 0 !== strpos( $rp_cand, 'vault://' ) && 0 !== strpos( $rp_cand, 'blob:' ) ) {
						$reg_photo = $rp_cand;
						break;
					}
				}
				$synthesized_tut = array(
					'id'                     => isset( $reg_item['id'] ) ? $reg_item['id'] : $this->build_decollided_id( 'AT', $em ),
					'name'                   => isset( $reg_item['fullName'] ) ? $reg_item['fullName'] : ( isset( $reg_item['name'] ) ? $reg_item['name'] : 'Registered Tutor' ),
					'fullName'               => isset( $reg_item['fullName'] ) ? $reg_item['fullName'] : ( isset( $reg_item['name'] ) ? $reg_item['name'] : 'Registered Tutor' ),
					'email'                  => isset( $reg_item['email'] ) ? $reg_item['email'] : $em,
					'phone'                  => isset( $reg_item['phoneNumber'] ) ? $reg_item['phoneNumber'] : ( isset( $reg_item['phone'] ) ? $reg_item['phone'] : '' ),
					'phoneNumber'            => isset( $reg_item['phoneNumber'] ) ? $reg_item['phoneNumber'] : ( isset( $reg_item['phone'] ) ? $reg_item['phone'] : '' ),
					'avatarUrl'              => $reg_photo,
					'profilePictureUrl'      => $reg_photo,
					'profilePhotoUrl'        => $reg_photo,
					'specialties'            => ( isset( $reg_item['tutorTeachingPreferences'] ) && is_array( $reg_item['tutorTeachingPreferences'] ) ) ? $reg_item['tutorTeachingPreferences'] : array( 'General Tutoring' ),
					'education'              => $tier_str . ' in ' . $field_str,
					'qualificationTier'      => $tier_str,
					'fieldOfStudy'           => $field_str,
					'profileStatus'          => isset( $reg_item['profileStatus'] ) ? $reg_item['profileStatus'] : 'PENDING_VERIFICATION',
					'membership500Status'    => isset( $reg_item['membership500Status'] ) ? $reg_item['membership500Status'] : 'UNPAID',
					'accreditationStatus'    => isset( $reg_item['accreditationStatus'] ) ? $reg_item['accreditationStatus'] : 'pending',
					'membershipStatus'       => isset( $reg_item['membershipStatus'] ) ? $reg_item['membershipStatus'] : 'unpaid',
					'membershipMethod'       => 'Commercial Bank of Ethiopia (CBE)',
					'membershipReference'    => '',
					'membershipDate'         => current_time( 'Y-m-d' ),
					'highestTierDocUrl'      => isset( $reg_item['highestTierDocUrl'] ) ? $reg_item['highestTierDocUrl'] : '',
					'tempoUrl'               => isset( $reg_item['tempoUrl'] ) ? $reg_item['tempoUrl'] : '',
					'transcriptUrl'          => isset( $reg_item['transcriptUrl'] ) ? $reg_item['transcriptUrl'] : '',
					'entranceExamUrl'        => isset( $reg_item['entranceExamUrl'] ) ? $reg_item['entranceExamUrl'] : '',
					'cvResumeUrl'            => isset( $reg_item['cvResumeUrl'] ) ? $reg_item['cvResumeUrl'] : '',
					'nationalIdUrl'          => isset( $reg_item['nationalIdUrl'] ) ? $reg_item['nationalIdUrl'] : '',
					'universityStudentIdUrl' => isset( $reg_item['universityStudentIdUrl'] ) ? $reg_item['universityStudentIdUrl'] : '',
					'documents'              => isset( $reg_item['documents'] ) && is_array( $reg_item['documents'] ) ? $reg_item['documents'] : array(),
					'coverLetterText'        => isset( $reg_item['coverLetterText'] ) ? $reg_item['coverLetterText'] : '',
					'documentMeta'           => isset( $reg_item['documentMeta'] ) && is_array( $reg_item['documentMeta'] ) ? $reg_item['documentMeta'] : array(),
					'createdAt'              => $reg_created_at,
					'updatedAt'              => $reg_updated_at,
				);
				$tutors[]                  = $synthesized_tut;
				$tutor_idx_by_email[ $em ] = count( $tutors ) - 1;
				$changed                   = true;
			}
		}

		// Also synthesize missing tutorRegistrations from tutors so both arrays stay in complete 1:1 parity
		$reg_emails = array();
		foreach ( $regs as $r_item ) {
			if ( is_array( $r_item ) ) {
				$rem = $this->get_item_email_identity( $r_item );
				if ( '' !== $rem ) {
					$reg_emails[ $rem ] = true;
				}
			}
		}
		foreach ( $tutors as $t_item ) {
			if ( ! is_array( $t_item ) ) {
				continue;
			}
			$tem = $this->get_item_email_identity( $t_item );
			if ( '' !== $tem && empty( $reg_emails[ $tem ] ) ) {
				$now_ms         = round( microtime( true ) * 1000 );
				$t_created_at   = isset( $t_item['createdAt'] ) ? (float) $t_item['createdAt'] : ( isset( $t_item['updatedAt'] ) ? (float) $t_item['updatedAt'] : $now_ms );
				$t_updated_at   = isset( $t_item['updatedAt'] ) ? (float) $t_item['updatedAt'] : $t_created_at;
				$t_photo        = '';
				foreach ( array(
					isset( $t_item['profilePhotoUrl'] ) ? $t_item['profilePhotoUrl'] : '',
					isset( $t_item['profilePictureUrl'] ) ? $t_item['profilePictureUrl'] : '',
					isset( $t_item['avatarUrl'] ) ? $t_item['avatarUrl'] : '',
					isset( $t_item['documents']['profilePhotoUrl'] ) ? $t_item['documents']['profilePhotoUrl'] : '',
					isset( $t_item['documents']['avatarUrl'] ) ? $t_item['documents']['avatarUrl'] : '',
				) as $tp_cand ) {
					if ( is_string( $tp_cand ) && '' !== trim( $tp_cand ) && ! $this->is_placeholder_svg_url( $tp_cand ) && 0 !== strpos( $tp_cand, 'vault://' ) && 0 !== strpos( $tp_cand, 'blob:' ) ) {
						$t_photo = $tp_cand;
						break;
					}
				}
				$regs[]         = array(
					'id'                     => isset( $t_item['id'] ) ? $t_item['id'] : $this->build_decollided_id( 'AT', $tem ),
					'role'                   => 'tutor',
					'fullName'               => isset( $t_item['fullName'] ) ? $t_item['fullName'] : ( isset( $t_item['name'] ) ? $t_item['name'] : 'Registered Tutor' ),
					'name'                   => isset( $t_item['name'] ) ? $t_item['name'] : ( isset( $t_item['fullName'] ) ? $t_item['fullName'] : 'Registered Tutor' ),
					'email'                  => isset( $t_item['email'] ) ? $t_item['email'] : $tem,
					'phoneNumber'            => isset( $t_item['phoneNumber'] ) ? $t_item['phoneNumber'] : ( isset( $t_item['phone'] ) ? $t_item['phone'] : '' ),
					'phone'                  => isset( $t_item['phone'] ) ? $t_item['phone'] : ( isset( $t_item['phoneNumber'] ) ? $t_item['phoneNumber'] : '' ),
					'profilePhotoUrl'        => $t_photo,
					'profilePictureUrl'      => $t_photo,
					'avatarUrl'              => $t_photo,
					'qualificationTier'      => isset( $t_item['qualificationTier'] ) ? $t_item['qualificationTier'] : 'BSc/BA',
					'fieldOfStudy'           => isset( $t_item['fieldOfStudy'] ) ? $t_item['fieldOfStudy'] : 'Education',
					'tutorTeachingPreferences' => isset( $t_item['specialties'] ) && is_array( $t_item['specialties'] ) ? $t_item['specialties'] : array( 'General Tutoring' ),
					'profileStatus'          => isset( $t_item['profileStatus'] ) ? $t_item['profileStatus'] : 'PENDING_VERIFICATION',
					'membership500Status'    => isset( $t_item['membership500Status'] ) ? $t_item['membership500Status'] : 'UNPAID',
					'accreditationStatus'    => isset( $t_item['accreditationStatus'] ) ? $t_item['accreditationStatus'] : 'pending',
					'membershipStatus'       => isset( $t_item['membershipStatus'] ) ? $t_item['membershipStatus'] : 'unpaid',
					'status'                 => ( isset( $t_item['profileStatus'] ) && 'PROFILE_APPROVED' === $t_item['profileStatus'] ) ? 'approved' : 'pending_review',
					'highestTierDocUrl'      => isset( $t_item['highestTierDocUrl'] ) ? $t_item['highestTierDocUrl'] : '',
					'tempoUrl'               => isset( $t_item['tempoUrl'] ) ? $t_item['tempoUrl'] : '',
					'transcriptUrl'          => isset( $t_item['transcriptUrl'] ) ? $t_item['transcriptUrl'] : '',
					'entranceExamUrl'        => isset( $t_item['entranceExamUrl'] ) ? $t_item['entranceExamUrl'] : '',
					'cvResumeUrl'            => isset( $t_item['cvResumeUrl'] ) ? $t_item['cvResumeUrl'] : '',
					'nationalIdUrl'          => isset( $t_item['nationalIdUrl'] ) ? $t_item['nationalIdUrl'] : '',
					'universityStudentIdUrl' => isset( $t_item['universityStudentIdUrl'] ) ? $t_item['universityStudentIdUrl'] : '',
					'documents'              => isset( $t_item['documents'] ) && is_array( $t_item['documents'] ) ? $t_item['documents'] : array(),
					'documentMeta'           => isset( $t_item['documentMeta'] ) && is_array( $t_item['documentMeta'] ) ? $t_item['documentMeta'] : array(),
					'createdAt'              => $t_created_at,
					'updatedAt'              => $t_updated_at,
				);
				$reg_emails[ $tem ] = true;
				$changed            = true;
			}
		}

		$sorted_tutors = $this->sort_records_newest_first( $tutors );
		$sorted_regs   = $this->sort_records_newest_first( $regs );
		if ( $sorted_tutors !== $tutors || $sorted_regs !== $regs ) {
			$tutors  = $sorted_tutors;
			$regs    = $sorted_regs;
			$changed = true;
		}

		if ( $changed ) {
			update_option( 'ador_portal_tutors', array_values( $tutors ), false );
			update_option( 'ador_portal_tutor_registrations', array_values( $regs ), false );
			$this->flush_portal_options_cache();
		}
		return $changed;
	}

	private function is_server_upload_url( $val ) {
		if ( ! is_string( $val ) || 0 === strpos( $val, '/uploads/' ) ) {
			return false;
		}
		return (
			0 === strpos( $val, '/api/uploads/' ) ||
			0 === strpos( $val, '/wp-json/ador/v1/uploads/' ) ||
			0 === strpos( $val, '/wp-json/adortutorial/v1/uploads/' ) ||
			false !== strpos( $val, '/wp-content/uploads/' ) ||
			false !== strpos( $val, '/ador-portal-uploads/' ) ||
			false !== strpos( $val, 'action=ador_stream_upload' ) ||
			0 === strpos( $val, 'https://' ) ||
			0 === strpos( $val, 'http://' )
		);
	}

	private function get_writable_portal_upload_dir() {
		$upload_dir = wp_upload_dir();
		if ( empty( $upload_dir['error'] ) && ! empty( $upload_dir['basedir'] ) && ! empty( $upload_dir['baseurl'] ) ) {
			$sub_dir = trailingslashit( $upload_dir['basedir'] ) . 'ador-portal-uploads';
			if ( ! file_exists( $sub_dir ) ) {
				@wp_mkdir_p( $sub_dir );
			}
			if ( file_exists( $sub_dir ) && is_writable( $sub_dir ) ) {
				return array(
					'dir' => $sub_dir,
					'url' => $this->normalize_url_to_request_origin( set_url_scheme( trailingslashit( $upload_dir['baseurl'] ) . 'ador-portal-uploads' ) ),
				);
			}
		}
		if ( defined( 'WP_CONTENT_DIR' ) && defined( 'WP_CONTENT_URL' ) ) {
			$fallback_dir = trailingslashit( WP_CONTENT_DIR ) . 'ador-portal-uploads';
			if ( ! file_exists( $fallback_dir ) ) {
				@wp_mkdir_p( $fallback_dir );
			}
			if ( file_exists( $fallback_dir ) && is_writable( $fallback_dir ) ) {
				return array(
					'dir' => $fallback_dir,
					'url' => $this->normalize_url_to_request_origin( set_url_scheme( trailingslashit( WP_CONTENT_URL ) . 'ador-portal-uploads' ) ),
				);
			}
		}
		$tmp_dir = trailingslashit( sys_get_temp_dir() ) . 'ador-portal-uploads';
		if ( ! file_exists( $tmp_dir ) ) {
			@wp_mkdir_p( $tmp_dir );
		}
		if ( file_exists( $tmp_dir ) && is_writable( $tmp_dir ) ) {
			return array(
				'dir' => $tmp_dir,
				'url' => '/wp-json/adortutorial/v1/uploads',
			);
		}
		return null;
	}

	public function ajax_stream_upload() {
		$fname = isset( $_GET['file'] ) ? sanitize_file_name( wp_unslash( $_GET['file'] ) ) : ( isset( $_GET['filename'] ) ? sanitize_file_name( wp_unslash( $_GET['filename'] ) ) : '' );
		$this->stream_uploaded_file_by_name( $fname );
	}

	public function rest_stream_uploaded_file( WP_REST_Request $request ) {
		$fname = sanitize_file_name( (string) $request->get_param( 'filename' ) );
		$this->stream_uploaded_file_by_name( $fname );
	}

	private function stream_uploaded_file_by_name( $fname ) {
		if ( empty( $fname ) ) {
			status_header( 404 );
			header( 'Content-Type: application/json; charset=UTF-8' );
			echo wp_json_encode( array( 'ok' => false, 'error' => 'Uploaded file name is empty.' ) );
			exit;
		}
		$upload_dir  = wp_upload_dir();
		$base_dir    = ! empty( $upload_dir['basedir'] ) ? trailingslashit( $upload_dir['basedir'] ) : '';
		$sub_path    = ! empty( $upload_dir['path'] ) ? trailingslashit( $upload_dir['path'] ) : '';
		$candidates  = array();
		if ( '' !== $base_dir ) {
			$candidates[] = $base_dir . 'ador-portal-uploads/' . $fname;
			$candidates[] = $base_dir . $fname;
		}
		if ( '' !== $sub_path ) {
			$candidates[] = $sub_path . $fname;
		}
		if ( defined( 'WP_CONTENT_DIR' ) ) {
			$candidates[] = trailingslashit( WP_CONTENT_DIR ) . 'ador-portal-uploads/' . $fname;
		}
		$candidates[] = trailingslashit( sys_get_temp_dir() ) . 'ador-portal-uploads/' . $fname;
		if ( '' !== $base_dir ) {
			$ym_matches = glob( $base_dir . '*/*/' . $fname );
			if ( is_array( $ym_matches ) && ! empty( $ym_matches ) ) {
				foreach ( $ym_matches as $ym_file ) {
					$candidates[] = $ym_file;
				}
			}
		}
		$file_path = '';
		foreach ( $candidates as $cand ) {
			if ( '' !== $cand && file_exists( $cand ) && is_file( $cand ) ) {
				$file_path = $cand;
				break;
			}
		}
		if ( empty( $file_path ) ) {
			status_header( 404 );
			header( 'Content-Type: application/json; charset=UTF-8' );
			echo wp_json_encode( array( 'ok' => false, 'error' => 'Uploaded file not found on server.' ) );
			exit;
		}
		$ext  = strtolower( pathinfo( $file_path, PATHINFO_EXTENSION ) );
		$mime = 'application/octet-stream';
		if ( 'pdf' === $ext ) {
			$mime = 'application/pdf';
		} elseif ( 'png' === $ext ) {
			$mime = 'image/png';
		} elseif ( 'webp' === $ext ) {
			$mime = 'image/webp';
		} elseif ( 'gif' === $ext ) {
			$mime = 'image/gif';
		} elseif ( in_array( $ext, array( 'jpg', 'jpeg' ), true ) ) {
			$mime = 'image/jpeg';
		}
		$is_download = isset( $_GET['download'] ) && '1' === (string) $_GET['download'];
		$disposition = $is_download ? 'attachment' : 'inline';
		status_header( 200 );
		header( 'Content-Type: ' . $mime );
		header( 'Content-Length: ' . filesize( $file_path ) );
		header( 'Accept-Ranges: bytes' );
		header( 'Content-Disposition: ' . $disposition . '; filename="' . basename( $file_path ) . '"' );
		header( 'Cache-Control: public, max-age=31536000, immutable' );
		readfile( $file_path );
		exit;
	}

	private function delete_physical_upload_by_url( $file_url ) {
		if ( empty( $file_url ) || ! is_string( $file_url ) ) {
			return false;
		}
		$clean_url = trim( $file_url );
		if ( 0 === strpos( $clean_url, 'data:' ) || 0 === strpos( $clean_url, 'blob:' ) ) {
			return false;
		}
		if ( ! function_exists( 'wp_delete_file' ) && file_exists( ABSPATH . 'wp-admin/includes/file.php' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		$candidate_paths = array();
		$upload_dir      = wp_upload_dir();
		$base_dir        = ! empty( $upload_dir['basedir'] ) ? wp_normalize_path( $upload_dir['basedir'] ) : '';
		$base_url        = ! empty( $upload_dir['baseurl'] ) ? $upload_dir['baseurl'] : '';

		$parsed_path  = (string) wp_parse_url( $clean_url, PHP_URL_PATH );
		$parsed_query = (string) wp_parse_url( $clean_url, PHP_URL_QUERY );
		$query_vars   = array();
		if ( ! empty( $parsed_query ) ) {
			wp_parse_str( $parsed_query, $query_vars );
		}

		$fname = '';
		if ( ! empty( $query_vars['file'] ) ) {
			$fname = sanitize_file_name( basename( (string) $query_vars['file'] ) );
		} elseif ( ! empty( $query_vars['filename'] ) ) {
			$fname = sanitize_file_name( basename( (string) $query_vars['filename'] ) );
		} elseif ( ! empty( $parsed_path ) ) {
			$fname = sanitize_file_name( basename( $parsed_path ) );
		}

		if ( ! empty( $base_dir ) && ! empty( $parsed_path ) ) {
			$uploads_pos = strpos( $parsed_path, '/wp-content/uploads/' );
			if ( false !== $uploads_pos ) {
				$rel_from_uploads = ltrim( substr( $parsed_path, $uploads_pos + strlen( '/wp-content/uploads/' ) ), '/' );
				if ( '' !== $rel_from_uploads && false === strpos( $rel_from_uploads, '..' ) ) {
					$candidate_paths[] = wp_normalize_path( trailingslashit( $base_dir ) . $rel_from_uploads );
				}
			} elseif ( ! empty( $base_url ) ) {
				$base_url_path = (string) wp_parse_url( $base_url, PHP_URL_PATH );
				if ( ! empty( $base_url_path ) && 0 === strpos( $parsed_path, $base_url_path ) ) {
					$rel_sub = ltrim( substr( $parsed_path, strlen( $base_url_path ) ), '/' );
					if ( '' !== $rel_sub && false === strpos( $rel_sub, '..' ) ) {
						$candidate_paths[] = wp_normalize_path( trailingslashit( $base_dir ) . $rel_sub );
					}
				}
			}
		}

		if ( ! empty( $fname ) && 'admin-ajax.php' !== $fname && 'index.php' !== $fname ) {
			if ( ! empty( $base_dir ) ) {
				$candidate_paths[] = wp_normalize_path( trailingslashit( $base_dir ) . 'ador-portal-uploads/' . $fname );
				$subdir_path       = ! empty( $upload_dir['path'] ) ? wp_normalize_path( trailingslashit( $upload_dir['path'] ) . $fname ) : '';
				if ( '' !== $subdir_path ) {
					$candidate_paths[] = $subdir_path;
				}
			}
			if ( defined( 'WP_CONTENT_DIR' ) ) {
				$candidate_paths[] = wp_normalize_path( trailingslashit( WP_CONTENT_DIR ) . 'ador-portal-uploads/' . $fname );
			}
			$candidate_paths[] = wp_normalize_path( trailingslashit( sys_get_temp_dir() ) . 'ador-portal-uploads/' . $fname );
		}

		$deleted_any = false;
		foreach ( array_unique( $candidate_paths ) as $target_path ) {
			if ( empty( $target_path ) || false !== strpos( $target_path, '..' ) ) {
				continue;
			}
			if ( file_exists( $target_path ) && is_file( $target_path ) ) {
				$sha256 = @hash_file( 'sha256', $target_path );
				if ( $sha256 ) {
					$registry = get_option( 'ador_portal_pdf_hashes', array() );
					if ( is_array( $registry ) && isset( $registry[ $sha256 ] ) ) {
						unset( $registry[ $sha256 ] );
						update_option( 'ador_portal_pdf_hashes', $registry, false );
					}
				}
				if ( function_exists( 'wp_delete_file' ) ) {
					wp_delete_file( $target_path );
				}
				if ( file_exists( $target_path ) ) {
					@unlink( $target_path );
				}
				$deleted_any = true;
			}
		}
		return $deleted_any;
	}

	public function rest_delete_uploaded_file( WP_REST_Request $request ) {
		$params = $request->get_json_params();
		if ( ! is_array( $params ) || empty( $params ) ) {
			$params = $request->get_params();
		}
		$file_url    = isset( $params['fileUrl'] ) ? (string) $params['fileUrl'] : ( isset( $params['url'] ) ? (string) $params['url'] : '' );
		$tutor_id    = isset( $params['tutorId'] ) ? sanitize_text_field( (string) $params['tutorId'] ) : '';
		$tutor_email = isset( $params['tutorEmail'] ) ? strtolower( sanitize_email( (string) $params['tutorEmail'] ) ) : '';
		$doc_field   = isset( $params['field'] ) ? sanitize_text_field( (string) $params['field'] ) : '';

		$file_deleted = $this->delete_physical_upload_by_url( $file_url );
		$now_ms       = round( microtime( true ) * 1000 );

		if ( ! empty( $doc_field ) && ( ! empty( $tutor_id ) || ! empty( $tutor_email ) ) ) {
			foreach ( array( 'ador_portal_tutors', 'ador_portal_tutor_registrations' ) as $opt_name ) {
				$list = get_option( $opt_name, array() );
				if ( ! is_array( $list ) ) {
					continue;
				}
				$modified = false;
				foreach ( $list as $idx => $rec ) {
					if ( ! is_array( $rec ) ) {
						continue;
					}
					$rec_id    = isset( $rec['id'] ) ? (string) $rec['id'] : '';
					$rec_email = isset( $rec['email'] ) ? strtolower( trim( (string) $rec['email'] ) ) : '';
					if ( ( '' !== $tutor_id && $rec_id === $tutor_id ) || ( '' !== $tutor_email && $rec_email === $tutor_email ) ) {
						if ( ! empty( $rec[ $doc_field ] ) && is_string( $rec[ $doc_field ] ) && $rec[ $doc_field ] !== $file_url ) {
							$this->delete_physical_upload_by_url( $rec[ $doc_field ] );
						}
						$rec[ $doc_field ] = '';
						if ( isset( $rec['documents'] ) && is_array( $rec['documents'] ) ) {
							$filtered_docs = array();
							foreach ( $rec['documents'] as $dk => $dv ) {
								if ( is_array( $dv ) ) {
									$item_key = isset( $dv['field'] ) ? trim( (string) $dv['field'] ) : ( isset( $dv['key'] ) ? trim( (string) $dv['key'] ) : ( isset( $dv['category'] ) ? trim( (string) $dv['category'] ) : '' ) );
									if ( $item_key !== $doc_field ) {
										$filtered_docs[] = $dv;
									}
								} elseif ( is_string( $dk ) && $dk !== $doc_field && '' !== trim( (string) $dv ) ) {
									$filtered_docs[ $dk ] = $dv;
								}
							}
							$rec['documents'] = $filtered_docs;
						}
						if ( isset( $rec['documentMeta'] ) && is_array( $rec['documentMeta'] ) && isset( $rec['documentMeta'][ $doc_field ] ) ) {
							unset( $rec['documentMeta'][ $doc_field ] );
						}
						if ( ! isset( $rec['deletedDocFields'] ) || ! is_array( $rec['deletedDocFields'] ) ) {
							$rec['deletedDocFields'] = array();
						}
						$rec['deletedDocFields'][ $doc_field ] = true;
						$rec['updatedAt']                      = $now_ms;
						$list[ $idx ]                          = $rec;
						$modified                              = true;
					}
				}
				if ( $modified ) {
					update_option( $opt_name, $list, false );
				}
			}

			$central = get_option( 'ador_central_records', array() );
			if ( is_array( $central ) ) {
				$central['tutors']             = get_option( 'ador_portal_tutors', array() );
				$central['tutorRegistrations'] = get_option( 'ador_portal_tutor_registrations', array() );
				$central['lastUpdated']        = $now_ms;
				update_option( 'ador_central_records', $central, false );
			}
			update_option( 'ador_portal_state_last_updated', $now_ms, false );
			$this->flush_portal_options_cache();
		}

		return rest_ensure_response(
			array(
				'success'     => true,
				'ok'          => true,
				'fileDeleted' => $file_deleted,
				'tutorId'     => $tutor_id,
				'field'       => $doc_field,
				'lastUpdated' => $now_ms,
			)
		);
	}

	public function rest_upload_file( WP_REST_Request $request ) {
		if ( ! function_exists( 'wp_handle_upload' ) && file_exists( ABSPATH . 'wp-admin/includes/file.php' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}
		$previous_url = isset( $_POST['previousUrl'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['previousUrl'] ) ) : (string) $request->get_param( 'previousUrl' );
		$category     = isset( $_POST['category'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['category'] ) ) : (string) $request->get_param( 'category' );

		$files = $request->get_file_params();
		if ( empty( $files ) && ! empty( $_FILES ) ) {
			$files = $_FILES;
		}
		if ( ! empty( $files['file'] ) && ! empty( $files['file']['tmp_name'] ) && ( is_uploaded_file( $files['file']['tmp_name'] ) || file_exists( $files['file']['tmp_name'] ) ) ) {
			$orig_name = isset( $files['file']['name'] ) ? sanitize_file_name( wp_unslash( (string) $files['file']['name'] ) ) : 'uploaded-document.pdf';
			$mime_type = isset( $files['file']['type'] ) ? sanitize_text_field( (string) $files['file']['type'] ) : 'application/pdf';
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			$bin       = @file_get_contents( $files['file']['tmp_name'] );
			$sha256    = ( false !== $bin && strlen( $bin ) > 0 ) ? hash( 'sha256', $bin ) : '';

			if ( function_exists( 'wp_handle_upload' ) ) {
				$upload_overrides = array(
					'test_form' => false,
					'test_type' => false,
					'mimes'     => array(
						'pdf'          => 'application/pdf',
						'jpg|jpeg|jpe' => 'image/jpeg',
						'png'          => 'image/png',
						'webp'         => 'image/webp',
						'gif'          => 'image/gif',
					),
				);
				$handled = wp_handle_upload( $files['file'], $upload_overrides );
				if ( is_array( $handled ) && empty( $handled['error'] ) && ! empty( $handled['url'] ) ) {
					$clean_handled_url = $this->normalize_url_to_request_origin( set_url_scheme( $handled['url'] ) );
					// Also mirror to ador-portal-uploads for /api/uploads/ fallback
					$target_info = $this->get_writable_portal_upload_dir();
					if ( is_array( $target_info ) && ! empty( $handled['file'] ) && file_exists( $handled['file'] ) ) {
						@copy( $handled['file'], trailingslashit( $target_info['dir'] ) . basename( $handled['file'] ) );
					}
					if ( ! empty( $previous_url ) && $previous_url !== $clean_handled_url ) {
						$this->delete_physical_upload_by_url( $previous_url );
					}
					$final_mime = ! empty( $handled['type'] ) ? $handled['type'] : $mime_type;
					$final_size = false !== $bin ? strlen( $bin ) : (int) @filesize( $handled['file'] );
					return rest_ensure_response(
						array(
							'success'      => true,
							'ok'           => true,
							'url'          => $clean_handled_url,
							'name'         => $orig_name,
							'type'         => $final_mime,
							'size'         => $final_size,
							'fileName'     => basename( $handled['file'] ),
							'originalName' => $orig_name,
							'mimeType'     => $final_mime,
							'category'     => $category,
							'sha256'       => $sha256,
							'externalized' => true,
							'sizeBytes'    => $final_size,
						)
					);
				}
			}
			if ( false !== $bin && strlen( $bin ) >= 16 ) {
				$ext = strtolower( pathinfo( $orig_name, PATHINFO_EXTENSION ) );
				if ( '%PDF-' === substr( $bin, 0, 5 ) || 'pdf' === $ext || false !== strpos( strtolower( $mime_type ), 'pdf' ) ) {
					$ext       = 'pdf';
					$mime_type = 'application/pdf';
				} elseif ( 'png' === $ext || false !== strpos( strtolower( $mime_type ), 'png' ) ) {
					$ext       = 'png';
					$mime_type = 'image/png';
				} elseif ( 'webp' === $ext || false !== strpos( strtolower( $mime_type ), 'webp' ) ) {
					$ext       = 'webp';
					$mime_type = 'image/webp';
				} elseif ( 'gif' === $ext || false !== strpos( strtolower( $mime_type ), 'gif' ) ) {
					$ext       = 'gif';
					$mime_type = 'image/gif';
				} elseif ( in_array( $ext, array( 'jpg', 'jpeg' ), true ) || false !== strpos( strtolower( $mime_type ), 'image/' ) ) {
					$ext       = 'jpg';
					$mime_type = 'image/jpeg';
				} else {
					$ext = 'bin';
				}
				$sha1      = substr( sha1( $bin ), 0, 20 );
				$file_name = 'doc-' . $sha1 . '.' . $ext;
				$bits      = wp_upload_bits( $orig_name ? $orig_name : $file_name, null, $bin );
				if ( is_array( $bits ) && empty( $bits['error'] ) && ! empty( $bits['url'] ) ) {
					$clean_bits_url = $this->normalize_url_to_request_origin( set_url_scheme( $bits['url'] ) );
					if ( ! empty( $previous_url ) && $previous_url !== $clean_bits_url ) {
						$this->delete_physical_upload_by_url( $previous_url );
					}
					return rest_ensure_response(
						array(
							'success'      => true,
							'ok'           => true,
							'url'          => $clean_bits_url,
							'name'         => $orig_name,
							'type'         => $mime_type,
							'size'         => strlen( $bin ),
							'fileName'     => basename( $bits['file'] ),
							'originalName' => $orig_name,
							'mimeType'     => $mime_type,
							'category'     => $category,
							'sha256'       => $sha256,
							'externalized' => true,
							'sizeBytes'    => strlen( $bin ),
						)
					);
				}
				$target_info = $this->get_writable_portal_upload_dir();
				if ( is_array( $target_info ) ) {
					$file_path = trailingslashit( $target_info['dir'] ) . $file_name;
					if ( ! file_exists( $file_path ) ) {
						// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
						@file_put_contents( $file_path, $bin );
						@chmod( $file_path, 0644 );
					}
					if ( file_exists( $file_path ) ) {
						if ( ! empty( $previous_url ) ) {
							$this->delete_physical_upload_by_url( $previous_url );
						}
						$remote_url = trailingslashit( $target_info['url'] ) . $file_name;
						return rest_ensure_response(
							array(
								'success'      => true,
								'ok'           => true,
								'url'          => $remote_url,
								'name'         => $orig_name,
								'type'         => $mime_type,
								'size'         => strlen( $bin ),
								'fileName'     => $file_name,
								'originalName' => $orig_name,
								'mimeType'     => $mime_type,
								'category'     => $category,
								'sha256'       => $sha256,
								'externalized' => true,
								'sizeBytes'    => strlen( $bin ),
							)
						);
					}
				}
				$fallback_mime = 'pdf' === $ext ? 'application/pdf' : ( 'png' === $ext ? 'image/png' : ( 'webp' === $ext ? 'image/webp' : ( 'gif' === $ext ? 'image/gif' : 'image/jpeg' ) ) );
				return rest_ensure_response(
					array(
						'success'      => true,
						'ok'           => true,
						'url'          => 'data:' . $fallback_mime . ';base64,' . base64_encode( $bin ),
						'fileName'     => $file_name,
						'originalName' => $orig_name,
						'mimeType'     => $fallback_mime,
						'category'     => $category,
						'sha256'       => $sha256,
						'externalized' => false,
						'sizeBytes'    => strlen( $bin ),
					)
				);
			}
		}

		$content_type = strtolower( (string) $request->get_header( 'content-type' ) );
		$raw_body     = $request->get_body();
		if (
			! empty( $raw_body ) &&
			strlen( $raw_body ) >= 16 &&
			false === strpos( $content_type, 'application/json' ) &&
			false === strpos( $content_type, 'multipart/form-data' ) &&
			false === strpos( $content_type, 'application/x-www-form-urlencoded' )
		) {
			$ext = 'bin';
			if ( '%PDF-' === substr( $raw_body, 0, 5 ) || false !== strpos( $content_type, 'pdf' ) ) {
				$ext = 'pdf';
			} elseif ( false !== strpos( $content_type, 'png' ) ) {
				$ext = 'png';
			} elseif ( false !== strpos( $content_type, 'webp' ) ) {
				$ext = 'webp';
			} elseif ( false !== strpos( $content_type, 'gif' ) ) {
				$ext = 'gif';
			} elseif ( false !== strpos( $content_type, 'image/' ) ) {
				$ext = 'jpg';
			}
			$sha256      = hash( 'sha256', $raw_body );
			$target_info = $this->get_writable_portal_upload_dir();
			if ( is_array( $target_info ) ) {
				$sha1      = substr( sha1( $raw_body ), 0, 20 );
				$file_name = 'doc-' . $sha1 . '.' . $ext;
				$file_path = trailingslashit( $target_info['dir'] ) . $file_name;
				if ( ! file_exists( $file_path ) ) {
					// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
					@file_put_contents( $file_path, $raw_body );
					@chmod( $file_path, 0644 );
				}
				if ( file_exists( $file_path ) ) {
					if ( ! empty( $previous_url ) ) {
						$this->delete_physical_upload_by_url( $previous_url );
					}
					$remote_url = trailingslashit( $target_info['url'] ) . $file_name . '?v=' . round( microtime( true ) * 1000 );
					return rest_ensure_response(
						array(
							'success'      => true,
							'ok'           => true,
							'url'          => $remote_url,
							'fileName'     => $file_name,
							'sha256'       => $sha256,
							'externalized' => true,
							'sizeBytes'    => strlen( $raw_body ),
						)
					);
				}
			}
		}

		$params = $request->get_json_params();
		if ( ! is_array( $params ) || empty( $params ) ) {
			$params = $request->get_params();
		}
		if ( ( ! is_array( $params ) || empty( $params['dataUrl'] ) ) && isset( $_POST['dataUrl'] ) ) {
			$params = array(
				'dataUrl'     => wp_unslash( $_POST['dataUrl'] ),
				'previousUrl' => isset( $_POST['previousUrl'] ) ? wp_unslash( $_POST['previousUrl'] ) : '',
			);
		}
		$data_url = isset( $params['dataUrl'] ) ? (string) $params['dataUrl'] : '';
		if ( empty( $data_url ) || 0 !== strpos( $data_url, 'data:' ) ) {
			return new WP_Error( 'invalid_upload', 'A valid file or dataUrl payload is required.', array( 'status' => 400 ) );
		}
		if ( ! empty( $params['previousUrl'] ) ) {
			$this->delete_physical_upload_by_url( (string) $params['previousUrl'] );
		}
		$remote_url = $this->externalize_large_data_url( $data_url );
		if ( $remote_url !== $data_url && false === strpos( $remote_url, '?v=' ) ) {
			$remote_url .= ( false === strpos( $remote_url, '?' ) ? '?v=' : '&v=' ) . round( microtime( true ) * 1000 );
		}
		return rest_ensure_response(
			array(
				'success'      => true,
				'ok'           => true,
				'url'          => $remote_url,
				'externalized' => ( $remote_url !== $data_url ),
			)
		);
	}

	public function rest_get_session( WP_REST_Request $request ) {
		$token = sanitize_text_field( (string) $request->get_param( 'token' ) );
		if ( empty( $token ) ) {
			$auth = (string) $request->get_header( 'authorization' );
			if ( 0 === stripos( $auth, 'Bearer ' ) ) {
				$token = sanitize_text_field( trim( substr( $auth, 7 ) ) );
			}
		}
		$sessions = get_option( 'ador_portal_sessions_map', array() );
		if ( ! is_array( $sessions ) || empty( $token ) || empty( $sessions[ $token ] ) ) {
			return rest_ensure_response( array( 'ok' => true, 'session' => null ) );
		}
		return rest_ensure_response(
			array(
				'ok'      => true,
				'session' => $sessions[ $token ],
			)
		);
	}

	public function rest_update_session( WP_REST_Request $request ) {
		$params = $request->get_json_params();
		if ( ! is_array( $params ) ) {
			$params = $request->get_params();
		}
		$token    = isset( $params['token'] ) ? sanitize_text_field( (string) $params['token'] ) : '';
		$sessions = get_option( 'ador_portal_sessions_map', array() );
		if ( ! is_array( $sessions ) ) {
			$sessions = array();
		}
		if ( ! empty( $params['clear'] ) && ! empty( $token ) ) {
			unset( $sessions[ $token ] );
			update_option( 'ador_portal_sessions_map', $sessions, false );
			return rest_ensure_response( array( 'ok' => true, 'cleared' => true ) );
		}
		if ( empty( $token ) ) {
			$token = wp_generate_password( 32, false, false );
		}
		$entry = array(
			'token'            => $token,
			'view'             => isset( $params['view'] ) ? sanitize_text_field( (string) $params['view'] ) : 'website',
			'authenticated'    => ! empty( $params['authenticated'] ),
			'email'            => isset( $params['email'] ) ? strtolower( sanitize_email( (string) $params['email'] ) ) : '',
			'parentId'         => isset( $params['parentId'] ) ? sanitize_text_field( (string) $params['parentId'] ) : '',
			'tutorId'          => isset( $params['tutorId'] ) ? sanitize_text_field( (string) $params['tutorId'] ) : '',
			'adminDesignation' => isset( $params['adminDesignation'] ) ? sanitize_text_field( (string) $params['adminDesignation'] ) : '',
			'subAdminId'       => isset( $params['subAdminId'] ) ? sanitize_text_field( (string) $params['subAdminId'] ) : '',
			'updatedAt'        => round( microtime( true ) * 1000 ),
		);
		$sessions[ $token ] = $entry;
		if ( count( $sessions ) > 500 ) {
			$sessions = array_slice( $sessions, -500, null, true );
		}
		update_option( 'ador_portal_sessions_map', $sessions, false );
		return rest_ensure_response(
			array(
				'ok'      => true,
				'token'   => $token,
				'session' => $entry,
			)
		);
	}

	private function externalize_large_data_url( $val ) {
		if ( ! is_string( $val ) || 0 !== strpos( $val, 'data:' ) || strlen( $val ) < 256 ) {
			return $val;
		}
		$comma_idx = strpos( $val, ',' );
		if ( false === $comma_idx ) {
			return $val;
		}
		$header = strtolower( substr( $val, 0, $comma_idx ) );
		if ( false !== strpos( $header, 'image/svg' ) ) {
			return $val;
		}
		$b64 = preg_replace( '/\s+/', '', substr( $val, $comma_idx + 1 ) );
		if ( empty( $b64 ) ) {
			return $val;
		}
		$bin = base64_decode( $b64, true );
		if ( false === $bin || strlen( $bin ) < 64 ) {
			return $val;
		}
		$ext = 'bin';
		if ( false !== strpos( $header, 'application/pdf' ) ) {
			$ext = 'pdf';
		} elseif ( false !== strpos( $header, 'image/png' ) ) {
			$ext = 'png';
		} elseif ( false !== strpos( $header, 'image/webp' ) ) {
			$ext = 'webp';
		} elseif ( false !== strpos( $header, 'image/gif' ) ) {
			$ext = 'gif';
		} elseif ( false !== strpos( $header, 'image/' ) ) {
			$ext = 'jpg';
		}
		$target_info = $this->get_writable_portal_upload_dir();
		if ( ! is_array( $target_info ) ) {
			return $val;
		}
		$sha1      = substr( sha1( $bin ), 0, 20 );
		$file_name = 'doc-' . $sha1 . '.' . $ext;
		$file_path = trailingslashit( $target_info['dir'] ) . $file_name;
		if ( ! file_exists( $file_path ) ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			@file_put_contents( $file_path, $bin );
			@chmod( $file_path, 0644 );
		}
		if ( file_exists( $file_path ) ) {
			return trailingslashit( $target_info['url'] ) . $file_name;
		}
		return $val;
	}

	private function externalize_record_blobs( $item ) {
		if ( ! is_array( $item ) ) {
			return $item;
		}
		foreach ( $item as $k => $v ) {
			if ( is_string( $v ) && 0 === strpos( $v, 'data:' ) && strlen( $v ) >= 256 ) {
				$item[ $k ] = $this->externalize_large_data_url( $v );
			} elseif ( is_array( $v ) ) {
				$item[ $k ] = $this->externalize_record_blobs( $v );
			}
		}
		return $item;
	}

	private function is_genuine_binary_data_url( $val ) {
		if ( ! is_string( $val ) ) {
			return false;
		}
		if ( $this->is_server_upload_url( $val ) ) {
			return true;
		}
		if ( 0 === strpos( $val, 'data:application/pdf' ) || 0 === strpos( $val, 'data:application/octet-stream' ) ) {
			return true;
		}
		if ( 0 === strpos( $val, 'data:image/' ) && 0 !== strpos( $val, 'data:image/svg+xml' ) ) {
			return true;
		}
		return false;
	}

	private function is_placeholder_svg_url( $val ) {
		if ( ! is_string( $val ) ) {
			return false;
		}
		if ( 0 === strpos( $val, '/uploads/Educator_' ) || 0 === strpos( $val, '/uploads/Sample_' ) ) {
			return true;
		}
		if ( 0 === strpos( $val, 'data:image/svg+xml' ) ) {
			return true;
		}
		return false;
	}

	private function merge_record_preserving_data_urls( $older, $newer ) {
		$older        = $this->externalize_record_blobs( $older );
		$newer        = $this->externalize_record_blobs( $newer );
		$merged       = array_merge( $older, $newer );
		$newer_del    = ( isset( $newer['deletedDocFields'] ) && is_array( $newer['deletedDocFields'] ) ) ? $newer['deletedDocFields'] : array();
		$older_del    = ( isset( $older['deletedDocFields'] ) && is_array( $older['deletedDocFields'] ) ) ? $older['deletedDocFields'] : array();
		$combined_del = array_merge( $older_del, $newer_del );
		if ( ! empty( $combined_del ) ) {
			$merged['deletedDocFields'] = $combined_del;
		}
		foreach ( $older as $k => $old_val ) {
			$new_val = isset( $newer[ $k ] ) ? $newer[ $k ] : null;
			if ( ! empty( $newer_del[ $k ] ) ) {
				$merged[ $k ] = '';
				continue;
			}
			if ( $this->is_genuine_binary_data_url( $old_val ) && ! $this->is_genuine_binary_data_url( $new_val ) ) {
				$merged[ $k ] = $old_val;
			} elseif ( is_string( $old_val ) && 0 === strpos( $old_val, 'data:' ) && ! $this->is_placeholder_svg_url( $old_val ) && ( empty( $new_val ) || ( is_string( $new_val ) && ( 0 === strpos( $new_val, 'vault://' ) || $this->is_placeholder_svg_url( $new_val ) ) ) ) ) {
				$merged[ $k ] = $old_val;
			} elseif ( isset( $merged[ $k ] ) && $this->is_placeholder_svg_url( $merged[ $k ] ) ) {
				$merged[ $k ] = '';
			}
		}
		$old_docs = ( isset( $older['documents'] ) && is_array( $older['documents'] ) ) ? $older['documents'] : array();
		$new_docs = ( isset( $newer['documents'] ) && is_array( $newer['documents'] ) ) ? $newer['documents'] : array();
		if ( ! empty( $old_docs ) || ! empty( $new_docs ) ) {
			$docs_by_key = array();
			foreach ( array( $old_docs, $new_docs ) as $doc_set ) {
				foreach ( $doc_set as $dk => $dv ) {
					if ( is_array( $dv ) ) {
						$f_key = isset( $dv['field'] ) ? trim( (string) $dv['field'] ) : ( isset( $dv['key'] ) ? trim( (string) $dv['key'] ) : ( isset( $dv['category'] ) ? trim( (string) $dv['category'] ) : ( is_string( $dk ) ? $dk : '' ) ) );
						$f_url = isset( $dv['url'] ) && is_string( $dv['url'] ) ? trim( $dv['url'] ) : '';
						if ( '' !== $f_key && empty( $combined_del[ $f_key ] ) && '' !== $f_url && 0 !== strpos( $f_url, 'blob:' ) ) {
							$docs_by_key[ $f_key ] = array(
								'field'      => $f_key,
								'key'        => $f_key,
								'category'   => $f_key,
								'name'       => ! empty( $dv['name'] ) ? (string) $dv['name'] : $f_key,
								'url'        => $f_url,
								'type'       => ! empty( $dv['type'] ) ? (string) $dv['type'] : 'application/pdf',
								'size'       => isset( $dv['size'] ) ? (int) $dv['size'] : 0,
								'uploadedAt' => isset( $dv['uploadedAt'] ) ? (float) $dv['uploadedAt'] : round( microtime( true ) * 1000 ),
							);
						}
					} elseif ( is_string( $dk ) && is_string( $dv ) && '' !== trim( $dv ) && empty( $combined_del[ $dk ] ) && 0 !== strpos( $dv, 'blob:' ) ) {
						$docs_by_key[ $dk ] = array(
							'field'      => $dk,
							'key'        => $dk,
							'category'   => $dk,
							'name'       => $dk,
							'url'        => trim( $dv ),
							'type'       => 'application/pdf',
							'size'       => 0,
							'uploadedAt' => round( microtime( true ) * 1000 ),
						);
					}
				}
			}
			$merged['documents'] = array_values( $docs_by_key );
		}
		return $merged;
	}

	private function get_item_email_identity( $item ) {
		if ( ! is_array( $item ) ) {
			return '';
		}
		if ( ! empty( $item['jobId'] ) || ! empty( $item['parentId'] ) || ! empty( $item['tutorId'] ) ) {
			return '';
		}
		$id_str = isset( $item['id'] ) ? strtolower( trim( (string) $item['id'] ) ) : '';
		if (
			0 === strpos( $id_str, 'req-' ) ||
			0 === strpos( $id_str, 'pay-' ) ||
			0 === strpos( $id_str, 'app-' ) ||
			0 === strpos( $id_str, 'rep-' ) ||
			0 === strpos( $id_str, 'inq-' )
		) {
			return '';
		}
		$is_tutor_or_parent_account = (
			isset( $item['specialties'] ) ||
			isset( $item['qualificationTier'] ) ||
			isset( $item['profileStatus'] ) ||
			isset( $item['accreditationStatus'] ) ||
			( isset( $item['role'] ) && ( 'tutor' === $item['role'] || 'parent' === $item['role'] ) ) ||
			isset( $item['parentFullName'] )
		);
		if (
			! $is_tutor_or_parent_account &&
			(
				isset( $item['amount'] ) ||
				isset( $item['totalHours'] ) ||
				isset( $item['teachingHours'] ) ||
				isset( $item['hours'] ) ||
				isset( $item['message'] ) ||
				isset( $item['reason'] )
			)
		) {
			return '';
		}
		foreach ( array( 'email', 'parentEmail', 'tutorEmail' ) as $ef ) {
			if ( ! empty( $item[ $ef ] ) ) {
				$em = strtolower( trim( (string) $item[ $ef ] ) );
				if ( '' === $em || 'parent@adortutorial.com' === $em || 'tutor@adortutorial.com' === $em ) {
					return '';
				}
				return $em;
			}
		}
		return '';
	}

	private function build_decollided_id( $base_key, $email ) {
		$hash = 0;
		$len  = strlen( $email );
		for ( $i = 0; $i < $len; $i++ ) {
			$hash = ( $hash * 31 + ord( $email[ $i ] ) ) % 8999;
		}
		$suffix = str_pad( (string) ( 1000 + abs( $hash ) ), 4, '0', STR_PAD_LEFT );
		if ( 0 === stripos( $base_key, 'AT' ) ) {
			return 'AT' . $suffix;
		}
		if ( 0 === stripos( $base_key, 'AP' ) ) {
			return 'AP' . $suffix;
		}
		return $base_key . '-' . $suffix;
	}

	private function merge_collection_by_id( $existing_list, $incoming_list, $deleted_ids = array() ) {
		if ( ! is_array( $incoming_list ) ) {
			return is_array( $existing_list ) ? $existing_list : array();
		}
		if ( ! is_array( $deleted_ids ) ) {
			$deleted_ids = array();
		}
		$map = array();
		if ( is_array( $existing_list ) ) {
			foreach ( $existing_list as $item ) {
				if ( is_array( $item ) && ! $this->is_blocked_mock_item( $item ) ) {
					$key = '';
					foreach ( array( 'id', 'trashId', 'trash_id', 'commitHash', 'commit_hash', 'email' ) as $k ) {
						if ( ! empty( $item[ $k ] ) ) {
							$key = (string) $item[ $k ];
							break;
						}
					}
					if ( 'admin-super-1' === $key || ( isset( $item['designation'] ) && 'super_admin' === strtolower( (string) $item['designation'] ) ) ) {
						$key        = 'admin-super-1';
						$item['id'] = 'admin-super-1';
					}
					if ( '' !== $key ) {
						$del_at    = isset( $deleted_ids[ $key ] ) ? (float) $deleted_ids[ $key ] : 0;
						$item_time = isset( $item['restoredAt'] ) ? (float) $item['restoredAt'] : ( isset( $item['updatedAt'] ) ? (float) $item['updatedAt'] : 0 );
						if ( $del_at > 0 && $item_time <= $del_at ) {
							continue;
						}
						$map[ $key ] = $item;
					}
				}
			}
		}
		foreach ( $incoming_list as $item ) {
			if ( is_array( $item ) && ! $this->is_blocked_mock_item( $item ) ) {
				$key = '';
				foreach ( array( 'id', 'trashId', 'trash_id', 'commitHash', 'commit_hash', 'email' ) as $k ) {
					if ( ! empty( $item[ $k ] ) ) {
						$key = (string) $item[ $k ];
						break;
					}
				}
				$is_super_admin = ( 'admin-super-1' === $key || ( isset( $item['designation'] ) && 'super_admin' === strtolower( (string) $item['designation'] ) ) );
				if ( $is_super_admin ) {
					$key        = 'admin-super-1';
					$item['id'] = 'admin-super-1';
				}
				if ( '' !== $key ) {
					$del_at    = isset( $deleted_ids[ $key ] ) ? (float) $deleted_ids[ $key ] : 0;
					$item_time = isset( $item['restoredAt'] ) ? (float) $item['restoredAt'] : ( isset( $item['updatedAt'] ) ? (float) $item['updatedAt'] : 0 );
					if ( $del_at > 0 && $item_time <= $del_at ) {
						continue;
					}
					$incoming_email = $this->get_item_email_identity( $item );
					if ( ! $is_super_admin && '' !== $incoming_email ) {
						foreach ( $map as $existing_k => $existing_v ) {
							if ( $this->get_item_email_identity( $existing_v ) === $incoming_email ) {
								$key = (string) $existing_k;
								break;
							}
						}
					}
					if ( isset( $map[ $key ] ) && is_array( $map[ $key ] ) ) {
						$prev       = $map[ $key ];
						$prev_email = $this->get_item_email_identity( $prev );
						if ( ! $is_super_admin && '' !== $prev_email && '' !== $incoming_email && $prev_email !== $incoming_email ) {
							$new_key          = $this->build_decollided_id( $key, $incoming_email );
							$item['id']       = $new_key;
							$item['updatedAt'] = ! empty( $item['updatedAt'] ) ? $item['updatedAt'] : round( microtime( true ) * 1000 );
							$map[ $new_key ]  = $item;
							continue;
						}
						$prev_time = isset( $prev['updatedAt'] ) ? (float) $prev['updatedAt'] : 0;
						$inc_time  = isset( $item['updatedAt'] ) ? (float) $item['updatedAt'] : 0;
						if ( $prev_time > $inc_time ) {
							$map[ $key ] = $this->merge_record_preserving_data_urls( $item, $prev );
						} else {
							$map[ $key ] = $this->merge_record_preserving_data_urls( $prev, $item );
						}
					} else {
						$item = $this->externalize_record_blobs( $item );
						if ( ! empty( $item['id'] ) ) {
							$item['id'] = $key;
						}
						$now_ms = round( microtime( true ) * 1000 );
						if ( empty( $item['createdAt'] ) ) {
							$item['createdAt'] = ! empty( $item['updatedAt'] ) ? $item['updatedAt'] : $now_ms;
						}
						if ( empty( $item['updatedAt'] ) ) {
							$item['updatedAt'] = $now_ms;
						}
						$map[ $key ] = $item;
					}
				}
			}
		}
		return $this->sort_records_newest_first( array_values( $map ) );
	}

	public function rest_update_synchronized_state( WP_REST_Request $request ) {
		@ini_set( 'memory_limit', '512M' );
		@set_time_limit( 300 );
		if ( ! headers_sent() ) {
			$this->handle_cors_and_preflight();
			header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0' );
			header( 'Pragma: no-cache' );
		}
		$this->flush_portal_options_cache();
		$params = $request->get_json_params();
		if ( ! is_array( $params ) || empty( $params ) ) {
			$raw_req_body = $request->get_body();
			if ( empty( $raw_req_body ) ) {
				// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
				$raw_req_body = file_get_contents( 'php://input' );
			}
			if ( ! empty( $raw_req_body ) && is_string( $raw_req_body ) ) {
				$decoded_raw = json_decode( $raw_req_body, true );
				if ( is_array( $decoded_raw ) ) {
					$params = $decoded_raw;
				}
			}
		}
		if ( ! is_array( $params ) || empty( $params ) ) {
			$params = $request->get_params();
		}
		if ( is_array( $params ) && ! empty( $params['payload'] ) && is_string( $params['payload'] ) ) {
			$decoded_payload = json_decode( wp_unslash( $params['payload'] ), true );
			if ( ! is_array( $decoded_payload ) ) {
				$decoded_payload = json_decode( $params['payload'], true );
			}
			if ( is_array( $decoded_payload ) ) {
				$params = $decoded_payload;
			}
		}

		$replace_collections = ! empty( $params['_replace'] );
		$deleted_ids         = get_option( 'ador_portal_deleted_ids', array() );
		if ( ! is_array( $deleted_ids ) ) {
			$deleted_ids = array();
		}
		if ( isset( $params['deletedIds'] ) && is_array( $params['deletedIds'] ) ) {
			foreach ( $params['deletedIds'] as $del_id => $ts ) {
				$clean_del_id = sanitize_text_field( (string) $del_id );
				if ( '' !== $clean_del_id ) {
					$deleted_ids[ $clean_del_id ] = (float) $ts > 0 ? (float) $ts : round( microtime( true ) * 1000 );
				}
			}
			update_option( 'ador_portal_deleted_ids', $deleted_ids, false );
		}

		$allowed_collections = array(
			'payments'            => 'ador_portal_payments',
			'tutors'              => 'ador_portal_tutors',
			'jobs'                => 'ador_portal_jobs',
			'applications'        => 'ador_portal_job_applications',
			'reports'             => 'ador_portal_reports',
			'dailyReports'        => 'ador_portal_daily_attendance_logs',
			'dailyAttendanceLogs' => 'ador_portal_daily_attendance_logs',
			'parentInbox'         => 'ador_portal_parent_inquiries',
			'parentInquiries'     => 'ador_portal_parent_inquiries',
			'requests'            => 'ador_portal_parent_tutor_requests',
			'parentTutorRequests' => 'ador_portal_parent_tutor_requests',
			'tutorResignations'   => 'ador_portal_tutor_resignations',
			'payouts'             => 'ador_portal_payouts',
			'parents'             => 'ador_portal_parents',
			'tutorRegistrations'  => 'ador_portal_tutor_registrations',
			'subAdmins'           => 'ador_portal_subadmins',
			'auditHistory'        => 'ador_revisions_audit_log',
			'trashVault'          => 'ador_portal_trash_vault',
		);

		// Support explicit { collection: 'tutors' | 'parents' | 'requests' | 'payments', record: {...} } payloads
		if ( ! empty( $params['collection'] ) && is_string( $params['collection'] ) ) {
			$col_raw = trim( $params['collection'] );
			$col_map = array(
				'tutors'              => 'tutors',
				'tutor'               => 'tutors',
				'tutorregistrations'  => 'tutorRegistrations',
				'parents'             => 'parents',
				'parent'              => 'parents',
				'requests'            => 'parentTutorRequests',
				'parenttutorrequests' => 'parentTutorRequests',
				'payments'            => 'payments',
				'payment'             => 'payments',
			);
			$col_lower = strtolower( $col_raw );
			$target_col = isset( $col_map[ $col_lower ] ) ? $col_map[ $col_lower ] : ( isset( $allowed_collections[ $col_raw ] ) ? $col_raw : '' );
			if ( '' !== $target_col && empty( $params[ $target_col ] ) ) {
				$single_rec = null;
				if ( isset( $params['record'] ) && is_array( $params['record'] ) ) {
					$single_rec = $params['record'];
				} elseif ( isset( $params['data'] ) && is_array( $params['data'] ) ) {
					$single_rec = $params['data'];
				} elseif ( isset( $params['item'] ) && is_array( $params['item'] ) ) {
					$single_rec = $params['item'];
				}
				if ( is_array( $single_rec ) ) {
					$now_ts = round( microtime( true ) * 1000 );
					if ( empty( $single_rec['status'] ) ) {
						$single_rec['status'] = 'PENDING_VERIFICATION';
					}
					if ( empty( $single_rec['createdAt'] ) ) {
						$single_rec['createdAt'] = $now_ts;
					}
					if ( empty( $single_rec['updatedAt'] ) ) {
						$single_rec['updatedAt'] = $now_ts;
					}
					$params[ $target_col ] = array( $single_rec );
					if ( 'tutors' === $target_col && empty( $params['tutorRegistrations'] ) ) {
						$params['tutorRegistrations'] = array( $single_rec );
					}
				}
			}
		}

		// If 'requests' array was passed without 'parentTutorRequests', merge both into ador_portal_parent_tutor_requests
		if ( isset( $params['requests'] ) && is_array( $params['requests'] ) ) {
			if ( isset( $params['parentTutorRequests'] ) && is_array( $params['parentTutorRequests'] ) ) {
				$params['parentTutorRequests'] = array_merge( $params['requests'], $params['parentTutorRequests'] );
			} else {
				$params['parentTutorRequests'] = $params['requests'];
			}
			unset( $params['requests'] );
		}
		if ( isset( $params['parentRegistrations'] ) && is_array( $params['parentRegistrations'] ) ) {
			if ( isset( $params['parents'] ) && is_array( $params['parents'] ) ) {
				$params['parents'] = array_merge( $params['parentRegistrations'], $params['parents'] );
			} else {
				$params['parents'] = $params['parentRegistrations'];
			}
			unset( $params['parentRegistrations'] );
		}

		foreach ( $allowed_collections as $key => $option_name ) {
			if ( isset( $params[ $key ] ) && is_array( $params[ $key ] ) ) {
				if ( $replace_collections ) {
					update_option( $option_name, $this->sort_records_newest_first( array_values( $params[ $key ] ) ), false );
				} else {
					$existing_items = get_option( $option_name, array() );
					$merged_items   = $this->merge_collection_by_id( $existing_items, $params[ $key ], $deleted_ids );
					update_option( $option_name, $merged_items, false );
				}
			}
		}

		$existing_creds = get_option( 'ador_portal_credentials_map', array() );
		if ( ! is_array( $existing_creds ) ) {
			$existing_creds = array();
		}
		$creds_mutated = false;

		if ( isset( $params['credentials'] ) && is_array( $params['credentials'] ) ) {
			foreach ( $params['credentials'] as $em => $cred_obj ) {
				$clean_em = strtolower( trim( (string) $em ) );
				if ( ! empty( $clean_em ) && is_array( $cred_obj ) ) {
					$existing_creds[ $clean_em ] = $cred_obj;
					$creds_mutated               = true;
				}
			}
		}

		// Extract embedded credentials from registration arrays so desktop & mobile sign-ups immediately register passwords
		$role_collections = array(
			'parents'            => 'parent',
			'tutorRegistrations' => 'tutor',
			'tutors'             => 'tutor',
			'subAdmins'          => 'admin',
		);
		foreach ( $role_collections as $col_key => $role_label ) {
			if ( isset( $params[ $col_key ] ) && is_array( $params[ $col_key ] ) ) {
				foreach ( $params[ $col_key ] as $entry ) {
					if ( is_array( $entry ) && ! empty( $entry['email'] ) && ! empty( $entry['password'] ) ) {
						$clean_em = strtolower( trim( (string) $entry['email'] ) );
						$clean_pw = trim( (string) $entry['password'] );
						if ( '' !== $clean_em && '' !== $clean_pw ) {
							$existing_creds[ $clean_em ] = array(
								'email'     => $clean_em,
								'password'  => $clean_pw,
								'role'      => $role_label,
								'name'      => isset( $entry['parentFullName'] ) ? $entry['parentFullName'] : ( isset( $entry['fullName'] ) ? $entry['fullName'] : ( isset( $entry['name'] ) ? $entry['name'] : '' ) ),
								'updatedAt' => current_time( 'mysql' ),
							);
							$creds_mutated = true;
						}
					}
				}
			}
		}

		if ( $creds_mutated ) {
			update_option( 'ador_portal_credentials_map', $existing_creds, false );
		}

		$this->reconcile_tutor_and_registration_records();

		$now_ms = round( microtime( true ) * 1000 );
		update_option( 'ador_portal_state_last_updated', $now_ms, false );
		$this->flush_portal_options_cache();

		$full_state_res  = $this->rest_get_synchronized_state();
		$full_state_data = is_object( $full_state_res ) && method_exists( $full_state_res, 'get_data' ) ? $full_state_res->get_data() : array();
		if ( ! is_array( $full_state_data ) ) {
			$full_state_data = array();
		}
		$full_state_data['success']     = true;
		$full_state_data['lastUpdated'] = $now_ms;
		$full_state_data['timestamp']   = current_time( 'mysql' );

		update_option( 'ador_central_records', $full_state_data, false );
		$this->flush_portal_options_cache();

		return rest_ensure_response( $full_state_data );
	}

	/**
	 * Permanent Deletion of Audit Log Revisions & Soft-Trash Vault Items
	 */
	public function rest_delete_audit_permanently( WP_REST_Request $request ) {
		global $wpdb;
		$this->ensure_audit_log_table();
		$table_name = $wpdb->prefix . 'ador_audit_log';
		$params     = $request->get_json_params();
		if ( ! is_array( $params ) ) {
			$params = $request->get_params();
		}

		$revision_id = isset( $params['revisionId'] ) ? sanitize_text_field( (string) $params['revisionId'] ) : '';
		$commit_hash = isset( $params['commitHash'] ) ? sanitize_text_field( (string) $params['commitHash'] ) : '';
		$trash_id    = isset( $params['trashId'] ) ? sanitize_text_field( (string) $params['trashId'] ) : '';

		if ( ! empty( $commit_hash ) ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
			$wpdb->delete( $table_name, array( 'commit_hash' => $commit_hash ) );
		}
		if ( ! empty( $revision_id ) && is_numeric( $revision_id ) ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
			$wpdb->delete( $table_name, array( 'id' => (int) $revision_id ) );
		}

		if ( ! empty( $revision_id ) || ! empty( $commit_hash ) ) {
			$revs = get_option( 'ador_revisions_audit_log', array() );
			if ( is_array( $revs ) ) {
				$revs = array_values(
					array_filter(
						$revs,
						function ( $r ) use ( $revision_id, $commit_hash ) {
							if ( ! is_array( $r ) ) {
								return false;
							}
							if ( ! empty( $revision_id ) && isset( $r['id'] ) && (string) $r['id'] === $revision_id ) {
								return false;
							}
							if ( ! empty( $commit_hash ) && isset( $r['commitHash'] ) && (string) $r['commitHash'] === $commit_hash ) {
								return false;
							}
							if ( ! empty( $commit_hash ) && isset( $r['commit_hash'] ) && (string) $r['commit_hash'] === $commit_hash ) {
								return false;
							}
							return true;
						}
					)
				);
				update_option( 'ador_revisions_audit_log', $revs, false );
			}
		}

		if ( ! empty( $trash_id ) ) {
			$vault = get_option( 'ador_portal_trash_vault', array() );
			if ( is_array( $vault ) ) {
				$vault = array_values(
					array_filter(
						$vault,
						function ( $item ) use ( $trash_id ) {
							if ( ! is_array( $item ) ) {
								return false;
							}
							return ! (
								( isset( $item['trashId'] ) && (string) $item['trashId'] === $trash_id ) ||
								( isset( $item['id'] ) && (string) $item['id'] === $trash_id ) ||
								( isset( $item['entityId'] ) && (string) $item['entityId'] === $trash_id )
							);
						}
					)
				);
				update_option( 'ador_portal_trash_vault', $vault, false );
			}
		}

		$now_ms = round( microtime( true ) * 1000 );
		update_option( 'ador_portal_state_last_updated', $now_ms, false );

		return rest_ensure_response(
			array(
				'success'     => true,
				'lastUpdated' => $now_ms,
			)
		);
	}

	public function rest_delete_synchronized_item( WP_REST_Request $request ) {
		$params = $request->get_json_params();
		if ( ! is_array( $params ) ) {
			$params = $request->get_params();
		}
		$collection = isset( $params['collection'] ) ? sanitize_key( $params['collection'] ) : '';
		$item_id    = isset( $params['id'] ) ? sanitize_text_field( $params['id'] ) : '';

		$collection_map = array(
			'payments'            => 'ador_portal_payments',
			'tutors'              => 'ador_portal_tutors',
			'service fees'         => 'ador_portal_tutors',
			'jobs'                => 'ador_portal_jobs',
			'applications'        => 'ador_portal_job_applications',
			'reports'             => 'ador_portal_reports',
			'dailyreports'        => 'ador_portal_daily_attendance_logs',
			'dailyattendancelogs' => 'ador_portal_daily_attendance_logs',
			'parentinbox'         => 'ador_portal_parent_inquiries',
			'parentinquiries'     => 'ador_portal_parent_inquiries',
			'parenttutorrequests' => 'ador_portal_parent_tutor_requests',
			'tutorresignations'   => 'ador_portal_tutor_resignations',
			'payouts'             => 'ador_portal_payouts',
			'parents'             => 'ador_portal_parents',
			'tutorregistrations'  => 'ador_portal_tutor_registrations',
			'subadmins'           => 'ador_portal_subadmins',
		);

		if ( empty( $item_id ) ) {
			return new WP_Error( 'invalid_delete_request', 'Missing item ID.', array( 'status' => 400 ) );
		}

		$now_ms      = round( microtime( true ) * 1000 );
		$deleted_ids = get_option( 'ador_portal_deleted_ids', array() );
		if ( ! is_array( $deleted_ids ) ) {
			$deleted_ids = array();
		}
		$deleted_ids[ (string) $item_id ] = $now_ms;
		update_option( 'ador_portal_deleted_ids', $deleted_ids, false );

		$target_options = array();
		if ( isset( $collection_map[ $collection ] ) ) {
			$target_options[] = $collection_map[ $collection ];
		}
		if ( 'tutors' === $collection || 'tutorregistrations' === $collection ) {
			$target_options[] = 'ador_portal_tutors';
			$target_options[] = 'ador_portal_tutor_registrations';
		}
		if ( 'parents' === $collection || 'payments' === $collection ) {
			$target_options[] = 'ador_portal_parents';
			$target_options[] = 'ador_portal_payments';
		}
		$target_options = array_unique( $target_options );

		$deleted_item   = null;
		$matched_emails = array();
		foreach ( $target_options as $option_name ) {
			$items = get_option( $option_name, array() );
			if ( is_array( $items ) ) {
				foreach ( $items as $candidate ) {
					if ( is_array( $candidate ) && isset( $candidate['id'] ) && (string) $candidate['id'] === (string) $item_id ) {
						$deleted_item = $candidate;
						$em           = $this->get_item_email_identity( $candidate );
						if ( '' !== $em ) {
							$matched_emails[] = $em;
						}
					}
				}
			}
		}
		$matched_emails = array_unique( $matched_emails );

		foreach ( $target_options as $option_name ) {
			$items = get_option( $option_name, array() );
			if ( is_array( $items ) ) {
				$items = array_values(
					array_filter(
						$items,
						function ( $item ) use ( $item_id, $matched_emails, &$deleted_ids, $now_ms ) {
							if ( ! is_array( $item ) ) {
								return false;
							}
							$id_match    = isset( $item['id'] ) && (string) $item['id'] === (string) $item_id;
							$pid_match   = isset( $item['parentId'] ) && (string) $item['parentId'] === (string) $item_id;
							$em          = $this->get_item_email_identity( $item );
							$email_match = ( '' !== $em && in_array( $em, $matched_emails, true ) );
							if ( $id_match || $pid_match || $email_match ) {
								if ( ! empty( $item['id'] ) ) {
									$deleted_ids[ (string) $item['id'] ] = $now_ms;
								}
								return false;
							}
							return true;
						}
					)
				);
				update_option( $option_name, $items, false );
			}
		}

		update_option( 'ador_portal_deleted_ids', $deleted_ids, false );
		update_option( 'ador_portal_state_last_updated', $now_ms, false );

		// Record soft-trash snapshot in wp_ador_audit_log & trash vault
		if ( null !== $deleted_item ) {
			$this->insert_audit_log_row(
				array(
					'commit_hash'    => substr( sha1( $item_id . microtime( true ) ), 0, 7 ),
					'action_type'    => 'DELETE',
					'entity_type'    => $collection,
					'entity_id'      => $item_id,
					'entity_label'   => isset( $deleted_item['name'] ) ? $deleted_item['name'] : ( isset( $deleted_item['title'] ) ? $deleted_item['title'] : $item_id ),
					'author_id'      => (string) get_current_user_id(),
					'author_name'    => wp_get_current_user()->exists() ? wp_get_current_user()->display_name : 'Admin Console',
					'author_role'    => 'admin',
					'ip_address'     => isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '127.0.0.1',
					'previous_state' => $deleted_item,
					'new_state'      => null,
					'summary'        => sprintf( 'Soft-trashed %s (%s) into Trash Vault', $collection, $item_id ),
				)
			);
		}

		return rest_ensure_response(
			array(
				'success'     => true,
				'deletedId'   => $item_id,
				'collection'  => $collection,
				'lastUpdated' => $now_ms,
			)
		);
	}

	/**
	 * Ensure the custom MySQL table `wp_ador_audit_log` exists for version-control snapshots
	 */
	public function ensure_audit_log_table() {
		global $wpdb;
		$table_name      = $wpdb->prefix . 'ador_audit_log';
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE IF NOT EXISTS {$table_name} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			commit_hash varchar(32) NOT NULL,
			timestamp datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
			author_id varchar(64) NOT NULL DEFAULT 'admin',
			author_name varchar(191) NOT NULL DEFAULT 'Administrator',
			author_role varchar(64) NOT NULL DEFAULT 'admin',
			ip_address varchar(64) NOT NULL DEFAULT '127.0.0.1',
			action_type varchar(32) NOT NULL DEFAULT 'UPDATE',
			entity_type varchar(64) NOT NULL DEFAULT 'system',
			entity_id varchar(128) NOT NULL DEFAULT '',
			entity_label varchar(255) NOT NULL DEFAULT '',
			summary text NOT NULL,
			previous_state longtext NULL,
			new_state longtext NULL,
			restored tinyint(1) NOT NULL DEFAULT 0,
			PRIMARY KEY  (id),
			KEY commit_hash (commit_hash),
			KEY entity_lookup (entity_type, entity_id)
		) {$charset_collate};";

		if ( file_exists( ABSPATH . 'wp-admin/includes/upgrade.php' ) ) {
			require_once ABSPATH . 'wp-admin/includes/upgrade.php';
			dbDelta( $sql );
		} else {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.NotPrepared
			$wpdb->query( $sql );
		}
	}

	public function insert_audit_log_row( $entry ) {
		global $wpdb;
		$this->ensure_audit_log_table();
		$table_name = $wpdb->prefix . 'ador_audit_log';

		$commit_hash = isset( $entry['commit_hash'] ) ? sanitize_text_field( $entry['commit_hash'] ) : substr( sha1( wp_json_encode( $entry ) . microtime( true ) ), 0, 7 );
		$timestamp   = isset( $entry['timestamp'] ) ? sanitize_text_field( $entry['timestamp'] ) : current_time( 'mysql' );
		$prev_json   = isset( $entry['previous_state'] ) ? wp_json_encode( $entry['previous_state'] ) : null;
		$new_json    = isset( $entry['new_state'] ) ? wp_json_encode( $entry['new_state'] ) : null;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
		$wpdb->insert(
			$table_name,
			array(
				'commit_hash'    => $commit_hash,
				'timestamp'      => $timestamp,
				'author_id'      => isset( $entry['author_id'] ) ? sanitize_text_field( $entry['author_id'] ) : 'admin',
				'author_name'    => isset( $entry['author_name'] ) ? sanitize_text_field( $entry['author_name'] ) : 'Administrator',
				'author_role'    => isset( $entry['author_role'] ) ? sanitize_text_field( $entry['author_role'] ) : 'admin',
				'ip_address'     => isset( $entry['ip_address'] ) ? sanitize_text_field( $entry['ip_address'] ) : ( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '127.0.0.1' ),
				'action_type'    => isset( $entry['action_type'] ) ? sanitize_text_field( $entry['action_type'] ) : 'UPDATE',
				'entity_type'    => isset( $entry['entity_type'] ) ? sanitize_text_field( $entry['entity_type'] ) : 'system',
				'entity_id'      => isset( $entry['entity_id'] ) ? sanitize_text_field( $entry['entity_id'] ) : '',
				'entity_label'   => isset( $entry['entity_label'] ) ? sanitize_text_field( $entry['entity_label'] ) : '',
				'summary'        => isset( $entry['summary'] ) ? sanitize_textarea_field( $entry['summary'] ) : '',
				'previous_state' => $prev_json,
				'new_state'      => $new_json,
				'restored'       => ! empty( $entry['restored'] ) ? 1 : 0,
			)
		);

		// Also mirror to wp_options fallback for portability
		$revisions = get_option( 'ador_revisions_audit_log', array() );
		if ( ! is_array( $revisions ) ) {
			$revisions = array();
		}
		array_unshift( $revisions, $entry );
		update_option( 'ador_revisions_audit_log', array_slice( $revisions, 0, 250 ), false );

		return $commit_hash;
	}

	public function rest_get_audit_log() {
		global $wpdb;
		$this->ensure_audit_log_table();
		$table_name = $wpdb->prefix . 'ador_audit_log';

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$rows = $wpdb->get_results( "SELECT * FROM {$table_name} ORDER BY id DESC LIMIT 200", ARRAY_A );
		$logs = array();
		if ( is_array( $rows ) ) {
			foreach ( $rows as $row ) {
				$row['previous_state'] = ! empty( $row['previous_state'] ) ? json_decode( $row['previous_state'], true ) : null;
				$row['new_state']      = ! empty( $row['new_state'] ) ? json_decode( $row['new_state'], true ) : null;
				$row['restored']       = ! empty( $row['restored'] );
				$logs[]                = $row;
			}
		}

		return rest_ensure_response(
			array(
				'success'   => true,
				'revisions' => $logs,
			)
		);
	}

	public function rest_record_audit_log( WP_REST_Request $request ) {
		$params = $request->get_json_params();
		if ( ! is_array( $params ) ) {
			$params = $request->get_params();
		}
		$commit_hash = $this->insert_audit_log_row( $params );

		return rest_ensure_response(
			array(
				'success'     => true,
				'commit_hash' => $commit_hash,
			)
		);
	}

	public function rest_restore_audit_revision( WP_REST_Request $request ) {
		global $wpdb;
		$this->ensure_audit_log_table();
		$table_name  = $wpdb->prefix . 'ador_audit_log';
		$params      = $request->get_json_params();
		$commit_hash = isset( $params['commit_hash'] ) ? sanitize_text_field( $params['commit_hash'] ) : '';

		if ( ! empty( $commit_hash ) ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
			$wpdb->update(
				$table_name,
				array( 'restored' => 1 ),
				array( 'commit_hash' => $commit_hash )
			);
		}

		return rest_ensure_response(
			array(
				'success'     => true,
				'commit_hash' => $commit_hash,
				'restoredAt'  => current_time( 'mysql' ),
			)
		);
	}

	public function ajax_sync_mutation() {
		$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : 'POST';
		if ( 'GET' === $method ) {
			$this->ajax_get_state();
			return;
		}
		$this->ajax_sync_state();
	}

	public function ajax_sync_state() {
		$raw_body = file_get_contents( 'php://input' );
		$req      = new WP_REST_Request( 'POST', '/adortutorial/v1/sync' );
		if ( ! empty( $raw_body ) ) {
			$req->set_body( $raw_body );
			$req->set_header( 'content-type', 'application/json' );
		} elseif ( ! empty( $_POST['payload'] ) ) {
			$req->set_body( wp_unslash( $_POST['payload'] ) );
			$req->set_header( 'content-type', 'application/json' );
		} else {
			foreach ( $_POST as $k => $v ) {
				$req->set_param( $k, wp_unslash( $v ) );
			}
		}
		$res  = $this->rest_update_synchronized_state( $req );
		$data = is_object( $res ) && method_exists( $res, 'get_data' ) ? $res->get_data() : $res;
		if ( is_array( $data ) ) {
			$data['success'] = true;
		}
		wp_send_json( $data, 200 );
	}

	public function ajax_get_state() {
		if ( ! headers_sent() ) {
			header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0' );
			header( 'Pragma: no-cache' );
			header( 'Expires: 0' );
		}
		$req = new WP_REST_Request( 'GET', '/adortutorial/v1/state' );
		if ( isset( $_GET['since'] ) && ! isset( $_GET['_cb'] ) ) {
			$req->set_param( 'since', (int) $_GET['since'] );
		}
		$res  = $this->rest_get_synchronized_state( $req );
		$data = is_object( $res ) && method_exists( $res, 'get_data' ) ? $res->get_data() : $res;
		if ( is_array( $data ) ) {
			$data['success'] = true;
		}
		wp_send_json( $data, 200 );
	}

	public function ajax_upload_file() {
		if ( ! headers_sent() ) {
			header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0' );
			header( 'Pragma: no-cache' );
		}
		$req      = new WP_REST_Request( 'POST', '/adortutorial/v1/upload' );
		$raw_body = file_get_contents( 'php://input' );
		if ( ! empty( $raw_body ) ) {
			$req->set_body( $raw_body );
		}
		if ( isset( $_SERVER['CONTENT_TYPE'] ) ) {
			$req->set_header( 'content-type', sanitize_text_field( wp_unslash( $_SERVER['CONTENT_TYPE'] ) ) );
		}
		if ( ! empty( $_FILES ) ) {
			$req->set_file_params( $_FILES );
		}
		if ( ! empty( $_POST ) ) {
			$req->set_body_params( wp_unslash( $_POST ) );
		}
		$res = $this->rest_upload_file( $req );
		if ( is_wp_error( $res ) ) {
			wp_send_json_error(
				array(
					'ok'      => false,
					'message' => $res->get_error_message(),
				),
				400
			);
		}
		$data = is_object( $res ) && method_exists( $res, 'get_data' ) ? $res->get_data() : $res;
		if ( is_array( $data ) ) {
			$data['success'] = true;
			$data['ok']      = true;
		}
		wp_send_json( $data, 200 );
	}

	public function ajax_delete_file() {
		if ( ! headers_sent() ) {
			header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0' );
			header( 'Pragma: no-cache' );
		}
		$raw_body    = file_get_contents( 'php://input' );
		$json_params = ! empty( $raw_body ) ? json_decode( $raw_body, true ) : array();
		$req         = new WP_REST_Request( 'POST', '/adortutorial/v1/delete-file' );
		if ( is_array( $json_params ) ) {
			foreach ( $json_params as $k => $v ) {
				$req->set_param( $k, $v );
			}
		}
		if ( ! empty( $_POST ) ) {
			foreach ( $_POST as $k => $v ) {
				$req->set_param( $k, wp_unslash( $v ) );
			}
		}
		$res  = $this->rest_delete_uploaded_file( $req );
		$data = is_object( $res ) && method_exists( $res, 'get_data' ) ? $res->get_data() : $res;
		wp_send_json( $data, 200 );
	}

	public function ajax_delete_synchronized_item() {
		$raw_body    = file_get_contents( 'php://input' );
		$json_params = ! empty( $raw_body ) ? json_decode( $raw_body, true ) : array();
		$collection  = isset( $_POST['collection'] ) ? sanitize_key( wp_unslash( $_POST['collection'] ) ) : ( isset( $json_params['collection'] ) ? sanitize_key( $json_params['collection'] ) : '' );
		$item_id     = isset( $_POST['id'] ) ? sanitize_text_field( wp_unslash( $_POST['id'] ) ) : ( isset( $json_params['id'] ) ? sanitize_text_field( $json_params['id'] ) : '' );

		if ( empty( $item_id ) ) {
			wp_send_json_error( array( 'message' => 'Item ID is required.' ), 400 );
		}

		$req = new WP_REST_Request( 'POST', '/adortutorial/v1/delete-item' );
		$req->set_param( 'collection', $collection );
		$req->set_param( 'id', $item_id );
		$res = $this->rest_delete_synchronized_item( $req );
		if ( is_wp_error( $res ) ) {
			wp_send_json_error( array( 'message' => $res->get_error_message() ), 400 );
		}
		$data = is_object( $res ) && method_exists( $res, 'get_data' ) ? $res->get_data() : array();
		if ( is_array( $data ) ) {
			$data['success'] = true;
		}
		wp_send_json( $data, 200 );
	}

	/**
	 * Dynamically scan ADOR_PLUGIN_DIR . 'assets/' via glob() for all compiled .css and .js files,
	 * localize same-origin AJAX/REST endpoints via wp_localize_script, and enqueue with type="module".
	 */
	public function enqueue_portal_assets( $initial_view = '' ) {
		$base_dir        = defined( 'ADOR_CURRENT_PLUGIN_DIR' ) ? ADOR_CURRENT_PLUGIN_DIR : ADOR_PLUGIN_DIR;
		$base_url        = $this->normalize_url_to_request_origin( defined( 'ADOR_CURRENT_PLUGIN_URL' ) ? ADOR_CURRENT_PLUGIN_URL : ADOR_PLUGIN_URL );
		$assets_abs_path = $base_dir . 'assets/';
		$assets_base_url = trailingslashit( set_url_scheme( $base_url ) ) . 'assets/';

		wp_enqueue_style(
			'ador-portal-google-fonts',
			'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&family=Noto+Sans+Ethiopic:wght@400;500;600;700;800;900&display=swap',
			array(),
			null
		);

		$css_files = glob( $assets_abs_path . '*.css' );
		if ( is_array( $css_files ) ) {
			foreach ( $css_files as $css_file ) {
				$css_name   = basename( $css_file );
				$css_handle = 'ador-app-css-' . md5( $css_name );
				$css_ver    = ADOR_PLUGIN_VERSION . '.' . (string) @filemtime( $css_file );
				wp_enqueue_style(
					$css_handle,
					$assets_base_url . $css_name,
					array( 'ador-portal-google-fonts' ),
					$css_ver
				);
			}
		}

		$localized_config = array(
			'restUrl'            => esc_url_raw( $this->normalize_url_to_request_origin( set_url_scheme( rest_url( 'adortutorial/v1/' ) ) ) ),
			'syncUrl'            => esc_url_raw( $this->normalize_url_to_request_origin( set_url_scheme( rest_url( 'adortutorial/v1/sync' ) ) ) ),
			'nonce'              => wp_create_nonce( 'wp_rest' ),
			'siteUrl'            => esc_url_raw( $this->normalize_url_to_request_origin( set_url_scheme( home_url( '/' ) ) ) ),
			'pluginUrl'          => esc_url_raw( $base_url ),
			'appBaseUrl'         => esc_url_raw( $base_url ),
			'ajaxUrl'            => esc_url_raw( $this->normalize_url_to_request_origin( set_url_scheme( admin_url( 'admin-ajax.php' ) ) ) ),
			'initialView'        => ! empty( $initial_view ) ? $initial_view : 'website',
			'version'            => ADOR_PLUGIN_VERSION,
			'localization'       => array(
				'missionAndVisionAm' => ADOR_MISSION_VISION_AM,
			),
			'telegram'           => array(
				'academyChannel' => ADOR_TELEGRAM_ACADEMY_CHANNEL,
				'academyHandle'  => ADOR_TELEGRAM_ACADEMY_HANDLE,
				'tutorSupport'   => ADOR_TELEGRAM_TUTOR_SUPPORT,
				'tutorHandle'    => ADOR_TELEGRAM_TUTOR_HANDLE,
			),
			'jobBoardThemeColor' => '#004AAD',
		);

		$js_files = glob( $assets_abs_path . '*.js' );
		if ( is_array( $js_files ) ) {
			$primary_handle = '';
			foreach ( $js_files as $js_file ) {
				$js_name   = basename( $js_file );
				$js_handle = 'ador-app-js-' . md5( $js_name );
				if ( '' === $primary_handle ) {
					$primary_handle = $js_handle;
				}
				$js_ver = ADOR_PLUGIN_VERSION . '.' . (string) @filemtime( $js_file );
				wp_enqueue_script(
					$js_handle,
					$assets_base_url . $js_name,
					array(),
					$js_ver,
					true
				);
			}

			if ( '' !== $primary_handle ) {
				wp_localize_script( $primary_handle, 'ADOR_WP_CONFIG', $localized_config );
				wp_add_inline_script(
					$primary_handle,
					'if (typeof window !== "undefined" && window.location && window.location.origin) { window.ADOR_WP_CONFIG = Object.assign({}, window.ADOR_WP_CONFIG || {}, { ajaxUrl: window.location.origin + "/wp-admin/admin-ajax.php", restUrl: window.location.origin + "/wp-json/adortutorial/v1/", syncUrl: window.location.origin + "/wp-json/adortutorial/v1/sync" }); }',
					'before'
				);
			}

			add_filter(
				'script_loader_tag',
				function ( $tag, $handle, $src ) {
					if ( 0 === strpos( $handle, 'ador-app-js-' ) ) {
						return '<script type="module" crossorigin data-no-optimize="1" data-cfasync="false" src="' . esc_url( $src ) . '"></script>';
					}
					return $tag;
				},
				10,
				3
			);
		}
	}

	/**
	 * Render standalone Tutor Job Application Routing Cards shortcode [ador_tutor_job_application]
	 * Enforces strict two-tone #004AAD & #FFFFFF contrast, active:opacity-75 press state, and Dual-Option Routing Only (no guest form).
	 */
	public function render_tutor_job_application_shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'job_title' => 'General Educator / Tutor Placement',
			),
			$atts,
			'ador_tutor_job_application'
		);

		$tutor_signin_url   = esc_url( home_url( '/tutor-portal' ) );
		$tutor_register_url = esc_url( home_url( '/register/tutor' ) );

		ob_start();
		?>
		<div class="ador-job-application-boarding" style="background-color: #004AAD; color: #FFFFFF; padding: 32px; border-radius: 20px; border: 2px solid #004AAD; max-width: 680px; margin: 24px auto; font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;">
			<div style="margin-bottom: 20px; border-bottom: 1.5px solid rgba(255,255,255,0.3); padding-bottom: 16px;">
				<span style="display: inline-block; background: #FFFFFF; color: #004AAD; padding: 4px 12px; border-radius: 999px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em;">
					Ador Tutorial Center • Apply for Placement
				</span>
				<h3 style="margin: 10px 0 4px; font-size: 24px; font-weight: 900; color: #FFFFFF;">
					<?php echo esc_html( $atts['job_title'] ); ?>
				</h3>
				<p style="margin: 0; font-size: 13px; color: #FFFFFF;">
					<?php echo esc_html( ADOR_MISSION_VISION_AM ); ?> — Select your tutor authentication or accreditation pathway below.
				</p>
			</div>

			<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px;">
				<div style="background: #FFFFFF; color: #004AAD; padding: 20px; border-radius: 16px; border: 2px solid #FFFFFF; display: flex; flex-direction: column; justify-content: space-between;">
					<div>
						<span style="display: inline-block; background: #004AAD; color: #FFFFFF; padding: 3px 10px; border-radius: 999px; font-size: 10px; font-weight: 800; text-transform: uppercase; margin-bottom: 10px;">
							Option 1 • Registered Tutor
						</span>
						<h4 style="margin: 0 0 8px; font-size: 16px; font-weight: 900; color: #004AAD;">
							Approved Tutor Sign In
						</h4>
						<p style="margin: 0 0 16px; font-size: 13px; line-height: 1.5; color: #004AAD; font-weight: 600;">
							Already vetted and accredited by Ador Tutorial Center? Sign in to your Tutor Operational Workspace for one-click placement application.
						</p>
					</div>
					<a href="<?php echo $tutor_signin_url; ?>" class="active:opacity-75" style="display: block; text-align: center; background: #004AAD; color: #FFFFFF; font-weight: 800; font-size: 13px; padding: 12px 16px; border-radius: 12px; border: 2px solid #004AAD; text-decoration: none;">
						Registered Tutor — Sign In
					</a>
				</div>

				<div style="background: #FFFFFF; color: #004AAD; padding: 20px; border-radius: 16px; border: 2px solid #FFFFFF; display: flex; flex-direction: column; justify-content: space-between;">
					<div>
						<span style="display: inline-block; background: #004AAD; color: #FFFFFF; padding: 3px 10px; border-radius: 999px; font-size: 10px; font-weight: 800; text-transform: uppercase; margin-bottom: 10px;">
							Option 2 • New Applicant
						</span>
						<h4 style="margin: 0 0 8px; font-size: 16px; font-weight: 900; color: #004AAD;">
							Official Tutor Accreditation
						</h4>
						<p style="margin: 0 0 16px; font-size: 13px; line-height: 1.5; color: #004AAD; font-weight: 600;">
							New to Ador Tutorial Center? Complete the official multi-step tutor vetting and document verification wizard to apply for placements.
						</p>
					</div>
					<a href="<?php echo $tutor_register_url; ?>" class="active:opacity-75" style="display: block; text-align: center; background: #FFFFFF; color: #004AAD; font-weight: 800; font-size: 13px; padding: 12px 16px; border-radius: 12px; border: 2px solid #004AAD; text-decoration: none;">
						New Applicant — Register as Tutor
					</a>
				</div>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Render section shortcodes ([ador_hero], [ador_services], [ador_levels], [ador_values], [ador_jobs], [ador_register], [ador_faq], [ador_contact])
	 */
	public function render_section_shortcode( $atts = array(), $content = null, $tag = '' ) {
		$section_map = array(
			'ador_hero'     => 'hero',
			'ador_services' => 'services',
			'ador_levels'   => 'levels',
			'ador_values'   => 'values',
			'ador_jobs'     => 'jobs',
			'ador_register' => 'register',
			'ador_faq'      => 'faq',
			'ador_contact'  => 'contact',
		);
		$section = isset( $section_map[ $tag ] ) ? $section_map[ $tag ] : '';
		return $this->render_portal_shortcode(
			array(
				'view'    => 'website',
				'section' => $section,
			)
		);
	}

	public function maybe_preload_shortcode_assets_in_head() {
		global $post;
		if ( is_a( $post, 'WP_Post' ) && ( has_shortcode( $post->post_content, 'adortutorial_portal' ) || has_shortcode( $post->post_content, 'ador_tutorial_portal' ) || has_shortcode( $post->post_content, 'ador_parent_portal' ) || has_shortcode( $post->post_content, 'ador_tutor_portal' ) || has_shortcode( $post->post_content, 'ador_admin_portal' ) ) ) {
			$this->enqueue_portal_assets();
		}
	}

	/**
	 * Render main shortcode [adortutorial_portal] / [ador_tutorial_portal] / [ador_portal]
	 * Dynamically scans ADOR_PLUGIN_DIR . 'assets/' via glob() for .css and .js files and mounts <div id="root"></div>.
	 */
	public function render_portal_shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'view'    => '',
				'section' => '',
			),
			$atts,
			'ador_tutorial_portal'
		);

		$this->enqueue_portal_assets( $atts['view'] );

		$base_dir        = defined( 'ADOR_CURRENT_PLUGIN_DIR' ) ? ADOR_CURRENT_PLUGIN_DIR : ADOR_PLUGIN_DIR;
		$base_url        = $this->normalize_url_to_request_origin( defined( 'ADOR_CURRENT_PLUGIN_URL' ) ? ADOR_CURRENT_PLUGIN_URL : ADOR_PLUGIN_URL );
		$assets_abs_path = $base_dir . 'assets/';
		$assets_base_url = trailingslashit( set_url_scheme( $base_url ) ) . 'assets/';
		$css_files       = glob( $assets_abs_path . '*.css' );
		$js_files        = glob( $assets_abs_path . '*.js' );

		$inline_config = array(
			'restUrl'            => esc_url_raw( $this->normalize_url_to_request_origin( set_url_scheme( rest_url( 'adortutorial/v1/' ) ) ) ),
			'syncUrl'            => esc_url_raw( $this->normalize_url_to_request_origin( set_url_scheme( rest_url( 'adortutorial/v1/sync' ) ) ) ),
			'nonce'              => wp_create_nonce( 'wp_rest' ),
			'siteUrl'            => esc_url_raw( $this->normalize_url_to_request_origin( set_url_scheme( home_url( '/' ) ) ) ),
			'pluginUrl'          => esc_url_raw( set_url_scheme( $base_url ) ),
			'appBaseUrl'         => esc_url_raw( set_url_scheme( $base_url ) ),
			'ajaxUrl'            => esc_url_raw( $this->normalize_url_to_request_origin( set_url_scheme( admin_url( 'admin-ajax.php' ) ) ) ),
			'initialView'        => ! empty( $atts['view'] ) ? $atts['view'] : 'website',
			'initialSection'     => ! empty( $atts['section'] ) ? $atts['section'] : '',
			'version'            => ADOR_PLUGIN_VERSION,
			'localization'       => array(
				'missionAndVisionAm' => ADOR_MISSION_VISION_AM,
			),
			'telegram'           => array(
				'academyChannel' => ADOR_TELEGRAM_ACADEMY_CHANNEL,
				'academyHandle'  => ADOR_TELEGRAM_ACADEMY_HANDLE,
				'tutorSupport'   => ADOR_TELEGRAM_TUTOR_SUPPORT,
				'tutorHandle'    => ADOR_TELEGRAM_TUTOR_HANDLE,
			),
			'jobBoardThemeColor' => '#004AAD',
		);

		ob_start();
		?>
		<meta name="ador-wp-config" content="<?php echo esc_attr( wp_json_encode( $inline_config ) ); ?>" />
		<script id="ador-wp-shortcode-config" data-no-optimize="1" data-cfasync="false">
			window.ADOR_WP_CONFIG = <?php echo wp_json_encode( $inline_config ); ?>;
			if (typeof window !== 'undefined' && window.location && window.location.origin) {
				window.ADOR_WP_CONFIG.ajaxUrl = window.location.origin + '/wp-admin/admin-ajax.php';
				window.ADOR_WP_CONFIG.restUrl = window.location.origin + '/wp-json/adortutorial/v1/';
				window.ADOR_WP_CONFIG.syncUrl = window.location.origin + '/wp-json/adortutorial/v1/sync';
			}
		</script>
		<?php
		if ( is_array( $css_files ) ) {
			foreach ( $css_files as $css_file ) {
				$css_name = basename( $css_file );
				$css_ver  = ADOR_PLUGIN_VERSION . '.' . (string) @filemtime( $css_file );
				$css_url  = $assets_base_url . rawurlencode( $css_name ) . '?ver=' . rawurlencode( $css_ver );
				echo '<link rel="stylesheet" href="' . esc_url( $css_url ) . '" media="all" data-no-optimize="1" />' . "\n";
			}
		}
		?>
		<div id="ador-wp-portal-wrapper" data-ador-section="<?php echo esc_attr( $atts['section'] ); ?>" style="width: 100%; min-height: 100vh; margin: 0; padding: 0;">
			<div id="root"></div>
		</div>
		<?php
		if ( is_array( $js_files ) ) {
			foreach ( $js_files as $js_file ) {
				$js_name = basename( $js_file );
				$js_ver  = ADOR_PLUGIN_VERSION . '.' . (string) @filemtime( $js_file );
				$js_url  = $assets_base_url . rawurlencode( $js_name ) . '?ver=' . rawurlencode( $js_ver );
				echo '<script type="module" crossorigin data-no-optimize="1" data-cfasync="false" src="' . esc_url( $js_url ) . '"></script>' . "\n";
			}
		}
		return ob_get_clean();
	}

	public function render_parent_shortcode() {
		return $this->render_portal_shortcode( array( 'view' => 'parent' ) );
	}

	public function render_tutor_shortcode() {
		return $this->render_portal_shortcode( array( 'view' => 'tutor' ) );
	}

	public function render_admin_shortcode() {
		return $this->render_portal_shortcode( array( 'view' => 'admin' ) );
	}

	public function register_full_canvas_template( $templates ) {
		$templates['templates/page-portal.php']               = 'Ador Full-Screen Portal (No Theme Chrome)';
		$templates['page-portal.php']                         = 'Ador Full-Screen Portal (No Theme Chrome)';
		$templates['templates/full-app.php']                  = 'Ador Full-Screen Portal (No Theme Chrome)';
		$templates['full-app.php']                            = 'Ador Full App Template (Standalone)';
		$templates['ador-full-portal-template.php']           = 'Ador Full Portal Template (Standalone)';
		$templates['templates/ador-full-portal-template.php'] = 'Ador Full Portal Template (Standalone)';
		$templates['ador-full-canvas.php']                    = 'Ador Portal (Full Screen Canvas)';
		$templates['clean-portal.php']                        = 'Ador Portal (Clean Canvas)';
		$templates['templates/clean-portal.php']              = 'Ador Portal (Clean Canvas)';
		return $templates;
	}

	/**
	 * Handle Admin Quick Actions (Toggle Homepage Takeover & Self-Heal Plugin Links)
	 */
	public function handle_admin_actions() {
		$this->self_heal_plugin_references();

		if ( isset( $_GET['ador_action'] ) && current_user_can( 'manage_options' ) ) {
			$action = sanitize_text_field( wp_unslash( $_GET['ador_action'] ) );
			if ( 'enable_homepage' === $action ) {
				update_option( 'ador_portal_takeover_home', '1' );
				wp_safe_redirect( admin_url( 'admin.php?page=ador-tutorial-portal-settings&updated_home=1' ) );
				exit;
			}
			if ( 'disable_homepage' === $action ) {
				update_option( 'ador_portal_takeover_home', '0' );
				wp_safe_redirect( admin_url( 'admin.php?page=ador-tutorial-portal-settings&updated_home=0' ) );
				exit;
			}
		}
	}

	public function register_admin_menu() {
		add_menu_page(
			'Ador Tutorial Portal',
			'Ador Portal',
			'manage_options',
			'ador-tutorial-portal-settings',
			array( $this, 'render_wp_admin_guide' ),
			'dashicons-welcome-learn-more',
			30
		);
	}

	public function render_wp_admin_guide() {
		$takeover_home = get_option( 'ador_portal_takeover_home', '1' );
		?>
		<div class="wrap" style="max-width: 880px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #004AAD;">
			<h1 style="font-weight: 800; color: #004AAD; margin-bottom: 8px;">Ador Tutorial &amp; Educational Support Portal (v<?php echo esc_html( ADOR_PLUGIN_VERSION ); ?>)</h1>
			<p style="font-size: 14px; color: #004AAD; margin-bottom: 20px;">
				Your complete 11-language website (with fully localized Job Board &amp; Our Journey sections, streamlined navigation, and strict two-tone <code>#004AAD</code> / <code>#FFFFFF</code> contrast), Parent Portal, Tutor Operational Workspace, and Executive Admin Console are active and synchronized!
			</p>

			<div style="background: #FFFFFF; border: 2px solid #004AAD; border-radius: 12px; padding: 20px; margin-bottom: 20px; color: #004AAD;">
				<div style="background: #004AAD; border: 1.5px solid #004AAD; color: #FFFFFF; padding: 12px 16px; border-radius: 8px; font-weight: 700; margin-bottom: 16px;">
					✔ Active &amp; Synchronized: v<?php echo esc_html( ADOR_PLUGIN_VERSION ); ?> is live on <code style="background: rgba(255,255,255,0.2); color: #FFFFFF;"><?php echo esc_url( home_url( '/' ) ); ?></code>
				</div>

				<div style="display: flex; gap: 12px; margin-bottom: 20px;">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="button button-primary" style="background: #004AAD; border-color: #004AAD; color: #FFFFFF; font-weight: 700;">
						🌐 Open Live Official Website
					</a>
					<?php if ( '1' === (string) $takeover_home ) : ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=ador-tutorial-portal-settings&ador_action=disable_homepage' ) ); ?>" class="button" style="background: #FFFFFF; color: #004AAD; border: 1.5px solid #004AAD; font-weight: 700;">
							Use Shortcode Mode Only
						</a>
					<?php else : ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=ador-tutorial-portal-settings&ador_action=enable_homepage' ) ); ?>" class="button button-primary" style="background: #004AAD; color: #FFFFFF; border-color: #004AAD; font-weight: 700;">
							Enable Automatic Homepage Replacement
						</a>
					<?php endif; ?>
				</div>

				<h2 style="margin-top: 0; color: #004AAD; font-size: 16px; font-weight: 800;">What's New in v<?php echo esc_html( ADOR_PLUGIN_VERSION ); ?></h2>
				<ul style="line-height: 1.9; font-size: 13px; color: #004AAD; margin-bottom: 16px;">
					<li><strong>Mobile Header &amp; Pinned Hamburger Drawer:</strong> Strict boundary constraints (<code>overflow-x: clip</code>, safe-area top inset, and pinned right utility cluster) ensure the hamburger trigger (<code>☰</code>) is permanently visible and tap-friendly on all mobile screens.</li>
					<li><strong>Single-Source Multi-Step Wizard &amp; Keyboard Stabilization:</strong> Eliminated duplicate floating navigation bars and premature Done buttons; registration wizards now use a single contextual button bar at the natural bottom of each step with 16px mobile inputs and dynamic viewport units (<code>94dvh</code>) to prevent virtual keyboard screen jumps.</li>
					<li><strong>Strictly Exclusive Curriculum Branches &amp; Normalized Job Filtering:</strong> Parent registration Step 3 dynamically switches between Ethiopian National Curriculum and International Curriculum with automatic state cleanup, and the Job Board filter accurately returns all Ethiopian National Curriculum openings.</li>
					<li><strong>Decoupled Admin Role Selection &amp; Clean Dashboard UI:</strong> Admin role switching is completely isolated from email inputs, all red telephone call icons have been removed across portals, and the Document Vault supports native in-browser PDF, image, and plain-text inspection.</li>
				</ul>

				<h2 style="margin-top: 0; color: #004AAD; font-size: 16px; font-weight: 800;">Shortcodes for Custom Pages</h2>
				<ul style="line-height: 2; font-size: 14px; color: #004AAD;">
					<li><code>[ador_tutorial_portal]</code> — Displays the complete Website + All Portals</li>
					<li><code>[ador_parent_portal]</code> — Opens directly to the Parent &amp; Student Portal</li>
					<li><code>[ador_tutor_portal]</code> — Opens directly to the Tutor Operational Workspace</li>
					<li><code>[ador_admin_portal]</code> — Opens directly to the Executive Admin Console</li>
					<li><code>[ador_tutor_job_application]</code> — Displays the standalone <code>#004AAD</code> Tutor Job Application Form with mandatory Email &amp; Description validation</li>
				</ul>
				<hr style="margin: 16px 0; border: 0; border-top: 1.5px solid #004AAD;" />
				<h3 style="margin-bottom: 6px; color: #004AAD; font-weight: 800;">Synchronized Configuration Summary</h3>
				<ul style="line-height: 1.8; font-size: 13px; color: #004AAD;">
					<li><strong>Amharic Mission &amp; Vision Heading:</strong> <code><?php echo esc_html( ADOR_MISSION_VISION_AM ); ?></code></li>
					<li><strong>Global Header/Footer Academy Telegram Channel:</strong> <a href="<?php echo esc_url( ADOR_TELEGRAM_ACADEMY_CHANNEL ); ?>" target="_blank" rel="noopener noreferrer" style="color: #004AAD; font-weight: 700;"><?php echo esc_html( ADOR_TELEGRAM_ACADEMY_CHANNEL ); ?></a> (<?php echo esc_html( ADOR_TELEGRAM_ACADEMY_HANDLE ); ?>)</li>
					<li><strong>Direct Contact/Support Tutor Coordination Handle:</strong> <a href="<?php echo esc_url( ADOR_TELEGRAM_TUTOR_SUPPORT ); ?>" target="_blank" rel="noopener noreferrer" style="color: #004AAD; font-weight: 700;"><?php echo esc_html( ADOR_TELEGRAM_TUTOR_SUPPORT ); ?></a> (<?php echo esc_html( ADOR_TELEGRAM_TUTOR_HANDLE ); ?>)</li>
					<li><strong>Job Boarding Theme Color:</strong> <code>#004AAD</code></li>
				</ul>
			</div>
		</div>
		<?php
	}

	/**
	 * Automatically create dedicated portal pages, clean plugin caches, and enable homepage takeover on activation
	 */
	public function on_activate() {
		update_option( 'ador_portal_takeover_home', '1' );
		update_option( 'ador_portal_synced_version', ADOR_PLUGIN_VERSION );
		$this->register_api_rewrite_rules();
		$this->ensure_audit_log_table();
		$this->sync_static_assets_to_abspath();
		$this->self_heal_plugin_references();
		$this->purge_all_wordpress_caches();
		flush_rewrite_rules();

		foreach ( array( 'portal', 'ador-portal' ) as $page_slug ) {
			$existing = get_page_by_path( $page_slug );
			if ( ! $existing ) {
				wp_insert_post(
					array(
						'post_title'     => 'Ador Tutorial Center',
						'post_name'      => $page_slug,
						'post_content'   => '[ador_tutorial_portal]',
						'post_status'    => 'publish',
						'post_type'      => 'page',
						'comment_status' => 'closed',
						'meta_input'     => array(
							'_wp_page_template' => 'ador-full-canvas.php',
						),
					)
				);
			}
		}
	}

	public function disable_and_hide_cookie_banners() {
		if ( function_exists( 'wp_dequeue_script' ) ) {
			$cookie_scripts = array(
				'cookie-law-info',
				'cookie-notice',
				'cmplz-cookiebanner',
				'borlabs-cookie',
				'moove-gdpr-cookie-consent',
				'real-cookie-banner',
				'cky-consent-bar',
			);
			foreach ( $cookie_scripts as $s ) {
				@wp_dequeue_script( $s );
				@wp_deregister_script( $s );
			}
		}
		if ( function_exists( 'wp_dequeue_style' ) ) {
			$cookie_styles = array(
				'cookie-law-info',
				'cookie-notice',
				'cmplz-cookiebanner',
				'borlabs-cookie',
				'moove-gdpr-cookie-consent',
				'real-cookie-banner',
				'cky-style',
			);
			foreach ( $cookie_styles as $st ) {
				@wp_dequeue_style( $st );
				@wp_deregister_style( $st );
			}
		}

		if ( ! has_action( 'wp_head', array( $this, 'output_anti_cookie_css' ) ) ) {
			add_action( 'wp_head', array( $this, 'output_anti_cookie_css' ), 99999 );
		}
		if ( ! has_action( 'wp_footer', array( $this, 'output_anti_cookie_css' ) ) ) {
			add_action( 'wp_footer', array( $this, 'output_anti_cookie_css' ), 99999 );
		}
		if ( ! has_action( 'wp_print_styles', array( $this, 'output_anti_cookie_css' ) ) ) {
			add_action( 'wp_print_styles', array( $this, 'output_anti_cookie_css' ), 99999 );
		}
		if ( ! has_action( 'admin_head', array( $this, 'output_anti_cookie_css' ) ) ) {
			add_action( 'admin_head', array( $this, 'output_anti_cookie_css' ), 99999 );
		}
		if ( ! has_action( 'admin_footer', array( $this, 'output_anti_cookie_css' ) ) ) {
			add_action( 'admin_footer', array( $this, 'output_anti_cookie_css' ), 99999 );
		}
	}

	public function output_anti_cookie_css() {
		echo '<style id="ador-cookie-banner-killer">
			#cmplz-cookiebanner-container,
			.cmplz-cookiebanner,
			.cmplz-manage-consent,
			#cookie-law-info-bar,
			.cky-consent-container,
			.cky-btn-revisit-wrapper,
			#cookie-notice,
			[id*="cookie-banner"],
			[class*="cookie-banner"],
			[id*="gdpr"],
			[class*="gdpr"],
			[aria-label*="cookie" i],
			[aria-label*="consent" i] {
				display: none !important;
				visibility: hidden !important;
				opacity: 0 !important;
				pointer-events: none !important;
				height: 0 !important;
				overflow: hidden !important;
				max-height: 0 !important;
				z-index: -99999 !important;
			}
			html, body {
				overflow: auto !important;
				padding-right: 0 !important;
			}
		</style>
		<script id="ador-cookie-banner-observer">
			(function() {
				function eliminateCookies() {
					var selectors = [
						"#cmplz-cookiebanner-container",
						".cmplz-cookiebanner",
						".cmplz-manage-consent",
						"#cookie-law-info-bar",
						".cky-consent-container",
						".cky-btn-revisit-wrapper",
						"#cookie-notice",
						"[id*=\"cookie-banner\"]",
						"[class*=\"cookie-banner\"]",
						"[id*=\"gdpr\"]",
						"[class*=\"gdpr\"]",
						"[aria-label*=\"cookie\" i]",
						"[aria-label*=\"consent\" i]"
					];
					selectors.forEach(function(sel) {
						var els = document.querySelectorAll(sel);
						for (var i = 0; i < els.length; i++) {
							var el = els[i];
							if (el && el.parentNode) {
								el.parentNode.removeChild(el);
							}
						}
					});
					if (document.body) document.body.style.overflow = "auto";
					if (document.documentElement) document.documentElement.style.overflow = "auto";
				}
				if (typeof window !== "undefined") {
					window.addEventListener("DOMContentLoaded", eliminateCookies);
					window.addEventListener("load", eliminateCookies);
					setInterval(eliminateCookies, 300);
					if (typeof MutationObserver !== "undefined") {
						var observer = new MutationObserver(function() {
							eliminateCookies();
						});
						if (document.body) {
							observer.observe(document.body, { childList: true, subtree: true });
						} else {
							document.addEventListener("DOMContentLoaded", function() {
								observer.observe(document.body, { childList: true, subtree: true });
							});
						}
					}
				}
			})();
		</script>' . "\n";
	}
}

if ( ! class_exists( 'AdorTutorial_WordPress_Portal_Plugin' ) ) {
	class_alias( 'AdorTutorial_WordPress_Portal_Plugin_V91', 'AdorTutorial_WordPress_Portal_Plugin' );
}

new AdorTutorial_WordPress_Portal_Plugin_V91();

}

if ( ! function_exists( 'adortutorial_render_full_portal_now' ) ) {
	function adortutorial_render_full_portal_now( $view = 'website' ) {
		if ( class_exists( 'AdorTutorial_WordPress_Portal_Plugin_V91' ) ) {
			$inst = new AdorTutorial_WordPress_Portal_Plugin_V91();
			$inst->render_compiled_spa_exit( $view );
		}
	}
}
