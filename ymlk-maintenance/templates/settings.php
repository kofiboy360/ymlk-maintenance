<?php
/** @var array $s, $b, $subs, $roles; @var string $link, $n */
defined( 'ABSPATH' ) || exit;
$f = function ( $k ) use ( $n ) {
	return esc_attr( $n . '[' . $k . ']' );
};
?>
<div class="wrap ymlkm-wrap">
	<div class="ymlkm-head">
		<div>
			<h1>YMLK Maintenance</h1>
			<p>Keep the website private while it is being built. Approved team members and clients sign in on the maintenance page to view the site.</p>
		</div>
		<a class="button button-hero ymlkm-preview" href="<?php echo esc_url( add_query_arg( 'ymlkm-view', 1, home_url( '/' ) ) ); ?>" target="_blank" rel="noopener">Preview page ↗</a>
	</div>

	<?php if ( isset( $_GET['token'] ) ) : // phpcs:ignore ?>
		<div class="notice notice-success is-dismissible"><p>A new secret preview link was created. The old link no longer works.</p></div>
	<?php endif; ?>
	<?php if ( defined( 'ASENHA_VERSION' ) || class_exists( 'ASENHA\Classes\Change_Login_URL' ) ) : ?>
		<div class="notice notice-info"><p><strong>Using ASE "Change Login URL"?</strong> Add <code>/</code> to ASE → Security → Change Login URL → <em>Allow login from</em>, so people can sign in from the maintenance page.</p></div>
	<?php endif; ?>

	<form method="post" action="options.php">
		<?php settings_fields( 'ymlkm' ); ?>

		<div class="ymlkm-card ymlkm-status <?php echo $s['enabled'] ? 'is-on' : ''; ?>">
			<label class="ymlkm-switch">
				<input type="checkbox" name="<?php echo $f( 'enabled' ); ?>" value="1" <?php checked( $s['enabled'] ); ?>>
				<span class="ymlkm-slider"></span>
			</label>
			<div>
				<strong><?php echo $s['enabled'] ? 'Maintenance mode is ON' : 'Maintenance mode is OFF'; ?></strong>
				<p><?php echo $s['enabled'] ? 'Visitors see the maintenance page. Approved accounts and secret-link holders see the real site.' : 'Visitors see the normal website.'; ?></p>
			</div>
			<div class="ymlkm-mode">
				<label><input type="radio" name="<?php echo $f( 'mode' ); ?>" value="maintenance" <?php checked( $s['mode'], 'maintenance' ); ?>> Maintenance <small>(tells search engines “back soon”, 503)</small></label>
				<label><input type="radio" name="<?php echo $f( 'mode' ); ?>" value="coming_soon" <?php checked( $s['mode'], 'coming_soon' ); ?>> Coming soon <small>(new site, 200)</small></label>
			</div>
		</div>

		<div class="ymlkm-grid">
			<div class="ymlkm-card">
				<h2>Message</h2>
				<p class="ymlkm-field"><label>Headline</label><input type="text" class="widefat" name="<?php echo $f( 'headline' ); ?>" value="<?php echo esc_attr( $s['headline'] ); ?>"></p>
				<p class="ymlkm-field"><label>Text</label><textarea class="widefat" rows="4" name="<?php echo $f( 'message' ); ?>"><?php echo esc_textarea( $s['message'] ); ?></textarea></p>
				<div class="ymlkm-two">
					<p class="ymlkm-field"><label>Launch date (optional countdown)</label><input type="datetime-local" name="<?php echo $f( 'launch' ); ?>" value="<?php echo esc_attr( strlen( $s['launch'] ) === 10 ? $s['launch'] . 'T09:00' : $s['launch'] ); ?>"></p>
					<p class="ymlkm-field"><label>Progress %</label><input type="number" min="0" max="100" name="<?php echo $f( 'progress' ); ?>" value="<?php echo (int) $s['progress']; ?>"></p>
				</div>
				<p><label><input type="checkbox" name="<?php echo $f( 'show_progress' ); ?>" value="1" <?php checked( $s['show_progress'] ); ?>> Show progress bar</label><br>
				<label><input type="checkbox" name="<?php echo $f( 'show_notify' ); ?>" value="1" <?php checked( $s['show_notify'] ); ?>> Show “Notify me at launch” email box</label></p>
			</div>

			<div class="ymlkm-card">
				<h2>Look</h2>
				<p class="ymlkm-hint">Leave empty to use this site’s own logo and a photo from the site automatically.</p>
				<div class="ymlkm-media">
					<div class="ymlkm-thumb ymlkm-thumb-logo" data-for="logo" style="<?php echo $b['logo'] ? 'background-image:url(' . esc_url( $b['logo'] ) . ')' : ''; ?>"></div>
					<div><label>Logo</label><input type="url" class="widefat" data-media="logo" name="<?php echo $f( 'logo' ); ?>" value="<?php echo esc_attr( $s['logo'] ); ?>" placeholder="Automatic: site logo"><button type="button" class="button" data-pick="logo">Choose…</button></div>
				</div>
				<div class="ymlkm-media">
					<div class="ymlkm-thumb" data-for="bg_image" style="<?php echo $b['bg'] ? 'background-image:url(' . esc_url( $b['bg'] ) . ')' : ''; ?>"></div>
					<div><label>Background photo</label><input type="url" class="widefat" data-media="bg_image" name="<?php echo $f( 'bg_image' ); ?>" value="<?php echo esc_attr( $s['bg_image'] ); ?>" placeholder="Automatic: a large photo from the site"><button type="button" class="button" data-pick="bg_image">Choose…</button></div>
				</div>
				<p class="ymlkm-field"><label>Accent colour</label><input type="text" class="ymlkm-color" name="<?php echo $f( 'accent' ); ?>" value="<?php echo esc_attr( $s['accent'] ); ?>"></p>
			</div>

			<div class="ymlkm-card">
				<h2>Contact &amp; social</h2>
				<div class="ymlkm-two">
					<p class="ymlkm-field"><label>Email</label><input type="email" class="widefat" name="<?php echo $f( 'email' ); ?>" value="<?php echo esc_attr( $s['email'] ); ?>"></p>
					<p class="ymlkm-field"><label>Phone</label><input type="text" class="widefat" name="<?php echo $f( 'phone' ); ?>" value="<?php echo esc_attr( $s['phone'] ); ?>"></p>
				</div>
				<p class="ymlkm-field"><label>WhatsApp number (with country code, digits only)</label><input type="text" class="widefat" name="<?php echo $f( 'whatsapp' ); ?>" value="<?php echo esc_attr( $s['whatsapp'] ); ?>" placeholder="233241234567"></p>
				<div class="ymlkm-two">
					<?php foreach ( array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'tiktok' => 'TikTok', 'x' => 'X (Twitter)' ) as $k => $label ) : ?>
						<p class="ymlkm-field"><label><?php echo esc_html( $label ); ?></label><input type="url" class="widefat" name="<?php echo $f( $k ); ?>" value="<?php echo esc_attr( $s[ $k ] ); ?>" placeholder="https://"></p>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="ymlkm-card">
				<h2>Who can view the site</h2>
				<p class="ymlkm-hint">These roles can sign in on the maintenance page and browse the real site. Administrators always can.</p>
				<div class="ymlkm-roles">
					<?php foreach ( $roles as $key => $label ) : ?>
						<label><input type="checkbox" name="<?php echo esc_attr( $n ); ?>[roles][]" value="<?php echo esc_attr( $key ); ?>" <?php checked( in_array( $key, (array) $s['roles'], true ) || 'administrator' === $key ); ?> <?php disabled( 'administrator' === $key ); ?>> <?php echo esc_html( translate_user_role( $label ) ); ?></label>
					<?php endforeach; ?>
				</div>
				<h3>Secret preview link</h3>
				<p class="ymlkm-hint">Share with a client who has no account. Opening it unlocks the site in that browser for the number of days below.</p>
				<div class="ymlkm-copy"><input type="text" readonly value="<?php echo esc_attr( $link ); ?>" onclick="this.select()"><button type="button" class="button" data-copy>Copy</button></div>
				<p class="ymlkm-field ymlkm-inline"><label>Link unlocks for</label><input type="number" min="1" max="365" name="<?php echo $f( 'token_days' ); ?>" value="<?php echo (int) $s['token_days']; ?>"> days</p>
				<p><a class="button-link-delete" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=ymlkm_new_token' ), 'ymlkm_new_token' ) ); ?>" onclick="return confirm('Create a new link? The current link will stop working.');">Create a new link (turns the old one off)</a></p>
				<h3>Pages that stay open</h3>
				<p class="ymlkm-hint">One path per line, e.g. <code>client-portal</code> or <code>my-account</code>. wp-admin, the login page, payment callbacks (wc-api) and the REST API always work.</p>
				<textarea class="widefat" rows="3" name="<?php echo $f( 'allow_paths' ); ?>"><?php echo esc_textarea( $s['allow_paths'] ); ?></textarea>
			</div>
		</div>

		<div class="ymlkm-card ymlkm-subs">
			<div><h2>Launch list</h2><p><?php echo count( $subs ); ?> <?php echo 1 === count( $subs ) ? 'person has' : 'people have'; ?> asked to be notified at launch.</p></div>
			<?php if ( $subs ) : ?><a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=ymlkm_export' ), 'ymlkm_export' ) ); ?>">Download CSV</a><?php endif; ?>
		</div>

		<div class="ymlkm-save"><?php submit_button( 'Save settings', 'primary large', 'submit', false ); ?><span class="ymlkm-by">YMLK Maintenance <?php echo esc_html( YMLKM_VERSION ); ?> · <a href="https://ymlktechnologies.com" target="_blank" rel="noopener">YMLK Technologies</a></span></div>
	</form>
</div>
