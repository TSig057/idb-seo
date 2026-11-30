<?php
/**
 * IDB SEO — Core SEO Plugin for WordPress
 *
 * ปลั๊กอิน SEO สำหรับ WordPress เน้น Technical SEO ที่ถูกต้อง, Metadata,
 * Canonical URL และ XML Sitemap ใช้งานได้จริง
 *
 * @package   IDB_SEO
 * @author    TSignature
 * @link      https://idbthai.com/
 * @license   GPL-2.0-or-later
 *
 * @wordpress-plugin
 * Plugin Name: IDB SEO
 * Plugin URI: https://idbthai.com/idb-seo/
 * Description: ปลั๊กอิน SEO สำหรับ WordPress เน้น Technical SEO, Metadata, Canonical URL, XML Sitemap, Structured Data และ SEO Audit ใช้งานได้จริง
 * Version: 1.1.0
 * Author: TSignature
 * Author URI: https://idbthai.com/
 * Text Domain: idb-seo
 * Domain Path: /languages
 * Requires PHP: 7.4
 * Requires at least: 5.8
 * Tested up to: 6.5
 * Stable tag: 1.1.0
 */

// ป้องกันการเรียกใช้งานโดยตรง
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// กำหนดค่าคงที่ของปลั๊กอิน
define( 'IDB_SEO_VERSION', '1.1.0' );
define( 'IDB_SEO_PLUGIN_FILE', __FILE__ );
define( 'IDB_SEO_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'IDB_SEO_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'IDB_SEO_INCLUDES', IDB_SEO_PLUGIN_PATH . 'includes/' );
define( 'IDB_SEO_MODULES', IDB_SEO_PLUGIN_PATH . 'modules/' );
define( 'IDB_SEO_ADMIN', IDB_SEO_PLUGIN_PATH . 'admin/' );

// โหลดคลาสทั้งหมด
require_once IDB_SEO_INCLUDES . 'class-loader.php';

// เริ่มต้นปลั๊กอิน
$idb_seo_loader = new IDB_SEO_Loader();
$idb_seo_loader->init();
