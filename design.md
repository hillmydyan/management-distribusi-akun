# DESIGN.MD — Patokan Desain UI "Aurora Glow"

**Aplikasi:** Manajemen Akun — Laravel Blade + Tailwind CSS
**Referensi gaya:** Linear.app / Vercel — dark premium, hidup, tidak kaku
**Status:** Dokumen ini adalah SATU-SATUNYA sumber kebenaran desain. Jika ada konflik dengan instruksi lama, dokumen ini yang menang.

---

## 0. Cara Pakai Dokumen Ini

1. Bagian **1–6** = design system global (setup, token, komponen). Kerjakan dulu.
2. Bagian **7** = spesifikasi struktur per halaman. Terapkan komponen dari bagian 6 ke struktur di bagian 7.
3. Bagian **8** = aturan yang TIDAK BOLEH dilanggar.
4. Bagian **9–10** = urutan kerja dan checklist QA sebelum selesai.
5. Hanya ubah **class CSS dan struktur HTML/markup visual**. JANGAN sentuh logika Blade, route, controller, validasi, atau data.

---

## 1. Prinsip Desain

- **Dark premium, bukan dark datar.** Background punya kedalaman lewat glow aurora samar; kartu transparan tipis dengan ring halus, bukan kotak solid berwarna.
- **Satu bahasa visual untuk 3 role** (Staff Akun, Operasional, HR). Komponen sama, hanya konten dan menu yang beda.
- **Angka adalah bintangnya.** Angka stat pakai gradient text besar; label kecil dan tenang.
- **Status selalu badge pill dengan dot**, tidak pernah teks berwarna telanjang.
- **Hairline, bukan zebra.** Baris tabel dipisah garis `white/[0.04]` tipis; tanpa zebra stripe.
- **Interaksi terasa:** hover lift halus pada stat card, glow pada tombol primary, transisi 150–300ms. Jangan tambah animasi masuk (fade/slide on load) di tiap elemen — cukup interaksi hover/focus.
- **Satu momen bold per halaman** (judul gradient + stat card). Sisanya tenang dan disiplin.

---

## 2. Setup Global — `layouts/app.blade.php`

### 2.1 Font (di `<head>`)

```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
```

### 2.2 CSS Global

```css
body {
  font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
  background: #0a0a12;
  color-scheme: dark;
}

::-webkit-scrollbar { width: 10px; height: 10px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 999px; }
::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }

input[type="date"] { color-scheme: dark; }
```

### 2.3 Body & Aurora Background

Body class:

```
bg-[#0a0a12] text-slate-200 min-h-screen antialiased
```

Tepat setelah `<body>`, sebelum konten apa pun:

```html
<div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
  <div class="absolute -top-40 -left-40 w-[500px] h-[500px] rounded-full bg-indigo-600/20 blur-[120px]"></div>
  <div class="absolute top-0 right-[15%] w-[400px] h-[400px] rounded-full bg-sky-500/10 blur-[120px]"></div>
  <div class="absolute bottom-[-20%] left-[30%] w-[600px] h-[400px] rounded-full bg-violet-600/10 blur-[140px]"></div>
</div>
```

### 2.4 Container Konten

Semua konten halaman dibungkus:

```
max-w-[1600px] mx-auto px-6 py-8
```

---

## 3. Token Warna

| Token | Nilai |
|---|---|
| Background page | `#0a0a12` |
| Surface kartu | `bg-white/[0.04]` |
| Surface hover | `bg-white/[0.07]` |
| Ring/border default | `ring-white/[0.08]` |
| Ring hover | `ring-indigo-400/30` |
| Teks utama | `text-white` |
| Teks sekunder | `text-slate-400` |
| Teks hint/muted | `text-slate-500` |

**Aksen status (konsisten di seluruh app):**

| Makna | Warna |
|---|---|
| Primary / info / total | indigo `#818cf8` & sky |
| Sukses / valid / aktif / terverifikasi / sudah | emerald `#34d399` |
| Warning / proses / pending / belum | amber `#fbbf24` |
| Gagal / invalid / bermasalah / rusak / banned | rose `#fb7185` |
| Lepas | orange `#fb923c` |
| Pemegang / kategori lain | violet `#a78bfa` |
| Netral / legacy / inactive | slate `#94a3b8` |

