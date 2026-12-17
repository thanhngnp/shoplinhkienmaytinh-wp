<?php
/**
 * Plugin Name: Nút Liên Hệ Zalo - Facebook
 * Description: Hiện nút Zalo và Facebook nổi ở góc phải website.
 * Version: 1.0
 * License: GPL-2.0-or-later
 */

// 1. Chặn truy cập trực tiếp vào file.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 2. Đăng ký hai giá trị được lưu trong cơ sở dữ liệu.
add_action( 'admin_init', 'nlh_register_settings' );
function nlh_register_settings() {
	register_setting( 'nlh_group', 'nlh_zalo', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	register_setting( 'nlh_group', 'nlh_facebook', array( 'sanitize_callback' => 'esc_url_raw' ) );
}

// 3. Thêm trang cài đặt vào menu Settings.
add_action( 'admin_menu', 'nlh_add_menu' );
function nlh_add_menu() {
	add_options_page( 'Nút liên hệ', 'Nút liên hệ', 'manage_options', 'nut-lien-he', 'nlh_settings_page' );
}

// 4. Nội dung trang cài đặt.
function nlh_settings_page() {
	?>
	<div class="wrap">
		<h1>Nút liên hệ</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'nlh_group' ); ?>
			<p><label>Số Zalo<br>
				<input type="text" name="nlh_zalo" class="regular-text" value="<?php echo esc_attr( get_option( 'nlh_zalo' ) ); ?>">
			</label></p>
			<p><label>Link Facebook<br>
				<input type="url" name="nlh_facebook" class="regular-text" value="<?php echo esc_attr( get_option( 'nlh_facebook' ) ); ?>">
			</label></p>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

// 5. In hai nút ở cuối mỗi trang ngoài website.
add_action( 'wp_footer', 'nlh_show_buttons' );
function nlh_show_buttons() {
	$zalo     = preg_replace( '/\D/', '', (string) get_option( 'nlh_zalo' ) ); // Chỉ giữ chữ số.
	$facebook = get_option( 'nlh_facebook' );
	$style    = 'display:block;padding:12px 18px;border-radius:30px;color:#fff;text-decoration:none;font-weight:700;';

	echo '<div style="position:fixed;right:16px;bottom:16px;z-index:9999;display:flex;flex-direction:column;gap:8px;">';
	if ( $zalo ) {
		echo '<a style="' . esc_attr( $style . 'background:#0068ff;' ) . '" href="' . esc_url( 'https://zalo.me/' . $zalo ) . '" target="_blank" rel="noopener">Zalo</a>';
	}
	if ( $facebook ) {
		echo '<a style="' . esc_attr( $style . 'background:#1877f2;' ) . '" href="' . esc_url( $facebook ) . '" target="_blank" rel="noopener">Facebook</a>';
	}
	echo '</div>';
}
