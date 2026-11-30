# IDB SEO — Project Specification

**สถานะ:** สรุปแนวคิดและทิศทางโครงการ  
**ประเภท:** WordPress SEO Plugin  
**ชื่อโครงการ:** IDB SEO  
**สถานะการพัฒนา:** ยังไม่เริ่มพัฒนาโค้ด

---

## 1. ภาพรวมโครงการ

พัฒนา WordPress SEO Plugin ที่เน้นการปรับปรุงเว็บไซต์ตามหลัก SEO ที่ใช้งานได้จริง โดยศึกษาจากเว็บไซต์ที่ทำ SEO ได้ดี เช่น LnwShop และเว็บไซต์ E-commerce ที่ประสบความสำเร็จ ควบคู่กับเอกสารและแนวทางล่าสุดจาก Google Search Central

ไม่ต้องการทำปลั๊กอินเลียนแบบ Yoast SEO หรือ Rank Math แต่ต้องการเครื่องมือที่ช่วยให้ผู้ดูแลเว็บไซต์ตรวจพบปัญหาและปรับปรุงเว็บไซต์ได้จริง

**แนวคิดหลัก**
- Technical SEO ที่ถูกต้อง
- โครงสร้างเว็บไซต์ที่ Search Engine เข้าใจง่าย
- Metadata ที่เหมาะสม
- Internal Linking ที่มีประสิทธิภาพ
- Structured Data ตามประเภทเนื้อหา
- ตรวจสอบและแนะนำวิธีแก้ปัญหา SEO

**ปรัชญาการพัฒนา:** Lightweight, Practical, Accurate และ Maintainable

## 2. หลักการศึกษาและอ้างอิง

ใช้แหล่งข้อมูล 3 กลุ่มหลัก

| แหล่งอ้างอิง | สิ่งที่ศึกษา |
|---|---|
| เว็บไซต์ที่ทำ SEO ได้ดี เช่น LnwShop | โครงสร้างเว็บไซต์และการจัดการหน้า |
| เว็บไซต์ E-commerce ที่ประสบความสำเร็จ | หมวดหมู่ สินค้า URL และ Internal Links |
| Google Search Central | Crawling, Indexing, Search Appearance และ Structured Data |

**แหล่งอ้างอิง**
- https://www.lnwshop.com/features/seo
- https://developers.google.com/search/docs/essentials
- https://developers.google.com/search/docs/specialty/ecommerce/help-google-understand-your-ecommerce-site-structure
- https://developers.google.com/search/docs/crawling-indexing/sitemaps/overview
- https://developers.google.com/search/docs/appearance/structured-data/intro-structured-data
- https://developers.google.com/search/updates

ต้องแยกเทคนิคที่ยังมีประโยชน์ในปัจจุบันออกจากคำแนะนำที่ล้าสมัย เช่น Meta Keywords และการใช้ Keyword Density เป็นเกณฑ์ตายตัว

## 3. โครงสร้างไฟล์

ใช้โครงสร้างแบบ Modular เพื่อรองรับการขยายในอนาคต โดยสร้างเฉพาะไฟล์ที่จำเป็นต่อการทำงานจริง

```text
idb-seo/
│
├── idb-seo.php
├── uninstall.php
├── readme.txt
├── LICENSE
│
├── includes/
│   ├── class-loader.php
│   ├── class-activator.php
│   ├── class-deactivator.php
│   ├── class-settings.php
│   ├── class-meta-box.php
│   └── class-update-checker.php
│
├── modules/
│   ├── technical-seo/
│   │   ├── sitemap.php
│   │   ├── robots.php
│   │   └── canonical.php
│   │
│   ├── on-page/
│   │   ├── meta-title.php
│   │   ├── meta-description.php
│   │   ├── heading-check.php
│   │   └── image-alt.php
│   │
│   ├── schema/
│   │   ├── organization.php
│   │   ├── article.php
│   │   ├── breadcrumb.php
│   │   └── product.php
│   │
│   ├── internal-links/
│   │   ├── link-analysis.php
│   │   └── orphan-pages.php
│   │
│   └── audit/
│       ├── scanner.php
│       └── recommendations.php
│
├── admin/
│   ├── class-admin.php
│   ├── views/
│   │   ├── dashboard.php
│   │   ├── settings.php
│   │   └── audit.php
│   │
│   └── assets/
│       ├── css/
│       │   └── admin.css
│       └── js/
│           └── admin.js
│
├── assets/
│   ├── css/
│   │   └── frontend.css
│   └── js/
│       └── frontend.js
│
├── languages/
│   └── idb-seo.pot
│
└── .gitignore
```

