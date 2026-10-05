# PRD — Sistem Manajemen Akun TikTok, Operasional & Distribusi HR

**Version:** 1.0  
**Status:** Draft / Development Reference  
**Platform:** Web Application  
**Primary Users:** Staff Akun, Tim Operasional, HR

---

# 1. Ringkasan Sistem

Sistem ini merupakan aplikasi web internal untuk mengelola seluruh siklus hidup akun Google dan TikTok mulai dari:

1. Pembuatan akun oleh Staff Akun
2. Penyimpanan akun dan device/HP
3. Pengiriman akun ke Tim Operasional
4. Proses peningkatan follower oleh Tim Operasional
5. Pengembalian akun ke Staff Akun
6. Proses Keranjang Kuning
7. Penyimpanan akun yang berhasil ke Stok Akun
8. Validasi akun oleh HR
9. Distribusi akun dan HP kepada bagian Marketing
10. Pemantauan histori akun sampai akun tidak digunakan lagi

Sistem harus memiliki **audit trail** sehingga perjalanan setiap akun dapat dilacak dari awal sampai akhir.

---

# 2. Tujuan Sistem

- Mengurangi pencatatan akun menggunakan Excel/manual.
- Memusatkan seluruh data akun dalam satu sistem.
- Mempermudah perpindahan akun antar-tim.
- Mengetahui posisi/status setiap akun secara real-time.
- Memudahkan monitoring pekerjaan setiap Staff Akun dan Tim Operasional.
- Memastikan akun yang masuk ke HR telah melalui proses operasional.
- Menyediakan histori lengkap setiap akun.
- Mengurangi risiko akun atau device tidak terlacak.
- Menyediakan dashboard monitoring untuk setiap role.

---

# 3. Aktor Sistem

## 3.1 Staff Akun

Tanggung jawab:

- Membuat akun Google.
- Membuat akun TikTok.
- Mendaftarkan akun ke sistem.
- Mengelola device/HP.
- Mengirim akun ke Tim Operasional.
- Menerima kembali akun dari Operasional.
- Memproses akun yang belum mendapatkan Keranjang Kuning.
- Mengubah status Keranjang Kuning.
- Menentukan kategori kegagalan Keranjang Kuning.
- Mengelola stok akun yang berhasil.

## 3.2 Tim Operasional

Tanggung jawab:

- Menerima akun dari Staff Akun.
- Memproses akun.
- Menaikkan follower.
- Menginput jumlah follower.
- Menentukan periode pengerjaan.
- Mengubah status pekerjaan.
- Mengubah status Keranjang Kuning.
- Mengirim kembali akun yang selesai kepada Staff Akun.

## 3.3 HR

Tanggung jawab:

- Menerima akun dari stok.
- Melakukan validasi akun.
- Memverifikasi status Keranjang Kuning.
- Mengelola distribusi akun dan HP.
- Menentukan pemegang akun/marketing.
- Mengelola username baru.
- Mencatat tanggal pengambilan.
- Mencatat tanggal pengembalian.
- Mengelola status akhir akun.

---

# 4. Konsep Utama Sistem

## 4.1 Master Account

**Master Account** bukan akun khusus. Ini adalah istilah untuk **satu data utama bagi setiap akun TikTok** yang menjadi sumber data utama sepanjang umur akun.

Setiap akun hanya memiliki satu record master pada tabel `accounts`.

Contoh:

```text
ACCOUNT-000001
Username TikTok : @kurma123
Email           : kurma123@gmail.com
Device          : HP-001
Region          : Indonesia
```

Akun tersebut dapat berpindah:

```text
Staff Akun
    ↓
Operasional
    ↓
Staff Akun
    ↓
Stok
    ↓
HR
    ↓
Marketing
```

Data akun tidak dibuat ulang setiap kali berpindah. Yang berubah adalah data proses, status, PIC, dan histori.

### Struktur

```text
MASTER ACCOUNT
      │
      ├── Operational Process
      ├── Yellow Cart Process
      ├── HR Verification
      ├── Distribution
      └── Account History
```

Pendekatan ini mencegah duplikasi data dan memudahkan pelacakan perjalanan akun.

---

# 5. Status/State Akun

Status akun dipisahkan menjadi beberapa kategori.

## 5.1 Account Status

```text
ACTIVE
LOGOUT
BANNED
INACTIVE
```

### ACTIVE
Akun TikTok dan email masih terhubung pada HP/device.

### LOGOUT
Akun masih terdaftar, tetapi sudah tidak login pada device tersebut.

### BANNED
Akun mendapatkan status banned.

### INACTIVE
Akun tidak sedang digunakan.

---

# 6. Operational Status

```text
WAITING
SENT
RECEIVED
ON_PROGRESS
COMPLETED
RETURNED
```

Flow:

