# REVISI FINAL ALUR AKUN — UPLOAD AKUN BARU MELALUI KIRIM KE OPERASIONAL

Lakukan revisi sistem dengan aturan utama berikut.

## 1. KONSEP UTAMA

Sistem memiliki **Daftar Akun** sebagai Master Data seluruh akun.

Daftar Akun berisi:

- akun lama yang sudah berjalan sebelum sistem digunakan
- akun baru yang dibuat setiap hari
- akun yang sedang diproses
- akun yang sudah selesai
- akun yang sudah masuk stock
- akun yang sudah masuk proses HR
- seluruh histori akun

**Daftar Akun tidak menjadi tempat utama untuk membuat akun baru secara manual.**

Untuk akun baru, proses pembuatan/upload dilakukan melalui halaman:

**Kirim ke Operasional**

---

# 2. AKUN LAMA

Akun yang sudah ada dan sudah berjalan sebelum sistem digunakan harus dimasukkan ke:

**Daftar Akun**

Akun lama tidak perlu dikirim ulang ke Tim Operasional.

Contoh:

```text
@akun001 → akun lama
@akun002 → akun lama
@akun003 → akun lama

```

Data tersebut hanya digunakan sebagai Master Data dan histori akun.

Akun lama tetap berada di Daftar Akun dan mengikuti status terakhirnya.

Tambahkan penanda:

```text
account_source = LEGACY

```

---

# 3. AKUN BARU

Setiap hari Staff Akun akan membuat akun TikTok + Google baru.

**Akun baru dibuat/upload melalui halaman `Kirim ke Operasional`.**

Jangan membuat halaman upload akun baru yang terpisah dari workflow ini.

Flow:

```text
Kirim ke Operasional
        │
        ├── Upload Excel
        │
        └── Input Manual
                │
                ▼
          Validasi Akun
                │
                ▼
        Buat Master Account
                │
         ┌──────┴──────┐
         ▼             ▼
   Daftar Akun    Daftar Kirim
   (otomatis)     Operasional

```

Dengan demikian satu proses upload langsung menghasilkan:

1. Master Account baru di **Daftar Akun**
2. Data pengiriman di **Kirim ke Operasional**

Gunakan **satu `account_id` yang sama**. Jangan membuat duplicate account.

---

# 4. HALAMAN KIRIM KE OPERASIONAL

Halaman ini menjadi halaman utama untuk:

- membuat akun baru secara manual
- upload akun baru melalui Excel
- melihat akun baru yang siap dikirim
- mengirim akun baru ke Tim Operasional

Tidak ada konsep:

- target pengiriman
- jumlah minimal
- target harian
- progress target
- 50/100 akun
- 100/100 akun

**Akun dikirim sesuai jumlah yang tersedia pada hari tersebut.**

Contoh:

Hari ini Staff hanya membuat 17 akun.

Maka:

```text
Akun baru hari ini: 17

[ Kirim ke Operasional ]

```

Semua 17 akun dapat dikirim tanpa harus menunggu jumlah tertentu.

---

# 5. INPUT MANUAL AKUN BARU

Pada halaman:

**Kirim ke Operasional**

sediakan tombol:

**+ Tambah Akun Manual**

Form:

```text
Tanggal
Username TikTok
Email Terhubung
Password
No HP / Device
Region
Keterangan

```

Setelah klik **Simpan**, sistem melakukan:

```text
Create Account
      │
      ├──> accounts
      │
      └──> account_transfer_batch_items

```

Kemudian akun langsung muncul di:

### Daftar Akun

dan:

### Daftar Akun yang Akan Dikirim ke Operasional

---

# 6. UPLOAD EXCEL AKUN BARU

Pada halaman **Kirim ke Operasional**, sediakan:

**Upload Excel**

Contoh format:

| Tanggal    | Username TikTok | Email Terhubung | Password | No HP / Device | Region      |
| ---------- | --------------- | ---------------------------------------------- | -------- | ------ | ----------- |
| 01/10/2026 | @akun101        | akun101@gmail.com | xxx      | 1              | Indonesia   |
| 01/10/2026 | @akun102        | akun102@gmail.com | xxx      | 1              | Malaysia    |
| 01/10/2026 | @akun103        | akun103@gmail.com | xxx      | 2              | Philippines |

