<?php
/**
 * IDB SEO Schema — BreadcrumbList
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Schema_Breadcrumb {

	/**
	 * สร้างข้อมูล BreadcrumbList จากโครงสร้างจริงของหน้า
	 *
	 * @return array
	 */
	public static function get_data() {
		$crumbs = self::build_crumbs();

		// ต้องมีอย่างน้อย Home + หน้าปัจจุบันจึงจะแสดง Breadcrumb
		if ( count( $crumbs ) < 2 ) {
			return array();
		}

		$items = array();
		foreach ( $crumbs as $index => $crumb ) {
			$item = array(
				'@type'    => 'ListItem',
				'position' => $index + 1,
				'name'     => $crumb['name'],
			);
			if ( ! empty( $crumb['url'] ) ) {
				$item['item'] = $crumb['url'];
			}
			$items[] = $item;
		}

		return array(
			array(
				'@type'           => 'BreadcrumbList',
				'@id'             => self::current_url() . '#breadcrumb',
				'itemListElement' => $items,
			),
		);
	}

	/**
	 * สร้างรายการ Breadcrumb
	 *
	 * @return array
	 */
	private static function build_crumbs() {
		$crumbs = array(
			array(
				'name' => get_bloginfo( 'name' ),
				'url'  => home_url( '/' ),
			),
		);

		if ( is_singular( 'post' ) ) {
			$categories = get_the_category( get_the_ID() );
			if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
				$crumbs[] = array(
					'name' => $categories[0]->name,
					'url'  => get_category_link( $categories[0]->term_id ),
				);
			}
			$crumbs[] = array( 'name' => get_the_title( get_the_ID() ), 'url' => '' );
			return $crumbs;
		}

		if ( is_page() ) {
			$page_id  = get_the_ID();
			$ancestors = array_reverse( get_post_ancestors( $page_id ) );
			foreach ( $ancestors as $ancestor_id ) {
				$crumbs[] = array(
					'name' => get_the_title( $ancestor_id ),
					'url'  => get_permalink( $ancestor_id ),
				);
			}
			$crumbs[] = array( 'name' => get_the_title( $page_id ), 'url' => '' );
			return $crumbs;
		}

		if ( is_category() || is_tag() || is_tax() ) {
			$term = get_queried_object();
			if ( $term && isset( $term->term_id ) ) {
				$ancestors = array_reverse( get_ancestors( $term->term_id, $term->taxonomy ) );
				foreach ( $ancestors as $ancestor_id ) {
					$ancestor = get_term( $ancestor_id, $term->taxonomy );
					if ( $ancestor && ! is_wp_error( $ancestor ) ) {
						$crumbs[] = array(
							'name' => $ancestor->name,
							'url'  => get_term_link( $ancestor ),
						);
					}
				}
				$crumbs[] = array( 'name' => $term->name, 'url' => '' );
				return $crumbs;
			}
		}

		// หน้าแรก/หน้าบล็อกไม่แสดง Breadcrumb (มีแค่ Home)
		return array( $crumbs[0] );
	}

	/**
	 * คืนค่า URL ของหน้าปัจจุบัน
	 *
	 * @return string
	 */
	private static function current_url() {
		global $wp;

		if ( is_singular() ) {
			return get_permalink();
		}

		if ( isset( $wp->request ) && $wp->request ) {
			return home_url( trailingslashit( $wp->request ) );
		}

		return home_url( '/' );
	}
}