```text
WAITING
   ↓
SENT
   ↓
RECEIVED
   ↓
ON_PROGRESS
   ↓
COMPLETED
   ↓
RETURNED
```

---

# 7. Yellow Cart Status

```text
NOT_PROCESSED
PROCESSING
SUCCESS
FAILED
```

Jika `FAILED`, wajib memiliki kategori kegagalan.

Contoh:

```text
FAILED
 ├── Keranjang Kuning Gagal
 ├── Email Bermasalah
 ├── Keranjang Kuning Lepas
 ├── Ganti Device
 └── Riset Pabrik
```

---

# 8. Verification Status

Untuk HR:

```text
PENDING
VALID
INVALID
```

---

# 9. Distribution Status

```text
AVAILABLE
RESERVED
DISTRIBUTED
RETURNED
```

Flow:

```text
AVAILABLE
    ↓
RESERVED
    ↓
DISTRIBUTED
    ↓
RETURNED
    ↓
AVAILABLE
```

---

# 10. Status/Keterangan Akhir Akun

Keterangan akun pada HR:

```text
AKTIF
BANNED
AKUN TIDAK NAIK
AKUN BELUM DIPAKAI
KERANJANG KUNING LEPAS
EMAIL BERMASALAH
KERANJANG KUNING GAGAL
GANTI DEVICE
RISET PABRIK
LOGOUT
```

Sebaiknya status ini menggunakan master `account_conditions`, bukan enum permanen, supaya kategori dapat ditambah di masa depan.

---

# 11. Workflow Keseluruhan

```text
                 ┌──────────────────┐
                 │    STAFF AKUN     │
                 └────────┬─────────┘
                          │
                    Buat Account
                          │
                          ▼
                 ┌──────────────────┐
                 │   MASTER AKUN    │
                 └────────┬─────────┘
                          │
                    Kirim Akun
                          │
                          ▼
                 ┌──────────────────┐
                 │   OPERASIONAL    │
                 └────────┬─────────┘
                          │
                     Terima Akun
                          │
                     Proses Akun
                          │
                  Naikkan Follower
                          │
                          ▼
                   Selesai / Logout
                          │
                          ▼
                 ┌──────────────────┐
                 │    STAFF AKUN    │
                 └────────┬─────────┘
                          │
                  Proses Keranjang
                          │
              ┌───────────┴───────────┐
              │                       │
           BERHASIL                 GAGAL
              │                       │
              ▼                       ▼
        STOK AKUN              Kategori Gagal
              │
              ▼
             HR
              │
           Validasi
              │
       ┌──────┴──────┐
       │             │
     VALID        INVALID
       │             │
       ▼             ▼
   DISTRIBUSI      Kembali
       │
       ▼
    MARKETING
```

---

# 12. Workflow Staff Akun

## 12.1 Membuat Akun

Field:

- Tanggal
- Username TikTok
- Email Terhubung
- Password
- No HP / ID HP
- Negara/Region
- Status akun

Region:

```text
Indonesia
Malaysia
Philippines
Mexico
```

Setelah disimpan:

```text
Account Status = ACTIVE
Workflow Status = WAITING
```

---

# 13. Daftar Akun Staff

| No | Tanggal | Username TikTok | Email | Password | HP | Negara | Status |
|---|---|---|---|---|---|---|---|

Fitur:

- Search
- Filter region
- Filter status
- Filter tanggal
- Detail akun
- Edit akun
- Kirim ke Operasional
- History

---

# 14. Pengiriman ke Operasional

Staff memilih beberapa akun kemudian:

**Kirim ke Tim Operasional**

Form:

- Tanggal dikirim
- Kategori akun
- Region
- Periode
- Username akun
- No HP
- Keterangan
- PIC Operasional

System membuat transaction:

```text
account_transfer
```

Status:

```text
SENT
```

---

# 15. Halaman Akun Dikirim

| No | Tanggal Dikirim | Kategori Akun | Region | Periode | Username | No HP | Status | Keterangan | PIC |
|---|---|---|---|---|---|---|---|---|---|

Kategori akun sebaiknya menggunakan Master Data.

Contoh:

```text
Staff Akun Sukabumi
Staff Akun A
Staff Akun B
```

---

# 16. Dashboard Tim Operasional

## Summary

- Akun masuk hari ini
- Belum diproses
- On Progress
- Selesai
- Logout
- Total follower yang diproses
- Akun Keranjang Kuning
- Akun belum Keranjang Kuning

## Grafik

- Akun diterima per hari
- Akun selesai per hari
- Jumlah follower
- Status akun
- Status Keranjang Kuning

---

# 17. Daftar Akun Masuk Operasional

| No | Tanggal Diterima | Region | Periode | Username | No HP |
|---|---|---|---|---|---|

Action:

```text
Terima
Detail
Proses
```

---

# 18. Proses Semua Akun

Tersedia tombol:

**PROSES SEMUA**

