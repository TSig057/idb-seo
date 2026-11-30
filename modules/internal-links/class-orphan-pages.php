<?php
/**
 * IDB SEO — Orphan Pages Detection
 *
 * ตรวจหาหน้าที่ไม่มีลิงก์ภายในชี้มาหา (Orphan Pages)
 * ทำงานเฉพาะเมื่อผู้ดูแลสั่งตรวจ (Admin Audit)
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Orphan_Pages {

	/**
	 * หา Orphan Pages จากรายการโพสต์/หน้า
	 *
	 * @param array $posts รายการ WP_Post
	 * @return array WP_Post ที่เป็น Orphan
	 */
	public function find( $posts ) {
		$incoming = array();
		$home_host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );

		// รวบรวม ID ของหน้าที่มีลิงก์ชี้มาจากเนื้อหาของทุกหน้า
		foreach ( $posts as $post ) {
			$content = get_post_field( 'post_content', $post->ID );
			if ( empty( $content ) || ! preg_match_all( '/<a\s[^>]*href=["\']([^"\']*)["\']/is', $content, $matches ) ) {
				continue;
			}

			foreach ( $matches[1] as $url ) {
				$url  = trim( $url );
				$host = wp_parse_url( $url, PHP_URL_HOST );
				if ( $host && strcasecmp( $host, $home_host ) !== 0 ) {
					continue;
				}

				$target_id = 0;
				if ( function_exists( 'url_to_postid' ) ) {
					$target_id = url_to_postid( $url );
				}
				if ( $target_id ) {
					$incoming[ (int) $target_id ] = true;
				}
			}
		}

		$orphans = array();
		foreach ( $posts as $post ) {
			// หน้าแรกไม่นับเป็น Orphan
			if ( (int) get_option( 'page_on_front' ) === (int) $post->ID ) {
				continue;
			}
			if ( ! isset( $incoming[ (int) $post->ID ] ) ) {
				$orphans[] = $post;
			}
		}

		return $orphans;
	}
}
