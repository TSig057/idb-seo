<?php
/**
 * IDB SEO Activator
 *
 * ทำงานเมื่อปลั๊กอินถูกเปิดใช้งาน
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Activator {

	/**
	 * เรียกใช้เมื่อเปิดใช้งานปลั๊กอิน
	 */
	public static function activate() {
		// ตั้งค่าเริ่มต้น (ถ้ายังไม่มี)
		add_option( 'idb_seo_options', array(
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
		) );

		// รีเซ็ตกฎการเขียน URL ให้ Sitemap ทำงานได้ทันที
		flush_rewrite_rules();
	}
}
