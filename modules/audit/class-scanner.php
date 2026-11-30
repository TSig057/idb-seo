<?php
/**
 * IDB SEO — SEO Scanner
 *
 * สแกนปัญหา SEO ระดับเว็บไซต์และรายหน้า ทำงานเมื่อผู้ดูแลสั่งตรวจเท่านั้น
 * ไม่มีการสแกนบนทุก Frontend Request
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Scanner {

	/**
	 * จำนวนโพสต์สูงสุดที่ตรวจต่อรอบ (ป้องกันการ Query หนัก)
	 *
	 * @var int
	 */
	protected $post_limit = 50;

	/**
	 * รันการสแกนทั้งหมด
	 *
	 * @return array
	 */
	public function run() {
		$issues = array();

		$this->scan_site_settings( $issues );
		$posts = $this->get_posts();
		$this->scan_posts( $posts, $issues );
		$this->scan_duplicates( $posts, $issues );
		$this->scan_internal_links( $posts, $issues );

		return $issues;
	}

	/**
	 * ตรวจการตั้งค่า SEO ระดับเว็บไซต์
	 *
	 * @param array $issues
	 */
	protected function scan_site_settings( &$issues ) {
		global $idb_seo_settings;

		if ( ! $idb_seo_settings ) {
			return;
		}

		if ( $idb_seo_settings->get( 'enable_sitemap' ) !== '1' ) {
			$issues[] = IDB_SEO_Recommendations::issue(
				'warning',
				__( 'XML Sitemap ปิดใช้งาน', 'idb-seo' ),
				__( 'Search Engine ไม่สามารถค้นพบหน้าต่าง ๆ ของเว็บไซต์ได้ง่าย', 'idb-seo' ),
				__( 'เปิดใช้งาน XML Sitemap ในหน้า Settings → SEO', 'idb-seo' ),
				'Site-wide'
			);
		}

		if ( $idb_seo_settings->get( 'enable_canonical' ) !== '1' ) {
			$issues[] = IDB_SEO_Recommendations::issue(
				'warning',
				__( 'Canonical URL ปิดใช้งาน', 'idb-seo' ),
				__( 'เสี่ยงต่อปัญหาเนื้อหาซ้ำเมื่อมีหลาย URL ชี้ไปยังหน้าเดียวกัน', 'idb-seo' ),
				__( 'เปิดใช้งาน Canonical URL ในหน้า Settings → SEO', 'idb-seo' ),
				'Site-wide'
			);
		}

		if ( empty( $idb_seo_settings->get( 'default_description' ) ) ) {
			$issues[] = IDB_SEO_Recommendations::issue(
				'warning',
				__( 'ไม่มี Meta Description เริ่มต้น', 'idb-seo' ),
				__( 'หน้าที่ไม่ได้กำหนดคำอธิบายแยกจะไม่มี meta description', 'idb-seo' ),
				__( 'กรอกคำอธิบาย Meta เริ่มต้นในหน้า Settings → SEO', 'idb-seo' ),
				'Site-wide'
			);
		}

		if ( $idb_seo_settings->get( 'enable_schema' ) === '1' && IDB_SEO_Schema::has_conflict() ) {
			$issues[] = IDB_SEO_Recommendations::issue(
				'warning',
				__( 'ตรวจพบปลั๊กอิน SEO อื่นที่ออก Structured Data', 'idb-seo' ),
				__( 'IDB SEO ข้ามการออก Schema เพื่อป้องกันความซ้ำซ้อน', 'idb-seo' ),
				__( 'ตรวจสอบว่า Schema จากปลั๊กอินอื่นครบถ้วน หรือปิดใช้งานปลั๊กอินนั้นแล้วเปิด Schema ของ IDB SEO แทน', 'idb-seo' ),
				'Site-wide'
			);
		}

		if ( empty( $idb_seo_settings->get( 'organization_name' ) ) && empty( $idb_seo_settings->get( 'site_name' ) ) ) {
			$issues[] = IDB_SEO_Recommendations::issue(
				'info',
				__( 'ยังไม่ได้ระบุชื่อองค์กร', 'idb-seo' ),
				__( 'ข้อมูล Organization Schema จะใช้ชื่อเว็บไซต์แทน', 'idb-seo' ),
				__( 'กรอกชื่อองค์กรในหน้า Settings → SEO เพื่อความถูกต้องของ Structured Data', 'idb-seo' ),
				'Site-wide'
			);
		}
	}

	/**
	 * ดึงโพสต์/หน้าที่จะตรวจ (จำกัดจำนวน)
	 *
	 * @return array
	 */
	protected function get_posts() {
		return get_posts( array(
			'post_type'      => array( 'post', 'page' ),
			'post_status'    => 'publish',
			'posts_per_page' => $this->post_limit,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'no_found_rows'  => true,
		) );
	}

	/**
	 * ตรวจปัญหารายหน้า
	 *
	 * @param array $posts
	 * @param array $issues
	 */
	protected function scan_posts( $posts, &$issues ) {
		global $idb_seo_meta_box, $idb_seo_settings;

		foreach ( $posts as $post ) {
			$location = get_edit_post_link( $post->ID )
				? sprintf( '<a href="%s">%s</a>', esc_url( get_edit_post_link( $post->ID ) ), esc_html( $post->post_title ) )
				: esc_html( $post->post_title );

			// SEO Title
			$title = $idb_seo_meta_box ? $idb_seo_meta_box->get_title( $post->ID ) : '';
			if ( empty( $title ) ) {
				$issues[] = IDB_SEO_Recommendations::issue(
					'info',
					__( 'ยังไม่ได้ตั้ง SEO Title', 'idb-seo' ),
					__( 'หน้านี้ใช้ชื่อบทความ/หน้าเป็นชื่อในผลการค้นหา', 'idb-seo' ),
					__( 'ตั้งค่า SEO Title ในกล่อง IDB SEO เมื่อแก้ไขหน้านี้', 'idb-seo' ),
					$location
				);
			}

			// Meta Description
			$description = $idb_seo_meta_box ? $idb_seo_meta_box->get_description( $post->ID ) : '';
			if ( empty( $description ) && $idb_seo_settings ) {
				$description = $idb_seo_settings->get( 'default_description' );
			}
			if ( empty( $description ) ) {
				$issues[] = IDB_SEO_Recommendations::issue(
					'warning',
					__( 'ไม่มี Meta Description', 'idb-seo' ),
					__( 'หน้านี้ไม่มีคำอธิบายสำหรับผลการค้นหา', 'idb-seo' ),
					__( 'เพิ่ม Meta Description ในกล่อง IDB SEO หรือตั้งค่าเริ่มต้นในหน้า Settings', 'idb-seo' ),
					$location
				);
			}

			// H1
			$content = get_post_field( 'post_content', $post->ID );
			if ( ! preg_match( '/<h1[\s>]/i', $content ) ) {
				$issues[] = IDB_SEO_Recommendations::issue(
					'warning',
					__( 'ไม่พบ H1 ในเนื้อหา', 'idb-seo' ),
					__( 'ควรมีหัวข้อหลัก H1 เพียง 1 อันต่อหน้า', 'idb-seo' ),
					__( 'เพิ่มหัวข้อ H1 ในเนื้อหาหรือตรวจสอบว่า Theme แสดงหัวข้อบทความอยู่แล้ว', 'idb-seo' ),
					$location
				);
			}

			// Image Alt
			if ( preg_match_all( '/<img\b[^>]*>/i', $content, $images ) ) {
				foreach ( $images[0] as $image ) {
					if ( ! preg_match( '/\balt\s*=/i', $image ) ) {
						$issues[] = IDB_SEO_Recommendations::issue(
							'warning',
							__( 'รูปภาพไม่มี Alt Text', 'idb-seo' ),
							__( 'รูปภาพที่ไม่มีข้อความalternate ไม่สามารถอธิบายความหมายให้ Search Engine ได้', 'idb-seo' ),
							__( 'เพิ่มคำอธิบาย Alt Text ให้รูปภาพในหน้านี้', 'idb-seo' ),
							$location
						);
						break; // แจ้งครั้งเดียวต่อหน้า
					}
				}
			}

			// noindex
			$robots = $idb_seo_meta_box ? $idb_seo_meta_box->get_robots( $post->ID ) : '';
			if ( false !== strpos( $robots, 'noindex' ) ) {
				$issues[] = IDB_SEO_Recommendations::issue(
					'info',
					__( 'หน้านี้ถูกตั้งค่า noindex', 'idb-seo' ),
					__( 'Search Engine จะไม่ทำดัชนีหน้านี้', 'idb-seo' ),
					__( 'ตรวจสอบว่าต้องการให้หน้านี้ปรากฏในผลการค้นหาหรือไม่', 'idb-seo' ),
					$location
				);
			}
		}
	}

	/**
	 * ตรวจชื่อและคำอธิบายซ้ำกัน
	 *
	 * @param array $posts
	 * @param array $issues
	 */
	protected function scan_duplicates( $posts, &$issues ) {
		global $idb_seo_meta_box;

		$titles = array();
		$descriptions = array();

		foreach ( $posts as $post ) {
			if ( ! $idb_seo_meta_box ) {
				continue;
			}
			$title = $idb_seo_meta_box->get_title( $post->ID );
			if ( ! empty( $title ) ) {
				$lower = function_exists( 'mb_strtolower' ) ? mb_strtolower( trim( $title ), 'UTF-8' ) : strtolower( trim( $title ) );
				$key = md5( $lower );
				$titles[ $key ][] = $post->post_title;
			}
			$description = $idb_seo_meta_box->get_description( $post->ID );
			if ( ! empty( $description ) ) {
				$lower = function_exists( 'mb_strtolower' ) ? mb_strtolower( trim( $description ), 'UTF-8' ) : strtolower( trim( $description ) );
				$key = md5( $lower );
				$descriptions[ $key ][] = $post->post_title;
			}
		}

		foreach ( $titles as $group ) {
			if ( count( $group ) > 1 ) {
				$issues[] = IDB_SEO_Recommendations::issue(
					'warning',
					__( 'พบ SEO Title ซ้ำกัน', 'idb-seo' ),
					sprintf( __( 'หน้าต่อไปนี้ใช้ SEO Title เดียวกัน: %s', 'idb-seo' ), esc_html( implode( ', ', $group ) ) ),
					__( 'แก้ไข SEO Title ให้แตกต่างกันในแต่ละหน้า', 'idb-seo' ),
					'Site-wide'
				);
			}
		}

		foreach ( $descriptions as $group ) {
			if ( count( $group ) > 1 ) {
				$issues[] = IDB_SEO_Recommendations::issue(
					'warning',
					__( 'พบ Meta Description ซ้ำกัน', 'idb-seo' ),
					sprintf( __( 'หน้าต่อไปนี้ใช้ Meta Description เดียวกัน: %s', 'idb-seo' ), esc_html( implode( ', ', $group ) ) ),
					__( 'เขียนคำอธิบายให้แตกต่างกันในแต่ละหน้า', 'idb-seo' ),
					'Site-wide'
				);
			}
		}
	}

	/**
	 * ตรวจลิงก์ภายใน ลิงก์เสีย และ Orphan Pages
	 *
	 * @param array $posts
	 * @param array $issues
	 */
	protected function scan_internal_links( $posts, &$issues ) {
		if ( empty( $posts ) ) {
			return;
		}

		$analysis = new IDB_SEO_Link_Analysis();
		$result   = $analysis->analyze( $posts );

		if ( ! empty( $result['broken_links'] ) ) {
			$issues[] = IDB_SEO_Recommendations::issue(
				'critical',
				__( 'พบลิงก์ภายในเสีย', 'idb-seo' ),
				sprintf( __( 'พบ %d ลิงก์ที่ชี้ไปยังหน้าที่ไม่มีอยู่ เช่น %s', 'idb-seo' ), count( $result['broken_links'] ), esc_url( $result['broken_links'][0]['url'] ) ),
				__( 'แก้ไขหรือลบลิงก์ที่เสียออกจากเนื้อหา', 'idb-seo' ),
				esc_html( $result['broken_links'][0]['post_title'] )
			);
		}

		if ( ! empty( $result['posts_without_internal'] ) ) {
			$issues[] = IDB_SEO_Recommendations::issue(
				'info',
				__( 'หน้าบางหน้าไม่มีลิงก์ภายใน', 'idb-seo' ),
				sprintf( __( 'พบ %d หน้าที่ไม่มีลิงก์ภายในในเนื้อหา', 'idb-seo' ), count( $result['posts_without_internal'] ) ),
				__( 'เพิ่มลิงก์ไปยังหน้าอื่น ๆ ที่เกี่ยวข้องเพื่อกระจาย Page Authority', 'idb-seo' ),
				'Site-wide'
			);
		}

		$orphan = new IDB_SEO_Orphan_Pages();
		$orphan_pages = $orphan->find( $posts );
		if ( ! empty( $orphan_pages ) ) {
			$titles = array();
			foreach ( array_slice( $orphan_pages, 0, 5 ) as $page ) {
				$titles[] = $page->post_title;
			}
			$issues[] = IDB_SEO_Recommendations::issue(
				'warning',
				__( 'พบ Orphan Pages', 'idb-seo' ),
				sprintf( __( 'พบ %d หน้าที่ไม่มีลิงก์ Inside ชี้มาหา เช่น %s', 'idb-seo' ), count( $orphan_pages ), esc_html( implode( ', ', $titles ) ) ),
				__( 'เพิ่มลิงก์จากหน้าอื่น ๆ หรือเพิ่มใน Navigation/Menu เพื่อให้ Search Engine ค้นพบหน้าเหล่านี้', 'idb-seo' ),
				'Site-wide'
			);
		}

		$suggestions = $analysis->suggest_connections( $posts, 5 );
		foreach ( $suggestions as $suggestion ) {
			$issues[] = IDB_SEO_Recommendations::issue(
				'info',
				__( 'แนะนำการเชื่อมโยงภายใน', 'idb-seo' ),
				sprintf(
					__( 'หน้า "%1$s" และ "%2$s" มีคำสำคัญร่วมกัน (%3$s) แต่ยังไม่มีการเชื่อมโยงกัน', 'idb-seo' ),
					esc_html( $suggestion['from_title'] ),
					esc_html( $suggestion['to_title'] ),
					esc_html( $suggestion['keywords'] )
				),
				__( 'พิจารณาเพิ่มลิงก์จากหน้าหนึ่งไปยังอีกหน้า', 'idb-seo' ),
				esc_html( $suggestion['from_title'] )
			);
		}
	}
}
