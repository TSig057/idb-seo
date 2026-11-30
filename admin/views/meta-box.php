<p>
	<strong><?php esc_html_e( 'SEO Title', 'idb-seo' ); ?></strong><br />
	<input type="text" name="idb_seo_title" value="<?php echo esc_attr( $title ); ?>" class="regular-text" />
	<span class="description"><?php esc_html_e( 'ชื่อหน้าที่จะแสดงในผลการค้นหา ถ้าปล่อยว่างจะใช้ชื่อบทความ/หน้าตามเดิม', 'idb-seo' ); ?></span>
</p>

<p>
	<strong><?php esc_html_e( 'Meta Description', 'idb-seo' ); ?></strong><br />
	<textarea name="idb_seo_description" rows="4" class="regular-text"><?php echo esc_textarea( $description ); ?></textarea>
	<span class="description"><?php esc_html_e( 'คำอธิบายสั้น ๆ ของหน้านี้สำหรับแสดงในผลการค้นหา', 'idb-seo' ); ?></span>
</p>

<p>
	<strong><?php esc_html_e( 'Canonical URL', 'idb-seo' ); ?></strong><br />
	<input type="url" name="idb_seo_canonical" value="<?php echo esc_attr( $canonical ); ?>" class="regular-text" />
	<span class="description"><?php esc_html_e( 'ระบุ URL หลักของหน้านี้ถ้าต้องการ override จากค่าเริ่มต้น (ปล่อยว่างเพื่อใช้ค่าตาม Permalink)', 'idb-seo' ); ?></span>
</p>

<p>
	<strong><?php esc_html_e( 'คำสั่ง Robots (หน้านี้)', 'idb-seo' ); ?></strong><br />
	<select name="idb_seo_robots" class="regular-text">
		<option value=""><?php esc_html_e( 'ใช้ค่าเริ่มต้น (index, follow)', 'idb-seo' ); ?></option>
		<option value="noindex, follow"<?php selected( $robots, 'noindex, follow' ); ?>><?php esc_html_e( 'noindex, follow (ไม่ทำดัชนี แต่ติดตามลิงก์)', 'idb-seo' ); ?></option>
		<option value="index, nofollow"<?php selected( $robots, 'index, nofollow' ); ?>><?php esc_html_e( 'index, nofollow (ทำดัชนี แต่ไม่ติดตามลิงก์)', 'idb-seo' ); ?></option>
		<option value="noindex, nofollow"<?php selected( $robots, 'noindex, nofollow' ); ?>><?php esc_html_e( 'noindex, nofollow (ไม่ทำดัชนี และไม่ติดตามลิงก์)', 'idb-seo' ); ?></option>
	</select>
	<span class="description"><?php esc_html_e( 'ควบคุมว่า Search Engine ควรทำดัชนีหรือติดตามลิงก์ในหน้านี้หรือไม่', 'idb-seo' ); ?></span>
</p>