Kolom:

| No | Username | Region | No HP | Follower | Periode | Status Akun | Keranjang Kuning |
|---|---|---|---|---|---|---|---|

### Follower

Diinput oleh Operasional.

### Periode

Dropdown bulan.

### Status

Default:

```text
ON_PROGRESS
```

Setelah selesai:

```text
COMPLETED
```

atau:

```text
LOGOUT
```

---

# 19. Pengembalian Akun

Setelah pekerjaan selesai:

**Kirim Kembali ke Staff Akun**

System:

```text
Operational Status = RETURNED
```

dan membuat record history.

---

# 20. Dashboard Staff Akun — Akun Kembali

| No | Tanggal Diterima | Username | Region | No HP | Follower | Periode | Status Akun | Keranjang Kuning |
|---|---|---|---|---|---|---|---|---|

Staff dapat memproses akun yang:

```text
Belum Keranjang Kuning
```

---

# 21. Proses Keranjang Kuning

Workflow:

```text
Belum
   ↓
Diproses
   ↓
Berhasil / Gagal
```

Jika berhasil:

```text
Yellow Cart = SUCCESS
```

Akun otomatis masuk:

```text
STOK AKUN
```

---

# 22. Jika Keranjang Kuning Gagal

Kategori:

```text
Keranjang Kuning Gagal
Email Bermasalah
Keranjang Kuning Lepas
Ganti Device
Riset Pabrik
```

Fields:

```text
Failure Category
Failure Note
Failure Date
```

---

# 23. Stok Akun

Akun yang:

```text
Yellow Cart = SUCCESS
```

otomatis masuk ke:

```text
STOCK
```

Daftar:

| No | Username | Email | Region | HP | Followers | Status | Keranjang Kuning |
|---|---|---|---|---|---|---|---|

Status:

```text
AVAILABLE
```

---

# 24. Dashboard HR

Summary:

- Total stok akun
- Menunggu validasi
- Valid
- Tidak valid
- Sudah didistribusikan
- Belum didistribusikan
- Akun aktif
- Akun banned
- Akun logout

Grafik:

- Distribusi akun per region
- Akun per status
- Akun per bulan
- Valid vs tidak valid
- Distribusi ke marketing

---

# 25. Validasi HR

| No | Username | Email | Region | No HP | Status Keranjang Kuning | Status Verifikasi |
|---|---|---|---|---|---|---|

Status:

```text
PENDING
VALID
INVALID
```

Jika invalid, alasan/catatan wajib diisi.

---

# 26. Distribusi Akun ke Marketing

Setelah validasi, HR dapat melakukan distribusi.

Field:

- No Akun
- Region
- Pemegang
- Username
- Username Baru
- Email
- Password
- Followers
- No HP
- Tanggal
- Status Keranjang Kuning
- Verifikasi Laura
- Tanggal Dari Tim Akun
- Tanggal Pengambilan
- Tanggal Dikembalikan
- Keterangan Akun

---

# 27. Tabel Distribusi HR

| Field |
|---|
| No Akun |
| Region |
| Pemegang |
| Username |
| Username Baru |
| Email |
| Password |
| Followers |
| No HP |
| Tanggal |
| Status Keranjang Kuning |
| Verifikasi Laura |
| Tanggal Dari Tim Akun |
| Tanggal Pengambilan |
| Tanggal Dikembalikan |
| Keterangan Akun |

---

# 28. Pemegang / Marketing

Sistem memiliki master:

```text
marketing_holders
```

Contoh:

```text
Marketing A
Marketing B
Marketing C
```

HR memilih pemegang dari dropdown agar tidak terjadi data duplikat.

---

# 29. Riwayat Akun

Setiap akun mempunyai halaman **Account Timeline**.

Contoh:

```text
01-10-2026
Akun dibuat
Staff Akun A

02-10-2026
Dikirim ke Operasional
PIC: Operasional A

02-10-2026
Diterima Operasional

05-10-2026
Follower diperbarui: 15.200

06-10-2026
Status: Selesai

06-10-2026
Dikembalikan ke Staff Akun

07-10-2026
Keranjang Kuning: Berhasil

07-10-2026
Masuk Stok

08-10-2026
Validasi HR: Valid

09-10-2026
Didistribusikan ke Marketing
```

---

# 30. Hak Akses Staff Akun

| Modul | Hak |
|---|---|
| Dashboard | View |
| Akun | Create, View, Edit |
| Kirim Operasional | Create |
| Akun Dikirim | View |
| Akun Kembali | View, Update |
| Keranjang Kuning | Create, Update |
| Stok Akun | View |
| History | View |

Tidak dapat:

- Mengubah validasi HR.
- Mengubah data hasil operasional.
- Melakukan distribusi marketing.

---

# 31. Hak Akses Tim Operasional

