<?php
/**
 * IDB SEO — Admin Audit Page
 *
 * หน้าสั่งตรวจ SEO และแสดงผลลัพธ์พร้อมคำแนะนำ
 * การสแกนเกิดขึ้นเมื่อผู้ดูแลกดปุ่มเท่านั้น
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Audit_Page {

	/**
	 * ชื่อ transient ที่เก็บผลการตรวจล่าสุด
	 *
	 * @var string
	 */
	protected $transient_name = 'idb_seo_audit_results';

	/**
	 * เริ่มต้นและลงทะเบียน Hooks
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_page' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_post_idb_seo_run_audit', array( $this, 'handle_scan' ) );
	}

	/**
	 * เพิ่มเมนูหน้า SEO Audit
	 */
	public function add_page() {
		add_options_page(
			__( 'IDB SEO Audit', 'idb-seo' ),
			__( 'SEO Audit', 'idb-seo' ),
			'manage_options',
			'idb-seo-audit',
			array( $this, 'render' )
		);
	}

	/**
	 * โหลด Assets เฉพาะหน้า Audit
	 *
	 * @param string $hook
	 */
	public function enqueue_assets( $hook ) {
		if ( 'settings_page_idb-seo-audit' !== $hook ) {
			return;
		}

		wp_enqueue_style( 'idb-seo-admin', IDB_SEO_PLUGIN_URL . 'assets/css/admin.css', array(), IDB_SEO_VERSION );
		wp_enqueue_script( 'idb-seo-admin', IDB_SEO_PLUGIN_URL . 'assets/js/admin.js', array(), IDB_SEO_VERSION, true );
	}

	/**
	 * รับคำสั่งสแกนจากฟอร์ม แล้วเก็บผลไว้ใน transient
	 */
	public function handle_scan() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'คุณไม่มีสิทธิ์ที่จำเป็นสำหรับการกระทำนี้', 'idb-seo' ) );
		}

		check_admin_referer( 'idb_seo_run_audit' );

		$scanner = new IDB_SEO_Scanner();
		$issues  = $scanner->run();

		set_transient( $this->transient_name, array(
			'time'   => current_time( 'timestamp' ),
			'issues' => $issues,
		), HOUR_IN_SECONDS );

		wp_safe_redirect( admin_url( 'options-general.php?page=idb-seo-audit&scanned=1' ) );
		exit;
	}

	/**
	 * แสดงหน้า Audit
	 */
	public function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$results = get_transient( $this->transient_name );
		$grouped = array();

		if ( is_array( $results ) && ! empty( $results['issues'] ) ) {
			$recommendations = new IDB_SEO_Recommendations();
			$grouped = $recommendations->format( $results['issues'] );
		}

		require IDB_SEO_ADMIN . 'views/audit.php';
	}
}