โครงสร้างนี้เป็นแนวทางเป้าหมาย ไม่จำเป็นต้องสร้างไฟล์เปล่าทั้งหมดตั้งแต่เริ่มต้น ให้เพิ่มไฟล์ตามความจำเป็นของการพัฒนาจริง

## 4. ความสามารถหลัก

### A. Technical SEO
- XML Sitemap
- Canonical URL
- Robots.txt
- Index / Noindex
- ตรวจสอบ URL ซ้ำ
- รองรับประเภทเนื้อหาต่าง ๆ

### B. On-page SEO
- SEO Title และ Meta Description
- Preview ผลการค้นหา
- ตรวจสอบ Title ซ้ำ
- ตรวจสอบ H1 / H2 / H3
- ตรวจสอบ Image Alt
- ตั้งค่า SEO แยกตามหน้า บทความ และหมวดหมู่

### C. Structured Data
- Organization
- WebSite
- Article
- BreadcrumbList
- Product (WooCommerce)
- LocalBusiness

สร้าง JSON-LD จากข้อมูลจริงบนหน้าเว็บ และป้องกัน Schema ซ้ำกับระบบอื่น

### D. Internal Linking
- ตรวจสอบลิงก์ภายใน
- ตรวจสอบ Orphan Pages
- วิเคราะห์ความสัมพันธ์ของหน้า
- ตรวจสอบลิงก์เสีย
- แนะนำหน้าที่ควรเชื่อมโยงกัน

### E. SEO Audit
- ตรวจสอบปัญหาระดับเว็บไซต์
- วิเคราะห์ปัญหารายหน้า
- แบ่งระดับความสำคัญ
- แนะนำวิธีแก้ไข
- ตรวจสอบผลหลังแก้ไข

## 5. ระบบอัปเดต SEO ให้ทันสมัย

SEO มีการเปลี่ยนแปลงอย่างต่อเนื่อง IDB SEO จึงต้องออกแบบให้ปรับปรุงตามแนวทาง Search Engine ที่เปลี่ยนไปได้ โดยไม่จำเป็นต้องรื้อหรือสร้างปลั๊กอินใหม่ทุกครั้ง

แบ่งการอัปเดตเป็น 3 ส่วน

1. **Plugin Update** — อัปเดตโค้ดและความสามารถของปลั๊กอินผ่าน GitHub
2. **SEO Rules Update** — ปรับปรุงหลักเกณฑ์ที่ใช้ตรวจ SEO และคำแนะนำ โดยแยกจากโค้ดหลักเท่าที่เหมาะสม
3. **Reference Update** — ทบทวนเอกสาร Google Search Central และแหล่งอ้างอิงที่เกี่ยวข้องอย่างสม่ำเสมอ

**หลักการ**
- เพิ่มหรือแก้ไข SEO Rules ได้ง่าย
- ระบุวันที่อัปเดตและแหล่งอ้างอิงของกฎ
- ตรวจสอบความถูกต้องก่อนเผยแพร่กฎใหม่
- ไม่เปลี่ยนกฎสำคัญโดยไม่มีการตรวจสอบ
- รองรับการอัปเดตผ่าน GitHub
- ไม่จำเป็นต้องอัปเดตโค้ดทั้งปลั๊กอิน หากเป็นการเปลี่ยนแปลงกฎที่สามารถแยกจัดการได้อย่างปลอดภัย

## 6. ประสิทธิภาพและความเข้ากันได้

