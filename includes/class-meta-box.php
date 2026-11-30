<?php
/**
 * IDB SEO Meta Box
 *
 * กล่องกำหนดค่า SEO ต่อหน้า (SEO Title, Meta Description, Canonical, Robots)
 * แสดงในหน้าแก้ไขโพสต์และหน้า
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Meta_Box {

	/**
	 * รหัส Meta Box
	 *
	 * @var string
	 */
	protected $meta_box_id = 'idb_seo_meta_box';

	/**
	 * ชื่อคีย์เมทาดาตาที่เก็บค่า SEO ต่อหน้า
	 *
	 * @var array
	 */
	protected $meta_keys = array(
		'title'     => '_idb_seo_title',
		'description' => '_idb_seo_description',
		'canonical' => '_idb_seo_canonical',
		'robots'    => '_idb_seo_robots',
	);

	/**
	 * เริ่มต้นและลงทะเบียน Meta Box
	 */
	public function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_boxes' ) );
		add_action( 'save_post', array( $this, 'save_meta_box' ), 10, 3 );
	}

	/**
	 * เพิ่ม Meta Box ในหน้าแก้ไขเนื้อหา
	 */
	public function add_meta_boxes() {
		$screens = array( 'post', 'page' );

		foreach ( $screens as $screen ) {
			add_meta_box(
				$this->meta_box_id,
				__( 'IDB SEO', 'idb-seo' ),
				array( $this, 'render_meta_box' ),
				$screen,
				'side',
				'default'
			);
		}
	}

	/**
	 * แสดงฟอร์ม Meta Box
	 *
	 * @param WP_Post $post อ็อบเจกต์โพสต์
	 */
	public function render_meta_box( $post ) {
		wp_nonce_field( 'idb_seo_save_meta_box', 'idb_seo_meta_box_nonce' );

		$settings = $this->get_settings();
		$title        = get_post_meta( $post->ID, $this->meta_keys['title'], true );
		$description  = get_post_meta( $post->ID, $this->meta_keys['description'], true );
		$canonical    = get_post_meta( $post->ID, $this->meta_keys['canonical'], true );
		$robots       = get_post_meta( $post->ID, $this->meta_keys['robots'], true );

		require IDB_SEO_ADMIN . 'views/meta-box.php';
	}

	/**
	 * บันทึกค่า Meta Box เมื่อบันทึกโพสต์
	 *
	 * @param int     $post_id รหัสโพสต์
	 * @param WP_Post $post    อ็อบเจกต์โพสต์
	 * @param bool    $update  เป็นการอัปเดตหรือไม่
	 */
	public function save_meta_box( $post_id, $post, $update ) {
		// ตรวจสอบ nonce
		if ( ! isset( $_POST['idb_seo_meta_box_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['idb_seo_meta_box_nonce'] ) ), 'idb_seo_save_meta_box' ) ) {
			return;
		}

		// ไม่บันทึกในการบันทึกอัตโนมัติ (autosave)
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		// ตรวจสอบสิทธิ์
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// ลบทุกค่าเมทาดาตาก่อนเพื่อป้องกันค่าค้าง
		foreach ( $this->meta_keys as $key ) {
			delete_post_meta( $post_id, $key );
		}

		// บันทึกค่าใหม่ (เฉพาะค่าที่มี)
		if ( isset( $_POST['idb_seo_title'] ) ) {
			update_post_meta( $post_id, $this->meta_keys['title'], sanitize_text_field( wp_unslash( $_POST['idb_seo_title'] ) ) );
		}
		if ( isset( $_POST['idb_seo_description'] ) ) {
			update_post_meta( $post_id, $this->meta_keys['description'], sanitize_textarea_field( wp_unslash( $_POST['idb_seo_description'] ) ) );
		}
		if ( isset( $_POST['idb_seo_canonical'] ) ) {
			update_post_meta( $post_id, $this->meta_keys['canonical'], esc_url_raw( wp_unslash( $_POST['idb_seo_canonical'] ) ) );
		}
		if ( isset( $_POST['idb_seo_robots'] ) ) {
			update_post_meta( $post_id, $this->meta_keys['robots'], sanitize_text_field( wp_unslash( $_POST['idb_seo_robots'] ) ) );
		}
	}

	/**
	 * คืนค่าการตั้งค่าจากคลาส Settings
	 *
	 * @return array
	 */
	public function get_settings() {
		global $idb_seo_settings;
		return $idb_seo_settings ? $idb_seo_settings->get_settings() : array();
	}

	/**
	 * คืนค่า SEO Title ของหน้า (ถ้ามีการตั้งค่าแยก)
	 *
	 * @param int $post_id รหัสโพสต์
	 * @return string
	 */
	public function get_title( $post_id = 0 ) {
		if ( ! $post_id ) {
			$post_id = get_the_ID();
		}
		return get_post_meta( $post_id, $this->meta_keys['title'], true );
	}

	/**
	 * คืนค่า Meta Description ของหน้า (ถ้ามีการตั้งค่าแยก)
	 *
	 * @param int $post_id รหัสโพสต์
	 * @return string
	 */
	public function get_description( $post_id = 0 ) {
		if ( ! $post_id ) {
			$post_id = get_the_ID();
		}
		return get_post_meta( $post_id, $this->meta_keys['description'], true );
	}

	/**
	 * คืนค่า Canonical URL ของหน้า (ถ้ามีการตั้งค่าแยก)
	 *
	 * @param int $post_id รหัสโพสต์
	 * @return string
	 */
	public function get_canonical( $post_id = 0 ) {
		if ( ! $post_id ) {
			$post_id = get_the_ID();
		}
		return get_post_meta( $post_id, $this->meta_keys['canonical'], true );
	}

	/**
	 * คืนค่าคำสั่ง Robots ของหน้า (index/noindex ฯลฯ)
	 *
	 * @param int $post_id รหัสโพสต์
	 * @return string
	 */
	public function get_robots( $post_id = 0 ) {
		if ( ! $post_id ) {
			$post_id = get_the_ID();
		}
		return get_post_meta( $post_id, $this->meta_keys['robots'], true );
	}
}
