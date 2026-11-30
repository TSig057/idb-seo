=== IDB SEO ===
Contributors: TSignature
Tags: seo, technical-seo, xml-sitemap, canonical, meta-description, structured-data, schema, seo-audit, internal-links
Requires at least: 5.8
Tested up to: 6.5
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

IDB SEO คือปลั๊กอิน SEO สำหรับ WordPress ที่เน้นการปรับปรุงเว็บไซต์ตามหลัก SEO ที่ใช้งานได้จริง
ไม่ได้ออกแบบมาให้เหมือน Yoast SEO หรือ Rank Math แต่ต้องการเครื่องมือที่ช่วยให้ผู้ดูแลเว็บไซต์
ตรวจพบปัญหาและปรับปรุงเว็บไซต์ได้จริง

== ความสามารถหลัก ==

=== Phase 1 — Core SEO (เวอร์ชัน 1.0.0) ===

1. ระบบตั้งค่า SEO ระดับเว็บไซต์ (ชื่อเว็บไซต์, ชื่อองค์กร, แม่แบบ SEO Title, Meta Description เริ่มต้น)
2. SEO Title และ Meta Description ต่อหน้า (ผ่าน Meta Box ในหน้าแก้ไขโพสต์/หน้า)
3. Canonical URL (รองรับการกำหนด Canonical ต่อหน้า)
4. XML Sitemap ที่ /sitemap.xml (โพสต์, หน้า, หมวดหมู่)
5. จัดการ Robots.txt
6. คำสั่ง Robots แบบเมทาตากต่อหน้า (index/noindex, follow/nofollow)
7. ระบบตรวจสอบการอัปเดตจาก GitHub Releases

=== Phase 2 — Advanced SEO (เวอร์ชัน 1.1.0) ===

8. Structured Data (JSON-LD) จากข้อมูลจริงบนหน้า:
   - Organization / LocalBusiness, WebSite (ทุกหน้า)
   - Article (หน้าบทความ)
   - BreadcrumbList (หน้าที่มีโครงสร้าง Breadcrumb)
   - Product (หน้าสินค้า WooCommerce เมื่อติดตั้งอยู่)
   - ป้องกัน Schema ซ้ำกับปลั๊กอิน SEO อื่น (Yoast SEO / Rank Math)
9. วิเคราะห์ Internal Linking:
   - ตรวจลิงก์ภายในและลิงก์เสีย
   - ตรวจ Orphan Pages (หน้าที่ไม่มีลิงก์ชี้มา)
   - แนะนำหน้าที่ควรเชื่อมโยงกันตามคำสำคัญร่วมกัน
10. SEO Audit (ทำงานเมื่อสั่งตรวจเท่านั้น ไม่สแกนทุกครั้งที่มีผู้เข้าชม):
   - ตรวจปัญหาระดับเว็บไซต์ (Sitemap, Canonical, Meta Description, Schema, ชื่อซ้ำ)
   - ตรวจปัญหารายหน้า (SEO Title, Meta Description, H1, Image Alt, noindex)
   - แบ่งระดับความสำคัญ (สำคัญมาก / ควรแก้ไข / ข้อมูลเพิ่มเติม)
   - แนะนำวิธีแก้ไขและตรวจสอบผลหลังแก้ไข

== การติดตั้ง ==

1. อัปโหลดโฟลเดอร์ idb-seo/ ไปที่ wp-content/plugins/
2. ไปที่หน้า Plugins → เปิดใช้งาน IDB SEO
3. ไปที่หน้า Settings → SEO เพื่อตั้งค่าข้อมูลพื้นฐาน
4. ไปที่หน้า Settings → SEO Audit → กด "ตรวจสอบ SEO ตอนนี้" เพื่อดูปัญหาและคำแนะนำ
5. ไปที่หน้าแก้ไขบทความหรือหน้า → ตั้งค่า SEO ต่อหน้าในกล่อง IDB SEO ด้านข้าง

== บันทึกการเปลี่ยนแปลง (Changelog) ==

= 1.1.0 =
* เพิ่ม Structured Data (Organization, WebSite, Article, BreadcrumbList, Product) แบบ JSON-LD
* ป้องกัน Schema ซ้ำกับปลั๊กอิน SEO อื่น
* เพิ่มการวิเคราะห์ Internal Links, ลิงก์เสีย และ Orphan Pages
* เพิ่มหน้า SEO Audit พร้อมคำแนะนำวิธีแก้ไขและการจัดระดับความสำคัญ
* เพิ่มการตั้งค่า Schema (ประเภทธุรกิจ, โลโก้, โทรศัพท์, ที่อยู่, พิกัด)

= 1.0.0 =
* เปิดตัวเวอร์ชันแรก (Phase 1 — Core SEO)
* เพิ่มระบบตั้งค่า SEO ระดับเว็บไซต์
* เพิ่ม SEO Title และ Meta Description ต่อหน้า
* เพิ่ม Canonical URL
* เพิ่ม XML Sitemap ที่ /sitemap.xml
* เพิ่มการจัดการ Robots.txt
* เพิ่มระบบตรวจสอบอัปเดตจาก GitHub Releases

== ใบอนุญาต ==

ปลั๊กอินนี้เผยแพร่ภายใต้ใบอนุญาต GPL-2.0-or-later