- ไม่สแกน SEO ทุกครั้งที่ผู้เข้าชมเปิดเว็บไซต์
- SEO Audit ทำงานเมื่อผู้ดูแลสั่งตรวจ
- Sitemap ใช้ Cache ตามความเหมาะสม
- ลดการ Query ฐานข้อมูลซ้ำซ้อน
- ไม่โหลด JavaScript / CSS บน Frontend โดยไม่จำเป็น
- ไม่เพิ่ม Framework หรือ Dependency โดยไม่มีเหตุผล
- ไม่ผูกกับ Pure Theme
- รองรับ WordPress Theme อื่น
- ตรวจสอบการทำงานร่วมกับปลั๊กอิน SEO อื่น เพื่อป้องกัน Metadata และ Schema ซ้ำ

## 7. GitHub และระบบอัปเดตปลั๊กอิน

ใช้ GitHub เป็นแหล่งเก็บ Source Code และเผยแพร่เวอร์ชัน

| ส่วน | หน้าที่ |
|---|---|
| `main` | เวอร์ชันเสถียร |
| `develop` | งานพัฒนา |
| Git Tags | ระบุเวอร์ชัน |
| GitHub Releases | เผยแพร่ไฟล์ ZIP |

**การอัปเดต**
1. พัฒนาบนเครื่อง Local
2. ทดสอบก่อนเผยแพร่
3. Push Source Code ไป GitHub
4. สร้าง GitHub Release และ ZIP
5. WordPress ตรวจสอบเวอร์ชันใหม่
6. ผู้ดูแลกด Update Now จากหน้า Plugins

ต้องรองรับ WordPress Update Mechanism จริง และไม่เปิดเผย GitHub Token หรือข้อมูลลับบนเว็บไซต์

## 8. แผนการพัฒนาและขั้นตอนการทำงาน

โครงการแบ่งการพัฒนาออกเป็น 3 Phase ตามลำดับ โดยแต่ละ Phase ต้องทำงานให้เสร็จ ทดสอบ และรายงานผลก่อนเข้าสู่ Phase ถัดไป

### Phase 1 — Core SEO

**ขอบเขตงาน**
- ศึกษาแนวทาง SEO ที่เกี่ยวข้องกับฟีเจอร์ Phase 1
- วางโครงสร้างปลั๊กอิน
- ระบบ Settings
- SEO Title / Meta Description
- Canonical URL
- XML Sitemap
- GitHub Update

**ผลลัพธ์:** ปลั๊กอิน SEO รุ่นแรกที่ติดตั้งและใช้งานได้จริง พร้อมระบบอัปเดตผ่าน GitHub

**เกณฑ์ผ่าน:** ฟีเจอร์ใน Phase 1 ทำงานได้ ทดสอบบน Local ผ่าน และระบบ GitHub Update ใช้งานได้

### Phase 2 — Advanced SEO

**ขอบเขตงาน**
- Structured Data
- Internal Linking
- SEO Audit
- ระบบคำแนะนำการปรับปรุง SEO

**ผลลัพธ์:** เครื่องมือวิเคราะห์และตรวจสอบ SEO ที่สามารถแสดงปัญหาและแนวทางแก้ไขได้จริง

**เกณฑ์ผ่าน:** ฟีเจอร์ใน Phase 2 ทำงานได้ และผลการตรวจสอบสามารถนำไปใช้ปรับปรุงเว็บไซต์ได้

### Phase 3 — Testing & Release

**ขอบเขตงาน**
- ทดสอบการทำงานทั้งหมด
- ตรวจสอบประสิทธิภาพ
- ตรวจสอบความเข้ากันได้กับ Theme และปลั๊กอินอื่น
- ทดสอบ GitHub Update
- แก้ไขปัญหาที่พบ
- จัดทำคู่มือและ Release

**ผลลัพธ์:** ปลั๊กอินเวอร์ชันพร้อมใช้งานจริง พร้อม Source Code, ไฟล์ ZIP และรายงานผลการทดสอบ

**เกณฑ์ผ่าน:** ผ่านการทดสอบตามขอบเขตโครงการ พร้อมเผยแพร่และติดตั้งใช้งานได้จริง

### ลำดับการทำงานในแต่ละ Phase

1. AI ศึกษาข้อมูลและวางแผนเฉพาะ Phase ปัจจุบัน
2. AI ลงมือพัฒนาตามขอบเขตที่กำหนด
3. AI ทดสอบและรายงานผล พร้อมระบุไฟล์ที่เปลี่ยนแปลง
4. ผู้ใช้ทดลองและตรวจสอบผลงาน
5. เมื่อผู้ใช้ออนุมัติ จึงเริ่ม Phase ถัดไป