Setelah upload:

```text
Excel
  ↓
Validasi
  ↓
Create Master Account
  ↓
Daftar Akun
  +
Daftar Kirim Operasional

```

---

# 7. VALIDASI UPLOAD

Sebelum menyimpan, sistem harus mengecek:

- Username TikTok tidak boleh duplikat
- Email tidak boleh duplikat jika sudah digunakan
- No HP / Device berupa ID device 1–500
- Region valid
- Data wajib tidak boleh kosong
- Format Excel sesuai template

Jika ditemukan data yang sudah ada:

```text
@akun101
Status: Sudah terdaftar

```

Jangan membuat akun baru lagi.

Jika valid:

```text
@akun104
Status: Akun Baru

```

---

# 8. KONSEP NO HP / DEVICE

Field **No HP** bukan nomor telepon. Field ini digunakan sebagai **ID/nomor penanda device fisik** yang digunakan untuk login akun.

Device diberi nomor dari:

```text
1 sampai 500
```

Di sisi database, gunakan nama field yang lebih jelas seperti:

```text
device_id
```

atau:

```text
device_number
```

Jika label bisnis tetap menggunakan **No HP**, jelaskan pada UI bahwa nilainya adalah **ID Device 1–500**, bukan nomor telepon.

## Satu Device Boleh Digunakan Banyak Akun

`device_id` **tidak boleh unique** pada tabel `accounts`. Satu device dapat digunakan bergantian oleh banyak akun.

Contoh:

| No HP / Device | Username | Status Akun |
|---:|---|---|
| 1 | @akun001 | Aktif |
| 1 | @akun002 | Logout |
| 1 | @akun003 | Aktif |
| 1 | @akun004 | Logout |
| 2 | @akun005 | Aktif |
| 2 | @akun006 | Logout |

Data tersebut valid. Jangan memberikan constraint `UNIQUE` pada `device_id` di tabel `accounts`.

## Arti Status Akun terhadap Device

**Aktif** berarti akun masih login/masih terhubung pada device tersebut.

**Logout** berarti akun sudah keluar/tidak lagi login pada device tersebut.

Jadi status akun digunakan untuk membedakan akun mana yang masih berada pada device dan mana yang sudah keluar.

Contoh:

```text
Device 1
├── @akun001 → Aktif
├── @akun002 → Logout
└── @akun003 → Aktif
```

## Pergantian Akun pada Device

Jika `@akun001` logout dari Device 1 lalu Device 1 digunakan untuk `@akun004`, maka data menjadi:

```text
Device 1
├── @akun001 → Logout
└── @akun004 → Aktif
```

Histori akun lama tetap disimpan di Daftar Akun. Jangan menghapus record akun hanya karena logout dari device.

## Perpindahan Device

Jika sebuah akun berpindah device, `account_id` tetap sama dan hanya `device_id` yang berubah. Perubahan harus dicatat dalam history.

Contoh:

```text
@akun001
Device 1 → Logout
Device 5 → Aktif
```

Jika diperlukan, gunakan tabel `account_device_histories`:

```text
id
account_id
device_id
started_at
ended_at
status
notes
created_by
created_at
```

## Validasi Device

Nilai device hanya boleh berada pada rentang:

```text
1 - 500
```

Gunakan searchable dropdown untuk pemilihan device agar Staff tidak perlu scrolling panjang.

Jangan menggunakan device sebagai identitas akun. Identitas utama tetap `account_id`, sedangkan `device_id` hanya menunjukkan device yang sedang/pernah digunakan akun.

---

# 10. SOURCE AKUN

Tambahkan field:

```text
account_source

```

Nilai:

```text
LEGACY
NEW

```

### LEGACY

Akun lama yang sudah ada sebelum sistem digunakan.

Akun ini hanya masuk:

```text
Daftar Akun

```

Tidak otomatis dikirim ke Operasional.

### NEW

Akun baru yang dibuat melalui halaman **Kirim ke Operasional**.

Akun ini otomatis masuk:

```text
Daftar Akun
+
Daftar Pengiriman Operasional

```

---

# 10. DAFTAR AKUN

Halaman **Daftar Akun** tetap menjadi Master Data seluruh akun.

Tampilkan seluruh informasi penting:

