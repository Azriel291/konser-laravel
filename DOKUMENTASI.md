# Dokumentasi Proyek: Sistem Manajemen Konser Musik (`DB_KonserMusik`)

Dokumentasi ini merangkum arsitektur database **Microsoft SQL Server (`DB_KonserMusik`)**, **5 Stored Procedure**, serta integrasi aplikasi web full-stack menggunakan **Laravel** (`C:\xampp\htdocs\konser-laravel`).

---

## 1. Informasi Teknis & Lingkungan
- **RDBMS:** Microsoft SQL Server (`localhost\SQLEXPRESS01`)
- **Nama Database:** `DB_KonserMusik`
- **Backend Framework:** Laravel v13.44.1 (PHP 8.5.13)
- **Driver Database:** `sqlsrv` & `pdo_sqlsrv`
- **Lokasi Proyek Web:** `C:\xampp\htdocs\konser-laravel`
- **Server Lokal:** `http://127.0.0.1:8000` (`php artisan serve`)

> **Catatan Penting:** Aplikasi Laravel terhubung langsung ke database *existing* `DB_KonserMusik` tanpa menjalankan `php artisan migrate`, sehingga seluruh struktur tabel, *constraint*, dan Stored Procedure tetap utuh.

---

## 2. Struktur Database (13 Tabel — 3NF)

1. **`Users`**
   - Kolom: `UserID` (PK), `NamaLengkap`, `Email`, `Password`, `NoHP`, `RoleUser` (`ADMIN`, `PENONTON`, `CREW`), `CreatedAt`
2. **`Konser`**
   - Kolom: `KonserID` (PK), `NamaKonser`, `LokasiVenue`, `TanggalKonser`, `KapasitasTotal`, `StatusKonser`
3. **`Artis`**
   - Kolom: `ArtisID` (PK), `NamaArtis`, `Genre`, `NegaraAsal`
4. **`Rundown`**
   - Kolom: `RundownID` (PK), `KonserID` (FK), `ArtisID` (FK), `NamaPanggung`, `JamMulai`, `JamSelesai`
5. **`KategoriTiket`**
   - Kolom: `KategoriID` (PK), `KonserID` (FK), `NamaKategori`, `Harga`, `Kuota`, `Terjual`
6. **`Pemesanan`**
   - Kolom: `PemesananID` (PK), `UserID` (FK), `TanggalPesan`, `TotalBayar`, `MetodeBayar`, `TanggalBayar`, `StatusPembayaran` (`PENDING`, `LUNAS`, `DITOLAK`), `VerifiedBy` (FK)
7. **`Tiket`**
   - Kolom: `TiketID` (PK), `PemesananID` (FK), `KategoriID` (FK), `KodeTiket`, `StatusTiket` (`BELUM_TERPAKAI`, `TERPAKAI`), `WaktuCheckIn`
8. **`TitikLokasiVenue`**
   - Kolom: `LokasiID` (PK), `KonserID` (FK), `NamaTitik`, `KategoriLokasi`, `KoordinatPeta`, `StatusKepadatan`
9. **`PengumumanVenue`**
   - Kolom: `PengumumanID` (PK), `KonserID` (FK), `Judul`, `IsiPengumuman`, `WaktuPublikasi`, `CreatedBy` (FK)
10. **`Merchandise`**
    - Kolom: `MerchID` (PK), `KonserID` (FK), `NamaItem`, `Harga`, `Stok`, `Terpesan`
11. **`OrderMerchandise`**
    - Kolom: `OrderMerchID` (PK), `UserID` (FK), `MerchID` (FK), `Jumlah`, `TotalHarga`, `MetodeBayar`, `KodePickup`, `StatusPickup`, `TanggalOrder`
12. **`FanVoting`**
    - Kolom: `VotingID` (PK), `KonserID` (FK), `JudulPolling`, `OpsiPilihan`, `BatasWaktu`
13. **`SuaraVoting`**
    - Kolom: `SuaraID` (PK), `VotingID` (FK), `UserID` (FK), `PilihanOpsi`, `WaktuVote` (dengan `UNIQUE (VotingID, UserID)`)

---

## 3. Integrasi 5 Stored Procedure