> Gunakan `ring-1` (bukan `border`) untuk garis kartu — ring tidak menggeser layout dan lebih halus.

---

## 4. Navbar (Semua Role)

Struktur sama untuk 3 role, hanya item menu & label user yang beda (lihat bagian 7).

```html
<nav class="sticky top-0 z-50 bg-[#0a0a12]/70 backdrop-blur-xl border-b border-white/[0.06]">
  <div class="max-w-[1600px] mx-auto px-6 h-16 flex items-center gap-8">

    <!-- Logo -->
    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-sky-400
      flex items-center justify-center shadow-[0_0_20px_rgba(99,102,241,0.4)]">
      {{-- logo svg putih --}}
    </div>

    <!-- Menu non-aktif -->
    <a class="text-sm text-slate-400 hover:text-white px-3 py-1.5 rounded-lg
      hover:bg-white/[0.06] transition-colors duration-200">...</a>

    <!-- Menu AKTIF -->
    <a class="text-sm text-white bg-white/[0.08] px-3 py-1.5 rounded-lg
      ring-1 ring-white/10 shadow-[0_0_16px_rgba(99,102,241,0.15)]">...</a>

    <!-- User dropdown, kanan -->
    <div class="ml-auto">
      <button class="flex items-center gap-2 text-sm text-slate-300
        bg-white/[0.05] hover:bg-white/[0.08] ring-1 ring-white/10
        rounded-lg px-3 py-1.5 transition-colors">
        {{ auth()->user()->name }} {{-- + ikon chevron-down --}}
      </button>
    </div>
  </div>
</nav>
```

---

## 5. Judul Halaman

**Bug yang wajib diperbaiki:** di beberapa halaman (Dashboard Operasional, Dashboard HR, Akun Dikembalikan, Stok Akun, Validasi HR) judul saat ini tidak terbaca karena teks gelap di background gelap.

Semua judul halaman pakai pola ini:

```html
<h1 class="text-2xl font-semibold tracking-tight
  bg-gradient-to-r from-white to-slate-400
  bg-clip-text text-transparent mb-6">
  {{ $judul }}
</h1>
```

Jika ada tombol aksi di kanan judul:

```html
<div class="flex items-center justify-between mb-6">
  <h1 class="...">{{ $judul }}</h1>
  <button class="...">{{ $aksi }}</button>
</div>
```

---

## 6. Komponen

### 6.1 Kartu Dasar

Class dasar SEMUA kartu (filter bar, chart container, panel, tabel container):

```
bg-white/[0.04] backdrop-blur-sm ring-1 ring-white/[0.08] rounded-2xl
transition-all duration-300
hover:ring-indigo-400/20 hover:shadow-[0_0_30px_rgba(99,102,241,0.08)]
```

> Hover glow hanya untuk kartu interaktif (stat card). Kartu wadah (tabel, form) boleh tanpa hover.

### 6.2 Stat Card

```html
<div class="group relative bg-white/[0.04] ring-1 ring-white/[0.08]
  rounded-2xl p-5 overflow-hidden
  transition-all duration-300 hover:-translate-y-0.5
  hover:ring-{warna}-400/30
  hover:shadow-[0_8px_30px_rgba(0,0,0,0.3),0_0_24px_rgba({rgb},0.12)]">

  <!-- glow blob dalam kartu -->
  <div class="absolute -top-10 -right-10 w-28 h-28 rounded-full
    bg-{warna}-500/10 blur-2xl
    group-hover:bg-{warna}-500/20 transition-colors"></div>

  <!-- ikon chip -->
  <div class="w-9 h-9 rounded-xl bg-{warna}-500/15 ring-1 ring-{warna}-500/20
    flex items-center justify-center mb-4">
    <svg class="w-[18px] h-[18px] text-{warna}-400">...</svg>
  </div>

  <p class="text-xs font-medium text-slate-400 tracking-wide">{{ $label }}</p>
  @if($subLabel)
    <p class="text-[11px] text-slate-500">{{ $subLabel }}</p>
  @endif

  <!-- angka: gradient text -->
  <p class="text-4xl font-bold mt-1 bg-gradient-to-r {{ $gradien }}
    bg-clip-text text-transparent">{{ $angka }}</p>
</div>
```

