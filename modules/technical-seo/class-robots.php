<?php
/**
 * IDB SEO Robots.txt
 *
 * จัดการเนื้อหาของไฟล์ Robots.txt ของเว็บไซต์
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Robots {

	/**
	 * เริ่มต้นและลงทะเบียน Hooks
	 *
	 * ใช้ robots_txt filter แทนการ hook do_robots โดยตรง เพราะ WordPress Core
	 * ก็ hook do_robots ไว้เช่นกัน (default-filters.php) → ถ้า echo + exit ใน do_robots
	 * Core จะเขียน robots.txt ชุดของตัวเองก่อน ทำให้เนื้อหาซ้ำกัน
	 * การ return ค่าจาก robots_txt filter จะแทนที่ output ของ Core ได้โดยสมบูรณ์
	 */
	public function __construct() {
		add_filter( 'robots_txt', array( $this, 'filter_robots_txt' ), 10, 2 );
	}

	/**
	 * ตรวจสอบว่าเปิดใช้งานการจัดการ Robots.txt หรือไม่
	 *
	 * @return bool
	 */
	protected function is_enabled() {
		global $idb_seo_settings;
		if ( ! $idb_seo_settings ) {
			return false;
		}
		$enabled = $idb_seo_settings->get( 'enable_robots' );
		return '1' === (string) $enabled;
	}

	/**
	 * แทนที่เนื้อหา Robots.txt ด้วยชุดเดียวของ IDB SEO
	 *
	 * @param string $output เนื้อหาที่ WordPress Core สร้างไว้
	 * @param bool   $public สถานะการเปิดเผยเว็บไซต์
	 * @return string
	 */
	public function filter_robots_txt( $output, $public ) {
		if ( ! $this->is_enabled() ) {
			return $output;
		}

		$lines = array();
		$lines[] = 'User-agent: *';
		$lines[] = 'Allow: /';

		$site_url = trailingslashit( home_url() );
		$lines[] = 'Sitemap: ' . $site_url . 'sitemap.xml';

		return implode( "\n", $lines ) . "\n";
	}
}
