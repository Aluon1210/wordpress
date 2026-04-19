<?php
/**
 * Template name: AZ Home - Landing
 *
 * Landing page template (no header/footer) for a multi-industry company:
 * Ads, Graphic Design, Web Development, etc.
 *
 * @package          Flatsome\Templates
 * @flatsome-version 3.17.6
 */

add_action( 'wp_enqueue_scripts', function () {
	$css_rel_path = '/assets/css/azhome-landing.css';
	$css_abs_path = get_template_directory() . $css_rel_path;

	wp_enqueue_style(
		'azhome-landing',
		get_template_directory_uri() . $css_rel_path,
		array(),
		file_exists( $css_abs_path ) ? (string) filemtime( $css_abs_path ) : null
	);
}, 20 );

$azhome_contact_state = array(
	'sent'   => false,
	'error'  => '',
	'values' => array(
		'name'    => '',
		'email'   => '',
		'phone'   => '',
		'service' => '',
		'message' => '',
	),
);

if ( isset( $_GET['azhome_sent'] ) && '1' === (string) $_GET['azhome_sent'] ) {
	$azhome_contact_state['sent'] = true;
}

if ( 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) && isset( $_POST['azhome_contact_submit'] ) ) {
	$nonce = isset( $_POST['azhome_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['azhome_contact_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'azhome_contact' ) ) {
		$azhome_contact_state['error'] = 'Phiên gửi form đã hết hạn. Vui lòng thử lại.';
	} else {
		$azhome_contact_state['values'] = array(
			'name'    => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
			'email'   => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
			'phone'   => isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '',
			'service' => isset( $_POST['service'] ) ? sanitize_text_field( wp_unslash( $_POST['service'] ) ) : '',
			'message' => isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '',
		);

		$name    = $azhome_contact_state['values']['name'];
		$email   = $azhome_contact_state['values']['email'];
		$phone   = $azhome_contact_state['values']['phone'];
		$service = $azhome_contact_state['values']['service'];
		$message = $azhome_contact_state['values']['message'];

		if ( '' === $name || '' === $email || '' === $message ) {
			$azhome_contact_state['error'] = 'Vui lòng nhập Họ tên, Email và Nội dung.';
		} elseif ( ! is_email( $email ) ) {
			$azhome_contact_state['error'] = 'Email không hợp lệ. Vui lòng kiểm tra lại.';
		} else {
			// Default: send to site admin email. You can replace it with your own email.
			$recipient = get_option( 'admin_email' );

			$subject = sprintf( 'Liên hệ từ AZ Home Landing: %s', $name );
			$body    = "Bạn có liên hệ mới từ landing page AZ Home.\n\n"
				. "Họ tên: {$name}\n"
				. "Email: {$email}\n"
				. ( $phone ? "SĐT: {$phone}\n" : '' )
				. ( $service ? "Dịch vụ quan tâm: {$service}\n" : '' )
				. "\nNội dung:\n{$message}\n";

			$headers = array();
			$headers[] = 'Content-Type: text/plain; charset=UTF-8';
			// Help deliverability: set Reply-To as the user email.
			$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';

			$sent = wp_mail( $recipient, $subject, $body, $headers );
			if ( $sent ) {
				$redirect = add_query_arg( 'azhome_sent', '1', get_permalink() );
				wp_safe_redirect( $redirect );
				exit;
			}

			$azhome_contact_state['error'] = 'Gửi email thất bại. Vui lòng thử lại hoặc liên hệ qua hotline/email.';
		}
	}
}

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="<?php flatsome_html_classes(); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<link rel="profile" href="http://gmpg.org/xfn/11" />
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />

	<?php wp_head(); ?>
</head>

<body <?php body_class( 'azhome-landing' ); ?>>
<?php do_action( 'flatsome_after_body_open' ); ?>
<?php wp_body_open(); ?>

<a class="azhome-skip" href="#azhome-main"><?php esc_html_e( 'Skip to content', 'flatsome' ); ?></a>

<header class="azhome-header" role="banner">
	<div class="azhome-container azhome-header__inner">
		<a class="azhome-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<span class="azhome-brand__logo" aria-hidden="true">AZ</span>
			<span class="azhome-brand__text">
				<span class="azhome-brand__name">AZ Home</span>
				<span class="azhome-brand__tagline">Tầm nhìn &amp; Hành động</span>
			</span>
		</a>

		<nav class="azhome-nav" aria-label="<?php esc_attr_e( 'Primary', 'flatsome' ); ?>">
			<a href="#linh-vuc">Lĩnh vực</a>
			<a href="#quy-trinh">Quy trình</a>
			<a href="#du-an">Dự án</a>
			<a href="#lien-he" class="azhome-nav__cta">Nhận tư vấn</a>
		</nav>
	</div>
