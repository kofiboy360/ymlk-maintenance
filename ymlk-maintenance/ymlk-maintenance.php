<?php
/**
 * Plugin Name:       YMLK Maintenance
 * Plugin URI:        https://ymlktechnologies.com
 * Description:       A beautiful, interactive maintenance / coming-soon page that brands itself from each site (logo, name, photo). Keeps the site private while it is being built: only team roles you choose can log in and view it, and clients can get a secret preview link.
 * Version:           1.0.2
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            YMLK Technologies
 * Author URI:        https://ymlktechnologies.com
 * License:           GPL-2.0-or-later
 * Text Domain:       ymlk-maintenance
 */

defined( 'ABSPATH' ) || exit;

define( 'YMLKM_VERSION', '1.0.2' );
define( 'YMLKM_FILE', __FILE__ );
define( 'YMLKM_DIR', plugin_dir_path( __FILE__ ) );
define( 'YMLKM_URL', plugin_dir_url( __FILE__ ) );

require_once YMLKM_DIR . 'includes/class-ymlkm-updater.php';
YMLKM_GH_Updater::init( __FILE__, YMLKM_VERSION );

final class YMLK_Maintenance {

	const OPT        = 'ymlkm_settings';
	const SUBS       = 'ymlkm_subscribers';
	const COOKIE     = 'ymlkm_access';
	const ADMIN_PAGE = 'ymlk-maintenance';

	private static $notice = array();

