<?php
/**
 * IDB SEO Schema Orchestrator
 *
 * รวม JSON-LD ทุกประเภทเป็น @graph เดียว และป้องกัน Schema ซ้ำกับปลั๊กอินอื่น
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Schema {

	/**
	 * ตรวจจับปลั๊กอิน SEO อื่นที่ออก Structured Data อยู่แล้ว
	 * ถ้าพบจะข้ามการออก Schema ของ IDB SEO เพื่อป้องกันความซ้ำซ้อน
	 *
	 * @return bool
	 */
	public static function has_conflict() {
		return (
			defined( 'WPSEO_VERSION' )
			|| class_exists( 'Yoast\\WP\\SEO\\Yoast' )
			|| defined( 'RANK_MATH_VERSION' )
			|| function_exists( 'rank_math' )
		);
	}

	/**
	 * เริ่มต้นและลงทะเบียน Hooks
	 */
	public function __construct() {
		add_action( 'wp_head', array( $this, 'output' ), 2 );
	}

	/**
	 * รวมและแสดงผล JSON-LD ในส่วนหัวของหน้าเว็บ
	 */
	public function output() {
		global $idb_seo_settings;

		if ( ! $idb_seo_settings || $idb_seo_settings->get( 'enable_schema' ) !== '1' ) {
			return;
		}

		// ป้องกัน Schema ซ้ำ: บันทึกสถานะไว้ให้ SEO Audit ตรวจสอบด้วย
		if ( self::has_conflict() ) {
			$GLOBALS['idb_seo_schema_conflict'] = true;
			return;
		}

		$graph = array_merge(
			IDB_SEO_Schema_Organization::get_data(),
			IDB_SEO_Schema_Article::get_data(),
			IDB_SEO_Schema_Breadcrumb::get_data(),
			IDB_SEO_Schema_Product::get_data()
		);

		if ( empty( $graph ) ) {
			return;
		}

		$data = array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		);

		$json = wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
		if ( false === $json ) {
			return;
		}

		echo '<script type="application/ld+json">' . $json . '</script>' . "\n";
	}
}