| Modul | Hak |
|---|---|
| Dashboard | View |
| Akun Masuk | View |
| Terima Akun | Update |
| Proses Akun | Update |
| Follower | Update |
| Periode | Update |
| Status Operasional | Update |
| Keranjang Kuning | Update |
| History | View |

Tidak dapat:

- Membuat master akun baru.
- Validasi HR.
- Distribusi marketing.

---

# 32. Hak Akses HR

| Modul | Hak |
|---|---|
| Dashboard | View |
| Stok Akun | View |
| Validasi | Create, Update |
| Distribusi | Create, Update |
| Marketing | View |
| History | View |
| Account Condition | Update |

---

# 33. Permission Matrix

| Action | Staff | Operasional | HR |
|---|:---:|:---:|:---:|
| Create Account | ✓ | - | - |
| Edit Account | ✓ | - | - |
| Send Account | ✓ | - | - |
| Receive Account | - | ✓ | - |
| Process Account | - | ✓ | - |
| Input Follower | - | ✓ | - |
| Complete Process | - | ✓ | - |
| Process Yellow Cart | ✓ | ✓ | - |
| Validate | - | - | ✓ |
| Manage Stock | ✓ | - | ✓ |
| Distribution | - | - | ✓ |
| View History | ✓ | ✓ | ✓ |

---

# 34. Database ERD

```text
┌──────────────────┐
│      users       │
├──────────────────┤
│ id PK            │
│ name             │
│ email            │
│ password         │
│ role_id FK       │
│ status           │
└────────┬─────────┘
         │
         ▼
┌──────────────────┐
│      roles       │
├──────────────────┤
│ id PK            │
│ name             │
└──────────────────┘


┌─────────────────────┐
│      accounts       │
├─────────────────────┤
│ id PK               │
│ account_number      │
│ tiktok_username     │
│ google_email        │
│ google_password     │
│ device_id FK        │
│ region_id FK        │
│ account_status      │
│ created_by FK       │
│ created_at          │
│ updated_at          │
└───────┬─────────────┘
        │
        ├──────────────────────┐
        │                      │
        ▼                      ▼
┌──────────────────┐   ┌────────────────────┐
│     devices      │   │ account_histories  │
├──────────────────┤   ├────────────────────┤
│ id PK            │   │ id PK              │
│ phone_number     │   │ account_id FK      │
│ device_identifier│   │ user_id FK         │
│ region_id        │   │ action             │
│ status           │   │ old_status         │
│ notes            │   │ new_status         │
└──────────────────┘   │ notes               │
                       │ created_at          │
                       └────────────────────┘

        │
        ▼
┌───────────────────────┐
│ operational_processes │
├───────────────────────┤
│ id PK                 │
│ account_id FK         │
│ pic_user_id FK        │
│ category_id FK        │
│ sent_at               │
│ received_at           │
│ started_at            │
│ completed_at          │
│ returned_at           │
│ follower              │
│ period                │
│ status                │
│ notes                 │
└───────────┬───────────┘
            │
            ▼
┌────────────────────────┐
│ yellow_cart_processes  │
├────────────────────────┤
│ id PK                  │
│ account_id FK          │
│ processed_by FK        │
│ status                 │
│ failure_category_id FK │
│ notes                  │
│ processed_at           │
└───────────┬────────────┘
            │
            ▼
┌───────────────────────┐
│ account_verifications │
├───────────────────────┤
│ id PK                 │
│ account_id FK         │
│ hr_user_id FK         │
│ status                │
│ notes                 │
│ verified_at           │
└───────────┬───────────┘
            │
            ▼
┌────────────────────────┐
│ account_distributions  │
├────────────────────────┤
│ id PK                  │
│ account_id FK          │
│ holder_id FK           │
│ username_new           │
│ taken_at               │
│ returned_at            │
│ status                 │
│ account_condition_id   │
│ notes                  │
└────────────────────────┘
```

---

# 35. Database Tables

## 35.1 roles

```text
id
name
created_at
updated_at
```

Data:

```text
staff_akun
operasional
hr
```

## 35.2 users

```text
id
role_id
name
email
password
phone
status
last_login_at
created_at
updated_at
```

## 35.3 regions

```text
id
name
code
status
```

Data:

```text
Indonesia / ID
Malaysia / MY
Philippines / PH
Mexico / MX
```

## 35.4 devices

```text
id
device_identifier
phone_number
region_id
status
notes
created_at
updated_at
```

Status:

```text
AVAILABLE
IN_USE
DAMAGED
INACTIVE
```

## 35.5 accounts

```text
id
account_number
tiktok_username
google_email
google_password
device_id
region_id
account_status
created_by
created_at
updated_at
```

`account_number` harus unique.

Contoh:

```text
ACC-20261001-0001
```

## 35.6 operational_processes

```text
id
account_id
pic_user_id
category_id
period
sent_at
received_at
started_at
completed_at
returned_at
follower
status
notes
created_at
updated_at
```

