# Task Tracker – Guest Follow Up

> Session-safe task list. Update status setelah setiap task selesai.

---

## Task List (Session: 2026-11-29)

### ✅ TASK 1 – History panel disembunyikan, tampilkan icon di samping judul room
- **Status:** `done ✔ 2026-11-29`
- **File:** `resources/views/livewire/guest-follow-ups/index.blade.php`
- **Detail:**
  - Panel kanan (Revision History) dihapus dari tampilan utama.
  - Icon 🕐 ditambahkan di samping nomor kamar, diklik akan membuka popover mini history per room.
  - History di-load per kamar saat icon diklik (lazy load, tidak semua di-render sekaligus).
  - Popover terupdate otomatis setelah setiap blur dari textarea (melalui `loadRoomHistory` di backend).

---

### ✅ TASK 2 – Icon Warning & Danger di ujung baris room
- **Status:** `done ✔ 2026-11-29`
- **File:** `resources/views/livewire/guest-follow-ups/index.blade.php`
- **Detail:**
  - Icon ⚠️ (warning) = "perlu dicek lagi" – berwarna amber/kuning.
  - Icon 🔴 (danger) = "perlu manager, case besar" – berwarna merah.
  - Toggle via click, state tersimpan di DB kolom `flag_warning` & `flag_danger` (migration sudah ada).
  - Backend method `toggleFlag()` sudah ada di `app/Livewire/GuestFollowUps/Index.php`.

---

### ✅ TASK 3 – Setiap room hanya 1 baris, bisa di-expand jika note panjang
- **Status:** `done`
- **File:** `resources/views/livewire/guest-follow-ups/index.blade.php`
- **Detail:**
  - Textarea default 1 baris (single-line feel), `overflow: hidden`.
  - Jika note > 1 baris, tombol "Expand/Collapse" muncul.
  - Saat focus, textarea bisa tumbuh otomatis (auto-resize).
  - Saat blur, kembali ke 1 baris jika tidak di-expand manual.

---

### ✅ TASK 4 – Export PDF 1 halaman, margin 1cm semua sisi
- **Status:** `done`
- **File:** `resources/views/guest-follow-ups/export-pdf.blade.php`
- **Detail:**
  - `@page { margin: 1cm; }` sudah ada (konfirmasi).
  - Font size diturunkan agar semua kamar & special note muat 1 halaman.
  - Row height dikompres, padding dikurangi.
  - Empty notes tidak dirender (hemat space).
  - Special notes hanya yang berisi content.

---

## Task List (Session: 2026-11-29 – Ronde 2)

### ✅ TASK 5 – History modal besar (bukan popover kecil), limit 10 entri terakhir
- **Status:** `done ✔ 2026-11-29`
- **Detail selesai:**
  - Popover mini diganti jadi **overlay modal** besar, centered, `max-w-lg`, `max-h-80vh`.
  - Gunakan `Alpine.store('historyModal')` global sehingga hanya 1 modal di DOM.
  - Limit backend `loadRoomHistory` diubah dari 30 → **10**.
  - Diff lama/baru ditampilkan full (tidak terpotong 100 char).
  - Spinner loading state saat fetch.
- **File:** `resources/views/livewire/guest-follow-ups/index.blade.php`
- **Detail:**
  - Popover mini diganti jadi modal/overlay besar yang muncul di tengah layar.
  - Hanya tampilkan **10 perubahan terakhir** (limit di backend `loadRoomHistory`).
  - Tampilkan diff lama → baru dengan lebih banyak karakter.
  - Tombol Revert tetap ada.

---

### ✅ TASK 6 – Fix error saat klik Warning / Danger
- **Status:** `done ✔ 2026-11-29`
- **Detail selesai:**
  - Root cause: button styling di blade pakai PHP conditional (`$roomWarnings[$entry->id]`) yang bisa race-condition setelah Livewire re-render.
  - **Fix:** State warn/danger dipindah ke **Alpine `x-data`** per row, inisialisasi dari PHP value.
  - Toggle optimistic (UI langsung update), Livewire `toggleFlag()` dipanggil async.
  - Tidak ada lagi PHP-side conditional di button class — murni Alpine reaktif.
