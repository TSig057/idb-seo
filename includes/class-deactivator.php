<?php
/**
 * IDB SEO Deactivator
 *
 * ทำงานเมื่อปลั๊กอินถูกปิดใช้งาน
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Deactivator {

	/**
	 * เรียกใช้เมื่อปิดใช้งานปลั๊กอิน
	 */
	public static function deactivate() {
		// รีเซ็ตกฎการเขียน URL เมื่อปลั๊กอินถูกปิดใช้งาน
		flush_rewrite_rules();
	}
}