## 35.7 yellow_cart_processes

```text
id
account_id
processed_by
status
failure_category_id
notes
processed_at
created_at
updated_at
```

## 35.8 yellow_cart_failure_categories

```text
id
name
description
status
```

Data awal:

```text
Keranjang Kuning Gagal
Email Bermasalah
Keranjang Kuning Lepas
Ganti Device
Riset Pabrik
```

## 35.9 account_verifications

```text
id
account_id
verified_by
status
notes
verified_at
created_at
updated_at
```

## 35.10 account_distributions

```text
id
account_id
holder_id
username_new
distributed_at
taken_at
returned_at
status
account_condition_id
notes
created_at
updated_at
```

## 35.11 account_conditions

```text
id
name
description
status
```

Data awal:

```text
Aktif
Banned
Akun Tidak Naik
Akun Belum Dipakai
Keranjang Kuning Lepas
Email Bermasalah
Keranjang Kuning Gagal
Ganti Device
Riset Pabrik
Logout
```

## 35.12 account_histories

```text
id
account_id
user_id
action
old_value
new_value
description
created_at
```

## 35.13 account_categories

```text
id
name
description
status
```

## 35.14 marketing_holders

```text
id
name
username
phone
department
status
created_at
updated_at
```

---

# 36. Relationship Database

```text
roles
   │
   └── users
          │
          ├── accounts.created_by
          ├── operational_processes.pic_user_id
          ├── yellow_cart_processes.processed_by
          ├── account_verifications.verified_by
          └── account_histories.user_id


regions
   │
   ├── accounts
   ├── devices
   └── operational_processes


accounts
   │
   ├── operational_processes
   ├── yellow_cart_processes
   ├── account_verifications
   ├── account_distributions
   └── account_histories
```

---

# 37. Halaman Sistem

## Public

```text
/login
```

Fields:

- Email
- Password
- Remember Me

---

# 38. Staff Akun Pages

```text
/dashboard

/accounts
/accounts/create
/accounts/{id}
/accounts/{id}/edit

/operational/sent
/operational/returned

/yellow-cart
/yellow-cart/{id}

/stock

/history
/profile
```

---

# 39. Operasional Pages

```text
/dashboard

/incoming
/incoming/{id}

/processing
/processing/{id}

/completed
/returned

/history
/profile
```

---

# 40. HR Pages

```text
/dashboard

/stock
/verification
/verification/{id}

/distribution
/distribution/create
/distribution/{id}

/marketing

/account-conditions

/history
/profile
```

---

# 41. Dashboard Design

Setiap dashboard memiliki:

### Header

```text
Logo
Nama Sistem
Notification
User Profile
Logout
```

### Sidebar

Menyesuaikan role.

### Content

```text
KPI Cards
Charts
Recent Activities
Pending Tasks
Quick Actions
```

---

# 42. Staff Dashboard

Cards:

```text
Total Akun
Akun Aktif
Akun Logout
Dikirim Operasional
Sedang Diproses
Menunggu Keranjang Kuning
Keranjang Kuning Berhasil
Stok Akun
```

Grafik:

```text
Akun Dibuat per Bulan
Akun Dikirim
Akun Selesai
Keranjang Kuning
```

---

# 43. Operasional Dashboard

Cards:

```text
Akun Masuk
Belum Diproses
On Progress
Selesai
Logout
Total Follower
```

Grafik:

```text
Akun Diproses
Follower Growth
Status Akun
```

---

# 44. HR Dashboard

Cards:

```text
Stok Akun
Menunggu Validasi
Valid
Tidak Valid
Siap Distribusi
Sudah Didistribusikan
```

Grafik:

```text
Akun per Region
Akun per Status
Distribusi Marketing
Validasi
```

---

# 45. Notification System

Sistem harus memiliki notifikasi.

### Staff

```text
5 akun telah selesai diproses oleh Operasional.
```

### Operasional

```text
10 akun baru dikirim oleh Staff Akun.
```

### HR

```text
7 akun menunggu validasi.
```

Notification memiliki:

```text
read
unread
```

---

# 46. Search & Filter

Semua tabel utama harus memiliki:

- Search username
- Search account number
- Filter region
- Filter status
- Filter tanggal
- Filter periode
- Filter PIC
- Filter Keranjang Kuning

---

# 47. Bulk Action

### Staff

```text
Select All
→ Kirim ke Operasional
```

### Operasional

```text
Select All
→ Terima
→ Proses
→ Selesai
→ Kembalikan
```

### HR

```text
Select All
→ Validasi
→ Distribusi
```

---

# 48. Security

Karena sistem menyimpan password akun Google/TikTok, security harus menjadi prioritas.

Password akun tidak boleh disimpan plaintext.

Gunakan encryption seperti:

```text
AES-256
```