	public static function init() {
		add_action( 'template_redirect', array( __CLASS__, 'gate' ), 0 );
		add_action( 'init', array( __CLASS__, 'handle_posts' ), 5 );
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
		add_action( 'admin_bar_menu', array( __CLASS__, 'admin_bar' ), 100 );
		add_action( 'admin_head', array( __CLASS__, 'admin_bar_css' ) );
		add_action( 'wp_head', array( __CLASS__, 'admin_bar_css' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_assets' ) );
		add_action( 'admin_post_ymlkm_export', array( __CLASS__, 'export_subscribers' ) );
		add_action( 'admin_post_ymlkm_new_token', array( __CLASS__, 'new_token' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( __CLASS__, 'action_links' ) );
		register_activation_hook( __FILE__, array( __CLASS__, 'activate' ) );
	}

	/* ------------------------------------------------------------------
	 * Settings
	 * ---------------------------------------------------------------- */

	public static function defaults() {
		return array(
			'enabled'      => 0,
			'mode'         => 'maintenance', // maintenance (503) | coming_soon (200).
			'headline'     => 'Something great is on its way.',
			'message'      => 'We are putting the finishing touches on our new website. Check back soon, or leave your email and we will let you know the moment we launch.',
			'launch'       => '',
			'progress'     => 85,
			'show_progress'=> 1,
			'show_notify'  => 1,
			'accent'       => '#C9A24B',
			'bg_image'     => '',
			'logo'         => '',
			'email'        => get_option( 'admin_email' ),
			'phone'        => '',
			'whatsapp'     => '',
			'facebook'     => '',
			'instagram'    => '',
			'linkedin'     => '',
			'tiktok'       => '',
			'x'            => '',
			'roles'        => array( 'administrator', 'shop_manager' ),
			'allow_paths'  => '',
			'token'        => '',
			'token_days'   => 14,
		);
	}

	public static function get( $key = null ) {
		$s = wp_parse_args( (array) get_option( self::OPT, array() ), self::defaults() );
		return null === $key ? $s : ( $s[ $key ] ?? null );
	}

	public static function activate() {
		$s = self::get();
		if ( empty( $s['token'] ) ) {
			$s['token'] = wp_generate_password( 20, false, false );
		}
		update_option( self::OPT, $s );
	}

	/* ------------------------------------------------------------------
	 * Access rules
	 * ---------------------------------------------------------------- */

	public static function user_allowed( $user = null ) {
		$user = $user ?: wp_get_current_user();
		if ( ! $user || ! $user->exists() ) {
			return false;
		}
		if ( user_can( $user, 'manage_options' ) ) {
			return true;
		}
		$roles = (array) self::get( 'roles' );
		return (bool) array_intersect( $roles, (array) $user->roles );
	}

	private static function token_valid() {
		$token = (string) self::get( 'token' );
		if ( '' === $token || empty( $_COOKIE[ self::COOKIE ] ) ) {
			return false;
		}
		return hash_equals( hash_hmac( 'sha256', $token, wp_salt( 'auth' ) ), (string) wp_unslash( $_COOKIE[ self::COOKIE ] ) );
	}

	private static function path_allowed() {
		$uri  = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '/';
		$path = '/' . ltrim( (string) wp_parse_url( $uri, PHP_URL_PATH ), '/' );
		$home = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		if ( $home && '/' !== $home && 0 === strpos( $path, rtrim( $home, '/' ) ) ) {
			$path = '/' . ltrim( substr( $path, strlen( rtrim( $home, '/' ) ) ), '/' );
		}
		// Always reachable: payment / webhook callbacks, feeds for monitoring, robots.
		$always = array( '/wc-api/', '/robots.txt', '/favicon.ico', '/.well-known/' );
		foreach ( $always as $p ) {
			if ( 0 === strpos( $path, $p ) ) {
				return true;
			}
		}
		if ( isset( $_GET['wc-api'] ) || isset( $_GET['wc-ajax'] ) ) { // phpcs:ignore
			return true;
		}
		foreach ( preg_split( '/[\r\n,]+/', (string) self::get( 'allow_paths' ) ) as $p ) {
			$p = trim( $p );
			if ( '' === $p ) {
				continue;
			}
			$p = '/' . trim( $p, '/' );
			if ( $path === $p || 0 === strpos( $path, $p . '/' ) ) {
				return true;
			}
		}
		return false;
	}

	/** Should the current visitor see the maintenance page? */
	public static function should_block() {
		if ( ! self::get( 'enabled' ) ) {
			return false;
		}
		if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
			return false;
		}
		if ( self::user_allowed() || self::token_valid() || self::path_allowed() ) {
			return false;
		}
		return true;
	}

	/* ------------------------------------------------------------------
	 * Front end
	 * ---------------------------------------------------------------- */

	public static function gate() {
		// Secret preview link: ?ymlk-preview=TOKEN sets a cookie, then redirects to clean URL.
		if ( isset( $_GET['ymlk-preview'] ) ) { // phpcs:ignore
			$given = sanitize_text_field( wp_unslash( $_GET['ymlk-preview'] ) ); // phpcs:ignore
			$token = (string) self::get( 'token' );
			if ( $token && hash_equals( $token, $given ) ) {
				$days = max( 1, (int) self::get( 'token_days' ) );
				setcookie( self::COOKIE, hash_hmac( 'sha256', $token, wp_salt( 'auth' ) ), array(
					'expires'  => time() + $days * DAY_IN_SECONDS,
					'path'     => COOKIEPATH ? COOKIEPATH : '/',
					'domain'   => COOKIE_DOMAIN,
					'secure'   => is_ssl(),
					'httponly' => true,
					'samesite' => 'Lax',
				) );
				wp_safe_redirect( remove_query_arg( 'ymlk-preview' ) );
				exit;
			}
		}
		// Admin preview of the page even when the mode is off.
		$preview = isset( $_GET['ymlkm-view'] ) && current_user_can( 'manage_options' ); // phpcs:ignore
		if ( ! $preview && ! self::should_block() ) {
			return;
		}
		self::render( $preview );
		exit;
	}

	public static function handle_posts() {
		if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['ymlkm_action'] ) ) { // phpcs:ignore
			return;
		}
		$action = sanitize_key( wp_unslash( $_POST['ymlkm_action'] ) ); // phpcs:ignore
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_ymlkm'] ?? '' ) ), 'ymlkm_' . $action ) ) {
			self::$notice = array( 'error', 'Your session expired. Please try again.', $action );
			return;
		}
		$ip  = preg_replace( '/[^0-9a-f:.]/i', '', (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) );
		$key = 'ymlkm_rl_' . $action . '_' . md5( $ip );
		$n   = (int) get_transient( $key );
		if ( $n >= ( 'login' === $action ? 6 : 5 ) ) {
			self::$notice = array( 'error', 'Too many attempts. Please wait a few minutes and try again.', $action );
			return;
		}
		set_transient( $key, $n + 1, 15 * MINUTE_IN_SECONDS );

		if ( 'login' === $action ) {
			$user = wp_signon( array(
				'user_login'    => sanitize_text_field( wp_unslash( $_POST['ymlkm_log'] ?? '' ) ),
				'user_password' => (string) wp_unslash( $_POST['ymlkm_pwd'] ?? '' ), // phpcs:ignore
				'remember'      => ! empty( $_POST['rememberme'] ),
			), is_ssl() );
			if ( is_wp_error( $user ) ) {
				self::$notice = array( 'error', self::login_error( $user, sanitize_text_field( wp_unslash( $_POST['ymlkm_log'] ?? '' ) ) ), 'login' );
				return;
			}
			if ( ! self::user_allowed( $user ) ) {
				wp_logout();
				self::$notice = array( 'error', 'This account does not have preview access yet. Please ask the site administrator.', 'login' );
				return;
			}
			delete_transient( $key );
			wp_safe_redirect( remove_query_arg( 'ymlkm-view', wp_unslash( $_SERVER['REQUEST_URI'] ?? home_url( '/' ) ) ) );
			exit;
		}

