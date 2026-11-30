<?php
/**
 * IDB SEO Canonical URL
 *
 * สร้างแท็ก rel="canonical" สำหรับแต่ละหน้า
 * รองรับ Canonical URL ที่กำหนดเองจาก Meta Box ต่อหน้า
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Canonical {

	/**
	 * เริ่มต้นและลงทะเบียน Hooks
	 */
	public function __construct() {
		add_action( 'wp_head', array( $this, 'output_canonical' ), 10 );
	}

	/**
	 * ตรวจสอบว่าเปิดใช้งาน Canonical URL หรือไม่
	 *
	 * @return bool
	 */
	protected function is_enabled() {
		global $idb_seo_settings;
		return $idb_seo_settings && $idb_seo_settings->get( 'enable_canonical' ) === '1';
	}

	/**
	 * คืนค่า Canonical URL ของหน้าปัจจุบัน
	 *
	 * @return string|false URL หรือ false ถ้าไม่ควรแสดง Canonical
	 */
	public function get_canonical_url() {
		global $idb_seo_meta_box;

		// ถ้ามี Canonical URL ที่กำหนดไว้ใน Meta Box ให้ใช้ค่านั้น
		if ( $idb_seo_meta_box ) {
			$custom = $idb_seo_meta_box->get_canonical( get_the_ID() );
			if ( ! empty( $custom ) ) {
				return esc_url_raw( $custom );
			}
		}

		// ถ้าไม่มีการกำหนดเอง ให้สร้างจาก Permalink ของหน้าปัจจุบัน
		if ( is_singular() ) {
			return get_permalink();
		}

		if ( is_home() || is_front_page() ) {
			return home_url( '/' );
		}

		if ( is_post_type_archive() ) {
			return get_post_type_archive_link( get_post_type() );
		}

		if ( is_category() || is_tag() || is_tax() ) {
			return get_term_link( get_queried_object() );
		}

		if ( is_archive() ) {
			return get_post_type_archive_link( get_post_type() );
		}

		return false;
	}

	/**
	 * แสดงแท็ก Canonical URL ในส่วนหัวของหน้าเว็บ
	 */
	public function output_canonical() {
		if ( ! $this->is_enabled() ) {
			return;
		}

		// ไม่แสดง Canonical ในหน้าที่ไม่ควรทำดัชนี (เช่นผลการค้นหา, หน้า 404)
		if ( is_search() || is_404() || is_attachment() ) {
			return;
		}

		$url = $this->get_canonical_url();
		if ( ! $url ) {
			return;
		}

		echo '<link rel="canonical" href="' . esc_url( $url ) . '" />' . "\n";
	}
}