</header>

<main id="azhome-main" class="azhome-main" role="main">
	<section class="azhome-hero">
		<div class="azhome-container azhome-hero__grid">
			<div class="azhome-hero__content">
				<p class="azhome-eyebrow">Công ty đa ngành • Tư duy hệ thống • Triển khai thực chiến</p>
				<h1 class="azhome-h1">
					AZ Home giúp bạn <span class="azhome-highlight">tăng trưởng bền vững</span>
					từ chiến lược đến thực thi.
				</h1>
				<p class="azhome-lead">
					Chúng tôi kết hợp <strong>Marketing hiệu suất</strong>, <strong>Thiết kế thương hiệu</strong> và <strong>Lập trình web</strong>
					để tạo ra một hệ sinh thái tăng trưởng đồng bộ.
				</p>

				<div class="azhome-hero__cta">
					<a class="azhome-btn azhome-btn--primary" href="#lien-he">Nhận tư vấn miễn phí</a>
					<a class="azhome-btn azhome-btn--ghost" href="#linh-vuc">Xem dịch vụ</a>
				</div>

				<ul class="azhome-stats" aria-label="Highlights">
					<li class="azhome-stat">
						<span class="azhome-stat__num">3</span>
						<span class="azhome-stat__label">mũi nhọn triển khai</span>
					</li>
					<li class="azhome-stat">
						<span class="azhome-stat__num">7+</span>
						<span class="azhome-stat__label">hạng mục bàn giao</span>
					</li>
					<li class="azhome-stat">
						<span class="azhome-stat__num">14</span>
						<span class="azhome-stat__label">ngày ra bản đầu</span>
					</li>
				</ul>
			</div>

			<div class="azhome-hero__card" aria-label="Quick intro">
				<div class="azhome-card">
					<div class="azhome-card__badge">AZ Framework</div>
					<h2 class="azhome-h2">Tầm nhìn rõ — Hành động đúng</h2>
					<p class="azhome-muted">
						Chúng tôi ưu tiên “đúng mục tiêu” hơn “làm cho có”: thiết kế hệ thống, đo lường chuẩn, tối ưu liên tục.
					</p>
					<ul class="azhome-checks">
						<li>Audit nhanh &amp; đề xuất lộ trình</li>
						<li>Triển khai theo sprint rõ đầu ra</li>
						<li>Báo cáo minh bạch theo KPI</li>
					</ul>
					<a class="azhome-card__link" href="#quy-trinh">Xem quy trình triển khai →</a>
				</div>
			</div>
		</div>
	</section>

	<section id="linh-vuc" class="azhome-section">
		<div class="azhome-container">
			<header class="azhome-section__head">
				<h2 class="azhome-h2">Các lĩnh vực triển khai</h2>
				<p class="azhome-muted">Tập trung vào những gì tạo ra kết quả đo lường được và nâng cấp thương hiệu lâu dài.</p>
			</header>

			<div class="azhome-grid azhome-grid--3">
				<article class="azhome-service">
					<div class="azhome-service__icon" aria-hidden="true">↗</div>
					<h3 class="azhome-h3">Chạy quảng cáo</h3>
					<p class="azhome-muted">Meta Ads, Google Ads, TikTok Ads — tối ưu theo phễu và dữ liệu.</p>
					<ul class="azhome-list">
						<li>Setup tracking &amp; events</li>
						<li>Creative testing</li>
						<li>Tối ưu CPL/CPA/ROAS</li>
					</ul>
				</article>

				<article class="azhome-service">
					<div class="azhome-service__icon" aria-hidden="true">✦</div>
					<h3 class="azhome-h3">Thiết kế đồ họa</h3>
					<p class="azhome-muted">Thiết kế thương hiệu và ấn phẩm chuyển đổi: đẹp, rõ, đúng thông điệp.</p>
					<ul class="azhome-list">
						<li>Brand guideline mini</li>
						<li>Key visual campaign</li>
						<li>Landing visuals</li>
					</ul>
				</article>

				<article class="azhome-service">
					<div class="azhome-service__icon" aria-hidden="true">⌘</div>
					<h3 class="azhome-h3">Lập trình web</h3>
					<p class="azhome-muted">Website/landing tối ưu tốc độ, SEO cơ bản, dễ mở rộng, dễ vận hành.</p>
					<ul class="azhome-list">
						<li>UI/UX theo mục tiêu</li>
						<li>SEO on-page nền tảng</li>
						<li>Tối ưu Core Web Vitals</li>
					</ul>
				</article>
			</div>
		</div>
	</section>

	<section class="azhome-section azhome-section--alt">
		<div class="azhome-container azhome-split">
			<div>
				<h2 class="azhome-h2">Tầm nhìn</h2>
				<p class="azhome-lead">Xây hệ tăng trưởng gọn, đo lường rõ, vận hành bền.</p>
				<p class="azhome-muted">
					Không chạy theo “trend” ngắn hạn. AZ Home thiết kế nền tảng: thương hiệu — kênh — nội dung — công nghệ,
					để mỗi đồng chi trả tạo ra tài sản dài hạn.
				</p>
			</div>
			<div>
				<h2 class="azhome-h2">Hành động</h2>
				<p class="azhome-muted">
					Mỗi dự án được chia theo sprint với đầu ra rõ ràng. Bạn luôn biết tuần này làm gì, tuần sau tối ưu gì,
					và KPI đang thay đổi ra sao.
				</p>
				<div class="azhome-pills" role="list" aria-label="Deliverables">
					<span class="azhome-pill" role="listitem">Kế hoạch triển khai</span>
					<span class="azhome-pill" role="listitem">Creative &amp; nội dung</span>
					<span class="azhome-pill" role="listitem">Landing/website</span>
					<span class="azhome-pill" role="listitem">Tracking &amp; báo cáo</span>
					<span class="azhome-pill" role="listitem">Tối ưu chuyển đổi</span>
				</div>
			</div>
		</div>
	</section>

	<section id="quy-trinh" class="azhome-section">
		<div class="azhome-container">
			<header class="azhome-section__head">
				<h2 class="azhome-h2">Quy trình triển khai</h2>
				<p class="azhome-muted">Nhanh nhưng không ẩu: rõ yêu cầu, rõ KPI, rõ đầu ra.</p>
			</header>

			<ol class="azhome-steps">
				<li>
					<h3 class="azhome-h3">Khảo sát &amp; mục tiêu</h3>
					<p class="azhome-muted">Nắm sản phẩm, khách hàng, lợi thế cạnh tranh, mục tiêu &amp; ngân sách.</p>
				</li>
				<li>
					<h3 class="azhome-h3">Chiến lược &amp; đo lường</h3>
					<p class="azhome-muted">Lên phễu, thông điệp, tracking, KPI &amp; kế hoạch test.</p>
				</li>
				<li>
					<h3 class="azhome-h3">Thiết kế &amp; nội dung</h3>
					<p class="azhome-muted">Key visual, ad creatives, landing content theo hành vi người dùng.</p>
				</li>
				<li>
					<h3 class="azhome-h3">Triển khai &amp; tối ưu</h3>
					<p class="azhome-muted">Chạy chiến dịch, đo lường, tối ưu theo chu kỳ, báo cáo minh bạch.</p>
				</li>
			</ol>
		</div>
	</section>

	<section id="du-an" class="azhome-section azhome-section--alt">
		<div class="azhome-container">
			<header class="azhome-section__head">
				<h2 class="azhome-h2">Một số dự án tiêu biểu</h2>
				<p class="azhome-muted">Bạn có thể thay phần này bằng ảnh thật/portfolio sau khi có dữ liệu.</p>
			</header>

			<div class="azhome-grid azhome-grid--3">
				<div class="azhome-work">
					<div class="azhome-work__thumb" aria-hidden="true"></div>
					<div class="azhome-work__body">
						<h3 class="azhome-h3">Dự án #01</h3>
						<p class="azhome-muted">Landing + Ads + Tracking chuẩn chuyển đổi.</p>
					</div>
				</div>
				<div class="azhome-work">
					<div class="azhome-work__thumb" aria-hidden="true"></div>
					<div class="azhome-work__body">
						<h3 class="azhome-h3">Dự án #02</h3>
						<p class="azhome-muted">Thiết kế thương hiệu + bộ nhận diện mini.</p>
					</div>
				</div>
				<div class="azhome-work">
					<div class="azhome-work__thumb" aria-hidden="true"></div>
					<div class="azhome-work__body">
						<h3 class="azhome-h3">Dự án #03</h3>
						<p class="azhome-muted">Website doanh nghiệp tối ưu tốc độ &amp; SEO.</p>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section id="lien-he" class="azhome-section">
		<div class="azhome-container azhome-contact">
			<div class="azhome-contact__left">
				<h2 class="azhome-h2">Nhận tư vấn cho dự án của bạn</h2>
				<p class="azhome-muted">
					Gửi brief (ngành, mục tiêu, ngân sách dự kiến) — AZ Home sẽ phản hồi lộ trình đề xuất.
				</p>

				<div class="azhome-contact__cards">
					<div class="azhome-mini">
						<div class="azhome-mini__k">Email</div>
						<div class="azhome-mini__v"><a href="mailto:contact@azhome.vn">contact@azhome.vn</a></div>
					</div>
					<div class="azhome-mini">
						<div class="azhome-mini__k">Hotline</div>
						<div class="azhome-mini__v"><a href="tel:+84900000000">(+84) 900 000 000</a></div>
					</div>
					<div class="azhome-mini">
						<div class="azhome-mini__k">Địa chỉ</div>
						<div class="azhome-mini__v">TP. Hồ Chí Minh, Việt Nam</div>
					</div>
				</div>

				<div class="azhome-contact__cta">
					<a class="azhome-btn azhome-btn--primary" href="mailto:contact@azhome.vn?subject=Brief%20du%20an%20-%20AZ%20Home">Gửi brief qua email</a>
					<a class="azhome-btn azhome-btn--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>">Về trang chủ</a>
				</div>
			</div>

			<div class="azhome-contact__right">
				<div class="azhome-card azhome-card--soft">
					<h3 class="azhome-h3">Form liên hệ</h3>

					<?php if ( $azhome_contact_state['sent'] ) : ?>
						<div class="azhome-alert azhome-alert--ok" role="status">
							<strong>Đã gửi thành công.</strong> AZ Home sẽ liên hệ lại sớm.
						</div>
					<?php endif; ?>

					<?php if ( $azhome_contact_state['error'] ) : ?>
						<div class="azhome-alert azhome-alert--err" role="alert">
							<strong>Chưa gửi được.</strong> <?php echo esc_html( $azhome_contact_state['error'] ); ?>
						</div>
					<?php endif; ?>

					<form class="azhome-form" method="post" action="#lien-he" novalidate>
						<?php wp_nonce_field( 'azhome_contact', 'azhome_contact_nonce' ); ?>

						<div class="azhome-field">
							<label for="azhome-name">Họ tên *</label>
							<input id="azhome-name" name="name" type="text" autocomplete="name" required value="<?php echo esc_attr( $azhome_contact_state['values']['name'] ); ?>" />
						</div>

						<div class="azhome-field azhome-field--2">
							<div>
								<label for="azhome-email">Email *</label>
								<input id="azhome-email" name="email" type="email" autocomplete="email" required value="<?php echo esc_attr( $azhome_contact_state['values']['email'] ); ?>" />
							</div>
							<div>
								<label for="azhome-phone">Số điện thoại</label>
								<input id="azhome-phone" name="phone" type="tel" autocomplete="tel" value="<?php echo esc_attr( $azhome_contact_state['values']['phone'] ); ?>" />
							</div>
						</div>

						<div class="azhome-field">
							<label for="azhome-service">Bạn quan tâm dịch vụ</label>
							<select id="azhome-service" name="service">
								<?php
								$service_value = (string) $azhome_contact_state['values']['service'];
								$options       = array(
									'' => '— Chọn dịch vụ —',
									'Chạy quảng cáo' => 'Chạy quảng cáo',
									'Thiết kế đồ họa' => 'Thiết kế đồ họa',
									'Lập trình web' => 'Lập trình web',
									'Khác' => 'Khác',
								);
								foreach ( $options as $val => $label ) {
									printf(
										'<option value="%s"%s>%s</option>',
										esc_attr( $val ),
										selected( $service_value, $val, false ),
										esc_html( $label )
									);
								}
								?>
							</select>
						</div>

						<div class="azhome-field">
							<label for="azhome-message">Nội dung *</label>
							<textarea id="azhome-message" name="message" rows="5" required><?php echo esc_textarea( $azhome_contact_state['values']['message'] ); ?></textarea>
						</div>

						<button class="azhome-btn azhome-btn--primary azhome-form__submit" type="submit" name="azhome_contact_submit" value="1">
							Gửi liên hệ
						</button>

						<p class="azhome-muted azhome-small azhome-form__note">
							Email sẽ được gửi tới <strong><?php echo esc_html( (string) get_option( 'admin_email' ) ); ?></strong>.
							Bạn có thể đổi email nhận trong file template nếu muốn.
						</p>
					</form>
				</div>
			</div>
		</div>
	</section>
</main>

<footer class="azhome-footer" role="contentinfo">
	<div class="azhome-container azhome-footer__inner">
		<div class="azhome-footer__left">
			<div class="azhome-footer__brand">AZ Home</div>
			<div class="azhome-small azhome-muted">© <?php echo esc_html( (string) gmdate( 'Y' ) ); ?>. All rights reserved.</div>
		</div>
		<div class="azhome-footer__right">
			<a class="azhome-small" href="#azhome-main">Lên đầu trang</a>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