**Gradient angka per makna:**

| Makna | Class gradient |
|---|---|
| Info / total | `from-white to-blue-300` |
| Sukses | `from-emerald-300 to-teal-400` |
| Proses / pending | `from-amber-300 to-yellow-400` |
| Gagal / rusak | `from-rose-300 to-red-400` |
| Lepas | `from-orange-300 to-amber-400` |
| Pemegang / violet | `from-violet-300 to-purple-400` |

**Ikon chip per makna** (heroicons outline): total → `users`/`circle-stack`; tersedia/sukses → `check-circle`; pemegang → `user-group`; rusak → `exclamation-triangle`; berhasil → `trophy`; lepas → `arrow-trending-down`; masuk → `inbox-arrow-down`; proses → `clock`; selesai → `check-badge`; iklan → `megaphone`.

Grid stat card:

```
grid grid-cols-2 md:grid-cols-3 lg:grid-cols-{n} gap-4 mb-6
```

(`{n}` = jumlah kartu di baris; lihat spesifikasi halaman.)

### 6.3 Tabel

```html
<div class="bg-white/[0.03] ring-1 ring-white/[0.08] rounded-2xl overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full table-fixed text-sm">
      <thead>
        <tr>
          <th class="px-5 py-3.5 text-left text-[11px] font-semibold
            text-slate-500 uppercase tracking-wider
            border-b border-white/[0.06]">...</th>
        </tr>
      </thead>
      <tbody>
        <tr class="border-b border-white/[0.04] last:border-0
          hover:bg-white/[0.03] transition-colors duration-150">
          <td class="px-5 py-4 align-top">...</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
```

**Hierarki teks dalam sel:**

| Jenis | Class |
|---|---|
| Teks utama (username, no akun) | `text-white font-medium` |
| Teks sekunder (email, tanggal, PIC) | `text-slate-400 text-xs mt-0.5` |
| Mono (email, kode, password) | `font-mono text-slate-400 text-xs` |
| Region | `text-sky-400 font-medium` |
| Keterangan error ("Alasan: ...") | label `text-rose-400 font-semibold text-xs` + isi `text-rose-300 text-sm` |

**Empty state** (semua tabel kosong):

```html
<div class="py-20 text-center">
  <div class="w-12 h-12 mx-auto mb-4 rounded-2xl bg-white/[0.04]
    ring-1 ring-white/[0.08] flex items-center justify-center">
    <svg class="w-5 h-5 text-slate-500">{{-- ikon inbox --}}</svg>
  </div>
  <p class="text-slate-500 text-sm">{{ $pesanKosong }}</p>
</div>
```

### 6.4 Badge / Status Pill

Semua status pakai pola **dot + pill** (gaya Linear). Teks status polos seperti `SUCCESS` / `VALID` berwarna telanjang DILARANG — ganti badge.

```html
<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1
  text-xs font-medium whitespace-nowrap
  bg-{warna}-500/10 text-{warna}-300 ring-1 ring-{warna}-500/25">
  <span class="w-1.5 h-1.5 rounded-full bg-{warna}-400"></span>
  {{ $teks }}
</span>
```

**Mapping status → warna:**

| Status | Warna |
|---|---|
| ACTIVE, VALID, SUCCESS, Terverifikasi, Sudah, Sudah Iklan, Sudah (Auto Kerkun) | emerald |
| NEW | sky |
| LEGACY, INACTIVE | slate (`bg-slate-500/10 text-slate-400 ring-slate-500/25`) |
| Pending, Proses, Belum, Belum Iklan | amber |
| GAGAL, INVALID, BANNED, Bermasalah | rose |
| LEPAS, KERANJANG_LEPAS | orange |

### 6.5 Tombol

**Primary** (Simpan, Kirim, Validasi — maksimal satu per view):

```
inline-flex items-center gap-2
bg-gradient-to-r from-indigo-500 to-blue-500
hover:from-indigo-400 hover:to-blue-400
text-white text-sm font-semibold px-5 py-2.5 rounded-xl
shadow-[0_0_20px_rgba(99,102,241,0.35)]
hover:shadow-[0_0_28px_rgba(99,102,241,0.5)]
active:scale-[0.98] transition-all duration-200
```

