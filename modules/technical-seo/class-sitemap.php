<?php
/**
 * IDB SEO XML Sitemap
 *
 * สร้าง XML Sitemap ที่ /sitemap.xml ประกอบด้วยโพสต์, หน้า และหมวดหมู่
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Sitemap {

	/**
	 * คำสั่งควบคุมการเขียน URL ของ Sitemap
	 *
	 * @var string
	 */
	protected $query_var = 'idb_seo_sitemap';

	/**
	 * เริ่มต้นและลงทะเบียน Hooks
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_rewrite' ) );
		add_action( 'template_redirect', array( $this, 'maybe_output_sitemap' ) );
		add_filter( 'query_vars', array( $this, 'register_query_var' ) );
	}

	/**
	 * ลงทะเบียน query var ให้ WordPress รับรู้ เพื่อให้ get_query_var() อ่านค่าได้
	 * (ถ้าไม่ register WordPress จะตัด query var ที่ไม่รู้จักออกจาก query_vars)
	 *
	 * @param array $vars รายการ query vars ของ WordPress
	 * @return array
	 */
	public function register_query_var( $vars ) {
		$vars[] = $this->query_var;
		return $vars;
	}

	/**
	 * ตรวจสอบว่าเปิดใช้งาน Sitemap หรือไม่
	 *
	 * @return bool
	 */
	protected function is_enabled() {
		global $idb_seo_settings;
		if ( ! $idb_seo_settings ) {
			return false;
		}
		$enabled = $idb_seo_settings->get( 'enable_sitemap' );
		return '1' === (string) $enabled;
	}

	/**
	 * ลงทะเบียนกฎการเขียน URL สำหรับ /sitemap.xml
	 */
	public function register_rewrite() {
		if ( ! $this->is_enabled() ) {
			return;
		}

		add_rewrite_rule( '^sitemap\.xml$', 'index.php?' . $this->query_var . '=1', 'top' );
	}

	/**
	 * ตรวจสอบและส่งออก XML Sitemap เมื่อขอ /sitemap.xml
	 */
	public function maybe_output_sitemap() {
		if ( ! $this->is_enabled() ) {
			return;
		}

		if ( get_query_var( $this->query_var ) ) {
			header( 'Content-Type: application/xml; charset=UTF-8' );
			echo $this->generate_sitemap();
			exit;
		}
	}

	/**
	 * สร้างเนื้อหา XML Sitemap
	 *
	 * @return string
	 */
	protected function generate_sitemap() {
		$urlset = array();
		$urlset[] = '<?xml version="1.0" encoding="UTF-8"?>';
		$urlset[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">';

		// หน้าแรก (ไม่ระบุ lastmod เพราะไม่มีวันแก้ไขที่แน่นอน)
		$urlset[] = $this->url_entry( home_url( '/' ), '', 'daily', 1.0 );

		// โพสต์ทั้งหมดที่เผยแพร่แล้ว
		$posts = get_posts( array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
		) );
		foreach ( $posts as $post ) {
			$urlset[] = $this->url_entry( get_permalink( $post->ID ), get_post_modified_time( 'c', true, $post->ID ), 'weekly', 0.8 );
		}

		// หน้าทั้งหมดที่เผยแพร่แล้ว
		$pages = get_posts( array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
		) );
		foreach ( $pages as $post ) {
			$urlset[] = $this->url_entry( get_permalink( $post->ID ), get_post_modified_time( 'c', true, $post->ID ), 'monthly', 0.7 );
		}

		// หมวดหมู่ทั้งหมด
		$categories = get_categories( array( 'hide_empty' => false ) );
		foreach ( $categories as $category ) {
			$urlset[] = $this->url_entry( get_term_link( $category ), '', 'weekly', 0.6 );
		}

		$urlset[] = '</urlset>';

		return implode( "\n", $urlset );
	}

	/**
	 * สร้างแท็ก <url> รายการเดียวสำหรับ Sitemap
	 *
	 * @param string $loc     URL ของหน้า
	 * @param string $lastmod เวลาแก้ไขล่าสุด (ISO 8601)
	 * @param string $changefreq ความถี่ที่เปลี่ยนแปลง
	 * @param float  $priority ความสำคัญ
	 * @return string
	 */
	protected function url_entry( $loc, $lastmod = '', $changefreq = 'weekly', $priority = 0.5 ) {
		$entry = array();
		$entry[] = '<url>';
		$entry[] = '  <loc>' . esc_url( $loc ) . '</loc>';
		if ( $lastmod ) {
			$entry[] = '  <lastmod>' . esc_html( $lastmod ) . '</lastmod>';
		}
		$entry[] = '  <changefreq>' . esc_html( $changefreq ) . '</changefreq>';
		$entry[] = '  <priority>' . number_format( (float) $priority, 1 ) . '</priority>';
		$entry[] = '</url>';

		return implode( "\n", $entry );
	}
}
