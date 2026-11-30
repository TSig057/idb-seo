<?php
/**
 * IDB SEO Schema — Product (WooCommerce)
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Schema_Product {

	/**
	 * สร้างข้อมูล Product เฉพาะหน้าสินค้า WooCommerce
	 *
	 * @return array
	 */
	public static function get_data() {
		if ( ! function_exists( 'wc_get_product' ) || ! is_singular( 'product' ) ) {
			return array();
		}

		$id      = get_the_ID();
		$product = wc_get_product( $id );
		if ( ! $product ) {
			return array();
		}

		$url = get_permalink( $id );
		$data = array(
			'@type'       => 'Product',
			'@id'         => $url . '#product',
			'name'        => $product->get_name(),
			'url'         => $url,
			'description' => wp_strip_all_tags( $product->get_description() ),
		);

		if ( $product->get_sku() ) {
			$data['sku'] = $product->get_sku();
		}

		if ( has_post_thumbnail( $id ) ) {
			$data['image'] = get_the_post_thumbnail_url( $id, 'full' );
		}

		$price = $product->get_price();
		if ( '' !== $price && function_exists( 'get_woocommerce_currency' ) ) {
			$data['offers'] = array(
				'@type'         => 'Offer',
				'url'           => $url,
				'priceCurrency' => get_woocommerce_currency(),
				'price'         => $price,
				'availability'  => $product->is_in_stock()
					? 'https://schema.org/InStock'
					: 'https://schema.org/OutOfStock',
			);
		}

		return array( $data );
	}
}
