<?php
/**
 * IDB SEO Schema — Organization / WebSite / LocalBusiness
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Schema_Organization {

	/**
	 * สร้างข้อมูล Organization (หรือ LocalBusiness) และ WebSite
	 *
	 * @return array
	 */
	public static function get_data() {
		global $idb_seo_settings;

		$name = $idb_seo_settings ? $idb_seo_settings->get( 'organization_name' ) : '';
		if ( empty( $name ) ) {
			$name = $idb_seo_settings ? $idb_seo_settings->get( 'site_name' ) : '';
		}
		if ( empty( $name ) ) {
			$name = get_bloginfo( 'name' );
		}

		$home = home_url( '/' );
		$type = $idb_seo_settings ? $idb_seo_settings->get( 'schema_business_type', 'Organization' ) : 'Organization';
		if ( ! in_array( $type, array( 'Organization', 'LocalBusiness' ), true ) ) {
			$type = 'Organization';
		}

		$organization = array(
			'@type' => $type,
			'@id'   => $home . '#organization',
			'name'  => $name,
			'url'   => $home,
		);

		$logo = $idb_seo_settings ? $idb_seo_settings->get( 'schema_logo' ) : '';
		if ( ! empty( $logo ) ) {
			$organization['logo'] = array(
				'@type' => 'ImageObject',
				'url'   => $logo,
			);
		}

		$telephone = $idb_seo_settings ? $idb_seo_settings->get( 'schema_telephone' ) : '';
		if ( ! empty( $telephone ) ) {
			$organization['telephone'] = $telephone;
		}

		// LocalBusiness: เพิ่มที่อยู่และพิกัดเฉพาะเมื่อกรอกข้อมูล
		if ( 'LocalBusiness' === $type ) {
			$address = $idb_seo_settings ? $idb_seo_settings->get( 'schema_address' ) : '';
			if ( ! empty( $address ) ) {
				$organization['address'] = array(
					'@type'   => 'PostalAddress',
					'streetAddress' => $address,
				);
			}

			$lat = $idb_seo_settings ? $idb_seo_settings->get( 'schema_geo_latitude' ) : '';
			$lon = $idb_seo_settings ? $idb_seo_settings->get( 'schema_geo_longitude' ) : '';
			if ( '' !== $lat && '' !== $lon ) {
				$organization['geo'] = array(
					'@type'     => 'GeoCoordinates',
					'latitude'  => (float) $lat,
					'longitude' => (float) $lon,
				);
			}
		}

		$website = array(
			'@type'       => 'WebSite',
			'@id'         => $home . '#website',
			'url'         => $home,
			'name'        => get_bloginfo( 'name' ),
			'description' => get_bloginfo( 'description' ),
			'publisher'   => array( '@id' => $home . '#organization' ),
		);

		return array( $organization, $website );
	}
}