**Secondary / ghost** (+ Tambah Akun Manual, Edit, + Tambah):

```
inline-flex items-center gap-2
bg-white/[0.06] hover:bg-white/[0.1] text-slate-200
ring-1 ring-white/10 text-sm font-medium px-4 py-2 rounded-xl
active:scale-[0.98] transition-all duration-200
```

**Success** (Upload Excel):

```
bg-gradient-to-r from-emerald-500 to-teal-500
hover:from-emerald-400 hover:to-teal-400
text-white shadow-[0_0_20px_rgba(16,185,129,0.3)]
```
(selebihnya sama dengan primary)

**Tombol kecil dalam tabel** (Kirim Ulang ke Ops, Validasi):
sama dengan primary, tapi `px-3.5 py-1.5 text-xs rounded-lg whitespace-nowrap`.

Setiap tombol diberi ikon kecil di kiri teks (plus, upload, paper-plane, check, arrow-path sesuai aksi).

### 6.6 Form Elements

**Base semua input / select / textarea:**

```
bg-white/[0.04] ring-1 ring-white/10 rounded-xl
px-3.5 py-2.5 text-sm text-white placeholder-slate-600
focus:outline-none focus:ring-2 focus:ring-indigo-500/40
focus:bg-white/[0.06] transition-all duration-200 w-full
```

**Select** — bungkus relative + chevron custom; `option` WAJIB diberi background gelap agar dropdown native tidak putih:

```html
<div class="relative">
  <select class="{base} appearance-none cursor-pointer pr-10">
    <option value="" class="bg-[#13131f] text-slate-500">-- Pilih --</option>
    <option class="bg-[#13131f]">...</option>
  </select>
  <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4
    text-slate-500 pointer-events-none">{{-- chevron-down --}}</svg>
</div>
```

**Date input:** `{base}` + class `[color-scheme:dark]` (sudah di-backup CSS global 2.2).

**Textarea:** `{base}` + `resize-none h-28`.

**Checkbox:**

```
w-4 h-4 rounded-md bg-white/[0.06] border-white/20
text-indigo-500 focus:ring-indigo-500/40 focus:ring-offset-0 cursor-pointer
```

**Label field:**

```
text-xs font-medium text-slate-400 mb-1.5 block
```

Tanda wajib `*`: `text-rose-400`.

**Conditional state** (dipakai Validasi HR, 7.10):

| Kondisi | Class tambahan |
|---|---|
| VALID dipilih | `ring-emerald-500/40` |
| INVALID dipilih | `ring-rose-500/40` |
| Teks warning | `text-rose-400 text-xs mt-1.5` |

### 6.7 Info Box / Alert

```html
<div class="flex items-start gap-3 bg-amber-500/[0.07]
  ring-1 ring-amber-500/20 rounded-2xl px-5 py-4 mb-5">
  <svg class="w-5 h-5 text-amber-400 flex-shrink-0 mt-0.5">
    {{-- information-circle --}}
  </svg>
  <p class="text-amber-200/90 text-sm leading-relaxed">{{ $pesan }}</p>
</div>
```

### 6.8 Chart.js — Konfigurasi Global

Set sebelum inisialisasi chart mana pun:

```js
Chart.defaults.color = '#64748b';
Chart.defaults.font.family = "'Inter', sans-serif";
Chart.defaults.borderColor = 'rgba(255,255,255,0.04)';
```

**Line chart** (Dashboard Operasional):

```js
const ctx = canvas.getContext('2d');
const grad = ctx.createLinearGradient(0, 0, 0, 300);
grad.addColorStop(0, 'rgba(129,140,248,0.35)');
grad.addColorStop(1, 'rgba(129,140,248,0)');

// dataset:
{
  borderColor: '#818cf8',
  backgroundColor: grad,
  fill: true,
  tension: 0.4,
  borderWidth: 2.5,
  pointRadius: 0,
  pointHoverRadius: 5,
  pointHoverBackgroundColor: '#818cf8',
  pointHoverBorderColor: '#fff',
}
```

**Bar chart** (Dashboard Staff Akun): gradient per bar indigo→sky, `borderRadius: 8`, `borderSkipped: false`, `maxBarThickness: 48`.

**Donut** (Dashboard HR):

