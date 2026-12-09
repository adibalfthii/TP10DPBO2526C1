**Tugas Praktikum 10 DPBO  PustakaKita — Sistem Manajemen Perpustakaan (MVVM PHP Native)**


Nama: Muh. Adib Al-Fathi

NIM: 2500418

Kelas: C1

Janji

Saya Muh. Adib Al-Fathi dengan NIM 2500418 mengerjakan Tugas Praktikum 10 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

## Daftar Isi

1. [Struktur Direktori](#struktur-direktori)
2. [Arsitektur MVVM & Data Binding](#arsitektur-mvvm--data-binding)
3. [Skema & Relasi Database](#skema--relasi-database)
4. [Alur Program (Request–Response & CRUD)](#alur-program-requestresponse--crud)
5. [Fitur Aplikasi](#fitur-aplikasi)
6. [Cara Menjalankan Aplikasi](#cara-menjalankan-aplikasi)
7. [Dokumentasi](#dokumentasi)

---

## Struktur Direktori

```text
Kode/
├── project/
│   ├── assets/
│   │   └── style.css                  # Styling antarmuka (layout, tabel, form, badge, alert)
│   ├── config/
│   │   └── Database.php               # Konfigurasi koneksi PDO ke MySQL (db_perpustakaan)
│   ├── database/
│   │   └── perpustakaan.sql           # Skema DDL (4 tabel, 3 FK) + data awal (seed)
│   ├── Models/
│   │   ├── Kategori.php               # Query CRUD tabel kategori
│   │   ├── Buku.php                   # Query CRUD tabel buku (JOIN ke kategori)
│   │   ├── Anggota.php                # Query CRUD tabel anggota
│   │   └── Peminjaman.php             # Query CRUD tabel peminjaman (JOIN ke anggota & buku)
│   ├── ViewModels/
│   │   ├── BaseViewModel.php          # Helper sanitasi (htmlspecialchars), bindTemplate, renderLayout
│   │   ├── KategoriViewModel.php      # Mediator & data binding untuk entitas kategori
│   │   ├── BukuViewModel.php          # Mediator & data binding untuk entitas buku
│   │   ├── AnggotaViewModel.php       # Mediator & data binding untuk entitas anggota
│   │   └── PeminjamanViewModel.php    # Mediator & data binding untuk entitas peminjaman
│   ├── Views/
│   │   ├── layout.html                # Kerangka utama (navbar, container flash & konten, footer)
│   │   ├── kategori_list.html         # Template daftar kategori
│   │   ├── kategori_form.html         # Template form tambah/edit kategori
│   │   ├── buku_list.html             # Template daftar buku
│   │   ├── buku_form.html             # Template form tambah/edit buku
│   │   ├── anggota_list.html          # Template daftar anggota
│   │   ├── anggota_form.html          # Template form tambah/edit anggota
│   │   ├── peminjaman_list.html       # Template daftar transaksi peminjaman
│   │   └── peminjaman_form.html       # Template form tambah/edit peminjaman
│   └── index.php                      # Entry point & front controller / router
├── dokumentasi/                       # Folder untuk menyimpan video screenrecord demo
└── README.md                          # Dokumentasi proyek
```

---

## Arsitektur MVVM & Data Binding

Aplikasi memisahkan tanggung jawab menjadi tiga lapisan utama:

1. **Model (`project/Models/`)**
   - Mengelola interaksi langsung dengan database MySQL menggunakan **PDO** (`prepare()` dan `execute()`).
   - Setiap model menyediakan operasi dasar: `getAll()`, `getById(int $id)`, `create(array $data)`, `update(int $id, array $data)`, dan `delete(int $id)`.
   - Model tidak memiliki pengetahuan sama sekali mengenai tampilan HTML maupun format UI.

2. **View (`project/Views/*.html`)**
   - Berisi file **HTML murni** tanpa satu pun tag `<?php ... ?>` atau logika PHP.
   - Menggunakan placeholder berbentuk `{{nama_placeholder}}` (misalnya `{{rows}}`, `{{form_action}}`, `{{judul}}`, `{{flash_message}}`).

3. **ViewModel (`project/ViewModels/`)**
   - Menjembatani Model dan View.
   - Mengambil data dari Model, memvalidasi input dari `$_POST`, memformat elemen UI (seperti baris tabel `<tr>`, opsi `<option>`, dan badge status), serta mengamankan seluruh output dengan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` melalui method `e()` di `BaseViewModel`.
   - Melakukan **data binding** ke template `.html` menggunakan `file_get_contents()` dan `str_replace()` melalui `bindTemplate()`, lalu membungkus hasilnya ke `Views/layout.html` melalui `renderLayout()`.

---

## Skema & Relasi Database

Database bernama **`db_perpustakaan`** (didefinisikan di `project/database/perpustakaan.sql`) terdiri dari **4 tabel** dengan **3 relasi Foreign Key**:

### Diagram Relasi

```text
+------------------+           +------------------------+
|     kategori     |           |          buku          |
+------------------+           +------------------------+
| PK id            |<--+       | PK id                  |
|    nama_kategori |   |       |    judul               |
|    rak           |   |       |    penulis             |
+------------------+   |       |    tahun_terbit        |
                       |       |    stok                |
                       +-------| FK kategori_id         |
                               +------------------------+
                                           ^
                                           |
+------------------+           +------------------------+
|     anggota      |           |       peminjaman       |
+------------------+           +------------------------+
| PK id            |<---+      | PK id                  |
|    nama          |    +------| FK anggota_id          |
|    email         |    +------| FK buku_id             | (merujuk ke buku.id)
|    telepon       |           |    tanggal_pinjam      |
|    alamat        |           |    tanggal_kembali     |
+------------------+           |    status              |
                               +------------------------+
```

### Detail Tabel & Kolom

1. **`kategori`**
   - `id` (`INT`, `AUTO_INCREMENT`, `PRIMARY KEY`)
   - `nama_kategori` (`VARCHAR(100)`, `NOT NULL`)
   - `rak` (`VARCHAR(50)`, `NOT NULL`)

2. **`buku`**
   - `id` (`INT`, `AUTO_INCREMENT`, `PRIMARY KEY`)
   - `judul` (`VARCHAR(150)`, `NOT NULL`)
   - `penulis` (`VARCHAR(100)`, `NOT NULL`)
   - `tahun_terbit` (`INT`, `NOT NULL`)
   - `stok` (`INT`, `NOT NULL`, `DEFAULT 0`)
   - `kategori_id` (`INT`, `NOT NULL`, `FOREIGN KEY` -> `kategori(id)`)
   - **Relasi**: *Many-to-One* ke `kategori` (`fk_buku_kategori`), menggunakan `ON UPDATE CASCADE` dan `ON DELETE CASCADE`.

3. **`anggota`**
   - `id` (`INT`, `AUTO_INCREMENT`, `PRIMARY KEY`)
   - `nama` (`VARCHAR(100)`, `NOT NULL`)
   - `email` (`VARCHAR(100)`, `NOT NULL`)
   - `telepon` (`VARCHAR(20)`, `NOT NULL`)
   - `alamat` (`TEXT`, `NOT NULL`)

4. **`peminjaman`**
   - `id` (`INT`, `AUTO_INCREMENT`, `PRIMARY KEY`)
   - `anggota_id` (`INT`, `NOT NULL`, `FOREIGN KEY` -> `anggota(id)`)
   - `buku_id` (`INT`, `NOT NULL`, `FOREIGN KEY` -> `buku(id)`)
   - `tanggal_pinjam` (`DATE`, `NOT NULL`)
   - `tanggal_kembali` (`DATE`, `NULL`)
   - `status` (`ENUM('Dipinjam', 'Dikembalikan')`, `NOT NULL`, `DEFAULT 'Dipinjam'`)
   - **Relasi**:
     - *Many-to-One* ke `anggota` (`fk_peminjaman_anggota`), `ON UPDATE CASCADE ON DELETE CASCADE`.
     - *Many-to-One* ke `buku` (`fk_peminjaman_buku`), `ON UPDATE CASCADE ON DELETE CASCADE`.

---

## Alur Program (Request–Response & CRUD)

Seluruh permintaan HTTP masuk melalui satu pintu, yaitu `project/index.php`:

1. **Inisialisasi & Routing (`index.php`)**
   - `index.php` membuat koneksi PDO via `Database::getConnection()`.
   - Menginisialisasi keempat Model (`Kategori`, `Buku`, `Anggota`, `Peminjaman`) beserta ViewModel masing-masing.
   - Membaca parameter URL `?entity=...&action=...&id=...`:
     - `entity` menentukan entitas aktif (`peminjaman`, `buku`, `kategori`, `anggota`; default: `peminjaman`).
     - `action` menentukan aksi yang dijalankan (`index`, `create`, `store`, `edit`, `update`, `delete`; default: `index`).

2. **Alur Read / Menampilkan Daftar (`action=index`)**
   - `index.php` memanggil `$vm->renderList($message)`.
   - ViewModel memanggil `$model->getAll()` (pada `Buku` dan `Peminjaman`, query menggunakan `INNER JOIN` agar nama kategori, nama anggota, dan judul buku ikut tampil).
   - ViewModel menyusun baris HTML (`<tr>...</tr>`), melakukan sanitasi `htmlspecialchars()`, lalu mengikatnya ke placeholder `{{rows}}` dan `{{total_count}}` pada template `*_list.html`.
   - Hasil template konten dibungkus ke `Views/layout.html` (termasuk navigasi aktif dan `{{flash_message}}`) dan dikirim ke browser dengan `echo`.

3. **Alur Create (`action=create` -> `action=store`)**
   - `action=create`: ViewModel memanggil `renderForm()` tanpa `$id`, memuat dropdown relasi (misalnya daftar kategori pada form buku, atau daftar anggota & buku pada form peminjaman), lalu me-render `*_form.html` dengan `form_action` mengarah ke `action=store`.
   - `action=store` (`POST`): ViewModel menerima `$_POST` lewat `save($_POST)`, memvalidasi field wajib, lalu memanggil `$model->create($payload)`.
   - Setelah selesai, `index.php` melakukan **PRG (Post-Redirect-Get)** dengan `header("Location: index.php?entity=...&msg=created")` agar refresh halaman tidak mengirim ulang form.

4. **Alur Update (`action=edit` -> `action=update`)**
   - `action=edit&id={id}`: ViewModel memanggil `renderForm($id)`, mengambil data lama via `$model->getById($id)`, mengisi nilai awal input serta menandai opsi `<option selected>` pada dropdown relasi, lalu me-render `*_form.html` dengan `form_action` mengarah ke `action=update&id={id}`.
   - `action=update&id={id}` (`POST`): ViewModel memanggil `save($_POST, $id)` -> `$model->update($id, $payload)` -> redirect ke halaman list dengan `?msg=updated`.

5. **Alur Delete (`action=delete&id={id}`)**
   - User mengklik tombol **Hapus** (dengan konfirmasi JavaScript `confirm(...)`).
   - `index.php` memanggil `$vm->delete($id)` -> `$model->delete($id)` -> redirect ke halaman list dengan `?msg=deleted`.

---

## Fitur Aplikasi

- **Manajemen Kategori (`?entity=kategori`)**: CRUD kategori buku dan lokasi rak.
- **Manajemen Koleksi Buku (`?entity=buku`)**: CRUD data buku beserta pemilihan kategori (relasi ke `kategori`) dan indikator stok tersedia/habis.
- **Manajemen Anggota (`?entity=anggota`)**: CRUD data anggota perpustakaan (nama, email, telepon, alamat).
- **Manajemen Peminjaman (`?entity=peminjaman`)**: CRUD transaksi peminjaman buku yang menghubungkan anggota dan buku (relasi ke `anggota` dan `buku`), lengkap dengan tanggal pinjam, tanggal kembali opsional, dan status (`Dipinjam` / `Dikembalikan`).
- **Notifikasi Flash**: Pesan konfirmasi otomatis setelah proses tambah, ubah, hapus, atau ketika input tidak valid.

---

## Cara Menjalankan Aplikasi

1. **Siapkan Database**
   - Jalankan layanan **MySQL** (misalnya melalui XAMPP Control Panel).
   - Buka **phpMyAdmin** (atau MySQL CLI), lalu import file `project/database/perpustakaan.sql`. Script ini otomatis membuat database `db_perpustakaan`, seluruh tabel, relasi foreign key, dan data awal.

2. **Periksa Konfigurasi Koneksi**
   - Buka `project/config/Database.php` dan pastikan kredensial sesuai dengan MySQL lokal Anda:
     - `host`: `localhost`
     - `dbName`: `db_perpustakaan`
     - `username`: `root`
     - `password`: `""` (kosong secara default di XAMPP)

3. **Jalankan Server PHP**
   - **Opsi A (XAMPP `htdocs`)**: Salin folder `project/` ke dalam `C:\xampp\htdocs\pustakakita`, nyalakan Apache, lalu buka `http://localhost/pustakakita`.
   - **Opsi B (PHP Built-in Server)**: Jalankan perintah berikut dari dalam folder `Kode/project`:
     ```bash
     php -S localhost:8000
     ```
     Lalu buka `http://localhost:8000` di browser.

---

## Dokumentasi

https://github.com/user-attachments/assets/af7dd7d3-d232-4ef2-9f72-2dac5d4f828d



