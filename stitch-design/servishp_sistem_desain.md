---
name: "ServisHP — Sistem Desain Manajemen Service HP"
description: "Sistem desain terang, modern, dan bersih berbasis biru untuk aplikasi manajemen perbaikan ponsel dengan hierarki status berbasis teks."
---

## Overview

ServisHP adalah sistem desain untuk aplikasi manajemen service HP yang melayani empat peran pengguna: Guest, Pelanggan, Teknisi, dan Admin (pemilik toko). Antarmuka mengutamakan kejelasan informasi, kepercayaan, dan kemudahan pemindaian status perbaikan tanpa kebingungan visual.

Gaya visual mengusung **Corporate / Modern Minimalism** dengan latar terang yang bersih, aksen biru yang dapat dipercaya, tipografi **Inter** yang tajam untuk keterbacaan angka dan status, serta sudut membulat ringan (`8px`–`12px`) yang ramah namun tetap profesional. Setiap status perbaikan wajib ditampilkan dengan teks eksplisit dan ikon pendukung, bukan warna saja.

## Colors

Palet warna berpusat pada biru utama (`#0037B0` / `#1D4ED8`) untuk aksi utama dan identitas merek, diimbangi permukaan netral terang (`#FAF8FF` dan `#FFFFFF`) agar formulir, kartu status, dan tabel mudah dibaca dalam pencahayaan toko maupun luar ruangan.

- **Primary:** Biru tegas untuk tombol utama, tautan aktif, dan penanda tahap berjalan.
- **Secondary:** Biru keabu-abuan untuk elemen pendukung, badge netral, dan tombol sekunder.
- **Status (Success, Warning, Info, Error):** Digunakan khusus untuk status tahapan service, pesan validasi form, dan konfirmasi. Selalu dipasangkan dengan label teks dan ikon.

```yaml
colors:
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  info: "#0369A1"
  on-info: "#FFFFFF"
  info-container: "#E0F2FE"
  on-info-container: "#0C4A6E"
  light:
    primary: "#0037B0"
    on-primary: "#FFFFFF"
    primary-container: "#1D4ED8"
    on-primary-container: "#FFFFFF"
    secondary: "#4D5B94"
    on-secondary: "#FFFFFF"
    secondary-container: "#DCE1FF"
    on-secondary-container: "#1D2C63"
    tertiary: "#7F2500"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#FFDBCF"
    on-tertiary-container: "#5C1900"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#F8FAFC"
    on-background: "#1A1B23"
    surface: "#F8FAFC"
    surface-dim: "#E2E8F0"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F1F5F9"
    surface-container: "#E8EEF5"
    surface-container-high: "#E2E8F0"
    surface-container-highest: "#CBD5E1"
    on-surface: "#1A1B23"
    surface-variant: "#E0E1F4"
    on-surface-variant: "#434655"
    outline: "#64748B"
    outline-variant: "#CBD5E1"
    inverse-surface: "#2E3039"
    inverse-on-surface: "#F0F0FB"
    inverse-primary: "#B7C4FF"
  dark:
    primary: "#B7C4FF"
    on-primary: "#002682"
    primary-container: "#1D4ED8"
    on-primary-container: "#FFFFFF"
    secondary: "#B7C4FF"
    on-secondary: "#1D2C63"
    secondary-container: "#35437B"
    on-secondary-container: "#DCE1FF"
    tertiary: "#FFB59C"
    on-tertiary: "#5C1900"
    tertiary-container: "#A73400"
    on-tertiary-container: "#FFDBCF"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#11131B"
    on-background: "#E2E1ED"
    surface: "#11131B"
    surface-dim: "#11131B"
    surface-bright: "#373942"
    surface-container-lowest: "#0C0E16"
    surface-container-low: "#1A1B23"
    surface-container: "#1E1F27"
    surface-container-high: "#282932"
    surface-container-highest: "#33343D"
    on-surface: "#E2E1ED"
    surface-variant: "#434655"
    on-surface-variant: "#C4C5D7"
    outline: "#8E90A0"
    outline-variant: "#434655"
    inverse-surface: "#E2E1ED"
    inverse-on-surface: "#2E3039"
    inverse-primary: "#2151DA"
```

## Typography

Seluruh teks antarmuka menggunakan keluarga font **Inter** untuk kejelasan maksimal pada layar mobile, tablet, dan desktop. Untuk kode service (`SRV-2026-0042`), digunakan **JetBrains Mono** agar setiap karakter dan angka mudah dibedakan oleh teknisi maupun pelanggan.

```yaml
typography:
  display-lg:
    fontFamily: "Inter"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Inter"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Inter"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Inter"
    fontSize: 22px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Inter"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.15px
  title-lg:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  title-md:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 22px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 16px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
  label-md:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Inter"
    fontSize: 11px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.3px
  mono-md:
    fontFamily: "JetBrains Mono"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.3px
```

## Layout & Spacing

Tata letak menggunakan **Fluid Grid** pada perangkat mobile (`390px`, margin samping `16px`–`20px`) dan tablet (`768px`), serta **Desktop-First dengan Sidebar** (`260px` sidebar + area konten utama hingga `1280px`) khusus untuk peran Admin. Skala spasi mengikuti kelipatan `4px` dan `8px` agar jarak antar elemen selalu konsisten.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 12px
  gutter-lg: 16px
  gutter-xl: 24px
  section: 32px
  page-margin: 16px
```

## Elevation & Depth

Hierarki visual mengandalkan **Low-contrast outlines** (`1px` border `outline-variant`) dipadukan dengan lapisan permukaan tonal (`surface` ke `surface-container-lowest` `#FFFFFF`) serta bayangan tipis hanya pada kartu utama dan modal konfirmasi. Tidak menggunakan glassmorphism atau efek blur berat agar tetap ringan dan cepat dibaca.

## Shapes

Seluruh komponen menggunakan sudut membulat ringan yang modern dan konsisten: input dan tombol memakai `8px` (`DEFAULT`), kartu menggunakan `12px` (`md`), modal menggunakan `16px` (`lg`), dan badge status menggunakan `full` (kapsul).

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 20px
  full: 9999px
```

## Motion & Micro-interaction

Transisi bersifat cepat dan fungsional. Umpan balik tombol dan fokus input berlangsung dalam `120ms`, sedangkan kemunculan modal atau perubahan state kartu berlangsung dalam `200ms`. Tidak ada animasi dekoratif yang berulang.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 200ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada bicara:** Jelas, membantu, sopan, dan langsung ke inti dalam **Bahasa Indonesia** baku yang ramah (hindari istilah teknis yang membingungkan pelanggan).
- **Kapitalisasi:** Sentence case untuk instruksi, pesan error, dan deskripsi; Title Case ringan untuk judul halaman dan label tombol utama (misalnya: `Cek Status`, `Masuk`, `Simpan Password Baru`).
- **Terminologi Tahapan Service (Wajib Konsisten):**
  1. `Proses Diagnosa`
  2. `Persetujuan`
  3. `Proses Perbaikan`
  4. `Quality Control`
  5. `Penyerahan Unit dan Perbaikan Selesai`
  6. `Selesai`
  - Tahap cabang: `Perbaikan Batal`
- **Status dan Error:** Setiap status selalu menampilkan teks label dan ikon. Pesan error form harus spesifik dan memberi langkah perbaikan (contoh: `"Kode service tidak ditemukan. Periksa kembali kode pada struk Anda."`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Alert** → `@components/alert.html` — `alert-info`
- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