```js
cutout: '72%',
borderWidth: 4,
borderColor: '#0a0a12',   // menyatu dengan background
hoverOffset: 6
```

Warna donut: ACTIVE `#34d399`, BANNED `#fbbf24`, KERANJANG_LEPAS `#fb7185`, INACTIVE `#475569`, Sudah Iklan `#34d399`, Belum Iklan `#fb7185`.

**Scales & legend semua chart:**

```js
scales: {
  x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#64748b' } },
  y: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#64748b' } }
},
plugins: {
  legend: {
    position: 'bottom',
    labels: { color: '#94a3b8', padding: 16, usePointStyle: true,
              pointStyle: 'circle', boxWidth: 6 }
  }
}
```

Container chart = kartu dasar (6.1) + `p-6`. Judul chart: `text-white font-semibold text-sm mb-4`.

---

## 7. Spesifikasi Per Halaman

> Semua halaman: judul pakai pola bagian 5; kartu/tabel/badge/tombol/form pakai komponen bagian 6. Di bawah ini hanya struktur, kolom, dan perilaku khusus tiap halaman.

### 7.1 Staff Akun — Dashboard (`/dashboard`)

- **Navbar:** Dashboard · Daftar Akun · Kirim ke Operasional · Akun Dikembalikan · Keranjang Kuning — user "Staff Akun 1".
- **Judul:** "Dashboard Staff Akun".
- **6 stat card**, grid `lg:grid-cols-6 md:grid-cols-3 grid-cols-2`:

| Card | Gradient angka |
|---|---|
| Total Keseluruhan Akun | info |
| Total Akun Aktif | sukses |
| Akun Diproses | proses |
| Gagal Kerkun | gagal |
| Kerkun Lepas | lepas |
| Kerkun Berhasil | pemegang (violet) |

- **Bar chart** "Distribusi Akun per Region" di bawah card, full width, styling 6.8.

### 7.2 Staff Akun — Daftar Akun (`/accounts`)

> Halaman ini juga ada versi HR (menu "Daftar Akun" di navbar HR) — struktur & styling sama, lihat catatan HR di akhir subbab.

- **Filter bar** = kartu dasar `p-5 mb-4`, grid 5 kolom responsive:
  Pencarian (input text, placeholder "Username/Email/No Akun") · Region (select) · Status (select) · Tanggal Dari (date) · Tanggal Sampai (date).
- **Tabel**, `table-fixed`, kolom & lebar:

| Kolom | Lebar | Isi |
|---|---|---|
| NO / TANGGAL | 8% | no `text-slate-400 text-xs`, tanggal di bawahnya |
| USER / EMAIL / PW | 20% | username putih medium; email mono xs; pw mono `text-slate-500` xs |
| REGION / DEVICE | 12% | region sky; "Device ID: xxx" sekunder |
| SOURCE & STATUS | 15% | badge LEGACY/NEW + badge ACTIVE; badge "Sudah Iklan" baris kedua jika ada |
| STATUS OPERASIONAL | 15% | teks apa adanya, `text-slate-300` |
| KERANJANG KUNING | 12% | badge (SUCCESS → emerald) |
| VALIDASI HR | 10% | badge (VALID → emerald) |
| Aksi | 8% | tombol kecil jika ada |

- Empty state: "Tidak ada akun ditemukan."
- **Catatan versi HR:** kolom VALIDASI HR — jika belum divalidasi tampilkan tombol kecil primary "Validasi"; jika sudah, badge VALID saja.

### 7.3 Staff Akun — Kirim ke Operasional (`/staff/operational/sent`)

- **Judul:** "Kirim ke Tim Operasional".
- **Baris tombol atas** (`flex gap-3 mb-5`): "+ Tambah Akun Manual" (secondary, ikon plus) · "Upload Excel" (success, ikon upload).
- **Layout 2 kolom:** `grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-6`.
- **Panel kiri — tabel akun** (kartu dasar):
  - Header bar panel: `flex justify-between items-center px-5 py-3 border-b border-white/[0.06]` — judul "Akun Tersedia" (`text-white font-semibold text-sm`), kanan "Total: X akun" (`text-slate-400 text-xs`).
  - Kolom: PILIH (checkbox) · TANGGAL · USERNAME / EMAIL · REGION / DEVICE.
  - Empty state: "Belum ada akun baru yang menunggu dikirim."
