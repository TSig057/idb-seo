<?php
/**
 * IDB SEO — Audit Recommendations
 *
 * จัดกลุ่มผลการตรวจตามระดับความสำคัญ พร้อมคำแนะนำวิธีแก้ไข
 *
 * @package IDB_SEO
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class IDB_SEO_Recommendations {

	/**
	 * สร้างรายการปัญหาเรียงตามระดับความสำคัญ
	 *
	 * @param array $issues รายการปัญหาจาก Scanner
	 * @return array
	 */
	public function format( $issues ) {
		$grouped = array(
			'critical' => array(),
			'warning'  => array(),
			'info'     => array(),
		);

		foreach ( $issues as $issue ) {
			$severity = isset( $issue['severity'] ) ? $issue['severity'] : 'info';
			if ( ! isset( $grouped[ $severity ] ) ) {
				$severity = 'info';
			}
			$grouped[ $severity ][] = $issue;
		}

		$grouped['counts'] = array(
			'critical' => count( $grouped['critical'] ),
			'warning'  => count( $grouped['warning'] ),
			'info'     => count( $grouped['info'] ),
		);

		return $grouped;
	}

	/**
	 * สร้างโครงสร้างปัญหา 1 รายการ
	 *
	 * @param string $severity ระดับความสำคัญ (critical|warning|info)
	 * @param string $title    ชื่อปัญหา
	 * @param string $detail   รายละเอียด
	 * @param string $fix      แนะนำวิธีแก้ไข
	 * @param string $location ตำแหน่งที่พบ
	 * @return array
	 */
	public static function issue( $severity, $title, $detail, $fix, $location = '' ) {
		return array(
			'severity' => $severity,
			'title'    => $title,
			'detail'   => $detail,
			'fix'      => $fix,
			'location' => $location,
		);
	}

	/**
	 * ป้ายกำกับระดับความสำคัญ
	 *
	 * @return array
	 */
	public static function labels() {
		return array(
			'critical' => __( 'สำคัญมาก', 'idb-seo' ),
			'warning'  => __( 'ควรแก้ไข', 'idb-seo' ),
			'info'     => __( 'ข้อมูลเพิ่มเติม', 'idb-seo' ),
		);
	}
}