untuk credential yang perlu dapat dibaca kembali oleh user berwenang.

Password login aplikasi sendiri menggunakan hashing:

```text
Argon2id / bcrypt
```

---

# 49. Credential Visibility

Password akun tidak ditampilkan secara terbuka.

Default:

```text
••••••••••
```

Action:

```text
Show Password
```

hanya untuk user yang mempunyai permission.

Setiap akses credential dapat dicatat pada audit log.

---

# 50. Audit Log

Sistem mencatat:

- Login
- Logout
- Create account
- Edit account
- Send account
- Receive account
- Start process
- Complete process
- Update follower
- Update yellow cart
- Verification
- Distribution
- Return account
- View sensitive credential

---

# 51. Export

Sistem menyediakan:

```text
Export Excel
Export CSV
Export PDF
```

Filter export mengikuti filter tabel.

---

# 52. Teknologi yang Direkomendasikan

## Backend

**Laravel**

Alasan:

- Authentication matang.
- Role & permission mudah dibuat.
- Eloquent ORM.
- Migration.
- Queue.
- Scheduler.
- Validation.
- API.
- Notification.
- Storage.
- Security.
- Cocok untuk workflow internal.

## Frontend

Rekomendasi:

```text
Laravel Blade
+
Livewire
+
Alpine.js
```

Alternatif:

```text
Laravel
+
Inertia.js
+
React
```

Untuk sistem ini, Blade + Livewire sudah cukup kuat dan lebih sederhana untuk maintenance.

## UI

```text
Tailwind CSS
```

Komponen:

```text
Data Table
Modal
Dropdown
Tabs
Badge
Toast
Chart
```

---

# 53. Database

Rekomendasi utama:

```text
PostgreSQL
```

Alternatif:

```text
MySQL 8
```

---

# 54. Authentication

Gunakan:

```text
Laravel Breeze
```

atau:

```text
Laravel Fortify
```

Jika sistem menyimpan credential akun, tambahkan:

```text
2FA
```

---

# 55. Authorization

Gunakan:

```text
Role
Permission
Policy
Middleware
```

Role:

```text
staff_akun
operasional
hr
```

Permission contoh:

```text
accounts.view
accounts.create
accounts.update

operations.receive
operations.process
operations.complete

yellow_cart.process

verification.create
verification.update

distribution.create
distribution.update
```

---

# 56. Queue

Laravel Queue digunakan untuk:

- Export Excel besar.
- Export PDF.
- Notification.
- Dashboard aggregation.
- Audit processing.

---

# 57. Scheduler

Laravel Scheduler digunakan untuk:

```text
Daily reports
Reminder
Pending account notification
Data cleanup
```

Contoh:

```text
Setiap hari 08:00
→ cek akun yang belum diproses
→ kirim notification
```

---

# 58. Production Architecture

```text
                    INTERNET
                       │
                       ▼
                  Cloudflare
                       │
                       ▼
                     Nginx
                       │
                       ▼
                  Laravel App
                       │
             ┌─────────┴─────────┐
             │                   │
             ▼                   ▼
         PostgreSQL            Redis
             │                   │
             │                   ▼
             │              Queue Worker
             │
             ▼
          Storage
```

Deployment menggunakan:

```text
Docker
Docker Compose
```

Container:

```text
nginx
php-fpm
laravel
postgres
redis
queue-worker
scheduler
```

---

# 59. API Architecture

Jika nantinya mobile app atau aplikasi lain membutuhkan data:

```text
/api/auth
/api/accounts
/api/operations
/api/yellow-cart
/api/verification
/api/distribution
/api/dashboard
```

API authentication:

```text
Laravel Sanctum
```

---

# 60. Performance

Untuk dashboard:

- Gunakan database indexing.
- Pagination.
- Eager loading Eloquent.
- Cache dashboard.
- Redis.
- Queue untuk export.
- Jangan mengambil seluruh data sekaligus.

Index penting:

```text
accounts.account_number
accounts.tiktok_username
accounts.region_id
accounts.account_status

operational_processes.status
operational_processes.period
operational_processes.pic_user_id

yellow_cart_processes.status

account_verifications.status

account_distributions.status
```

---

# 61. Data Integrity

## Account Number

Unique.

## TikTok Username

Sebaiknya unique selama akun masih aktif di sistem.

## Email

Unique jika satu email hanya boleh digunakan satu akun.

## Device

Satu device dapat memiliki beberapa histori akun, tetapi harus ada status penggunaan yang jelas.

## Transaction

Tidak boleh ada dua proses aktif untuk account yang sama.

---

# 62. Transaction Lock

Ketika Staff mengirim akun ke Operasional gunakan database transaction agar dua Staff tidak dapat mengirim akun yang sama secara bersamaan.

Hal yang sama berlaku untuk:

- Menerima akun.
- Memproses akun.
- Validasi.
- Distribusi.

