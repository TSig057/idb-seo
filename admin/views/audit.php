<div class="wrap" id="idb-seo-audit">
	<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

	<p><?php esc_html_e( 'ตรวจสอบปัญหา SEO ระดับเว็บไซต์และรายหน้า พร้อมคำแนะนำวิธีแก้ไข การตรวจจะทำงานเมื่อคุณกดปุ่มเท่านั้น', 'idb-seo' ); ?></p>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="idb_seo_run_audit" />
		<?php wp_nonce_field( 'idb_seo_run_audit' ); ?>
		<?php submit_button( __( 'ตรวจสอบ SEO ตอนนี้', 'idb-seo' ), 'primary', 'idb_seo_audit_submit' ); ?>
	</form>

	<?php if ( isset( $_GET['scanned'] ) ) : ?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'ตรวจสอบเสร็จสิ้นแล้ว ผลลัพธ์ด้านล่างนี้', 'idb-seo' ); ?></p>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $grouped ) ) : ?>
		<?php $counts = $grouped['counts']; ?>
		<h2><?php esc_html_e( 'สรุปผลการตรวจ', 'idb-seo' ); ?></h2>
		<p>
			<span class="idb-seo-badge idb-seo-badge-critical"><?php echo esc_html( IDB_SEO_Recommendations::labels()['critical'] ); ?>: <?php echo (int) $counts['critical']; ?></span>
			<span class="idb-seo-badge idb-seo-badge-warning"><?php echo esc_html( IDB_SEO_Recommendations::labels()['warning'] ); ?>: <?php echo (int) $counts['warning']; ?></span>
			<span class="idb-seo-badge idb-seo-badge-info"><?php echo esc_html( IDB_SEO_Recommendations::labels()['info'] ); ?>: <?php echo (int) $counts['info']; ?></span>
		</p>

		<?php if ( 0 === (int) $counts['critical'] + (int) $counts['warning'] + (int) $counts['info'] ) : ?>
			<p><?php esc_html_e( 'ไม่พบปัญหา SEO เบื้องต้น เว็บไซต์ของคุณอยู่ในสภาพดี', 'idb-seo' ); ?></p>
		<?php endif; ?>

		<?php foreach ( array( 'critical', 'warning', 'info' ) as $severity ) : ?>
			<?php if ( empty( $grouped[ $severity ] ) ) { continue; } ?>
			<h3><?php echo esc_html( IDB_SEO_Recommendations::labels()[ $severity ] ); ?></h3>
			<table class="widefat striped idb-seo-audit-table">
				<thead>
					<tr>
						<th><?php esc_html_e( 'ปัญหา', 'idb-seo' ); ?></th>
						<th><?php esc_html_e( 'รายละเอียด', 'idb-seo' ); ?></th>
						<th><?php esc_html_e( 'วิธีแก้ไข', 'idb-seo' ); ?></th>
						<th><?php esc_html_e( 'ตำแหน่ง', 'idb-seo' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $grouped[ $severity ] as $issue ) : ?>
						<tr>
							<td><strong><?php echo esc_html( $issue['title'] ); ?></strong></td>
							<td><?php echo esc_html( $issue['detail'] ); ?></td>
							<td><?php echo esc_html( $issue['fix'] ); ?></td>
							<td><?php echo $issue['location']; // สร้างจาก esc_url()/esc_html() ใน Scanner แล้ว ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endforeach; ?>

	<?php elseif ( ! empty( $results ) ) : ?>
		<p><?php esc_html_e( 'ยังไม่มีผลการตรวจ กดปุ่มด้านบนเพื่อเริ่มตรวจสอบ', 'idb-seo' ); ?></p>
	<?php endif; ?>
</div>
