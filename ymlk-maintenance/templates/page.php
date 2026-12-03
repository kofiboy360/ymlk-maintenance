<?php
/** @var array $s settings, @var array $b branding, @var array $notice, @var bool $preview */
defined( 'ABSPATH' ) || exit;

$accent   = $s['accent'] ? $s['accent'] : '#C9A24B';
$is_soon  = 'coming_soon' === $s['mode'];
$eyebrow  = $is_soon ? 'Coming soon' : 'Under construction';
$launch   = $s['launch'] ? strtotime( $s['launch'] . ( strlen( $s['launch'] ) === 10 ? 'T09:00' : '' ) . ':00 ' . wp_timezone_string() ) : 0;
$login_on = ! empty( $notice ) && 'login' === ( $notice[2] ?? '' );
$socials  = array_filter( array(
	'facebook'  => $s['facebook'],
	'instagram' => $s['instagram'],
	'linkedin'  => $s['linkedin'],
	'tiktok'    => $s['tiktok'],
	'x'         => $s['x'],
) );
$icons = array(
	'facebook'  => '<path d="M14 8h3V4h-3c-2.8 0-4 1.8-4 4.3V10H7v4h3v8h4v-8h3l1-4h-4V8.6c0-.4.3-.6.7-.6z"/>',
	'instagram' => '<path d="M12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 8.2a3.2 3.2 0 1 1 0-6.4 3.2 3.2 0 0 1 0 6.4zM17.3 5.5a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 0 0 0-2.4zM21.9 8c-.1-1.6-.4-3-1.6-4.2S17.6 2.2 16 2.1C14.3 2 9.7 2 8 2.1c-1.6.1-3 .4-4.2 1.6S2.2 6.4 2.1 8C2 9.7 2 14.3 2.1 16c.1 1.6.4 3 1.6 4.2s2.6 1.5 4.2 1.6c1.7.1 6.3.1 8 0 1.6-.1 3-.4 4.2-1.6s1.5-2.6 1.6-4.2c.1-1.7.1-6.3 0-8zm-2.2 9.9a3.3 3.3 0 0 1-1.8 1.8c-1.3.5-4.3.4-5.7.4s-4.4.1-5.7-.4a3.3 3.3 0 0 1-1.8-1.8c-.5-1.3-.4-4.3-.4-5.7s-.1-4.4.4-5.7a3.3 3.3 0 0 1 1.8-1.8c1.3-.5 4.3-.4 5.7-.4s4.4-.1 5.7.4a3.3 3.3 0 0 1 1.8 1.8c.5 1.3.4 4.3.4 5.7s.1 4.4-.4 5.7z"/>',
	'linkedin'  => '<path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.75h4V21H3zM9.5 9.75h3.8v1.6h.06c.53-1 1.83-2.05 3.77-2.05 4.03 0 4.77 2.65 4.77 6.1V21h-4v-5.1c0-1.22-.02-2.78-1.7-2.78-1.7 0-1.96 1.33-1.96 2.7V21h-4z"/>',
	'tiktok'    => '<path d="M16.6 5.8A4.3 4.3 0 0 1 15.5 3h-3.3v12.6a2.6 2.6 0 1 1-2.6-2.6c.3 0 .5 0 .8.1V9.7a6 6 0 1 0 5.1 5.9V9.3a7.4 7.4 0 0 0 4.3 1.4V7.4a4.3 4.3 0 0 1-3.2-1.6z"/>',
	'x'         => '<path d="M17.7 3h3.1l-6.8 7.8L22 21h-6.3l-4.9-6.4L5.2 21H2.1l7.3-8.3L1.7 3h6.4l4.4 5.9zm-1.1 16.2h1.7L7.5 4.7H5.7z"/>',
);
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<title><?php echo esc_html( $b['name'] . ' – ' . ( $is_soon ? 'Coming soon' : 'We’ll be right back' ) ); ?></title>
<?php if ( $b['icon'] ) : ?><link rel="icon" href="<?php echo esc_url( $b['icon'] ); ?>"><?php endif; ?>
<meta name="theme-color" content="#0b1220">
<link rel="stylesheet" href="<?php echo esc_url( YMLKM_URL . 'assets/maintenance.css?v=' . YMLKM_VERSION ); ?>">
<style>:root{--ac:<?php echo esc_attr( $accent ); ?>}</style>
</head>
<body class="ym<?php echo $login_on ? ' ym-login-open' : ''; ?>">
	<div class="ym-bg" aria-hidden="true">
		<?php if ( $b['bg'] ) : ?><div class="ym-photo" style="background-image:url('<?php echo esc_url( $b['bg'] ); ?>')"></div><?php endif; ?>
		<div class="ym-shade"></div>
		<div class="ym-aurora"><span></span><span></span><span></span></div>
		<canvas id="ym-net"></canvas>
		<div class="ym-spot"></div>
	</div>

	<?php if ( $preview ) : ?>
		<div class="ym-preview-bar">Preview of your maintenance page<?php echo self::get( 'enabled' ) ? ' – it is ON for visitors' : ' – it is OFF, visitors see the normal site'; ?>. <a href="<?php echo esc_url( admin_url( 'options-general.php?page=ymlk-maintenance' ) ); ?>">Settings</a></div>
	<?php endif; ?>

	<header class="ym-top">
		<a class="ym-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( $b['logo'] ) : ?><img src="<?php echo esc_url( $b['logo'] ); ?>" alt="<?php echo esc_attr( $b['name'] ); ?>"><?php else : ?><span><?php echo esc_html( $b['name'] ); ?></span><?php endif; ?>
		</a>
		<button type="button" class="ym-login-btn" data-ym-open>
			<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1a5 5 0 0 0-5 5v3H6a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-9a2 2 0 0 0-2-2h-1V6a5 5 0 0 0-5-5zm-3 5a3 3 0 0 1 6 0v3H9zm3 7a2 2 0 0 1 1 3.7V19h-2v-2.3A2 2 0 0 1 12 13z"/></svg>
			<span>Team login</span>
		</button>
	</header>

	<main class="ym-main">
		<section class="ym-card" data-tilt>
			<span class="ym-eyebrow"><i></i><?php echo esc_html( $eyebrow ); ?></span>
			<h1 class="ym-title"><?php echo esc_html( $s['headline'] ); ?></h1>
			<p class="ym-text"><?php echo nl2br( esc_html( $s['message'] ) ); ?></p>

			<?php if ( $launch && $launch > time() ) : ?>
				<div class="ym-count" data-launch="<?php echo esc_attr( $launch * 1000 ); ?>" aria-label="Time until launch">
					<div><b data-u="d">00</b><small>Days</small></div>
					<div><b data-u="h">00</b><small>Hours</small></div>
					<div><b data-u="m">00</b><small>Minutes</small></div>
					<div><b data-u="s">00</b><small>Seconds</small></div>
				</div>
			<?php endif; ?>

			<?php if ( $s['show_progress'] ) : ?>
				<div class="ym-progress" data-progress="<?php echo (int) $s['progress']; ?>">
					<div class="ym-progress-top"><span>Progress</span><b><span data-pct>0</span>%</b></div>
					<div class="ym-bar"><i></i></div>
				</div>
			<?php endif; ?>

			<?php if ( $s['show_notify'] ) : ?>
				<?php $nn = ( ! empty( $notice ) && 'notify' === ( $notice[2] ?? '' ) ) ? $notice : null; ?>
				<form class="ym-notify" method="post" action="">
					<input type="hidden" name="ymlkm_action" value="notify">
					<input type="hidden" name="_ymlkm" value="<?php echo esc_attr( wp_create_nonce( 'ymlkm_notify' ) ); ?>">
					<label class="ym-hp" aria-hidden="true">Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
					<?php if ( $nn && 'ok' === $nn[0] ) : ?>
						<p class="ym-ok"><svg viewBox="0 0 24 24"><path d="M9 16.2 4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4z"/></svg><?php echo esc_html( $nn[1] ); ?></p>
					<?php else : ?>
						<div class="ym-field">
							<input type="email" name="email" required placeholder="Your email address" aria-label="Email address">
							<button type="submit">Notify me</button>
						</div>
						<?php if ( $nn ) : ?><p class="ym-err"><?php echo esc_html( $nn[1] ); ?></p><?php endif; ?>
					<?php endif; ?>
				</form>
			<?php endif; ?>

			<?php if ( $s['email'] || $s['phone'] || $s['whatsapp'] ) : ?>
				<div class="ym-contact">
					<?php if ( $s['email'] ) : ?><a href="mailto:<?php echo esc_attr( antispambot( $s['email'] ) ); ?>"><svg viewBox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5z"/></svg><?php echo esc_html( antispambot( $s['email'] ) ); ?></a><?php endif; ?>
					<?php if ( $s['phone'] ) : ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $s['phone'] ) ); ?>"><svg viewBox="0 0 24 24"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></svg><?php echo esc_html( $s['phone'] ); ?></a><?php endif; ?>
					<?php if ( $s['whatsapp'] ) : ?><a href="https://wa.me/<?php echo esc_attr( $s['whatsapp'] ); ?>" target="_blank" rel="noopener"><svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.2c-.2.6-1.3 1.2-1.8 1.2s-1 .3-3.4-.7a11.6 11.6 0 0 1-4.6-4c-.4-.5-1.1-1.6-1.1-3s.7-2 1-2.3a1 1 0 0 1 .7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.3 0 .5l-.4.6-.4.4c-.1.2-.3.3-.1.6a9 9 0 0 0 1.7 2.1 8.2 8.2 0 0 0 2.4 1.5c.3.1.5.1.6-.1l.9-1c.2-.3.4-.2.6-.1l1.9.9c.3.1.5.2.5.3.1.2.1.7-.1 1.3z"/></svg>WhatsApp</a><?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $socials ) : ?>
				<div class="ym-social">
					<?php foreach ( $socials as $k => $url ) : ?>
						<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $k ) ); ?>"><svg viewBox="0 0 24 24"><?php echo $icons[ $k ]; // phpcs:ignore -- static SVG paths ?></svg></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</section>
	</main>

	<footer class="ym-foot">
		<span>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . $b['name'] ); ?></span>
		<span class="ym-sep">·</span>
		<a class="ym-credit" href="https://ymlktechnologies.com" target="_blank" rel="noopener">Developed by <b>YMLK Technologies</b></a>
	</footer>

	<div class="ym-panel" role="dialog" aria-modal="true" aria-labelledby="ym-login-title" aria-hidden="<?php echo $login_on ? 'false' : 'true'; ?>">
		<div class="ym-panel-in">
			<button type="button" class="ym-x" data-ym-close aria-label="Close">&times;</button>
			<div class="ym-panel-icon"><svg viewBox="0 0 24 24"><path d="M12 1a5 5 0 0 0-5 5v3H6a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-9a2 2 0 0 0-2-2h-1V6a5 5 0 0 0-5-5zm-3 5a3 3 0 0 1 6 0v3H9zm3 7a2 2 0 0 1 1 3.7V19h-2v-2.3A2 2 0 0 1 12 13z"/></svg></div>
			<h2 id="ym-login-title">Team &amp; client access</h2>
			<p class="ym-muted">Sign in with your <?php echo esc_html( $b['name'] ); ?> account to view the website while it is being built.</p>
			<?php if ( $login_on ) : ?><p class="ym-err ym-err-box"><?php echo esc_html( $notice[1] ); ?></p><?php endif; ?>
			<form method="post" action="" class="ym-login">
				<input type="hidden" name="ymlkm_action" value="login">
				<input type="hidden" name="_ymlkm" value="<?php echo esc_attr( wp_create_nonce( 'ymlkm_login' ) ); ?>">
				<label><span>Email or username</span><input type="text" name="ymlkm_log" autocomplete="username" required value="<?php echo esc_attr( sanitize_text_field( wp_unslash( $_POST['ymlkm_log'] ?? '' ) ) ); ?>"></label>
				<label><span>Password</span><input type="password" name="ymlkm_pwd" autocomplete="current-password" required></label>
				<div class="ym-row">
					<label class="ym-check"><input type="checkbox" name="rememberme" value="1"> Keep me signed in</label>
					<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>">Forgot password?</a>
				</div>
				<button type="submit" class="ym-submit">Sign in &amp; view site</button>
			</form>
			<p class="ym-muted ym-small">Only approved accounts can view the site before launch.</p>
		</div>
	</div>
	<div class="ym-scrim" data-ym-close></div>

	<script src="<?php echo esc_url( YMLKM_URL . 'assets/maintenance.js?v=' . YMLKM_VERSION ); ?>"></script>
</body>
</html>