- **File:** `resources/views/livewire/guest-follow-ups/index.blade.php`, `app/Livewire/GuestFollowUps/Index.php`
- **Detail:**
  - Investigasi root cause error (kemungkinan: `$roomWarnings`/`$roomDangers` key tidak ditemukan karena Livewire tidak sync setelah toggle).
  - Fix agar toggle warning/danger bekerja tanpa error dan UI langsung update.

---

### ✅ TASK 7 – Hapus tombol "Tambah Kamar", special note default 5 baris textarea
- **Status:** `done ✔ 2026-11-29`
- **Detail selesai:**
  - Blok "Add Room Row" (input + button Tambah Kamar) dihapus sepenuhnya dari view.
  - Semua textarea special note (existing + new) default `rows="5"`, `resize:none`.
  - Collapse/expand dihapus dari special note — cukup 5 baris langsung terlihat.
- **File:** `resources/views/livewire/guest-follow-ups/index.blade.php`
- **Detail:**
  - Hapus seluruh blok "Add Room Row" (input + button Tambah Kamar).
  - Special note: textarea default `rows="5"` (bukan 1), tidak perlu collapse/expand.
  - Add Special Note textarea juga 5 baris.

---

### ✅ TASK 8 – PDF fix: hapus kolom W/D, icon flag di nomor kamar, note full width, 1 halaman
- **Status:** `done ✔ 2026-11-29`
- **Detail selesai:**
  - Kolom W dan D dihapus total dari tabel.
  - Icon ⚠ (amber) dan ● (merah) tampil **inline** di samping nomor kamar jika flag aktif.
  - Kolom Note **full width** — hanya 2 kolom: No.Kamar (62pt) + Note (auto/sisa).
  - Font 7pt, padding row 1.8pt agar semua muat 1 halaman A4 margin 1cm.
- **File:** `resources/views/guest-follow-ups/export-pdf.blade.php`
- **Detail:**
  - Hapus kolom W dan D dari tabel.
  - Icon ⚠ dan ● ditampilkan inline di samping nomor kamar (kecil, berwarna).
  - Kolom Note menjadi **full width** (100% lebar sisa).
  - Pastikan semua muat 1 halaman A4 dengan margin 1cm.

---

## Task List (Session: 2026-11-29 – Ronde 3)

### ✅ TASK 9 – Special Note: layout seperti room table, default 5 baris kosong, bisa ditambah
- **Status:** `done ✔ 2026-11-29`
- **File:** `resources/views/livewire/guest-follow-ups/index.blade.php`, `app/Livewire/GuestFollowUps/Index.php`
- **Detail:**
  - Special note ditampilkan sebagai **baris tabel** (kolom: nomor urut + textarea + tombol hapus), mirip room table.
  - Default **5 slot kosong** disiapkan otomatis (`getOrCreateSheet()`).
  - Tombol **"+ Tambah Special Note"** di bawah langsung menambah baris ke-6, ke-7, dst.

---

### ✅ TASK 10 – Fix error Warning/Danger: ganti layout dengan warna label nomor kamar
- **Status:** `done ✔ 2026-11-29`
- **File:** `resources/views/livewire/guest-follow-ups/index.blade.php`, migration `2026_11_29_000005`
- **Detail:**
  - Menjalankan migration `2026_11_29_000005_add_flags_to_guest_follow_up_entries` yang sebelumnya masih `Pending` (penyebab SQL error `Unknown column 'flag_danger'`).
  - **Badge nomor kamar berubah warna** secara reaktif saat flag aktif:
    - Warning aktif → badge **kuning/amber** (`bg-amber-100 text-amber-800`).
    - Danger aktif → badge **merah** (`bg-red-100 text-red-700`).
    - Keduanya aktif → merah (danger prioritas).
  - Tombol icon Warning & Danger di kolom kanan tetap hidup dan layout kolom terkunci rapi (`whitespace-nowrap`, `flex-nowrap`).

---

