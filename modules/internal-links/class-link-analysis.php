<?php
/**
 * IDB SEO — Internal Link Analysis
 *
 * วิเคราะห์ลิงก์ภายใน ตรวจสอบลิงก์เสีย และแนะนำหน้าที่ควรเชื่อมโยงกัน
 * ทำงานเฉพาะเมื่อผู้ดูแลสั่งตรวจ (Admin Audit) ไม่สแกนทุก Frontend Request
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Link_Analysis {

	/**
	 * วิเคราะห์ลิงก์ภายในจากเนื้อหาของโพสต์/หน้า
	 *
	 * @param array $posts รายการ WP_Post
	 * @return array
	 */
	public function analyze( $posts ) {
		$result = array(
			'total_posts'           => count( $posts ),
			'total_internal'        => 0,
			'total_external'        => 0,
			'broken_links'          => array(),
			'posts_without_internal' => array(),
		);

		$home_host = wp_parse_url( home_url( '/' ), PHP_URL_HOST );

		foreach ( $posts as $post ) {
			$content = get_post_field( 'post_content', $post->ID );
			if ( empty( $content ) ) {
				continue;
			}

			$links = $this->extract_links( $content );
			$has_internal = false;

			foreach ( $links as $link ) {
				$url    = $link['url'];
				$anchor = $link['anchor'];

				$host = wp_parse_url( $url, PHP_URL_HOST );
				$is_internal = empty( $host ) || ( $host && strcasecmp( $host, $home_host ) === 0 );

				if ( ! $is_internal ) {
					$result['total_external']++;
					continue;
				}

				$result['total_internal']++;
				$has_internal = true;

				// ตรวจลิงก์เสีย: URL ภายในที่ไม่ตรงกับโพสต์/หน้า/หมวดหมู่ใด
				if ( '' !== $url && ! $this->is_valid_internal_url( $url ) ) {
					$result['broken_links'][] = array(
						'post_id'    => $post->ID,
						'post_title' => $post->post_title,
						'url'        => $url,
						'anchor'     => $anchor,
					);
				}
			}

			if ( ! $has_internal ) {
				$result['posts_without_internal'][] = array(
					'id'    => $post->ID,
					'title' => $post->post_title,
				);
			}
		}

		return $result;
	}

	/**
	 * แนะนำหน้าที่ควรเชื่อมโยงกันตามความคล้ายคลึงของชื่อ
	 *
	 * @param array $posts รายการ WP_Post
	 * @param int   $limit จำนวนคำแนะนำสูงสุด
	 * @return array
	 */
	public function suggest_connections( $posts, $limit = 10 ) {
		$tokens = array();
		foreach ( $posts as $post ) {
			$tokens[ $post->ID ] = $this->tokenize( $post->post_title );
		}

		$suggestions = array();
		$count = count( $posts );

		for ( $i = 0; $i < $count; $i++ ) {
			for ( $j = $i + 1; $j < $count; $j++ ) {
				$a = $posts[ $i ];
				$b = $posts[ $j ];

				$overlap = array_intersect( $tokens[ $a->ID ], $tokens[ $b->ID ] );
				if ( empty( $overlap ) ) {
					continue;
				}

				// ข้ามกรณีที่มีการเชื่อมโยงกันอยู่แล้ว
				if ( $this->has_link_between( $a, $b ) ) {
					continue;
				}

				$suggestions[] = array(
					'from_id'    => $a->ID,
					'from_title' => $a->post_title,
					'to_id'      => $b->ID,
					'to_title'   => $b->post_title,
					'keywords'   => implode( ', ', array_slice( $overlap, 0, 5 ) ),
				);

				if ( count( $suggestions ) >= $limit ) {
					return $suggestions;
				}
			}
		}

		return $suggestions;
	}

	/**
	 * ดึงลิงก์ทั้งหมดจากเนื้อหา
	 *
	 * @param string $content เนื้อหา
	 * @return array
	 */
	private function extract_links( $content ) {
		$links = array();
		if ( ! preg_match_all( '/<a\s[^>]*href=["\']([^"\']*)["\'][^>]*>(.*?)<\/a>/is', $content, $matches, PREG_SET_ORDER ) ) {
			return $links;
		}

		foreach ( $matches as $match ) {
			$links[] = array(
				'url'    => isset( $match[1] ) ? trim( $match[1] ) : '',
				'anchor' => isset( $match[2] ) ? trim( wp_strip_all_tags( $match[2] ) ) : '',
			);
		}

		return $links;
	}

	/**
	 * ตรวจสอบว่า URL ภายในชี้ไปยังเนื้อหาที่มีอยู่จริงหรือไม่
	 *
	 * @param string $url
	 * @return bool
	 */
	private function is_valid_internal_url( $url ) {
		$url = strtok( $url, '#' );
		if ( empty( $url ) ) {
			return true;
		}

		if ( function_exists( 'url_to_postid' ) && url_to_postid( $url ) ) {
			return true;
		}

		// ตรวจเพิ่มเติมสำหรับหน้าหมวดหมู่/แท็ก/-taxonomy
		$path = wp_parse_url( $url, PHP_URL_PATH );
		if ( $path ) {
			$path = trim( $path, '/' );
			if ( '' === $path ) {
				return true;
			}
			$term = get_term_by( 'slug', basename( $path ), 'category' );
			if ( $term && ! is_wp_error( $term ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * ตรวจสอบว่ามีลิงก์จากโพสต์ A ไปยังโพสต์ B อยู่แล้วหรือไม่
	 *
	 * @param WP_Post $a
	 * @param WP_Post $b
	 * @return bool
	 */
	private function has_link_between( $a, $b ) {
		$content  = get_post_field( 'post_content', $a->ID );
		$needle   = get_permalink( $b->ID );
		if ( empty( $needle ) ) {
			return false;
		}
		return ( false !== strpos( $content, $needle ) );
	}

	/**
	 * แยกคำจากชื่อหัวข้อสำหรับเปรียบเทียบ
	 *
	 * @param string $title
	 * @return array
	 */
	private function tokenize( $title ) {
		$title = wp_strip_all_tags( $title );
		$lower = function_exists( 'mb_strtolower' ) ? mb_strtolower( $title, 'UTF-8' ) : strtolower( $title );
		$words = preg_split( '/[\s,.\-\/]+/u', $lower, -1, PREG_SPLIT_NO_EMPTY );
		$stop  = array( 'และ', 'กับ', 'ของ', 'ใน', 'ที่', 'เป็น', 'the', 'and', 'for', 'with', 'a', 'an', 'of', 'to', 'in', 'on' );

		return array_values( array_filter( $words, function ( $word ) use ( $stop ) {
			$length = function_exists( 'mb_strlen' ) ? mb_strlen( $word, 'UTF-8' ) : strlen( $word );
			return $length > 2 && ! in_array( $word, $stop, true );
		} ) );
	}
}