- **Panel kanan — form kirim** (kartu dasar `p-6 h-fit sticky top-24`):
  - Judul "Detail Pengiriman" (`text-white font-semibold text-base mb-5`).
  - Field: Kategori * (select) · PIC Operasional * (select) · Keterangan (textarea).
  - Submit full width primary: "Kirim ke Operasional" (ikon paper-plane), `w-full mt-2`.

### 7.4 Staff Akun — Akun Dikembalikan (`/staff/operational/returned`)

- **Judul:** "Akun Dikembalikan dari Operasional" — **wajib perbaiki keterbacaan** (bagian 5).
- **Info box amber** (6.7): "Berikut adalah akun yang dikembalikan oleh tim Operasional (misal karena typo username atau tidak ditemukan). Anda bisa mengubah username di sini lalu mengirimnya ulang."
- **Tabel**, kolom & lebar:

| Kolom | Lebar | Isi |
|---|---|---|
| NO AKUN / PIC | 22% | kode akun `font-mono text-white font-semibold text-sm` (mis. ACC-20261005-UPCN); "PIC: ..." sekunder |
| USERNAME TIKTOK | 25% | @username putih medium + link "Edit" inline `text-blue-400 hover:text-blue-300 text-xs underline underline-offset-2 ml-2`; email mono di bawah |
| KETERANGAN OPS | 35% | "Alasan:" rose semibold xs + isi rose-300 sm; keterangan normal `text-slate-300` |
| AKSI | 18% | tombol kecil primary "Kirim Ulang ke Ops" (ikon arrow-path) |

- Empty state: "Tidak ada akun yang dikembalikan."
- Jangan ubah logika Edit inline & format kode akun.

### 7.5 Staff Akun — Keranjang Kuning (`/staff/yellow-cart`)

- **Header row:** judul "Proses Keranjang Kuning" + tombol primary "Simpan Status Keranjang Kuning" (ikon check).
- **Tabel**, kolom & lebar:

| Kolom | Lebar | Isi |
|---|---|---|
| NO | 4% | `text-slate-400` |
| USERNAME | 12% | @username putih medium |
| EMAIL | 18% | mono sekunder |
| PASSWORD | 14% | **masked + toggle** (lihat bawah) |
| REGION | 10% | sky medium, bukan link |
| STATUS KERANJANG KUNING (OPERASIONAL) | 22% | badge: "Sudah (Auto Kerkun)" emerald · "Belum" amber · "Gagal" rose |
| VALIDASI STAFF & KATEGORI GAGAL | 20% | select inline (6.6), placeholder "-- Pilih --" |

- **Password masking:**

```html
<div class="flex items-center gap-2">
  <span class="font-mono text-slate-400 text-sm tracking-widest"
        id="pw-{{ $id }}" data-pw="{{ $account->password }}">••••••••</span>
  <button type="button" onclick="togglePw('{{ $id }}')"
          class="text-slate-500 hover:text-slate-300">
    <svg class="w-4 h-4">{{-- ikon eye --}}</svg>
  </button>
</div>
```

```js
const pwMap = {};
function togglePw(id) {
  const el = document.getElementById('pw-' + id);
  if (!pwMap[id]) { el.textContent = el.dataset.pw; pwMap[id] = true; }
  else { el.textContent = '••••••••'; pwMap[id] = false; }
}
```

### 7.6 Operasional — Dashboard (`/dashboard`)

- **Navbar:** Dashboard · Akun Masuk · On Progress · Selesai — user "Staff Operasional".
- **Judul:** "Dashboard Operasional" — **wajib perbaiki keterbacaan**.
- **4 stat card**, grid `lg:grid-cols-4 grid-cols-2` (ganti pola border-kiri lama dengan stat card 6.2):

| Card | Gradient | Ikon |
|---|---|---|
| Akun Masuk | info | inbox-arrow-down |
| On Progress | proses | clock |
| Selesai | info (sky: `from-sky-300 to-blue-400`) | check-badge |
| Total Akun Iklan | sukses | megaphone |

- **Line chart** "Tren Akun Selesai" — kartu dasar `p-6`, konfigurasi line 6.8 (gradient fill indigo, tension 0.4).

### 7.7 Operasional — Akun Masuk / On Progress / Selesai

