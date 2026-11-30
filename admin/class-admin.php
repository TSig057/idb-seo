<?php
/**
 * IDB SEO Admin
 *
 * จัดการเมนูและหน้าจัดการปลั๊กอินใน Admin
 * รวมถึงการแทรก SEO Title และ Meta Description ในส่วนหัวของหน้าเว็บ
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Admin {

	/**
	 * ธงบอกว่าเริ่ม output buffer สำหรับลบ description ของธีมแล้วหรือไม่
	 *
	 * @var bool
	 */
	private $theme_buffer_started = false;

	/**
	 * เริ่มต้นและลงทะเบียน Hooks
	 */
	public function __construct() {
		// โหลด CSS/JS ของหน้าแอดมิน
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );

		// เริ่ม output buffer ก่อนเทมเพลตโหลด เพื่อจับ Meta Description ที่ธีมอาจ echo ไว้แล้ว
		add_action( 'template_redirect', array( $this, 'start_theme_buffer' ), 1 );

		// ก่อนที่ปลั๊กอินจะเขียน Meta Description ให้ลบของธีมออกจาก buffer ก่อน (priority 10 < 11)
		add_action( 'wp_head', array( $this, 'flush_theme_buffer' ), 10 );

		// แทรก Meta Description ในส่วนหัวของหน้าเว็บ
		add_action( 'wp_head', array( $this, 'output_meta_description' ), 11 );

		// ตรวจสอบและแทรกคำสั่ง Robots แบบเมทาตาก (noindex ฯลฯ)
		add_action( 'wp_head', array( $this, 'output_robots_meta' ), 12 );

		// กรองชื่อเอกสาร (SEO Title)
		add_filter( 'pre_get_document_title', array( $this, 'filter_document_title' ), 10 );
	}

	/**
	 * โหลดไฟล์ CSS และ JavaScript สำหรับหน้าแอดมินของปลั๊กอินนี้เท่านั้น
	 */
	public function enqueue_assets( $hook ) {
		if ( 'settings_page_idb-seo-settings' !== $hook ) {
			return;
		}

		wp_enqueue_style( 'idb-seo-admin', IDB_SEO_PLUGIN_URL . 'assets/css/admin.css', array(), IDB_SEO_VERSION );
		wp_enqueue_script( 'idb-seo-admin', IDB_SEO_PLUGIN_URL . 'assets/js/admin.js', array(), IDB_SEO_VERSION, true );
	}

	/**
	 * ตรวจสอบว่าปลั๊กอินมี Meta Description ที่จะแสดงบนหน้านี้หรือไม่
	 *
	 * @return bool
	 */
	private function has_description() {
		global $idb_seo_settings, $idb_seo_meta_box;

		$description = '';
		if ( is_singular() && $idb_seo_meta_box ) {
			$description = $idb_seo_meta_box->get_description( get_the_ID() );
		}
		if ( empty( $description ) && $idb_seo_settings ) {
			$description = $idb_seo_settings->get( 'default_description' );
		}

		return ! empty( $description );
	}

	/**
	 * เริ่ม output buffer ก่อนเทมเพลตโหลด เพื่อจับ Meta Description ที่ธีม echo ไว้แล้ว
	 * ทำงานเฉพาะหน้า Frontend ที่ปลั๊กอินมีคำอธิบายจะแสดงเท่านั้น
	 */
	public function start_theme_buffer() {
		// ไม่ทำงานบน Admin, AJAX, Cron, REST, Feed หรือหน้า Special (robots/sitemap)
		if ( is_admin() || wp_doing_ajax() || ( defined( 'DOING_CRON' ) && DOING_CRON ) || is_feed() ) {
			return;
		}

		if ( ! $this->has_description() ) {
			return;
		}

		ob_start();
		$this->theme_buffer_started = true;
	}

	/**
	 * ปิด output buffer และลบ Meta Description ที่ธีมสร้างไว้ก่อน wp_head
	 * เรียกที่ priority 10 เพื่อให้ description ของปลั๊กอิน (priority 11) ถูกเขียนในลำดับถัดไป
	 */
	public function flush_theme_buffer() {
		if ( ! $this->theme_buffer_started ) {
			return;
		}

		$buffer = ob_get_clean();

		// ลบแท็ก Meta Description ทุกอันที่ธีม echo ไว้ก่อน wp_head
		$buffer = preg_replace( '/<meta[^>]+name=["\']description["\'][^>]*>\s*/i', '', $buffer );

		echo $buffer;
		$this->theme_buffer_started = false;
	}

	/**
	 * แสดง Meta Description ในส่วนหัวของหน้าเว็บ
	 */
	public function output_meta_description() {
		global $idb_seo_settings, $idb_seo_meta_box;

		$description = '';
		$post_id = get_the_ID();

		// ถ้าเป็นหน้าเดี่ยวและมีคำอธิบายที่ตั้งค่าแยก ให้ใช้ค่านั้น
		if ( is_singular() && $idb_seo_meta_box ) {
			$description = $idb_seo_meta_box->get_description( $post_id );
		}

		// ถ้ายังไม่มีคำอธิบาย ให้ใช้ค่าเริ่มต้นจากการตั้งค่า
		if ( empty( $description ) && $idb_seo_settings ) {
			$description = $idb_seo_settings->get( 'default_description' );
		}

		if ( empty( $description ) ) {
			return;
		}

		echo '<meta name="description" content="' . esc_attr( $description ) . '" />' . "\n";
	}

	/**
	 * แสดงคำสั่ง Robots แบบเมทาตาก (เช่น noindex) สำหรับหน้าที่กำหนด
	 */
	public function output_robots_meta() {
		global $idb_seo_meta_box;

		if ( ! $idb_seo_meta_box ) {
			return;
		}

		$robots = $idb_seo_meta_box->get_robots( get_the_ID() );
		if ( empty( $robots ) ) {
			return;
		}

		echo '<meta name="robots" content="' . esc_attr( $robots ) . '" />' . "\n";
	}

	/**
	 * กรองชื่อเอกสารเพื่อใช้ SEO Title ที่ตั้งค่าไว้
	 *
	 * @param string $title ชื่อเอกสารเดิม
	 * @return string
	 */
	public function filter_document_title( $title ) {
		global $idb_seo_settings, $idb_seo_meta_box;

		if ( ! is_singular() || ! $idb_seo_meta_box ) {
			return $title;
		}

		$custom_title = $idb_seo_meta_box->get_title( get_the_ID() );
		if ( empty( $custom_title ) ) {
			return $title;
		}

		return $custom_title;
	}
}