| No | Tanggal | Username TikTok | Email | Password | No HP / Device | Region | Source | Status Akun | Status Operasional | Follower | Periode | Keranjang Kuning | Kondisi Akun |
| -- | ------- | --------------- | ----- | -------- | ----- | ------ | ------ | ----------- | ------------------ | -------- | ------- | ---------------- | ------------ |

Gunakan horizontal scrolling karena tabel memiliki banyak kolom.

Akun tidak pernah dihapus dari Daftar Akun hanya karena berpindah proses.

---

# 11. DAFTAR PENGIRIMAN OPERASIONAL

Setelah akun baru dibuat melalui halaman **Kirim ke Operasional**, akun muncul dalam daftar:

**Akun Baru yang Siap Dikirim**

Contoh:

```text
Kirim ke Operasional

Tanggal: 01 Oktober 2026

┌─────────────────────────────────────────────┐
│ Akun Baru Hari Ini                          │
│                                             │
│ @akun101   Indonesia    Device 1               │
│ @akun102   Malaysia     Device 1               │
│ @akun103   Malaysia     Device 2               │
│ @akun104   Mexico       Device 3               │
│                                             │
│ Total: 4 akun                               │
│                                             │
│ [ Upload Excel ] [ + Tambah Manual ]        │
│                                             │
│ [ KIRIM KE OPERASIONAL ]                    │
└─────────────────────────────────────────────┘

```

Tidak perlu menampilkan:

```text
Target: 50
Progress: 4/50

```

Karena **tidak ada target pengiriman**.

---

# 12. PENGIRIMAN KE OPERASIONAL

Staff dapat mengirim akun kapan saja sesuai jumlah akun yang sudah tersedia.

Misalnya:

```text
Pagi:
5 akun dibuat

Siang:
8 akun dibuat

Sore:
4 akun dibuat

```

Staff dapat mengirim semuanya sekaligus:

```text
Total: 17 akun

```

atau mengirim sebagian terlebih dahulu jika memang dibutuhkan.

Contoh:

```text
Pagi:
5 akun → dikirim

Siang:
8 akun → dikirim

Sore:
4 akun → dikirim

```

Sistem harus tetap menyimpan histori setiap pengiriman.

---

# 13. STATUS AKUN BARU

Setelah akun dibuat tetapi belum dikirim:

```text
Account Status:
ACTIVE

Operational Status:
WAITING

```

Setelah Staff mengirim:

```text
Operational Status:
SENT

```

Setelah diterima Tim Operasional:

```text
Operational Status:
RECEIVED

```

Kemudian:

```text
ON_PROGRESS
    ↓
COMPLETED
    ↓
RETURNED

```

---

# 14. AKUN LAMA TIDAK MASUK DAFTAR PENGIRIMAN

Ini merupakan aturan penting.

Jika:

```text
account_source = LEGACY

```

maka akun **tidak otomatis muncul di Kirim ke Operasional**.

Hanya akun:

```text
account_source = NEW

```

yang dibuat melalui halaman Kirim ke Operasional yang masuk ke daftar pengiriman baru.

---

# 15. KIRIM ULANG AKUN LAMA

Jika suatu saat akun lama perlu diproses ulang, Staff dapat menggunakan action:

**Kirim Ulang ke Operasional**

Tetapi proses ini harus dilakukan secara manual.

Sistem meminta alasan:

```text
Alasan Kirim Ulang
[........................]

Keterangan
[........................]

[ Konfirmasi Kirim Ulang ]

```

Pengiriman ulang dicatat di:

```text
account_histories

```

---

# 16. BATCH PENGIRIMAN

Tetap gunakan konsep batch untuk mencatat histori pengiriman, tetapi **jangan menggunakan target**.

Contoh:

```text
Batch #SEND-20261001-001

Tanggal       : 01 Oktober 2026
Kategori      : Akun Baru
Region        : Malaysia
Jumlah Akun   : 17
PIC            : Tim Operasional A
Status         : SENT

```

Struktur:

```text
account_transfer_batches

```

Field:

```text
id
batch_number
batch_date
category_id
region_id
pic_user_id
status
created_by
sent_at
created_at
updated_at

```

Tidak perlu field:

```text
target
target_count
progress_target

```

---

# 17. DETAIL BATCH