(Belum ada screenshot — terapkan pola umum:)

- Judul sesuai nama halaman (pola bagian 5).
- Konten utama = tabel (6.3) dengan badge status (6.4) sesuai mapping warna.
- Jika ada aksi massal (pilih + proses), ikuti pola 7.3 (checkbox + tombol primary di header row).
- Jika ada form/filter, ikuti 6.6.
- Empty state sesuai konteks ("Tidak ada akun masuk.", dst).

### 7.8 HR — Dashboard (`/dashboard`)

- **Navbar:** Dashboard · Daftar Akun · Stok Akun · Validasi · Distribusi · Akun Bermasalah — user "HR 1".
- **Judul:** "Dashboard HR" — **wajib perbaiki keterbacaan**.
- **6 stat card**, grid `md:grid-cols-3 grid-cols-1 gap-4`, 2 baris, `min-h-[130px]`:

| Card | Gradient | Ikon |
|---|---|---|
| Total Akun | info | circle-stack |
| Total Akun Tersedia — sub-label "(Aktif & Belum Ada Pemegang)" | sukses | check-circle |
| Total Akun dengan Pemegang | pemegang | user-group |
| Total Akun Rusak / Bermasalah | gagal | exclamation-triangle |
| Akun Kerkun Berhasil | sukses | trophy |
| Akun Kerkun Lepas | lepas | arrow-trending-down |

- **2 donut chart** berdampingan, `grid lg:grid-cols-2 gap-4`, masing-masing kartu dasar `p-6`:
  - Kiri "Distribusi Status Akun": ACTIVE / BANNED / KERANJANG_LEPAS / INACTIVE (warna 6.8).
  - Kanan "Status Iklan Akun": Sudah Iklan / Belum Iklan.
  - Konfigurasi donut & legend persis 6.8.

### 7.9 HR — Stok Akun (`/hr/stock`)

- **Header row:** judul "Stok Akun (Cek & Validasi HR)" — **wajib perbaiki keterbacaan** — + tombol primary "Simpan Validasi" (ikon check).
- **Tabel**, kolom & lebar:

| Kolom | Lebar | Isi |
|---|---|---|
| NO / TANGGAL MASUK | 18% | no + tanggal sekunder |
| USERNAME & EMAIL | 28% | @username putih medium; email mono |
| REGION / DEVICE | 20% | region sky; device sekunder (mis. HP-223) |
| PENGECEKAN HR | 34% | select inline (6.6), placeholder "-- Pilih Status --" |

- Empty state: "Tidak ada stok akun saat ini."

### 7.10 HR — Validasi (`/hr/verification`)

- **Header row:** judul "Validasi HR" — **wajib perbaiki keterbacaan** — + tombol primary "Simpan Validasi".
- **Tabel**, kolom & lebar:

| Kolom | Lebar | Isi |
|---|---|---|
| NO / USERNAME | 20% | no sekunder; @username putih medium |
| REGION | 15% | sky medium |
| KEPUTUSAN VALIDASI | 25% | select: `-- Pilih --` / VALID / INVALID |
| CATATAN | 40% | input text, placeholder "Wajib jika INVALID..." |

- **Conditional reactive per baris** (Alpine.js):

```html
<tr x-data="{ status: '' }" class="...">
  ...
  <select x-model="status"
    :class="{ 'ring-emerald-500/40': status === 'VALID',
              'ring-rose-500/40':    status === 'INVALID' }"> ... </select>
  ...
  <input
    :class="{ 'ring-rose-500/40': status === 'INVALID' }"
    :placeholder="status === 'INVALID'
      ? 'Wajib diisi untuk INVALID...' : 'Catatan (opsional)'"
    :required="status === 'INVALID'">
  <span x-show="status === 'INVALID'"
    class="text-rose-400 text-xs mt-1.5 block">
    Catatan wajib diisi
  </span>
</tr>
```

- Option value tetap `VALID` / `INVALID`; validasi server-side tidak disentuh.
- Empty state: "Tidak ada akun yang perlu divalidasi."

### 7.11 HR — Distribusi (`/hr/distribution`)

