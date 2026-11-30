<?php
/**
 * IDB SEO Update Checker
 *
 * ตรวจสอบเวอร์ชันใหม่จาก GitHub Releases, แจ้งเตือนในหน้า Admin,
 * และเชื่อมต่อกับ WordPress Update Mechanism เพื่ออัปเดตปลั๊กอินจาก GitHub
 * ต้องกำหนดที่อยู่ GitHub Repository ในหน้าตั้งค่าปลั๊กอินก่อนจึงจะทำงาน
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Update_Checker {

	/**
	 * ชื่อ transient ที่ใช้เก็บข้อมูลเวอร์ชันล่าสุด
	 *
	 * @var string
	 */
	protected $transient_name = 'idb_seo_update_check';

	/**
	 * ระยะเวลาคงอยู่ของ transient (12 ชั่วโมง)
	 *
	 * @var int
	 */
	protected $transient_expiration = 12 * HOUR_IN_SECONDS;

	/**
	 * ชื่อปลั๊กอินตามรูปแบบ plugin_basename (เช่น idb-seo/idb-seo.php)
	 *
	 * @var string
	 */
	protected $plugin_basename = '';

	/**
	 * Slug ของปลั๊กอิน
	 *
	 * @var string
	 */
	protected $plugin_slug = 'idb-seo';

	/**
	 * เริ่มต้นและลงทะเบียน Hooks
	 */
	public function __construct() {
		if ( function_exists( 'plugin_basename' ) ) {
			$this->plugin_basename = plugin_basename( IDB_SEO_PLUGIN_FILE );
		}

		add_action( 'admin_init', array( $this, 'maybe_check_update' ), 10 );
		add_action( 'admin_notices', array( $this, 'show_update_notice' ) );

		// เชื่อมต่อกับ WordPress Update Mechanism เพื่อให้กด "Update Now" ได้
		add_filter( 'pre_set_site_transient_update_plugins', array( $this, 'inject_update' ) );
	}

	/**
	 * ตรวจสอบการอัปเดตถ้ายังไม่ได้ตรวจสอบภายในระยะเวลาที่กำหนด
	 */
	public function maybe_check_update() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$repo_url = $this->get_repo_url();
		if ( empty( $repo_url ) ) {
			return;
		}

		// ถ้าเพิ่งตรวจสอบไปแล้ว ไม่ต้องซ้ำ
		if ( false !== get_site_transient( $this->transient_name ) ) {
			return;
		}

		$latest = $this->fetch_latest_version( $repo_url );
		if ( is_wp_error( $latest ) ) {
			return;
		}

		set_site_transient( $this->transient_name, $latest, $this->transient_expiration );
	}

	/**
	 * ดึงข้อมูลเวอร์ชันล่าสุดจาก GitHub Releases API
	 *
	 * @param string $repo_url ที่อยู่ repository เช่น https://github.com/user/repo
	 * @return array|WP_Error
	 */
	protected function fetch_latest_version( $repo_url ) {
		$api_url = $this->repo_url_to_api( $repo_url );
		if ( empty( $api_url ) ) {
			return new WP_Error( 'idb_seo_invalid_repo', __( 'ที่อยู่ GitHub Repository ไม่ถูกต้อง', 'idb-seo' ) );
		}

		$response = wp_safe_remote_get( $api_url, array(
			'timeout'   => 10,
			'headers'   => array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'IDB-SEO-Update-Checker/' . IDB_SEO_VERSION,
			),
		) );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$code = wp_remote_retrieve_response_code( $response );
		if ( 200 !== $code ) {
			return new WP_Error( 'idb_seo_api_error', sprintf( __( 'GitHub API ตอบกลับรหัส %d', 'idb-seo' ), $code ) );
		}

		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );

		if ( ! is_array( $data ) || empty( $data['tag_name'] ) ) {
			return new WP_Error( 'idb_seo_invalid_response', __( 'ไม่สามารถอ่านข้อมูลเวอร์ชันจาก GitHub ได้', 'idb-seo' ) );
		}

		// เลือก URL สำหรับดาวน์โหลด: Release Asset (.zip) ก่อน, สำรองด้วย zipball
		$zip_url = '';
		if ( ! empty( $data['assets'] ) && is_array( $data['assets'] ) ) {
			foreach ( $data['assets'] as $asset ) {
				if ( isset( $asset['content_type'] ) && 'application/zip' === $asset['content_type'] && ! empty( $asset['browser_download_url'] ) ) {
					$zip_url = esc_url_raw( $asset['browser_download_url'] );
					break;
				}
			}
		}
		if ( empty( $zip_url ) && ! empty( $data['zipball_url'] ) ) {
			$zip_url = esc_url_raw( $data['zipball_url'] );
		}

		return array(
			'version'   => ltrim( $data['tag_name'], 'v' ),
			'url'       => isset( $data['html_url'] ) ? esc_url_raw( $data['html_url'] ) : '',
			'zip_url'   => $zip_url,
			'published' => isset( $data['published_at'] ) ? $data['published_at'] : '',
		);
	}

	/**
	 * แปลงที่อยู่ repository เป็น Endpoint ของ GitHub Releases API
	 * รองรับทั้ง https://github.com/user/repo และ https://github.com/user/repo.git
	 *
	 * @param string $repo_url
	 * @return string
	 */
	protected function repo_url_to_api( $repo_url ) {
		$repo_url = rtrim( trim( $repo_url ), '/' );
		$pattern = '#^https?://github\.com/([^/]+)/([^/]+?)(?:\.git)?$#i';
		if ( ! preg_match( $pattern, $repo_url, $matches ) ) {
			return '';
		}

		return 'https://api.github.com/repos/' . $matches[1] . '/' . $matches[2] . '/releases/latest';
	}

	/**
	 * คืนค่าที่อยู่ repository จากการตั้งค่า
	 *
	 * @return string
	 */
	protected function get_repo_url() {
		global $idb_seo_settings;
		if ( ! $idb_seo_settings ) {
			return '';
		}
		return $idb_seo_settings->get( 'github_repo_url', '' );
	}

	/**
	 * คืนค่าข้อมูลเวอร์ชันล่าสุดที่แคชไว้
	 *
	 * @return array|false
	 */
	public function get_latest() {
		return get_site_transient( $this->transient_name );
	}

	/**
	 * เพิ่มข้อมูลเวอร์ชันใหม่เข้า WordPress Update transient
	 * ทำให้หน้า Plugins → Update Now ทำงานผ่าน WordPress Update Mechanism จริง
	 *
	 * @param object|array $transient ข้อมูล update ของ WordPress
	 * @return object|array
	 */
	public function inject_update( $transient ) {
		if ( empty( $transient ) || ! isset( $transient->response ) || ! is_array( $transient->response ) ) {
			return $transient;
		}

		$repo_url = $this->get_repo_url();
		if ( empty( $repo_url ) ) {
			return $transient;
		}

		$latest = $this->get_latest();
		if ( ! $latest || empty( $latest['version'] ) || empty( $latest['zip_url'] ) ) {
			return $transient;
		}

		if ( version_compare( IDB_SEO_VERSION, $latest['version'], '>=' ) ) {
			return $transient;
		}

		$transient->response[ $this->plugin_basename ] = (object) array(
			'id'           => $this->plugin_basename,
			'slug'         => $this->plugin_slug,
			'plugin'       => $this->plugin_basename,
			'new_version'  => $latest['version'],
			'url'          => $latest['url'],
			'package'      => $latest['zip_url'],
			'icons'        => array(),
			'banners'      => array(),
			'banners_low'  => array(),
			'banners_high' => array(),
			'tested'       => '',
			'requires_php' => '',
		);

		return $transient;
	}

	/**
	 * แสดงข้อความแจ้งเตือนการอัปเดตใน Admin
	 */
	public function show_update_notice() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$repo_url = $this->get_repo_url();
		if ( empty( $repo_url ) ) {
			return;
		}

		$latest = $this->get_latest();
		if ( ! $latest || empty( $latest['version'] ) ) {
			return;
		}

		if ( version_compare( IDB_SEO_VERSION, $latest['version'], '<' ) ) {
			$update_url  = esc_url( admin_url( 'plugins.php' ) );
			$release_url = ! empty( $latest['url'] ) ? esc_url( $latest['url'] ) : '';

			echo '<div class="notice notice-success is-dismissible">';
			echo '<p>' . sprintf(
				/* translators: %s = เวอร์ชันใหม่ */
				esc_html__( 'มีเวอร์ชันใหม่ของ IDB SEO พร้อมอัปเดต (%s) กรุณาอัปเดตเพื่อรับฟีเจอร์และการปรับปรุงล่าสุด', 'idb-seo' ),
				esc_html( $latest['version'] )
			) . '</p>';

			echo '<p><a href="' . esc_url( $update_url ) . '">' . esc_html__( 'ไปที่หน้า Plugins เพื่ออัปเดต', 'idb-seo' ) . '</a>';

			if ( ! empty( $release_url ) ) {
				echo ' &middot; <a href="' . esc_url( $release_url ) . '" target="_blank" rel="noopener">' . esc_html__( 'ดูรายละเอียดการเปลี่ยนแปลงบน GitHub', 'idb-seo' ) . '</a>';
			}

			echo '</p></div>';
		}
	}
}
