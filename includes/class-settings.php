<?php
/**
 * IDB SEO Settings
 *
 * ระบบตั้งค่า SEO ระดับเว็บไซต์และฟิลด์ต่าง ๆ
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Settings {

	/**
	 * ชื่อกลุ่มตัวเลือก (option group) สำหรับการลงทะเบียนการตั้งค่า
	 *
	 * @var string
	 */
	protected $option_group = 'idb_seo_settings';

	/**
	 * ชื่อตัวเลือกที่เก็บในฐานข้อมูล
	 *
	 * @var string
	 */
	protected $option_name = 'idb_seo_options';

	/**
	 * ค่าเริ่มต้นของการตั้งค่า
	 *
	 * @var array
	 */
	protected $defaults = array(
		'site_name'              => '',
		'organization_name'      => '',
		'default_title_template' => '%site_name% | %page_title%',
		'default_description'    => '',
		'github_repo_url'        => '',
		'enable_sitemap'         => '1',
		'enable_canonical'       => '1',
		'enable_robots'          => '1',
		'enable_schema'          => '1',
		'schema_business_type'   => 'Organization',
		'schema_logo'            => '',
		'schema_telephone'       => '',
		'schema_address'         => '',
		'schema_geo_latitude'    => '',
		'schema_geo_longitude'   => '',
	);

	/**
	 * เริ่มต้นและลงทะเบียนการตั้งค่า
	 */
	public function __construct() {
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
	}

	/**
	 * คืนค่าการตั้งค่าทั้งหมด (ค่าเริ่มต้นหากยังไม่มีการตั้งค่า)
	 *
	 * @return array
	 */
	public function get_settings() {
		return (array) get_option( $this->option_name, $this->defaults );
	}

	/**
	 * คืนค่าการตั้งค่ารายตัว
	 *
	 * @param string $key คีย์ของการตั้งค่า
	 * @param mixed  $default ค่าเริ่มต้นหากไม่พบ
	 * @return mixed
	 */
	public function get( $key, $default = '' ) {
		$settings = $this->get_settings();
		return isset( $settings[ $key ] ) ? $settings[ $key ] : $default;
	}

	/**
	 * ลงทะเบียนการตั้งค่าและหน้าตั้งค่า
	 */
	public function register_settings() {
		register_setting( $this->option_group, $this->option_name, array(
			'type'         => 'array',
			'sanitize_callback' => array( $this, 'sanitize' ),
			'show_in_rest' => false,
		) );

		add_settings_section( 'idb_seo_section_general', __( 'การตั้งค่าทั่วไป', 'idb-seo' ), array( $this, 'section_general_intro' ), $this->option_group );
		add_settings_section( 'idb_seo_section_technical', __( 'Technical SEO', 'idb-seo' ), array( $this, 'section_technical_intro' ), $this->option_group );
		add_settings_section( 'idb_seo_section_schema', __( 'Structured Data (Schema)', 'idb-seo' ), array( $this, 'section_schema_intro' ), $this->option_group );

		// ฟิลด์ทั่วไป
		add_settings_field( 'idb_seo_site_name', __( 'ชื่อเว็บไซต์ (สำหรับชื่อองค์กร)', 'idb-seo' ), array( $this, 'field_site_name' ), $this->option_group, 'idb_seo_section_general' );
		add_settings_field( 'idb_seo_organization_name', __( 'ชื่อองค์กร', 'idb-seo' ), array( $this, 'field_organization_name' ), $this->option_group, 'idb_seo_section_general' );
		add_settings_field( 'idb_seo_default_title_template', __( 'แม่แบบ SEO Title เริ่มต้น', 'idb-seo' ), array( $this, 'field_default_title_template' ), $this->option_group, 'idb_seo_section_general' );
		add_settings_field( 'idb_seo_default_description', __( 'คำอธิบาย Meta เริ่มต้น', 'idb-seo' ), array( $this, 'field_default_description' ), $this->option_group, 'idb_seo_section_general' );
		add_settings_field( 'idb_seo_github_repo_url', __( 'ที่อยู่ GitHub Repository (สำหรับอัปเดต)', 'idb-seo' ), array( $this, 'field_github_repo_url' ), $this->option_group, 'idb_seo_section_general' );

		// ฟิลด์ Technical SEO
		add_settings_field( 'idb_seo_enable_sitemap', __( 'เปิดใช้งาน XML Sitemap', 'idb-seo' ), array( $this, 'field_enable_sitemap' ), $this->option_group, 'idb_seo_section_technical' );
		add_settings_field( 'idb_seo_enable_canonical', __( 'เปิดใช้งาน Canonical URL', 'idb-seo' ), array( $this, 'field_enable_canonical' ), $this->option_group, 'idb_seo_section_technical' );
		add_settings_field( 'idb_seo_enable_robots', __( 'จัดการ Robots.txt', 'idb-seo' ), array( $this, 'field_enable_robots' ), $this->option_group, 'idb_seo_section_technical' );

		// ฟิลด์ Structured Data
		add_settings_field( 'idb_seo_enable_schema', __( 'เปิดใช้งาน Structured Data', 'idb-seo' ), array( $this, 'field_enable_schema' ), $this->option_group, 'idb_seo_section_schema' );
		add_settings_field( 'idb_seo_schema_business_type', __( 'ประเภทธุรกิจ (Schema)', 'idb-seo' ), array( $this, 'field_schema_business_type' ), $this->option_group, 'idb_seo_section_schema' );
		add_settings_field( 'idb_seo_schema_logo', __( 'URL โลโก้องค์กร', 'idb-seo' ), array( $this, 'field_schema_logo' ), $this->option_group, 'idb_seo_section_schema' );
		add_settings_field( 'idb_seo_schema_telephone', __( 'หมายเลขโทรศัพท์', 'idb-seo' ), array( $this, 'field_schema_telephone' ), $this->option_group, 'idb_seo_section_schema' );
		add_settings_field( 'idb_seo_schema_address', __( 'ที่อยู่ (สำหรับ LocalBusiness)', 'idb-seo' ), array( $this, 'field_schema_address' ), $this->option_group, 'idb_seo_section_schema' );
		add_settings_field( 'idb_seo_schema_geo', __( 'พิกัด latitude, longitude', 'idb-seo' ), array( $this, 'field_schema_geo' ), $this->option_group, 'idb_seo_section_schema' );
	}

	/**
	 * ล้างข้อมูลก่อนบันทึกการตั้งค่า
	 *
	 * @param array $input ค่าที่ส่งมา
	 * @return array
	 */
	public function sanitize( $input ) {
		$output = array();

		$output['site_name']              = sanitize_text_field( isset( $input['site_name'] ) ? $input['site_name'] : '' );
		$output['organization_name']      = sanitize_text_field( isset( $input['organization_name'] ) ? $input['organization_name'] : '' );
		$output['default_title_template'] = sanitize_text_field( isset( $input['default_title_template'] ) ? $input['default_title_template'] : $this->defaults['default_title_template'] );
		$output['default_description']    = sanitize_textarea_field( isset( $input['default_description'] ) ? $input['default_description'] : '' );
		$output['github_repo_url']        = esc_url_raw( isset( $input['github_repo_url'] ) ? $input['github_repo_url'] : '' );
		$output['enable_sitemap']         = isset( $input['enable_sitemap'] ) ? '1' : '0';
		$output['enable_canonical']       = isset( $input['enable_canonical'] ) ? '1' : '0';
		$output['enable_robots']          = isset( $input['enable_robots'] ) ? '1' : '0';
		$output['enable_schema']          = isset( $input['enable_schema'] ) ? '1' : '0';

		$business_type = isset( $input['schema_business_type'] ) ? $input['schema_business_type'] : 'Organization';
		$output['schema_business_type']   = in_array( $business_type, array( 'Organization', 'LocalBusiness' ), true ) ? $business_type : 'Organization';
		$output['schema_logo']            = esc_url_raw( isset( $input['schema_logo'] ) ? $input['schema_logo'] : '' );
		$output['schema_telephone']       = sanitize_text_field( isset( $input['schema_telephone'] ) ? $input['schema_telephone'] : '' );
		$output['schema_address']         = sanitize_textarea_field( isset( $input['schema_address'] ) ? $input['schema_address'] : '' );
		$output['schema_geo_latitude']    = $this->sanitize_coordinate( isset( $input['schema_geo_latitude'] ) ? $input['schema_geo_latitude'] : '' );
		$output['schema_geo_longitude']   = $this->sanitize_coordinate( isset( $input['schema_geo_longitude'] ) ? $input['schema_geo_longitude'] : '' );

		return $output;
	}

	/**
	 * เพิ่มเมนูหน้าตั้งค่าใน Admin
	 */
	public function add_settings_page() {
		add_options_page(
			__( 'IDB SEO', 'idb-seo' ),
			__( 'SEO', 'idb-seo' ),
			'manage_options',
			'idb-seo-settings',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * แสดงหน้าตั้งค่า
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		require IDB_SEO_ADMIN . 'views/settings.php';
	}

	/**
	 * คำอธิบายส่วนการตั้งค่าทั่วไป
	 */
	public function section_general_intro() {
		echo '<p>' . esc_html__( 'ตั้งค่าข้อมูลพื้นฐานของเว็บไซต์เพื่อใช้ในการสร้าง Metadata และ Structured Data', 'idb-seo' ) . '</p>';
	}

	/**
	 * คำอธิบายส่วน Technical SEO
	 */
	public function section_technical_intro() {
		echo '<p>' . esc_html__( 'เปิดหรือปิดฟีเจอร์ทางเทคนิค SEO ตามความเหมาะสม', 'idb-seo' ) . '</p>';
	}

	// ------------------------------------------------------------------
	// ฟิลด์แสดงผล
	// ------------------------------------------------------------------

	public function field_site_name() {
		$value = $this->get( 'site_name' );
		echo '<input type="text" name="' . esc_attr( $this->option_name ) . '[site_name]" value="' . esc_attr( $value ) . '" class="regular-text" />';
		echo '<p class="description">' . esc_html__( 'ใช้เป็นชื่อเว็บไซต์ใน SEO Title และชื่อองค์กรใน Structured Data ถ้ายังไม่ระบุชื่อองค์กร', 'idb-seo' ) . '</p>';
	}

	public function field_organization_name() {
		$value = $this->get( 'organization_name' );
		echo '<input type="text" name="' . esc_attr( $this->option_name ) . '[organization_name]" value="' . esc_attr( $value ) . '" class="regular-text" />';
		echo '<p class="description">' . esc_html__( 'ชื่อองค์กรสำหรับ Structured Data ประเภท Organization', 'idb-seo' ) . '</p>';
	}

	public function field_default_title_template() {
		$value = $this->get( 'default_title_template', $this->defaults['default_title_template'] );
		echo '<input type="text" name="' . esc_attr( $this->option_name ) . '[default_title_template]" value="' . esc_attr( $value ) . '" class="regular-text" />';
		echo '<p class="description">' . sprintf(
			esc_html__( 'ตัวแปรที่ใช้ได้: %%site_name%%, %%page_title%%, %%post_title%%, %%category%%, %%sep%% ตัวอย่าง: %s', 'idb-seo' ),
			esc_html( '%site_name% | %page_title%' )
		) . '</p>';
	}

	public function field_default_description() {
		$value = $this->get( 'default_description' );
		echo '<textarea name="' . esc_attr( $this->option_name ) . '[default_description]" rows="4" class="large-text">' . esc_textarea( $value ) . '</textarea>';
		echo '<p class="description">' . esc_html__( 'คำอธิบาย Meta Description เริ่มต้นสำหรับหน้าที่ยังไม่ได้ตั้งค่าแยกต่างหาก', 'idb-seo' ) . '</p>';
	}

	public function field_github_repo_url() {
		$value = $this->get( 'github_repo_url' );
		echo '<input type="url" name="' . esc_attr( $this->option_name ) . '[github_repo_url]" value="' . esc_attr( $value ) . '" class="regular-text" />';
		echo '<p class="description">' . esc_html__( 'ระบุที่อยู่ repository บน GitHub เช่น https://github.com/user/idb-seo เพื่อใช้ตรวจสอบเวอร์ชันใหม่สำหรับการอัปเดตปลั๊กอิน', 'idb-seo' ) . '</p>';
	}

	public function field_enable_sitemap() {
		$checked = $this->get( 'enable_sitemap' ) === '1' ? ' checked="checked"' : '';
		echo '<input type="checkbox" name="' . esc_attr( $this->option_name ) . '[enable_sitemap]" value="1"' . $checked . ' />';
		echo '<p class="description">' . esc_html__( 'สร้าง XML Sitemap ที่ /sitemap.xml ให้ Search Engine เข้าถึงหน้าต่าง ๆ ของเว็บไซต์', 'idb-seo' ) . '</p>';
	}

	public function field_enable_canonical() {
		$checked = $this->get( 'enable_canonical' ) === '1' ? ' checked="checked"' : '';
		echo '<input type="checkbox" name="' . esc_attr( $this->option_name ) . '[enable_canonical]" value="1"' . $checked . ' />';
		echo '<p class="description">' . esc_html__( 'เพิ่มแท็ก Canonical URL เพื่อบอก Search Engine ว่าหน้าใดคือหน้าหลัก ป้องกันเนื้อหาซ้ำ', 'idb-seo' ) . '</p>';
	}

	public function field_enable_robots() {
		$checked = $this->get( 'enable_robots' ) === '1' ? ' checked="checked"' : '';
		echo '<input type="checkbox" name="' . esc_attr( $this->option_name ) . '[enable_robots]" value="1"' . $checked . ' />';
		echo '<p class="description">' . esc_html__( 'จัดการเนื้อหาของไฟล์ Robots.txt ของเว็บไซต์', 'idb-seo' ) . '</p>';
	}

	/**
	 * ตรวจสอบค่าพิกัด latitude/longitude ให้เป็นตัวเลขในช่วงที่ถูกต้อง
	 *
	 * @param string $value ค่าที่ส่งมา
	 * @return string
	 */
	private function sanitize_coordinate( $value ) {
		$value = trim( (string) $value );
		if ( '' === $value || ! is_numeric( $value ) ) {
			return '';
		}
		$number = (float) $value;
		return ( $number >= -180 && $number <= 180 ) ? (string) $number : '';
	}

	/**
	 * คำอธิบายส่วน Structured Data
	 */
	public function section_schema_intro() {
		echo '<p>' . esc_html__( 'สร้าง JSON-LD จากข้อมูลจริงบนหน้าเว็บ ระบบจะตรวจสอบและไม่สร้างซ้ำหากพบปลั๊กอิน SEO อื่นที่ออก Schema อยู่แล้ว', 'idb-seo' ) . '</p>';
	}

	public function field_enable_schema() {
		$checked = $this->get( 'enable_schema' ) === '1' ? ' checked="checked"' : '';
		echo '<input type="checkbox" name="' . esc_attr( $this->option_name ) . '[enable_schema]" value="1"' . $checked . ' />';
		echo '<p class="description">' . esc_html__( 'OUTPUT JSON-LD สำหรับ Organization, WebSite, Article, BreadcrumbList และ Product (WooCommerce)', 'idb-seo' ) . '</p>';
	}

	public function field_schema_business_type() {
		$value = $this->get( 'schema_business_type', 'Organization' );
		echo '<select name="' . esc_attr( $this->option_name ) . '[schema_business_type]" class="regular-text">';
		echo '<option value="Organization"' . selected( $value, 'Organization', false ) . '>Organization</option>';
		echo '<option value="LocalBusiness"' . selected( $value, 'LocalBusiness', false ) . '>LocalBusiness</option>';
		echo '</select>';
		echo '<p class="description">' . esc_html__( 'เลือก LocalBusiness หากต้องการระบุที่อยู่และพิกัดของธุรกิจ', 'idb-seo' ) . '</p>';
	}

	public function field_schema_logo() {
		$value = $this->get( 'schema_logo' );
		echo '<input type="url" name="' . esc_attr( $this->option_name ) . '[schema_logo]" value="' . esc_attr( $value ) . '" class="regular-text" />';
		echo '<p class="description">' . esc_html__( 'URL ของโลโก้องค์กร (สำหรับ property logo ใน Schema)', 'idb-seo' ) . '</p>';
	}

	public function field_schema_telephone() {
		$value = $this->get( 'schema_telephone' );
		echo '<input type="text" name="' . esc_attr( $this->option_name ) . '[schema_telephone]" value="' . esc_attr( $value ) . '" class="regular-text" />';
	}

	public function field_schema_address() {
		$value = $this->get( 'schema_address' );
		echo '<textarea name="' . esc_attr( $this->option_name ) . '[schema_address]" rows="3" class="large-text">' . esc_textarea( $value ) . '</textarea>';
	}

	public function field_schema_geo() {
		$lat = $this->get( 'schema_geo_latitude' );
		$lon = $this->get( 'schema_geo_longitude' );
		echo '<input type="text" name="' . esc_attr( $this->option_name ) . '[schema_geo_latitude]" value="' . esc_attr( $lat ) . '" class="small-text" placeholder="latitude" />';
		echo ' , ';
		echo '<input type="text" name="' . esc_attr( $this->option_name ) . '[schema_geo_longitude]" value="' . esc_attr( $lon ) . '" class="small-text" placeholder="longitude" />';
	}
}