Gunakan:

```text
account_transfer_batch_items

```

Field:

```text
id
batch_id
account_id
status
notes
created_at
updated_at

```

Satu batch dapat memiliki jumlah akun berapa pun.

Contoh:

```text
Batch 001
├── @akun101
├── @akun102
├── @akun103
└── @akun104

```

Tidak ada batas jumlah akun.

---

# 18. ALUR FINAL SISTEM

Gunakan alur berikut sebagai alur utama:

```text
                    AKUN LAMA
                       │
                       ▼
                 DAFTAR AKUN
                       │
                       │
                 TIDAK DIKIRIM
                 ULANG OTOMATIS


                    AKUN BARU
                       │
                       ▼
             KIRIM KE OPERASIONAL
                       │
             ┌─────────┴─────────┐
             ▼                   ▼
       Input Manual          Upload Excel
             │                   │
             └─────────┬─────────┘
                       ▼
                   VALIDASI
                       │
                       ▼
                CREATE ACCOUNT
                       │
              ┌────────┴────────┐
              ▼                 ▼
        DAFTAR AKUN       DAFTAR PENGIRIMAN
        MASTER DATA          OPERASIONAL
                                  │
                                  ▼
                       KIRIM KE OPERASIONAL
                                  │
                                  ▼
                          TIM OPERASIONAL
                                  │
                                  ▼
                             PROSES AKUN
                                  │
                                  ▼
                            KEMBALI STAFF
                                  │
                                  ▼
                         KERANJANG KUNING
                                  │
                                  ▼
                                STOCK
                                  │
                                  ▼
                                  HR

```

# 19. ATURAN FINAL

1. **Daftar Akun adalah Master Data seluruh akun.**
2. Akun lama dimasukkan ke Daftar Akun sebagai `LEGACY`.
3. Akun lama tidak otomatis dikirim ke Operasional.
4. Akun baru dibuat melalui halaman **Kirim ke Operasional**.
5. Input manual dan Upload Excel akun baru hanya dilakukan dari halaman tersebut.
6. Setelah akun baru dibuat, akun langsung masuk ke **Daftar Akun**.
7. Pada saat yang sama akun baru masuk ke **Daftar Pengiriman Operasional**.
8. Tidak ada target pengiriman.
9. Tidak ada jumlah minimal akun.
10. Tidak ada progress target.
11. Staff dapat mengirim akun sesuai jumlah yang tersedia pada hari tersebut.
12. Satu hari dapat terjadi beberapa kali pengiriman.
13. Setiap pengiriman tetap dicatat menggunakan Batch untuk kebutuhan histori.
14. Akun tidak boleh diduplikasi.
15. Satu akun menggunakan satu `account_id`.
16. Setelah dikirim, status operasional berubah menjadi `SENT`.
17. Akun tetap berada di Daftar Akun sepanjang lifecycle.
18. Akun lama hanya dikirim ulang jika Staff melakukan **Kirim Ulang** secara manual.
19. Semua pengiriman dan perubahan status dicatat dalam history/audit log.
20. Password dan informasi sensitif harus tetap dilindungi dengan encryption dan permission yang sesuai.

---

# 20. ATURAN FINAL DEVICE

1. **No HP adalah ID/nomor penanda device, bukan nomor telepon.**
2. Device menggunakan nomor 1–500.
3. Satu device boleh digunakan oleh banyak akun secara bergantian.
4. `device_id` tidak boleh dibuat unique pada tabel `accounts`.
5. `account_id` adalah identitas unik akun.
6. `device_id` adalah identitas device.
7. `account_status = ACTIVE` berarti akun masih login/terhubung pada device tersebut.
8. `account_status = LOGOUT` berarti akun sudah keluar dari device tersebut.
9. Akun yang logout tetap tersimpan di Daftar Akun.
10. Jika akun berpindah device, `account_id` tetap sama.
11. Perubahan device dicatat dalam history.
12. Sistem harus membedakan identitas akun, device, dan status login akun.

Contoh valid:

| Device | Username | Status |
|---:|---|---|
| 1 | @akun001 | Aktif |
| 1 | @akun002 | Logout |
| 1 | @akun003 | Aktif |
| 2 | @akun004 | Aktif |
| 2 | @akun005 | Logout |