---

# 63. Account State Machine

```text
CREATED
   │
   ▼
WAITING
   │
   ▼
SENT_TO_OPERATIONAL
   │
   ▼
RECEIVED_OPERATIONAL
   │
   ▼
ON_PROGRESS
   │
   ├──────────────┐
   ▼              ▼
COMPLETED       LOGOUT
   │              │
   └──────┬───────┘
          ▼
RETURNED_TO_STAFF
          │
          ▼
YELLOW_CART_PROCESS
       │       │
       │       │
    SUCCESS   FAILED
       │
       ▼
    STOCK
       │
       ▼
   HR_VALIDATION
       │
    ┌──┴───┐
    ▼      ▼
 VALID   INVALID
    │
    ▼
AVAILABLE
    │
    ▼
DISTRIBUTED
    │
    ▼
MARKETING
```

---

# 64. Status Tidak Digabung

Jangan membuat satu field:

```text
status = "selesai"
```

untuk seluruh sistem.

Pisahkan:

```text
account_status
operational_status
yellow_cart_status
verification_status
distribution_status
account_condition
```

Contoh satu akun:

```text
Account Status:
ACTIVE

Operational Status:
COMPLETED

Yellow Cart:
SUCCESS

Verification:
VALID

Distribution:
DISTRIBUTED

Condition:
AKTIF
```

---

# 65. Reporting

## Account Report

```text
Total akun
Akun per region
Akun per periode
Akun per status
```

## Operational Report

```text
Total akun diproses
Total selesai
Total logout
Total follower
```

## Yellow Cart Report

```text
Success
Failed
Failure category
Success rate
```

## Distribution Report

```text
Total akun didistribusikan
Per marketing
Per region
Per periode
```

---

# 66. Dashboard KPI

Contoh:

```text
┌────────────────┐
│ TOTAL AKUN     │
│ 1,250          │
└────────────────┘

┌────────────────┐
│ ON PROGRESS    │
│ 120            │
└────────────────┘

┌────────────────┐
│ SELESAI        │
│ 980            │
└────────────────┘

┌────────────────┐
│ YELLOW CART    │
│ 750            │
└────────────────┘
```

---

# 67. Notification Rules

## Staff

Trigger:

```text
Operational selesai
```

Notification:

```text
Akun telah dikembalikan oleh Tim Operasional.
```

## Operasional

Trigger:

```text
Staff mengirim akun
```

Notification:

```text
Terdapat akun baru yang perlu diproses.
```

## HR

Trigger:

```text
Akun masuk stok
```

Notification:

```text
Terdapat akun baru yang menunggu validasi.
```

---

# 68. UX Principle

Sistem harus mengutamakan:

### Simple
User hanya melihat pekerjaan yang relevan dengan role.

### Fast
Bulk action tersedia.

### Clear
Status menggunakan badge.

Contoh:

```text
ACTIVE
ON PROGRESS
COMPLETED
LOGOUT
SUCCESS
FAILED
VALID
INVALID
```

### Traceable
Setiap perubahan dapat dilihat pada history.

---

# 69. Recommended Sidebar

## Staff Akun

```text
Dashboard

Akun
 ├── Semua Akun
 ├── Buat Akun
 └── Akun Dikirim

Operasional
 ├── Dikirim
 └── Dikembalikan

Keranjang Kuning
 ├── Belum Diproses
 ├── Berhasil
 └── Gagal

Stok Akun

History
```

## Operasional

```text
Dashboard

Akun Masuk

Proses Akun

Selesai

Dikembalikan

History
```

## HR

```text
Dashboard

Stok Akun

Validasi

Distribusi

Marketing

Kondisi Akun

History
```

---

# 70. Account Detail

Halaman detail memiliki tab:

```text
Overview
Credential
Operational
Yellow Cart
Verification
Distribution
History
```

Contoh:

```text
ACCOUNT #ACC-20261001-0001

Username:
@contoh

Email:
example@gmail.com

Region:
Malaysia

Device:
HP-00021

Follower:
15,200

Account:
ACTIVE

Yellow Cart:
SUCCESS

Verification:
VALID

Distribution:
AVAILABLE
```

---

# 71. Fitur Tambahan yang Direkomendasikan

## Global Search

User dapat mencari:

```text
Username
Email
Account Number
No HP
```

---

# 72. Acceptance Criteria

## Account

- Staff dapat membuat akun.
- Username tidak boleh duplicate.
- Email dapat divalidasi.
- Region wajib dipilih.
- Device dapat dikaitkan dengan akun.

## Operational

- Staff dapat mengirim akun.
- Operasional menerima akun.
- Operasional dapat memproses akun.
- Follower dapat diperbarui.
- Status dapat menjadi selesai/logout.
- Akun dapat dikembalikan.

## Yellow Cart