- **Header row:** judul "Distribusi ke Marketing" + tombol primary "Simpan Distribusi Terpilih" (ikon paper-airplane).
- **Kartu "Tambah Nama Marketing Baru"** (kartu dasar `p-5 mb-5`):
  label `text-white font-semibold text-sm mb-3`; layout `flex gap-3 items-center`; input text (placeholder "Masukkan nama marketing...", `flex-1`) + tombol secondary "+ Tambah" (`whitespace-nowrap`).
- **Tabel multi-input**, `align-top`, kolom & lebar:

| Kolom | Lebar | Isi |
|---|---|---|
| PILIH | 5% | checkbox (6.6), `pt-2` |
| AKUN | 15% | no sekunder; @username putih medium; badge "Terverifikasi" emerald (ikon check-badge) / "Belum Verifikasi" amber |
| PEMEGANG / TANGGAL AMBIL | 22% | `flex flex-col gap-2`: select pemegang ("-- Pilih Pemegang --") + date input `[color-scheme:dark]` |
| USERNAME BARU (OPSIONAL) | 22% | input text, placeholder "@baru" |
| KONDISI / CATATAN | 26% | `flex flex-col gap-2`: select kondisi ("-- Pilih Kondisi --") + input "Catatan..." |

- Empty state: "Tidak ada akun siap distribusi."

### 7.12 HR — Daftar Akun & Akun Bermasalah

(Belum ada screenshot — terapkan pola umum:)

- **Daftar Akun (HR):** struktur sama persis 7.2 + catatan versi HR di sana.
- **Akun Bermasalah:** judul + tabel (6.3); status masalah pakai badge rose/orange sesuai mapping 6.4; jika ada kolom aksi, tombol kecil primary. Empty state: "Tidak ada akun bermasalah."

---

## 8. Aturan Global — YANG TIDAK BOLEH DIUBAH

- Semua logika Blade: `@foreach`, `@if`, variabel, `route()`, `action`, `method`, CSRF.
- Nama menu, label kolom, dan teks konten yang sudah ada.
- Data & logika Chart.js — hanya `options` visual (warna, grid, legend, tension, borderRadius) yang boleh diubah.
- Middleware, role check, dan validasi server-side.
- Nilai option (`VALID`/`INVALID`, dll) dan name atribut form.
- Format kode akun (mis. `ACC-20261005-UPCN`).
- Fungsionalitas: checkbox pilih, edit inline, upload excel, date picker.

---

## 9. Urutan Pengerjaan

1. **`layouts/app.blade.php`**: font Inter, aurora background, body class, CSS global (scrollbar, color-scheme), navbar (bagian 4).
2. **Partial reusable** (disarankan): `components/stat-card.blade.php`, `components/badge.blade.php`, `components/empty-state.blade.php`.
3. **Per halaman**, urutan: 7.1 → 7.2 → 7.3 → 7.4 → 7.5 → 7.6 → 7.8 → 7.9 → 7.10 → 7.11 → sisanya (7.7, 7.12).
4. Perbaiki **semua judul halaman yang tidak terbaca** (bagian 5) — ini bug aktif di 7.4, 7.6, 7.8, 7.9, 7.10.

---

## 10. Checklist QA (wajib lolos semua sebelum selesai)

- [ ] Tidak ada lagi kartu/area putih tersisa di halaman mana pun.
- [ ] Semua judul halaman terbaca jelas (gradient putih→slate).
- [ ] Semua `<option>` punya `class="bg-[#13131f]"` — dropdown native tidak putih.
- [ ] Semua `input[type="date"]` punya `[color-scheme:dark]` — ikon kalender putih.
- [ ] Tidak ada teks status berwarna telanjang — semua jadi badge dot+pill.
- [ ] Password di Keranjang Kuning default masked, toggle berfungsi.
- [ ] Conditional VALID/INVALID di Validasi HR berubah warna ring + warning muncul.
- [ ] Hover stat card: lift + glow halus. Hover row tabel: `bg-white/[0.03]`.
- [ ] Chart: grid tipis, tick slate, line gradient fill, donut borderColor `#0a0a12`.
- [ ] Tabel lebar overflow bisa discroll horizontal (`overflow-x-auto`), tidak merusak layout.
- [ ] Semua tombol punya ikon + `active:scale-[0.98]`.
- [ ] Tidak ada logika/route/variabel Blade yang berubah (bagian 8).