**หลักการ:** ไม่เริ่ม Phase ใหม่ก่อน Phase ปัจจุบันผ่านการตรวจสอบและได้รับอนุมัติจากผู้ใช้
## 9. หลักการทำงาน
### กติกาการทำงาน
1. ยึดเอกสารนี้เป็นข้อกำหนดหลัก
2. วางแผนเฉพาะ Phase ที่กำลังทำ
3. ไม่สร้างงานย่อยจำนวนมากโดยไม่จำเป็น
4. ไม่เพิ่มฟีเจอร์นอกขอบเขตโดยไม่ได้รับอนุมัติ
5. ทำงานให้เสร็จแล้วจึงรายงาน
6. ทดสอบบน Local ก่อน ไม่ต้องรีบขึ้น Hosting
7. แก้ปัญหาใน Phase ปัจจุบันก่อนขยายงาน
8. ส่งรายงานสรุปผลและรายการไฟล์ที่เปลี่ยนแปลง
9. ให้ผู้ใช้ทดลองและอนุมัติก่อนขยายงาน

### กติกาการเขียน Prompt — ใช้กับทุกกระบวนการ

- เขียน Prompt ให้ง่าย กระชับ และตรงไปตรงมา
- สั่งเฉพาะสิ่งที่ต้องการให้ทำ
- ไม่ใส่ข้อแม้ เงื่อนไข หรือข้อกำหนดมากเกินจำเป็น
- ไม่กำหนดรายละเอียดทางเทคนิคทุกจุด หาก AI เลือกวิธีที่เหมาะสมได้
- ไม่แตกงานเป็นขั้นตอนย่อยโดยไม่จำเป็น
- ไม่สั่งตรวจสอบซ้ำซ้อนจนเปลืองเวลาและเครดิต
- ยึดขอบเขตโครงการและ Phase ปัจจุบัน
- เน้นให้ AI ลงมือทำและรายงานผล มากกว่าการวางแผนยืดยาว

**หลักการ:** ใช้คำสั่งที่สั้นและชัดเจน ไม่ควบคุม AI ด้วยข้อกำหนดจำนวนมากเกินไป

## 10. สิ่งที่ไม่อยู่ในขอบเขต

- Page Builder
- ระบบเขียนบทความด้วย AI
- Keyword Research ขนาดใหญ่
- Backlink Marketplace
- Cache หรือ Security Plugin
- ระบบรับประกันอันดับ Google
- ระบบให้คะแนน SEO ที่ใช้สีเขียว/แดงแทนคุณภาพจริง

## 11. เกณฑ์ส่งมอบโครงการ

- WordPress Plugin ติดตั้งและเปิดใช้งานได้
- Source Code อยู่บน GitHub
- GitHub Releases มีไฟล์ ZIP
- ระบบตรวจสอบและอัปเดตเวอร์ชันทำงานได้
- Technical SEO ทำงานถูกต้อง
- Metadata และ Schema ไม่ซ้ำซ้อน
- SEO Audit ทำงานได้
- ไม่มีการสแกนหนักบนทุก Frontend Request
- ทดสอบกับ Theme ที่ต่างกันได้
- มีรายงานผลการทดสอบและวิธีใช้งาน

## 12. สถานะโครงการและขั้นตอนถัดไป

**สถานะปัจจุบัน:** สรุปแนวคิดและทิศทางโครงการแล้ว ยังไม่ได้เริ่มพัฒนาโค้ด

**ขั้นตอนถัดไป:**
1. ให้ AI ศึกษาเอกสาร Google Search Central และเว็บไซต์ตัวอย่างเพิ่มเติม
2. สรุปแนวทางที่เกี่ยวข้องกับโครงการ
3. จัดทำแผน Phase 1 แบบกระชับ
4. เริ่มพัฒนา Phase 1 หลังจากผู้ใช้เห็นชอบแผน

**เป้าหมาย:** ทำให้ IDB SEO เสร็จเร็ว ใช้งานได้จริง ดูแลต่อได้ และไม่เสียเวลา/เครดิต AI ไปกับขั้นตอนที่ไม่จำเป็น