- Staff dapat memproses akun.
- Status dapat success/failed.
- Failed wajib memiliki kategori.
- Success otomatis masuk stok.

## HR

- HR melihat akun stok.
- HR dapat validasi.
- HR dapat invalid dengan alasan.
- HR dapat distribusi akun.
- HR dapat mencatat tanggal pengambilan/pengembalian.

## History

- Semua perubahan status tercatat.
- User yang melakukan perubahan tercatat.
- Timestamp tercatat.

---

# 73. Development Phase

## Phase 1 — Foundation

```text
Laravel setup
Authentication
Role & Permission
Database
Layout
Navigation
```

## Phase 2 — Account Management

```text
Master Account
Device
Region
Account Status
Account History
```

## Phase 3 — Operational

```text
Send Account
Receive Account
Process Account
Follower
Period
Complete
Return
```

## Phase 4 — Yellow Cart

```text
Process
Success
Failed
Failure Category
Stock
```

## Phase 5 — HR

```text
Verification
Distribution
Marketing Holder
Account Condition
```

## Phase 6 — Dashboard

```text
KPI
Charts
Reports
Notifications
```

## Phase 7 — Security

```text
Encryption
Audit Log
Permission
Sensitive Data Access
2FA
```

## Phase 8 — Production

```text
Docker
Nginx
PostgreSQL
Redis
Queue
Scheduler
Backup
SSL
```

---

# 74. Testing

## Unit Test

- Account state
- Status transition
- Permission
- Validation

## Feature Test

```text
Create account
Send account
Receive account
Process account
Complete account
Yellow cart
Verification
Distribution
```

## Integration Test

```text
Staff
→ Operasional
→ Staff
→ Stock
→ HR
→ Marketing
```

## Security Test

- Unauthorized access
- Role bypass
- SQL injection
- XSS
- CSRF
- Credential exposure
- Permission escalation

---

# 75. Backup

Database backup:

```text
Daily
```

Retention:

```text
7 daily backups
4 weekly backups
3 monthly backups
```

Credential encryption key harus disimpan terpisah dari database backup.

---

# 76. Final Architecture

```text
                    USERS
                      │
          ┌───────────┼───────────┐
          │           │           │
        STAFF      OPERASIONAL    HR
          │           │           │
          └───────────┼───────────┘
                      │
                 LARAVEL APP
                      │
       ┌──────────────┼──────────────┐
       │              │              │
   PostgreSQL       Redis          Storage
       │              │
       │           Queue
       │              │
       └──────────────┘
                      │
                   Nginx
                      │
                  Cloudflare
                      │
                   Internet
```

---

# 77. Prinsip Arsitektur Utama

```text
ONE ACCOUNT
     +
MULTIPLE WORKFLOW
     +
FULL HISTORY
     +
ROLE-BASED ACCESS
```

Bukan:

```text
Staff Table
     ↓
Operational Table
     ↓
HR Table
```

Melainkan:

```text
                 MASTER ACCOUNT
                       │
        ┌──────────────┼──────────────┐
        │              │              │
   OPERATIONAL    YELLOW CART       HR
        │              │              │
        └──────────────┼──────────────┘
                       │
                    HISTORY
```

Dengan model ini, satu akun tetap memiliki identitas yang sama sepanjang lifecycle-nya dan setiap tim hanya mengelola bagian workflow yang menjadi tanggung jawabnya.

---

# 78. MVP

Fitur wajib versi pertama:

```text
✓ Login
✓ 3 Role
✓ Dashboard
✓ Master Account
✓ Device
✓ Region
✓ Send Account
✓ Receive Account
✓ Operational Process
✓ Follower
✓ Period
✓ Complete / Logout
✓ Return Account
✓ Yellow Cart
✓ Failure Category
✓ Stock
✓ HR Validation
✓ Distribution
✓ Account History
✓ Search
✓ Filter
✓ Bulk Action
```

Fitur tahap berikutnya:

```text
○ Advanced analytics
○ Automated notification
○ 2FA
○ Advanced reporting
○ API
○ Mobile application
○ Advanced audit monitoring
```

---

# 79. Kesimpulan

Sistem ini merupakan **Account Lifecycle Management System** yang menghubungkan:

```text
STAFF AKUN
     ↓
OPERASIONAL
     ↓
STAFF AKUN
     ↓
STOK
     ↓
HR
     ↓
MARKETING
```

Database menggunakan pendekatan **Master Account + Transaction + History**, bukan membuat salinan akun pada setiap departemen.

Arsitektur yang direkomendasikan:

```text
Laravel
+
Blade / Livewire
+
Tailwind CSS
+
PostgreSQL
+
Redis
+
Docker
+
Nginx
+
Cloudflare
```

Pendekatan ini memberikan fondasi untuk aplikasi internal production dengan banyak akun, banyak user, workflow antar-departemen, audit trail, dan pengembangan fitur di masa depan.