Seluruh transaksi utama pada aplikasi Laravel memanggil Stored Procedure di SQL Server melalui `App\Services\StoredProcedureService` dan menangkap pesan `PRINT` SQL Server untuk ditampilkan sebagai notifikasi di antarmuka:

1. **`SP_TambahPemesanan`** (`@UserID, @KategoriID, @Jumlah, @MetodeBayar`)
   - Memvalidasi ketersediaan kuota, menambah `Terjual` di `KategoriTiket`, membuat baris `Pemesanan` (`PENDING`), dan men-generate `KodeTiket` otomatis (`TKT-0001-001-XXXXXX`).
2. **`SP_VerifikasiPembayaran`** (`@PemesananID, @AdminID, @StatusBaru`)
   - Mengubah status pembayaran menjadi `LUNAS` atau `DITOLAK`. Jika `DITOLAK`, kuota tiket pada `KategoriTiket.Terjual` otomatis dikembalikan.
3. **`SP_CheckInTiket`** (`@KodeTiket`)
   - Memvalidasi keberadaan tiket, status pembayaran `LUNAS`, dan memastikan tiket belum `TERPAKAI` sebelum mengubah status menjadi `TERPAKAI` + mencatat `WaktuCheckIn`.
4. **`SP_PesanMerchandise`** (`@UserID, @MerchID, @Jumlah, @MetodeBayar`)
   - Memvalidasi stok, menambah `Terpesan` di `Merchandise`, dan men-generate `KodePickup` (`PKP-001-0001-XXXXXX`) untuk pengambilan di booth venue.
5. **`SP_SubmitVoting`** (`@VotingID, @UserID, @PilihanOpsi`)
   - Memvalidasi batas waktu polling dan memastikan pemilih memiliki tiket berstatus `LUNAS` pada konser terkait (1 user hanya dapat memilih 1 kali per sesi voting).

---

## 3.1. Trigger Database

1. **`TR_ValidasiKapasitasKonser`** (`ON KategoriTiket AFTER INSERT, UPDATE`)
   - Memvalidasi agar total `Kuota` seluruh kategori tiket pada suatu konser tidak melebihi `Konser.KapasitasTotal` (mencegah *over-capacity*). Jika melebihi kapasitas, transaksi otomatis di-`ROLLBACK` dengan pesan `RAISERROR`.

---

## 4. Modul & Halaman Aplikasi Web (Laravel)

| Modul | URL | Fungsi Utama |
| :--- | :--- | :--- |
| **Dashboard Ringkasan** | `http://127.0.0.1:8000/` | Statistik total konser, tiket terjual vs sisa kuota, pendapatan `LUNAS`, transaksi `PENDING`, stok merchandise, hasil `FanVoting` real-time, dan transaksi terbaru |
| **Portal Penonton** | `http://127.0.0.1:8000/penonton` | Simulasi user aktif, detail konser (Rundown, Titik Lokasi, Pengumuman), form pesan tiket (`SP_TambahPemesanan`) + salin `KodeTiket`, pesan merchandise (`SP_PesanMerchandise`) + `KodePickup`, dan `FanVoting` (`SP_SubmitVoting`) |
| **Panel Admin & Crew Gate** | `http://127.0.0.1:8000/admin` | Verifikasi pembayaran (`SP_VerifikasiPembayaran`) dan Gate Check-In Scanner (`SP_CheckInTiket`) dengan umpan balik visual hijau/merah |
| **CRUD Data Master** | `http://127.0.0.1:8000/master` | Manajemen 9 tabel master (`Users`, `Konser`, `Artis`, `Rundown`, `KategoriTiket`, `Merchandise`, `TitikLokasiVenue`, `PengumumanVenue`, `FanVoting`) |

---

## 5. Cara Menjalankan Aplikasi

1. Pastikan layanan **SQL Server (`SQLEXPRESS01`)** dalam keadaan berjalan.
2. Buka terminal di folder proyek:
   ```powershell
   cd C:\xampp\htdocs\konser-laravel
   ```
3. Jalankan server Laravel menggunakan PHP 8.5 dari XAMPP:
   ```powershell
   C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8000
   ```
4. Buka browser dan akses `http://127.0.0.1:8000`.
