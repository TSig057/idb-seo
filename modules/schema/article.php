<?php
/**
 * IDB SEO Schema — Article
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Schema_Article {

	/**
	 * สร้างข้อมูล Article เฉพาะหน้าบทความ
	 *
	 * @return array
	 */
	public static function get_data() {
		if ( ! is_singular( 'post' ) ) {
			return array();
		}

		$id   = get_the_ID();
		$url  = get_permalink( $id );
		$home = home_url( '/' );

		$article = array(
			'@type'            => 'Article',
			'@id'              => $url . '#article',
			'headline'         => get_the_title( $id ),
			'url'              => $url,
			'datePublished'    => get_the_date( 'c', $id ),
			'dateModified'     => get_the_modified_date( 'c', $id ),
			'mainEntityOfPage' => array(
				'@type' => 'WebPage',
				'@id'   => $url,
			),
			'publisher'        => array( '@id' => $home . '#organization' ),
		);

		$author_id = (int) get_post_field( 'post_author', $id );
		if ( $author_id ) {
			$article['author'] = array(
				'@type' => 'Person',
				'name'  => get_the_author_meta( 'display_name', $author_id ),
				'url'   => get_author_posts_url( $author_id ),
			);
		}

		if ( has_post_thumbnail( $id ) ) {
			$article['image'] = array(
				'@type' => 'ImageObject',
				'url'   => get_the_post_thumbnail_url( $id, 'full' ),
			);
		}

		$excerpt = get_the_excerpt( $id );
		if ( ! empty( $excerpt ) ) {
			$article['description'] = wp_strip_all_tags( $excerpt );
		}

		return array( $article );
	}
}