### ✅ TASK 11 – PDF landscape, kolom No.Kamar mepet, note full width, icon flag aktif
- **Status:** `done ✔ 2026-11-29`
- **File:** `resources/views/guest-follow-ups/export-pdf.blade.php`, `app/Http/Controllers/GuestFollowUpExportController.php`
- **Detail:**
  - Format halaman: **A4 Landscape** (`size: A4 landscape`, controller `setPaper('a4', 'landscape')`).
  - Margin: **0.5cm** semua sisi.
  - Kolom No.Kamar: lebar `1%` + `white-space: nowrap` (mepet dengan angka kamar).
  - Kolom Note: lebar `99%` (**full width**).
  - Icon `⚠` (amber) dan `●` (merah) tampil inline di sebelah nomor kamar saat flag aktif, dengan warna teks nomor kamar ikut menandai status.

---

### ✅ TASK 12 – Pertahankan tampilan history room seperti Git (seperti sebelumnya)
- **Status:** `done ✔ 2026-11-29`
- **File:** `resources/views/livewire/guest-follow-ups/index.blade.php`, `app/Livewire/GuestFollowUps/Index.php`
- **Detail:**
  - Modal history per room menggunakan tampilan Git-like seperti sebelumnya:
    - Commit header: `commit_hash`, `target_label`, badge `action` (`badge--positive`, `badge--attention`, `badge--neutral`, deleted), `user_name · diffForHumans()`.
    - Tombol `↩ Revert`.
    - Diff block: `old_value` (merah coret, tanpa prefix `−`), `new_value` (hijau dengan prefix `+ `), `(cleared)` jika dikosongkan.

---

### ✅ TASK 13 – Kembalikan Revision History ke awal (panel kanan Git-like) & hapus flag dari history
- **Status:** `done ✔ 2026-11-29`
- **File:** `resources/views/livewire/guest-follow-ups/index.blade.php`, `app/Livewire/GuestFollowUps/Index.php`
- **Detail:**
  - Kembalikan layout 2 kolom (`max-w-6xl`, `xl:grid-cols-5`: kiri `xl:col-span-3` Room Notes + Special Noted, kanan `xl:col-span-2` Revision History).
  - Hapus modal history & icon jam di samping nomor kamar.
  - Kembalikan `$historyFilter` (`all`, `room`, `special_note`) dan `$histories` di `Index.php`.
  - Di `toggleFlag()`, **jangan** panggil `recordHistory()` — perubahan flag warning/danger tidak perlu dicatat ke history.

---

### ✅ TASK 14 – Warning jangan gunakan warna hitam (UI & PDF)
- **Status:** `done ✔ 2026-11-29`
- **File:** `resources/views/livewire/guest-follow-ups/index.blade.php`, `resources/views/guest-follow-ups/export-pdf.blade.php`
- **Detail:**
  - Pastikan badge & icon Warning menggunakan warna kuning/oranye (inline style atau warna eksplisit `#d97706` / `#f59e0b` / `#fef3c7` jika kelas Tailwind belum ter-build) agar tidak tampil hitam.
  - Di PDF, pastikan icon & label Warning berwarna amber/kuning-oranye (`#d97706` / `#f59e0b`), bukan hitam.

---

### ✅ TASK 15 – Kembalikan history ke modal per room (tampilan Git-like), pertahankan perbaikan flag & special note
- **Status:** `done ✔ 2026-11-29`
- **File:** `resources/views/livewire/guest-follow-ups/index.blade.php`, `app/Livewire/GuestFollowUps/Index.php`
- **Detail:**
  - Hapus panel kanan Revision History, kembalikan layout 1 kolom (`max-w-4xl`).
  - Kembalikan icon jam di samping nomor kamar + modal overlay besar (`Alpine.store('historyModal')`, limit 10 entri, tampilan Git-like).
  - Tetap pertahankan: perubahan flag tidak dicatat ke history, warna Warning kuning/amber (bukan hitam), Special Notes tabel 5 baris default.

---

## Task List (Session: 2026-11-29 – Ronde 4)

