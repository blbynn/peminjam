# Implementasi Sistem Peminjaman dengan Stok

## Ringkasan Perubahan

Telah diimplementasikan sistem manajemen stok untuk peminjaman alat dengan fitur-fitur berikut:

### 1. Database (Migrations)
- **File**: `database/migrations/2026_02_01_000000_add_stok_to_alat_table.php`
  - Menambahkan kolom `stok` (jumlah stok awal)
  - Menambahkan kolom `stok_tersedia` (stok yang belum dipinjam)

- **File**: `database/migrations/2026_02_01_000001_add_jumlah_to_peminjaman_table.php`
  - Menambahkan kolom `jumlah` pada table peminjaman (jumlah alat yang dipinjam)

### 2. Model Updates
- **Alat.php**: 
  - Tambah `stok` dan `stok_tersedia` di fillable
  - Tambah relasi `hasMany` ke model peminjaman

- **peminjaman.php**:
  - Tambah `jumlah` di fillable
  - Tambah `status` di fillable (sudah ada di migration)

### 3. Controller Updates

#### AlatController
- Validasi untuk `stok` (required, integer, min: 0)
- Saat create: `stok_tersedia = stok`
- Saat update: Hitung selisih stok dan update `stok_tersedia`

#### PeminjamanController
- **store()**: 
  - Validasi `jumlah` (required, integer, min: 1)
  - Cek stok tersedia sebelum peminjaman
  - Kurangi `stok_tersedia` setelah peminjaman dibuat
  - Tampilkan error jika stok tidak mencukupi

- **update()**: 
  - Validasi `jumlah`
  - Kembalikan stok alat lama
  - Cek stok alat baru (jika berbeda)
  - Update stok berdasarkan selisih jumlah

- **destroy()**: 
  - Kembalikan stok ke `stok_tersedia` saat peminjaman dihapus

- **storepinjam()** (untuk peminjam):
  - Sama dengan `store()` dengan tambahan cek status akses pengguna

### 4. Views Updates

#### Admin Peminjaman
- **create.blade.php** & **edit.blade.php**:
  - Tambah field input `jumlah`
  - Tampilkan stok tersedia untuk setiap alat di dropdown
  - JavaScript untuk real-time validasi:
    - Tampilkan stok tersedia
    - Warning jika jumlah > stok tersedia
    - Edit: hitung stok dengan mempertimbangkan alat yang sama/berbeda

- **index.blade.php**:
  - Tambah kolom `Jumlah` di tabel

#### Peminjam Pengajuan
- **pengajuan.blade.php**:
  - Tambah field input `jumlah`
  - Tampilkan stok tersedia
  - JavaScript untuk validasi real-time

#### Admin Alat
- **create.blade.php** & **edit.blade.php**:
  - Tambah field input `stok`
  - Di edit: tampilkan `stok_tersedia` sebagai info

- **index.blade.php**:
  - Tambah kolom `Stok`
  - Tambah kolom `Stok Tersedia` dengan badge:
    - Hijau jika stok > 0
    - Merah jika stok = 0

## Alur Kerja

### 1. Admin Mengelola Alat
1. Admin menambah alat dengan menginputkan `stok` awal
2. `stok_tersedia` otomatis diisi sama dengan `stok`
3. Saat edit, jika stok diubah, `stok_tersedia` akan disesuaikan

### 2. Admin/Peminjam Membuat Peminjaman
1. Pilih alat dari dropdown (menampilkan stok tersedia)
2. Input jumlah yang ingin dipinjam
3. JavaScript menampilkan warning jika melebihi stok
4. Saat submit:
   - Validasi server-side
   - Cek stok tersedia
   - Kurangi `stok_tersedia`
   - Buat record peminjaman

### 3. Admin Edit/Hapus Peminjaman
- **Edit**: Logika cerdas yang mengembalikan stok lama dan menghitung stok baru
- **Hapus**: Kembalikan stok ke `stok_tersedia`

## Catatan Penting

1. **Migration**: Jalankan `php artisan migrate` untuk membuat kolom baru
2. **Existing Data**: Alat yang sudah ada perlu diupdate stok-nya melalui halaman edit
3. **Validasi Frontend**: JavaScript memberikan feedback real-time
4. **Validasi Backend**: Server melakukan double-check stok
5. **Stock Tracking**: `stok_tersedia` selalu <= `stok`
