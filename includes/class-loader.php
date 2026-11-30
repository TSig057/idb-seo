<?php
/**
 * IDB SEO Class Loader
 *
 * โหลดคลาสทั้งหมดของปลั๊กอินและลงทะเบียน Hooks ที่จำเป็น
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Loader {

	/**
	 * เวอร์ชันของปลั๊กอิน
	 *
	 * @var string
	 */
	public $version = IDB_SEO_VERSION;

	/**
	 * เริ่มต้นปลั๊กอิน
	 */
	public function init() {
		$this->load_classes();
		$this->init_hooks();
	}

	/**
	 * โหลดไฟล์แปลภาษาของปลั๊กอิน
	 */
	public function load_textdomain() {
		load_plugin_textdomain( 'idb-seo', false, dirname( plugin_basename( IDB_SEO_PLUGIN_FILE ) ) . '/languages/' );
	}

	/**
	 * โหลดไฟล์คลาสทั้งหมดที่จำเป็น
	 */
	private function load_classes() {
		require_once IDB_SEO_INCLUDES . 'class-settings.php';
		require_once IDB_SEO_INCLUDES . 'class-meta-box.php';
		require_once IDB_SEO_INCLUDES . 'class-update-checker.php';
		require_once IDB_SEO_INCLUDES . 'class-activator.php';
		require_once IDB_SEO_INCLUDES . 'class-deactivator.php';

		require_once IDB_SEO_MODULES . 'technical-seo/class-canonical.php';
		require_once IDB_SEO_MODULES . 'technical-seo/class-sitemap.php';
		require_once IDB_SEO_MODULES . 'technical-seo/class-robots.php';

		require_once IDB_SEO_MODULES . 'schema/organization.php';
		require_once IDB_SEO_MODULES . 'schema/article.php';
		require_once IDB_SEO_MODULES . 'schema/breadcrumb.php';
		require_once IDB_SEO_MODULES . 'schema/product.php';
		require_once IDB_SEO_MODULES . 'schema/class-schema.php';

		require_once IDB_SEO_MODULES . 'internal-links/class-link-analysis.php';
		require_once IDB_SEO_MODULES . 'internal-links/class-orphan-pages.php';

		require_once IDB_SEO_MODULES . 'audit/class-recommendations.php';
		require_once IDB_SEO_MODULES . 'audit/class-scanner.php';

		require_once IDB_SEO_ADMIN . 'class-admin.php';
		require_once IDB_SEO_ADMIN . 'class-audit-page.php';
	}

	/**
	 * สร้างอ็อบเจกต์คลาสและลงทะเบียน Hooks
	 */
	private function init_hooks() {
		add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );

		// Activation / Deactivation (Uninstall จัดการโดยไฟล์ uninstall.php ที่ระดับรากตามมาตรฐาน WordPress)
		register_activation_hook( IDB_SEO_PLUGIN_FILE, array( 'IDB_SEO_Activator', 'activate' ) );
		register_deactivation_hook( IDB_SEO_PLUGIN_FILE, array( 'IDB_SEO_Deactivator', 'deactivate' ) );

		// ระบบ Settings (เก็บเป็น global ให้คลาสอื่นอ้างอิงได้)
		$GLOBALS['idb_seo_settings'] = new IDB_SEO_Settings();

		// Meta Box สำหรับกำหนด SEO ต่อหน้า (เก็บเป็น global ให้คลาสอื่นอ้างอิงได้)
		$GLOBALS['idb_seo_meta_box'] = new IDB_SEO_Meta_Box();

		// Technical SEO
		new IDB_SEO_Canonical();
		new IDB_SEO_Sitemap();
		new IDB_SEO_Robots();

		// Structured Data (JSON-LD)
		new IDB_SEO_Schema();

		// หน้าจัดการใน Admin
		new IDB_SEO_Admin();
		new IDB_SEO_Audit_Page();

		// ระบบตรวจสอบอัปเดตจาก GitHub
		new IDB_SEO_Update_Checker();
	}
}