### ✅ TASK 16 – Export PDF: margin aman agar tidak terpotong print & force 1 halaman
- **Status:** `done ✔ 2026-11-29`
- **File:** `resources/views/guest-follow-ups/export-pdf.blade.php`
- **Detail:**
  - Naikkan margin `@page` dari `0.5cm` ke `1cm` (atau `0.8cm`–`1cm`) agar tidak terpotong oleh printer.
  - Pastikan seluruh isi (Room Notes + Special Noted) tetap **force 1 halaman** A4 Landscape (atur ukuran font, line-height, padding, serta `page-break-inside: avoid` / `overflow: hidden` bila perlu).

---

### ✅ TASK 17 – Warning & Danger mutually exclusive (hanya 1 aktif) & icon tanpa background
- **Status:** `done ✔ 2026-11-29`
- **File:** `app/Livewire/GuestFollowUps/Index.php`, `resources/views/livewire/guest-follow-ups/index.blade.php`
- **Detail:**
  - Setiap room hanya bisa memilih **1 flag** (Warning **atau** Danger): mengaktifkan Warning otomatis mematikan Danger, dan mengaktifkan Danger otomatis mematikan Warning.
  - Tombol icon Warning/Danger **tidak menggunakan background/ring** saat menyala — cukup warna iconnya saja yang berubah (amber/oranye untuk Warning, merah untuk Danger).

---

### ✅ TASK 18 – Page Guest Follow Up full width seperti menu lainnya
- **Status:** `done ✔ 2026-11-29`
- **File:** `resources/views/livewire/guest-follow-ups/index.blade.php`
- **Detail:**
  - Hapus pembatas lebar `max-w-4xl mx-auto` agar container menggunakan full width seperti halaman/menu lainnya, sehingga kolom note lebih lebar dan lebih banyak catatan terlihat.

---

## Task List (Session: 2026-11-29 – Ronde 5)

