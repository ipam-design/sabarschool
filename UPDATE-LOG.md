# Log Pembaruan & Dokumentasi Teknis — Website SABar (`website/`)

Dokumen ini merangkum seluruh pembaruan yang telah dikerjakan, diuji, dan di-push ke branch `main` (`https://github.com/ipam-design/sabarschool.git`).

## Ringkasan Commit

| Hash | Ringkasan |
|---|---|
| `bddb4e2` | `feat(articles): add YAML scrape article repository, routes, and tests` |
| `9c163bd` | `feat(articles): add WordPress-style article and archive views` |
| `739a36c` | `assets(brand): add generated SABar logo and cheerful pillar icons` |
| `9810790` | `feat(ui): add responsive layout, dark/light mode, motion, and SABar copy` |

---

## 1. Sistem Halaman Artikel dari Folder `scrape/` (81 Halaman SSR)

### Apa yang Ditambahkan
- **Repository & Parser:** `website/app/Services/ScrapeArticleRepository.php`
- **Controller:** `website/app/Http/Controllers/ArticleController.php`
- **Routing:** `website/routes/web.php` (`/artikel`, redirect `/spmb/kunjungan` → `/kontak`, dan route dinamis `/{path}`)
- **Tampilan & Styling:**
  - `website/resources/views/pages/article-index.blade.php`
  - `website/resources/views/pages/article-show.blade.php`
  - `website/public/css/article.css`
- **Pengujian:** `website/tests/Feature/ArticlePageTest.php`

### Cara Kerja Teknis
1. **Pembacaan File Langsung:** `ScrapeArticleRepository::all()` memindai seluruh 81 file `scrape/*.md` di luar folder `website/` tanpa membutuhkan tabel database tambahan.
2. **Parsing Metadata & Markdown:**
   - `parseFile()` memisahkan *YAML frontmatter* (`title`, `source_url`, `type`, `status`, `rewritten`) menggunakan `Symfony\Component\Yaml\Yaml::parse()`.
   - Judul H1 utama diambil sebagai `headline` dan dihapus dari badan teks agar halaman hanya memiliki satu elemen `<h1>`.
   - Konten Markdown (termasuk tabel GFM, daftar, dan *blockquote*) dikonversi menjadi HTML melalui `League\CommonMark\GithubFlavoredMarkdownConverter`.
   - Ringkasan (`extractExcerpt()`) dan estimasi waktu baca (`reading_minutes`) dihitung otomatis.
3. **Pemetaan URL & SEO:**
   - Path URL diturunkan dari `source_url` tiap file (misalnya `/cara-belajar/belajar-dengan-tangan`, `/kurikulum/empat-pilar`, `/spmb/biaya`).
   - Route catch-all `/{path}` diletakkan di paling bawah `routes/web.php` agar tidak menabrak route statis/existing (`/`, `/curriculum`, `/persyaratan`, `/kontak`, `/news`, `/artikel`). Jika path tidak cocok dengan artikel mana pun, sistem mengembalikan `404`.
   - Setiap halaman dirender penuh di sisi server (*Server-Side Rendered HTML*) dengan struktur heading dan tautan internal antar-artikel yang aktif.

---

## 2. Desain Ceria, Responsif 3-State, & Dark/Light Mode

### Apa yang Diperbarui
- **Palet & Token Tema:** `website/public/css/theme.css`
- **Layout Utama & Komponen:** `website/public/css/app.css`, `website/resources/views/layouts/app.blade.php`, `website/resources/views/components/site-header.blade.php`, `website/resources/views/components/site-footer.blade.php`
- **CSS Subhalaman:** `curriculum.css`, `requirements.css`, `contact.css`, `news.css`

### Cara Kerja & Perbaikan
- **Responsif 3-State:** Kontainer `.page-frame` diperbesar menjadi `min(1320px, calc(100% - 32px))` di desktop, beradaptasi ke grid 2 kolom di tablet (`<= 960px`), dan stack 1 kolom penuh dengan drawer menu berlabel **Menu** di mobile (`<= 640px`).
- **Light & Dark Mode (WCAG AA):**
  - Token warna Light Mode bernuansa cerah (`#FFF4DF`, `#FFFDF9`, `#EAF6FF`, `#F2FBF6`) dan Dark Mode nyaman (`#151126`, `#211B3A`, `#F5F2FF`) telah diverifikasi kontrasnya (`>= 4.5:1`).
  - Skrip inline di `<head>` membaca `localStorage` (`sabar-theme`) atau `prefers-color-scheme` sebelum render awal untuk mencegah *flash* warna.
  - Tombol `#theme-toggle` di header memicu animasi *circular reveal* (`document.startViewTransition` + `clipPath`) dan morph ikon matahari/bulan.
- **Perbaikan Layout & Anti-Overlap:**
  - Memperbaiki posisi gambar pada `.promo-card` agar tidak menimpa teks.
  - Memindahkan badge ikon lingkaran *S.A.B.A.R* di `/curriculum` ke tengah atas agar tidak menutupi label teks.
  - Mengubah grid `/persyaratan` dan `/news` agar proporsional di lebar `1320px`.

---

## 3. Motion, Gestur Interaktif, Aset Baru, & Copywriting

### Apa yang Diperbarui
- **Interaksi & Motion:** `website/public/app.js`
  - **Swipe / Drag Galeri:** Dukungan gestur geser *pointer/touch* (`PointerEvent`) dengan *drag-follow* pada `.book-gallery`.
  - **Reading Progress Bar:** Garis progres baca otomatis di bagian atas saat membaca halaman artikel.
  - **Perpindahan Halaman Halus:** Dukungan `@view-transition` native CSS serta fallback bar progres tanpa memicu *layout jitter* pada sticky header.
  - **Aksesibilitas:** Seluruh animasi menghormati `prefers-reduced-motion: reduce`.
- **Aset Baru & Bebas Copyright:**
  - Logo baru SABar (`website/public/assets/sabar-logo.jpg`) dan 3 ikon pilar ceria (`website/public/assets/icons/icon-eksperimen.jpg`, `icon-kurikulum.jpg`, `icon-inklusi.jpg`).
  - Seluruh gambar template berisiko hak cipta di `home.blade.php` (cover buku komersial, logo pihak ketiga, dan potongan foto stok) telah diganti dengan foto kegiatan SABar di `website/public/assets/news/` serta ikon baru.
- **Copywriting Halaman:**
  - Melengkapi informasi jenjang TK, SD, SM, nilai S.A.B.A.R, persyaratan pendaftaran, serta alamat kampus terverifikasi di `curriculum.blade.php`, `requirements.blade.php`, dan `contact.blade.php`.

---

## 4. Verifikasi

- Seluruh test suite Laravel (`php artisan test` di folder `website/`) berjalan setelah pembaruan akhir: **10 tests, 364 assertions passed**.
- File konfigurasi lokal sensitif (`.env`, `database/database.sqlite`, `vendor/`, `storage/logs/laravel.log`) ter-ignore oleh `.gitignore` dan tidak ikut ter-commit.
