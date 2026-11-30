<?php
/**
 * IDB SEO Uninstall (allback สำหรับ register_uninstall_hook)
 *
 * ใช้เมื่อปลั๊กอินถูกลบผ่านหน้า Plugins
 *
 * @package IDB_SEO
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// ลบตัวเลือกและแคชทั้งหมด
delete_option( 'idb_seo_options' );
delete_site_transient( 'idb_seo_update_check' );
flush_rewrite_rules();