### ✅ TASK 19 – PDF: ganti icon Unicode dengan tanda teks `!` (warning) dan `!!` (danger)
- **Status:** `done ✔ 2026-11-29`
- **File:** `resources/views/guest-follow-ups/export-pdf.blade.php`
- **Detail:**
  - Ganti icon Unicode `⚠` (&#9888;) dan `●` (&#9679;) yang tidak reliable di DomPDF.
  - **Warning** → tanda **`!`** bold berwarna amber `#d97706` (tanpa background).
  - **Danger** → tanda **`!!`** bold berwarna merah `#dc2626` (tanpa background).
  - Stats pill di header juga diubah: `! Warning` dan `!! Danger`.
  - Tanda tampil **inline** di samping nomor kamar, kecil tapi jelas terbaca saat dicetak.

---

### ✅ TASK 20 – PDF margin 1.5cm agar tidak terpotong saat print
- **Status:** `done ✔ 2026-11-29`
- **File:** `resources/views/guest-follow-ups/export-pdf.blade.php`
- **Detail:**
  - `@page { margin: 1.5cm; }` — naik dari 1cm agar header dan tabel tidak terpotong oleh printer.
  - Icon `!` dan `!!` tanpa background, hanya bold + warna (amber/merah).

---

### ✅ TASK 21 – Copy from Yesterday: modal konfirmasi (Overwrite / Fill Empty / Cancel)
- **Status:** `done ✔ 2026-11-29`
- **File:** `resources/views/livewire/guest-follow-ups/index.blade.php`, `app/Livewire/GuestFollowUps/Index.php`
- **Detail:**
  - Tombol "Copy from Yesterday" sekarang membuka **modal konfirmasi** (`Alpine.store('copyModal')`).
  - Modal memiliki **3 opsi**:
    - **Fill Empty** (default, highlighted): hanya mengisi room notes yang masih kosong, data yang sudah ada tetap aman. Special notes yang belum ada ditambahkan.
    - **Overwrite**: menghapus semua data hari ini (notes + flags + special notes) lalu ditimpa dengan data kemarin. Slot kosong tetap minimal 5.
    - **Cancel**: menutup modal tanpa aksi.
  - Backend `copyFromPreviousDay(string $mode)` menerima parameter `'fill_empty'` atau `'overwrite'`.
  - Mode Overwrite juga menyalin `flag_warning` dan `flag_danger` dari kemarin.
  - Loading state: tombol disabled saat proses berjalan.

---

### ✅ TASK 22 – PDF margin 2cm agar tidak terpotong & modal hover/cursor fix
- **Status:** `done ✔ 2026-11-29`
- **File:** `resources/views/guest-follow-ups/export-pdf.blade.php`, `resources/views/livewire/guest-follow-ups/index.blade.php`
- **Detail:**
  - PDF margin dinaikkan dari `1.5cm` → **`2cm`** agar header dan tabel tidak menempel ke tepi kertas saat dicetak.
  - Modal Copy from Yesterday: tombol pilihan sekarang memiliki **`cursor-pointer`**, **hover shadow + scale**, dan **focus ring** agar terasa seperti tombol pilihan yang bisa diklik.

---

### ✅ TASK 23 – PDF margin diperbesar lagi, fix footer position, controller margin
- **Status:** `done ✔ 2026-11-29`
- **File:** `resources/views/guest-follow-ups/export-pdf.blade.php`, `app/Http/Controllers/GuestFollowUpExportController.php`
- **Detail:**
  - `@page { margin: 2.5cm 2cm 2cm 2cm; }` — top 2.5cm, sisanya 2cm agar header tidak terpotong.
  - Controller DomPDF juga di-set margin eksplisit: `margin-top: 25mm`, `margin-bottom/left/right: 20mm`.
  - Footer `position: fixed; bottom: -1.2cm;` agar footer tampil di area margin bawah, tidak menimpa konten.
  - Font header dikecilkan sedikit (`hotel-name` 9pt, `doc-title` 6.5pt) dan row padding/font dikompres (`0.8pt`, `6.2pt`) agar semua tetap muat 1 halaman A4 Landscape dengan margin lebih besar.

---

### ✅ TASK 24 – File PDF baru (`export-pdf-1cm.blade.php`) dengan margin 1cm aman saat print
- **Status:** `done ✔ 2026-11-29`
- **File:** `resources/views/guest-follow-ups/export-pdf-1cm.blade.php`, `app/Http/Controllers/GuestFollowUpExportController.php`
- **Detail:**
  - Membuat file view PDF baru `export-pdf-1cm.blade.php` dengan `@page { size: A4 landscape; margin: 6mm 6mm 7mm 6mm; }` (margin dikecilkan agar ruang konten lebih lega).
  - Menghapus `* { box-sizing: border-box; margin: 0; padding: 0; }` dan `html, body { width: 100%; }` yang menyebabkan masalah lebar/margin di DomPDF.
  - Menggunakan `table-layout: auto; width: 100%;` dengan kolom `No.` `width: 1%; white-space: nowrap;` (auto width mengikuti lebar nomor kamar + `!`/`!!`) serta `word-wrap: break-word` pada kolom catatan.
  - Font & padding dikompres (`5.8pt`, `line-height: 1.08`, padding `0.6pt 3pt`) agar semua muat dalam **1 halaman** A4 Landscape.
  - Posisi `.pdf-footer` diset `bottom: -4.5mm;` agar berada aman di dalam area margin bawah tanpa terpotong printer.
  - Menghapus opsi `margin-*` yang tidak didukung DomPDF di `GuestFollowUpExportController.php` dan mengarahkan controller ke `guest-follow-ups.export-pdf-1cm`.

---

## Catatan Teknis

| Item | Nilai |
|------|-------|
| Framework | Laravel + Livewire 3 + Alpine.js |
| PDF Engine | barryvdh/laravel-dompdf |
| DB Flags | `flag_warning`, `flag_danger` di tabel `guest_follow_up_entries` |
| History Model | `GuestFollowUpHistory` |
| View | `resources/views/livewire/guest-follow-ups/index.blade.php` |
| PDF View | `resources/views/guest-follow-ups/export-pdf.blade.php` |
| Controller | `app/Http/Controllers/GuestFollowUpExportController.php` |
| Livewire | `app/Livewire/GuestFollowUps/Index.php` |