		if ( 'notify' === $action ) {
			if ( ! empty( $_POST['website'] ) ) { // honeypot
				self::$notice = array( 'ok', 'Thank you! We will let you know.', 'notify' );
				return;
			}
			$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
			if ( ! is_email( $email ) ) {
				self::$notice = array( 'error', 'Please enter a valid email address.', 'notify' );
				return;
			}
			$subs = (array) get_option( self::SUBS, array() );
			if ( ! isset( $subs[ strtolower( $email ) ] ) ) {
				$subs[ strtolower( $email ) ] = gmdate( 'Y-m-d H:i:s' );
				update_option( self::SUBS, $subs, false );
			}
			self::$notice = array( 'ok', 'Thank you! We will email you as soon as we launch.', 'notify' );
		}
	}

	/** Clear sign-in messages: unknown email, wrong password, missing fields, or the security plugin's own message. */
	private static function login_error( $error, $login ) {
		$code = $error->get_error_code();
		$is_email = is_email( $login );
		if ( in_array( $code, array( 'incorrect_password', 'invalid_username', 'invalid_email' ), true ) ) {
			$exists = $is_email ? (bool) get_user_by( 'email', $login ) : (bool) get_user_by( 'login', $login );
			if ( ! $exists ) {
				return $is_email ? 'We could not find an account with that email address. Please check it for typing mistakes.' : 'We could not find an account with that username. Try your email address instead.';
			}
			if ( 'incorrect_password' === $code ) {
				return 'That password is not correct. Please try again, or use "Forgot password?" to choose a new one.';
			}
			return 'Please sign in with your email address.';
		}
		if ( in_array( $code, array( 'empty_username', 'empty_password' ), true ) ) {
			return 'Please enter both your email address and your password.';
		}
		$msg = trim( wp_strip_all_tags( $error->get_error_message() ) );
		return $msg ? $msg : 'We could not sign you in. Please check your details and try again.';
	}

	/** Best photo / logo for this site. */
	public static function branding() {
		$s    = self::get();
		$logo = $s['logo'];
		if ( ! $logo && has_custom_logo() ) {
			$logo = wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' );
		}
		if ( ! $logo && function_exists( 'astra_get_option' ) ) {
			$logo = astra_get_option( 'transparent-header-logo' ) ?: '';
		}
		$icon = get_site_icon_url( 192 );
		if ( ! $logo && $icon ) {
			$logo = $icon;
		}
		$bg = $s['bg_image'];
		if ( ! $bg ) {
			$front = (int) get_option( 'page_on_front' );
			if ( $front && has_post_thumbnail( $front ) ) {
				$bg = get_the_post_thumbnail_url( $front, 'full' );
			}
		}
		if ( ! $bg ) {
			$img = get_posts( array( 'post_type' => 'attachment', 'post_mime_type' => array( 'image/jpeg', 'image/webp' ), 'numberposts' => 12, 'orderby' => 'date', 'order' => 'DESC', 'fields' => 'ids' ) );
			foreach ( $img as $id ) {
				$m = wp_get_attachment_metadata( $id );
				if ( ! empty( $m['width'] ) && $m['width'] >= 1400 && $m['width'] > ( $m['height'] ?? 0 ) ) {
					$bg = wp_get_attachment_image_url( $id, 'full' );
					break;
				}
			}
		}
		return array(
			'name'    => get_bloginfo( 'name' ),
			'tagline' => get_bloginfo( 'description' ),
			'logo'    => $logo,
			'icon'    => $icon,
			'bg'      => $bg,
		);
	}

	private static function render( $preview ) {
		$s      = self::get();
		$b      = self::branding();
		$notice = self::$notice;
		if ( ! $preview && 'maintenance' === $s['mode'] ) {
			status_header( 503 );
			header( 'Retry-After: 3600' );
		} else {
			status_header( 200 );
		}
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow' );
		header( 'Content-Type: text/html; charset=utf-8' );
		include YMLKM_DIR . 'templates/page.php';
	}

	/* ------------------------------------------------------------------
	 * Admin
	 * ---------------------------------------------------------------- */

	public static function menu() {
		add_options_page( 'YMLK Maintenance', 'YMLK Maintenance', 'manage_options', self::ADMIN_PAGE, array( __CLASS__, 'settings_page' ) );
	}

	public static function action_links( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=' . self::ADMIN_PAGE ) ) . '">Settings</a>' );
		return $links;
	}

	public static function register_settings() {
		register_setting( 'ymlkm', self::OPT, array( 'sanitize_callback' => array( __CLASS__, 'sanitize' ) ) );
	}

	public static function sanitize( $in ) {
		$d   = self::defaults();
		$cur = self::get();
		$out = array();
		$out['enabled']       = empty( $in['enabled'] ) ? 0 : 1;
		$out['mode']          = 'coming_soon' === ( $in['mode'] ?? '' ) ? 'coming_soon' : 'maintenance';
		$out['headline']      = sanitize_text_field( $in['headline'] ?? $d['headline'] );
		$out['message']       = sanitize_textarea_field( $in['message'] ?? $d['message'] );
		$out['launch']        = preg_match( '/^\d{4}-\d{2}-\d{2}(T\d{2}:\d{2})?$/', $in['launch'] ?? '' ) ? $in['launch'] : '';
		$out['progress']      = min( 100, max( 0, absint( $in['progress'] ?? 0 ) ) );
		$out['show_progress'] = empty( $in['show_progress'] ) ? 0 : 1;
		$out['show_notify']   = empty( $in['show_notify'] ) ? 0 : 1;
		$out['accent']        = sanitize_hex_color( $in['accent'] ?? '' ) ?: $d['accent'];
		foreach ( array( 'bg_image', 'logo', 'facebook', 'instagram', 'linkedin', 'tiktok', 'x' ) as $k ) {
			$out[ $k ] = esc_url_raw( $in[ $k ] ?? '' );
		}
		$out['email']       = sanitize_email( $in['email'] ?? '' );
		$out['phone']       = sanitize_text_field( $in['phone'] ?? '' );
		$out['whatsapp']    = preg_replace( '/[^0-9]/', '', (string) ( $in['whatsapp'] ?? '' ) );
		$roles              = array_keys( wp_roles()->roles );
		$out['roles']       = array_values( array_intersect( (array) ( $in['roles'] ?? array() ), $roles ) );
		$out['allow_paths'] = sanitize_textarea_field( $in['allow_paths'] ?? '' );
		$out['token']       = $cur['token'] ? $cur['token'] : wp_generate_password( 20, false, false );
		$out['token_days']  = min( 365, max( 1, absint( $in['token_days'] ?? 14 ) ) );
		return $out;
	}

	public static function new_token() {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'ymlkm_new_token' ) ) {
			wp_die( 'Not allowed.' );
		}
		$s          = self::get();
		$s['token'] = wp_generate_password( 20, false, false );
		update_option( self::OPT, $s );
		wp_safe_redirect( admin_url( 'options-general.php?page=' . self::ADMIN_PAGE . '&token=new' ) );
		exit;
	}

	public static function export_subscribers() {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'ymlkm_export' ) ) {
			wp_die( 'Not allowed.' );
		}
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="launch-subscribers-' . gmdate( 'Y-m-d' ) . '.csv"' );
		$out = fopen( 'php://output', 'w' ); // phpcs:ignore
		fputcsv( $out, array( 'email', 'signed_up_utc' ) );
		foreach ( (array) get_option( self::SUBS, array() ) as $email => $when ) {
			fputcsv( $out, array( $email, $when ) );
		}
		exit;
	}

	public static function admin_assets( $hook ) {
		if ( 'settings_page_' . self::ADMIN_PAGE !== $hook ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'ymlkm-admin', YMLKM_URL . 'assets/admin.js', array( 'jquery', 'wp-color-picker' ), YMLKM_VERSION, true );
		wp_enqueue_style( 'ymlkm-admin', YMLKM_URL . 'assets/admin.css', array(), YMLKM_VERSION );
	}

	public static function admin_bar( $bar ) {
		if ( ! current_user_can( 'manage_options' ) || ! self::get( 'enabled' ) ) {
			return;
		}
		$bar->add_node( array(
			'id'    => 'ymlkm',
			'title' => '<span class="ymlkm-dot"></span>Maintenance mode is ON',
			'href'  => admin_url( 'options-general.php?page=' . self::ADMIN_PAGE ),
			'meta'  => array( 'class' => 'ymlkm-bar' ),
		) );
	}

	public static function admin_bar_css() {
		if ( ! is_admin_bar_showing() || ! self::get( 'enabled' ) ) {
			return;
		}
		echo '<style>#wpadminbar .ymlkm-bar>.ab-item{background:#b32d2e!important;color:#fff!important;font-weight:600}#wpadminbar .ymlkm-dot{display:inline-block;width:8px;height:8px;border-radius:50%;background:#fff;margin-right:7px;animation:ymlkmp 1.6s infinite}@keyframes ymlkmp{50%{opacity:.3}}</style>';
	}

	public static function settings_page() {
		$s     = self::get();
		$b     = self::branding();
		$subs  = (array) get_option( self::SUBS, array() );
		$link  = add_query_arg( 'ymlk-preview', $s['token'], home_url( '/' ) );
		$roles = wp_roles()->get_names();
		$n     = self::OPT;
		include YMLKM_DIR . 'templates/settings.php';
	}
}

YMLK_Maintenance::init();
