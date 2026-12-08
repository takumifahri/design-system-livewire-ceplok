# ceplok-ui/design-kit-livewire

Design token, tipografi, dan komponen **Blade + Alpine.js (Tailwind v4)** dari
Ceplok Design System untuk aplikasi Laravel dan Livewire. Pasang lewat
Composer, lalu pakai langsung sebagai komponen `<x-ceplok::…>`.

## Table of Contents

- [Description](#description)
- [Technology Stacks](#technology-stacks)
- [Requirements](#requirements)
- [Installation](#installation)
  - [Di aplikasi consumer](#di-aplikasi-consumer)
  - [Untuk pengembangan kit](#untuk-pengembangan-kit)
- [Dark Mode and Color Tokens](#dark-mode-and-color-tokens)
- [Components and Props](#components-and-props)
- [Icons](#icons)
- [Development Tips](#development-tips)
  - [Perintah](#perintah)
  - [Struktur repo](#struktur-repo)
  - [Kesetaraan dengan kit React](#kesetaraan-dengan-kit-react)
  - [Quality check lokal](#quality-check-lokal)
  - [Pemeliharaan dependensi](#pemeliharaan-dependensi)
  - [Alur branch dan merge request](#alur-branch-dan-merge-request)
  - [CI/CD dan deploy dokumentasi](#cicd-dan-deploy-dokumentasi)
  - [Rilis dan publish](#rilis-dan-publish)
- [FAQ](#faq)

## Description

Repo ini berisi dua hal:

- **Paket Composer `ceplok-ui/design-kit-livewire`** di
  `packages/design-kit-livewire`: komponen Blade anonim, plugin Alpine, token
  CSS, font, dan ikon.
- **Aplikasi Laravel** di root: situs dokumentasi paket itu, dengan demo,
  Playground Livewire, contoh kode, dan tabel props di setiap halaman
  komponen.

Paket ini padanan `@ceplok-ui/design-kit-react`. Markup, class, atribut ARIA,
token, dan ikonnya sama dengan kit React, yang menjadi sumber kebenaran
desain. Komponennya dikompilasi [Blaze](https://github.com/livewire/blaze),
jadi tetap ringan walau dirender berulang kali di dalam komponen Livewire.
Paket mengirim CSS sumber, jadi tampilan dikompilasi bersama CSS aplikasi
consumer.

Isi paket:

- **Tokens** (`@theme`): palet warna (primary, gray, red, orange, yellow,
  green, purple), alias semantik (`brand`, `feedback-*`, `content`, `surface`,
  `border`), token komponen (`alert-*`, `table-*`, …), skala tipografi
  (`display` → `caption`), spacing, radius, shadow, font Lato, serta font
  alternatif Inter (`font-alt`) dan Arial (`font-alt-2`). Disalin apa adanya
  dari kit React.
- **Font**: Lato 2.0 (sembilan ketebalan plus italic, lisensi OFL).
- **Komponen umum**: `alert`, `avatar`, `badge`, `breadcrumb`, `button`,
  `card`, `clipboard`, `container`, `drawer`, `dropdown`, `footer`, `hero`,
  `icon`, `list-view`, `modal`, `navbar`, `pagination`, `popover`, `sidebar`,
  `spinner`, `table` (beserta `table-image` dan `table-file`; belum stabil,
  prop dan markup-nya masih bisa berubah), `table-of-contents`, `timeline`,
  `toast`.
- **Komponen form**: `input-field`, `floating-label`, `text-area`, `select`,
  `search`, `datepicker`, `upload`, `radio`, `toggle`, `checkbox`.
- **Ikon**: 411 ikon outline dan 340 ikon solid Flowbite (salinan
  `flowbite-react-icons` yang dipakai kit React), plus 30 logo brand.
- **Plugin Alpine** untuk perilaku interaktif: buka/tutup, Pagination, panel
  Dropdown, kalender Datepicker, Upload, seleksi dan filter Table, posisi
  Popover, scroll-spy Table of Contents, dan lainnya.

Panduan lengkap memakai paket ada di
[packages/design-kit-livewire/README.md](packages/design-kit-livewire/README.md).
Situs dokumentasinya dijelaskan di [Docs.md](Docs.md).

## Technology Stacks

| Teknologi | Versi | Kegunaan |
| --- | --- | --- |
| PHP | 8.5 (paket: 8.2 ke atas) | Aplikasi dokumentasi, CI, dan image Docker |
| Laravel | 13.45 (paket: 11, 12, atau 13) | Aplikasi dokumentasi |
| Livewire | 4.4 | Playground dan contoh integrasi; membawa Alpine.js |
| Blaze | 1.0 | Mengompilasi komponen kit menjadi fungsi PHP biasa |
| Blade Icons | 1.11 | Set ikon Flowbite dan logo brand kit |
| Tailwind CSS | 4.3 (consumer: ^4) | Token `@theme` dan class utility |
| Vite dan laravel-vite-plugin | 8.4 dan 3.2 | Dev server dan production build |
| PHPUnit | 12.5 | Tes komponen, halaman, dan Playground |
| Laravel Pint | 1.32 | Pemeriksaan format kode PHP |
| Node.js | 26 LTS | Build aset di CI dan Docker |
| FrankenPHP | 1 (PHP 8.5 + Caddy) | Image Docker situs dokumentasi |
| GitHub Actions dan GHCR | — | Quality check, build image, deploy, publikasi paket |

## Requirements

Untuk memakai paket:

- PHP 8.2 atau lebih baru, dan Laravel 11, 12, atau 13.
- Tailwind CSS 4. Paket mengirim CSS sumber yang dikompilasi di sisi consumer.
- Alpine.js untuk komponen interaktif. Livewire 4 sudah membawanya.

Untuk mengembangkan kit dan situs dokumentasi:

- PHP 8.4 atau lebih baru (CI dan Docker memakai 8.5), dengan extension
  `dom`, `intl`, `mbstring`, dan `pdo_sqlite`. Tes Playground Upload juga
  butuh `gd`.
- Composer 2.
- Node.js 20.19 atau lebih baru (syarat Vite 8), dan npm. CI dan Docker
  memakai Node.js 26 LTS.
- Repo kit React di folder sebelah (`../react-design-system`) atau di
  `CEPLOK_REACT_DIR`, untuk sinkronisasi token, ikon, dan font.
- Git dan akses ke repo GitLab
  [intern-tpl-ipb/design-system-project](https://gitlab.com/intern-tpl-ipb/design-system-project).

## Installation

### Di aplikasi consumer

```bash
composer require ceplok-ui/design-kit-livewire:^0.2
```

Paketnya ada di
[Packagist](https://packagist.org/packages/ceplok-ui/design-kit-livewire).
Service provider terdaftar otomatis, jadi `<x-ceplok::…>` langsung bisa
dipakai setelah CSS dan JavaScript berikut dipasang.

Di `resources/css/app.css`:

```css
@import '../../vendor/ceplok-ui/design-kit-livewire/resources/css/styles.css';
@source '../../vendor/ceplok-ui/design-kit-livewire/resources/views/**/*.blade.php';
```

Jangan menambahkan `@import 'tailwindcss'` lagi: `styles.css` sudah
memanggilnya, berikut token, font, base layer, class `.ds-*`, dan animasi
komponen.

Di `resources/js/app.js`, daftarkan plugin kit sebelum Livewire berjalan:

```js
import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';
import ceplok from '../../vendor/ceplok-ui/design-kit-livewire/resources/js/index.js';

Alpine.plugin(ceplok);
Livewire.start();
```

Layout-nya memakai `@livewireStyles` dan `@livewireScriptConfig`, bukan
`@livewireScripts`. Tanpa Livewire, impor `alpinejs` langsung lalu panggil
`Alpine.plugin(ceplok)` dan `Alpine.start()`.

```blade
<x-ceplok::card title="Halo" description="Kartu dari design kit">
    <x-ceplok::input-field label="Nama lengkap" wire:model="nama" />
    <x-slot:actions>
        <x-ceplok::button>Simpan</x-ceplok::button>
    </x-slot:actions>
</x-ceplok::card>
```

#### Wajib: baris `@source`

Tailwind v4 tidak memindai `vendor/`. Tanpa baris `@source` di atas,
komponen tetap dirender tetapi tanpa satu pun class utility-nya. Tidak ada
error, hanya tampilan yang berantakan.

#### Alternatif: hanya token, tanpa base style kit

```css
@import 'tailwindcss';
@import '../../vendor/ceplok-ui/design-kit-livewire/resources/css/tokens.css';
@source '../../vendor/ceplok-ui/design-kit-livewire/resources/views/**/*.blade.php';
```

Token dan utility komponen tetap dibuat, tetapi font Lato, base layer, class
`.ds-*`, dan animasi masuk Alert, Badge, serta Toast ikut hilang.

### Untuk pengembangan kit

```bash
git clone https://gitlab.com/intern-tpl-ipb/design-system-project.git
cd design-system-project

composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate

npm ci
npm run build
composer run dev      # situs dokumentasi di http://localhost:8000
```

`composer run dev` menjalankan server Laravel, queue listener, log viewer, dan
Vite sekaligus. Untuk menjalankannya terpisah, pakai dua terminal:
`php artisan serve` dan `npm run dev`.

Aplikasi memasang paket dari `packages/design-kit-livewire` lewat path
repository, jadi `vendor/ceplok-ui/design-kit-livewire` adalah symlink ke
folder itu. Selalu edit di `packages/`, bukan di `vendor/`.

Situs dokumentasi juga bisa dijalankan dari image Docker:

```bash
docker compose up -d --build   # http://localhost:8080
```

## Dark Mode and Color Tokens

Warna komponen berasal dari token semantik di `tokens.css`. Tema gelap diatur
lewat atribut `data-theme="dark"`, bukan class `dark:` per elemen:

- **Prop `dark-mode`**: memasang `data-theme="dark"` pada elemen terluar
  komponen.
- **Pewarisan tema**: komponen berbasis token ikut gelap bila salah satu
  pembungkusnya memakai `data-theme="dark"`. Bagian di dalamnya bisa
  dikembalikan terang dengan `data-theme="light"`.
- **Komponen berbasis token**: `card`, `hero`, `container`, `drawer`,
  `sidebar`, `list-view`, `alert`, `toast`, `breadcrumb`, `input-field`,
  `floating-label`, `text-area`, `select`, `search`, `checkbox`, `radio`,
  `toggle`, `clipboard`, `table`, `table-of-contents`, dan `timeline`.
- **Belum berbasis token**: `badge`, `avatar`, `button`, `pagination`,
  `popover`, `dropdown`, `datepicker`, dan `upload`. `dark-mode` mengganti
  class warnanya langsung, sama seperti di kit React.
- **Table**: `dark-mode` ikut menggelapkan Pagination, Dropdown, dan tombol
  Filter-nya. Badge dan Button theme `gray` di sel ikut gelap otomatis; tombol
  gray di slot `actions` perlu `dark-mode` sendiri, karena Blade merender slot
  sebelum badan Table.
- **Modal**: `dark-mode` berlaku pada dialog dan Button action internal.
  Trigger tetap milik consumer dan mengatur temanya sendiri.
- **Footer selalu gelap**: Footer tidak punya tema terang.
- **Token komponen** (`--color-alert-*`, `--color-table-*`, …) bisa ditimpa
  di CSS aplikasi consumer tanpa mengubah komponen lain:

  ```css
  [data-theme='dark'] {
      --color-table-toolbar: #1f2a37;
  }
  ```

Jangan mengedit `tokens.css` milik paket. Ubah sumbernya di kit React, lalu
jalankan `npm run tokens:sync`.

## Components and Props

Prop ditulis kebab-case (`dark-mode`, `icon-only`, `current-page`). Nilai
selain string memakai titik dua, mis. `:total-pages="5"`. Nilai pilihan bisa
string atau kasus enum di `CeplokUi\DesignKit\Enums`, mis.
`:variant="ButtonVariant::Outline"`.

### Umum

| Komponen | Props utama |
| --- | --- |
| `button` | `variant`: `filled \| outline`, `theme`, `size`: `xs \| s \| base \| l \| xl`, `type`, `icon-only`, `as`: `button \| anchor`, `left-icon`, `right-icon`, `dark-mode` |
| `badge` | `variant`: `gray \| brand \| danger \| warning \| success`, `size`: `sm \| lg`, `icon`, `dismissible`, `open`, `dark-mode` |
| `avatar` | `src`, `name`, `alt`, `initials`, `fallback`: `initials \| female \| male`, `size`: `small \| default \| large` |
| `spinner` | `size`: `default \| large` |
| `clipboard` | `value`, `variant`: `default \| segmented`, `platform`, `prefix`, `label`, `helper-text`, `disabled`, `dark-mode` |
| `alert`, `toast` | `variant`, `heading`, `icon`, `dismissible`, `open`, slot `actions`, `dark-mode` |
| `card` | `image`, `image-alt`, `title`, `description`, `href`, `link-label`, slot `actions`, `dark-mode` |
| `container` | `size`: `prose \| default \| wide \| full`, `as`, `padded`, `dark-mode` |
| `icon` | slot berisi `<svg>` yang memakai `currentColor` |
| `popover` | slot `trigger`, `title`, `side`: `top \| right \| bottom \| left`, `open`, `dark-mode` |
| `dropdown` | slot `trigger`, `items` atau `groups`, slot isi bebas, `align`, `close-on-select`, `content-label`, `dark-mode` |
| `modal` | slot `trigger`, `variant`: `default \| popup`, `size`: `s \| m`, `title`, `icon`, `actions`, slot `footer`, `close-on-backdrop`, `close-on-escape`, `show-close-button`, `dark-mode` |
| `drawer` | `open`, `position`, `size`, `close-on-overlay-click`, `close-on-esc`, `header`, `items`, slot `after-items`, `theme`, `dark-mode` |
| `breadcrumb` | `items`, slot `separator`, `size`: `sm \| base`, `background`, `dark-mode` |
| `pagination` | `current-page`, `total-pages`, `theme`, `size`, `url`, `dark-mode` |
| `navbar` | `navbar-type`: `front-office \| back-office`, `brand`, `items`, `sidebar-items`, `sidebar-user`, `table-of-contents`, `search`, `account`, `guest-actions`, `notification-trigger`, `dark-mode` |
| `hero` | `type`, `centered-content`, `platform`, `heading`, `description`, `image`, `show-button`, `button-label`, `dark-mode` |
| `sidebar` | `items`, `groups`, `logo`, `collapsed-logo`, `user`, `collapsed`, `show-collapse-button`, `sticky`, `footer`, `dark-mode` |
| `footer` | `logo`/`logo-alt` atau slot `logo-content`, `menus`, `copyright`, `socials`, `fluid` |
| `list-view` | `items`, `variant`: `simple \| article`, `size`, `platform`, `decoration`, `action-label`, `action-disabled`, `interactive-feedback`, `dark-mode` |
| `table` | `columns`, `data`, `row-key`, `search`, `filter`, `selectable`, `sort`, `header-align`, `pagination`, `manual`, `striped`, `sticky`, `size`, `loading`, `dark-mode` |
| `table-of-contents` | `items`, `title`, `active-id`, `scroll-spy`, `offset`, `layout`, `max-height`, `dark-mode` |
| `timeline` | `items`, `platform`: `desktop \| mobile`, `size`: `large \| small`, `labels`, `dark-mode` |

### Form

Atribut lain (`name`, `value`, `wire:model`, `required`, …) diteruskan ke
kontrol aslinya, sedangkan `class` dan `wire:key` ke pembungkus. `label`
tertaut ke `id` kontrol, dan caption ke `aria-describedby`.

| Komponen | Props khas |
| --- | --- |
| `input-field` | `label`, `helper-text`, `icon`, `type`, `clearable`, `state`: `default \| typing \| inactive \| failed`, `dark-mode` |
| `floating-label` | `label`, `helper-text`, `icon`, `clearable`, `state`: `default \| active \| error`, `dark-mode` |
| `text-area` | `label`, `hint`, `helper-text`, `type`: `default \| editor`, slot `toolbar`, `submit-label`, `dark-mode` |
| `select` | `label`, `info`, `helper-text`, `placeholder`, `options`, `dark-mode` |
| `search` | `label`, `button-label`, `trigger`: `enter \| change \| auto`, `debounce`, `platform`: `default \| mobile \| compact`, `show-button`, `categories`, `dark-mode` |
| `datepicker` | `type`: `single \| period \| multiple`, `label`, `shortcuts`, `min`, `max`, `name`, `dark-mode` |
| `upload` | `label`, `helper-text`, `type`: `default \| attach`, `button-label`, `replace-label`, `remove-label`, `dark-mode` |
| `checkbox`, `radio`, `toggle` | `label`, `helper-text`, `dark-mode` |

Prop bersama komponen form: `platform` (`default | mobile`), `application`
(`default | purple`), dan `state` (`default | inactive`).

Callback React menjadi event DOM yang didengar dengan `wire:x` atau `x-on:x`,
mis. `wire:dismiss`, `wire:search`, `wire:page-change`, dan
`wire:sort-change`. `value` + `onChange` menjadi `wire:model`. Daftar lengkap
props dan integrasi Livewire tiap komponen ada di
[packages/design-kit-livewire/README.md](packages/design-kit-livewire/README.md).

Nilai prop diperiksa saat render. Nilai yang tidak dikenal, mis.
`<x-ceplok::badge variant="hijau">`, menjadi error yang menyebut komponen,
prop, dan pilihan yang sah selama `app.debug` aktif. Di production komponen
memakai nilai bawaannya dan kesalahannya dicatat di log.

## Icons

```blade
{{ svg('ceplok-o-bell', 'size-5 text-gray-500') }}   {{-- outline --}}
<x-ceplok-s-bell class="size-5 text-primary-600" />  {{-- solid --}}
<x-brand-github class="size-5" />                     {{-- logo brand --}}
```

`Bell` dari `icons/outline` di React menjadi `ceplok-o-bell`, dan dari
`icons/solid` menjadi `ceplok-s-bell`. Logo brand selalu dekoratif. Bila ikon
menjadi satu-satunya isi tombol, beri tombolnya `aria-label`.

## Development Tips

### Perintah

```bash
composer run dev                        # server, queue, log, dan Vite → http://localhost:8000
npm run build                           # wajib sebelum tes: halaman docs memakai manifest Vite
php artisan test                        # seluruh tes
php artisan test --filter=SpinnerTest   # satu kelas tes
vendor/bin/pint --test                  # cek format PHP; `vendor/bin/pint` untuk merapikan
```

Situs dokumentasinya berisi `/foundations/*` (token), `/components/*`,
`/form/*`, dan `/portal-dashboard` (contoh aplikasi yang memakai komponen kit
bersama-sama). Cara menambah halaman, cuplikan kode, dan Playground ada di
[Docs.md](Docs.md).

### Struktur repo

```text
packages/design-kit-livewire/   paket Composer ceplok-ui/design-kit-livewire
app/Docs/                       navigasi, tema, dan pengolah cuplikan kode situs docs
routes/web.php                  satu Route::view per halaman docs
resources/views/pages/          halaman dokumentasi
resources/views/components/     komponen situs (x-docs.*) dan Playground Livewire
resources/js/, resources/css/   entry Vite: plugin kit dan perilaku situs docs
scripts/                        sinkronisasi token, ikon, dan font dari kit React
tests/                          tes kit, halaman docs, dan Playground
docker/, Dockerfile, compose.yaml   image dan konfigurasi container
```

Alur kerja paket (menambah komponen, publikasi) ada di
[packages/README.md](packages/README.md), dan aturan untuk agen coding di
[AGENTS.md](AGENTS.md).

### Kesetaraan dengan kit React

Token, ikon, dan font Lato disalin dari kit React, bukan ditulis ulang. Kit
React dibaca dari `../react-design-system` atau dari `CEPLOK_REACT_DIR`.

```bash
npm run tokens:check    # gagal bila token tertinggal dari kit React
npm run tokens:sync
npm run icons:check     # gagal bila ikon tertinggal dari flowbite-react-icons
npm run icons:sync
npm run fonts:check     # gagal bila font Lato tertinggal dari kit React
npm run fonts:sync
```

Sebelum mengubah komponen, baca komponen React-nya dan bagian
`[Belum dirilis]` di CHANGELOG kit React. Bila perilaku sengaja dibuat
berbeda, tulis alasannya di komentar komponen dan di README paket.

### Quality check lokal

Jalankan sebelum push:

```bash
composer validate --strict --no-check-publish
npm ci
npm run build
vendor/bin/pint --test
php artisan test
npm run tokens:check
npm run icons:check
npm run fonts:check
composer audit --locked
npm audit --audit-level=high
```

### Pemeliharaan dependensi

- Jalankan `composer audit` dan `npm audit` sebelum rilis. Targetnya 0
  kerentanan; sebagian besar bisa ditutup dengan `composer update` atau
  `npm audit fix`.
- `composer outdated` dan `npm outdated` menampilkan versi terbaru. Naikkan
  dulu di versi mayor yang sama, lalu jalankan quality check lengkap.
- Versi PHP dan Node.js di `Dockerfile` dan
  `.github/workflows/deploy.yml` dinaikkan bersamaan.
- Jangan ikut menaikkan `require` di `packages/design-kit-livewire/composer.json`
  saat memperbarui perkakas. Rentang itu menentukan versi PHP dan Laravel
  yang boleh dipakai consumer.

### Alur branch dan merge request

- `main` menyimpan kode stabil yang siap dirilis.
- `staging` menjadi tempat integrasi dan pengujian perubahan dari tim.
- `feature/*` dan `fix/*` menjadi tempat pengembangan satu fitur atau
  perbaikan.

```bash
git switch staging
git pull origin staging
git switch -c feature/nama-fitur

# setelah quality check lokal lolos
git add .
git commit -m "feat(select): tambah prop info"
git push -u origin feature/nama-fitur
```

Buat merge request `feature/nama-fitur → staging`. Perubahan digabungkan
setelah pipeline berhasil, reviewer menyetujui, dan seluruh diskusi selesai.
Setelah sekumpulan perubahan di staging dinyatakan stabil, buat merge request
`staging → main`. Jangan push langsung ke `staging` atau `main`.

Pesan commit memakai conventional commits dengan deskripsi berbahasa
Indonesia. Perubahan kit dicatat di bagian `[Unreleased]`
[CHANGELOG paket](packages/design-kit-livewire/CHANGELOG.md); caranya ada di
[HOWTO.md](packages/design-kit-livewire/HOWTO.md).

### CI/CD dan deploy dokumentasi

Repo GitLab di-mirror ke GitHub. Setiap push ke `main` di GitHub menjalankan
`.github/workflows/deploy.yml`:

```text
GitLab main --push mirror--> GitHub main --Actions--> quality check
    ├─> build image (GHCR) ─> Tailscale ─> SSH ke server homelab ─> deploy
    └─> split packages/design-kit-livewire ─> repo paket ─> tag ─> Packagist
```

1. **Quality check**: urutan di atas, kecuali `tokens:check`, `icons:check`,
   dan `fonts:check` yang butuh checkout kit React di sebelahnya.
2. **Build image**: runner mem-build image Docker dan mendorongnya ke GHCR
   sebagai `ghcr.io/<owner>/<repo>:<commit>` dan `:latest`.
3. **Deploy ke server**: runner masuk ke tailnet, SSH ke server, menarik
   commit yang sama, lalu menjalankan `scripts/deploy.sh`. Skrip itu menarik
   image, mengganti container-nya, dan menunggu healthcheck `/up` lolos.
4. **Publikasi paket**: berjalan sejajar dengan build. Lihat
   [Rilis dan publish](#rilis-dan-publish).

Server tidak pernah mem-build image sendiri, karena build Vite dan Composer
terlalu berat untuk server homelab. Workflow juga bisa dijalankan manual dari
tab Actions (Run workflow). Token mirror GitLab ke GitHub harus punya izin
**Workflows: read and write** (fine-grained) atau scope `workflow` (classic);
tanpa itu, GitHub menolak push yang menyentuh `.github/workflows/`.

#### Docker

- `Dockerfile` mem-build image FrankenPHP (PHP 8.5 + Caddy) dalam tiga tahap:
  dependency Composer, aset Vite (Node.js 26), lalu image akhir tanpa Node dan
  tanpa dependency dev. OPcache sudah bawaan PHP 8.5; pengaturannya di
  `docker/php.ini`.
- `docker/start.sh` jalan setiap container start dan menjalankan `optimize`.
  Cache config dibuat dari env container, jadi `.env` tidak ikut masuk image.
- `compose.yaml` membaca `.env` di root repo, menyimpan `storage/` di volume
  `storage`, dan membuka port hanya di `127.0.0.1:${APP_PORT:-8080}`.
- Situs docs tidak memakai database. `compose.yaml` memaksa
  `SESSION_DRIVER=file`, `CACHE_STORE=file`, dan `QUEUE_CONNECTION=sync`, apa
  pun isi `.env`.

#### Persiapan server (sekali saja)

Server-nya Debian 13 di jaringan lokal, terhubung ke Tailscale.

- Pasang Docker Engine dan plugin Compose dari repository apt resmi Docker.
  Buat user `deploy` yang masuk grup `docker`. Jangan memakai `root`.
- Clone repo GitHub ke folder aplikasi. Deploy berikutnya menarik kode dengan
  `GITHUB_TOKEN` dari workflow, jadi server tidak butuh deploy key.
- Buat `.env` produksi: `APP_ENV=production`, `APP_DEBUG=false`,
  `APP_URL=https://<domain>`, `APP_KEY` (dari
  `php artisan key:generate --show`), `LOG_CHANNEL=stderr`, dan
  `APP_IMAGE=ghcr.io/<owner>/<repo>` (huruf kecil).
- Deploy pertama dijalankan lewat Run workflow, karena image baru ada di GHCR
  setelah job build pertama.
- Pasang `cloudflared` dan buat Cloudflare Tunnel yang meneruskan domain ke
  `http://127.0.0.1:8080`. `bootstrap/app.php` mempercayai header
  `X-Forwarded-*` dari tunnel, supaya URL aset memakai `https`.

#### Tailscale

Runner masuk ke tailnet sebagai `tag:ci` hanya selama job deploy. Server
bertag `tag:server` dan memakai Tailscale SSH (`tailscale set --ssh`), jadi
izin masuknya diatur kebijakan akses Tailscale, bukan kunci SSH.

1. Di kebijakan akses, daftarkan `tag:ci` dan `tag:server` di `tagOwners`,
   izinkan `tag:ci` menjangkau `tag:server` di port 22, dan izinkan Tailscale
   SSH dari `tag:ci` ke `tag:server` sebagai user `deploy`:

   ```json
   "tagOwners": {
       "tag:ci": ["autogroup:admin"],
       "tag:server": ["autogroup:admin"]
   },
   "grants": [
       { "src": ["tag:ci"], "dst": ["tag:server"], "ip": ["22"] }
   ],
   "ssh": [
       { "action": "accept", "src": ["tag:ci"], "dst": ["tag:server"], "users": ["deploy"] }
   ]
   ```

   Gabungkan dengan isi kebijakan yang sudah ada, jangan menimpanya.
2. Pasang tag `tag:server` di mesin server (Machines → Edit ACL tags). Tanpa
   tag itu, SSH dari runner berakhir dengan `Connection timed out`.
3. Buat OAuth client di Settings → OAuth clients dengan scope
   **Auth Keys: write** dan tag `tag:ci`.
4. `VPS_HOST` diisi nama MagicDNS atau IP Tailscale server (`100.x.y.z`),
   bukan IP LAN.

#### Secrets GitHub

Isi di Settings → Secrets and variables → Actions:

| Secret | Isi |
| --- | --- |
| `TS_OAUTH_CLIENT_ID` | ID OAuth client Tailscale |
| `TS_OAUTH_SECRET` | secret OAuth client Tailscale |
| `VPS_HOST` | nama MagicDNS atau IP Tailscale server |
| `VPS_USER` | user deploy (`deploy`) |
| `VPS_PATH` | folder aplikasi di server |
| `PACKAGE_REPO_TOKEN` | fine-grained PAT dengan izin **Contents: read and write**, hanya untuk repo paket |

Isi juga variable `PACKAGE_REPO` di tab Variables dengan
`takumifahri/ceplok-ui-design-kit-livewire`. Login ke GHCR tidak butuh secret
tambahan: workflow memakai `GITHUB_TOKEN` bawaan, yang kedaluwarsa begitu job
selesai.

### Rilis dan publish

Versi paket ditentukan CHANGELOG, bukan CI. Selama masih `0.x`, perubahan yang
memutus kompatibilitas menaikkan versi **minor**.

1. Di merge request rilis, ganti judul `## [Unreleased]` di
   [CHANGELOG paket](packages/design-kit-livewire/CHANGELOG.md) menjadi
   `## [x.y.z] - YYYY-MM-DD`, lalu tambahkan `## [Unreleased]` kosong di
   atasnya.
2. Merge `staging` ke `main`.
3. Job `package` memecah `packages/design-kit-livewire` dengan
   `git subtree split`, push hasilnya ke
   [repo paket](https://github.com/takumifahri/ceplok-ui-design-kit-livewire),
   lalu membuat tag `vx.y.z` bila belum ada.
4. Packagist membaca tag baru lewat webhook. Cek hasilnya:

   ```bash
   composer show ceplok-ui/design-kit-livewire --all --available
   ```

Bagian versi teratas yang belum punya tag akan di-tag di HEAD, apa pun isinya.
Jangan commit langsung ke repo paket: push CI tidak memakai `--force`, jadi
commit yang hanya ada di sana membuat push berikutnya ditolak. Rinciannya ada
di [packages/README.md](packages/README.md) dan
[HOWTO.md](packages/design-kit-livewire/HOWTO.md).

## FAQ

**Komponen tampil tanpa style.** Tambahkan baris `@source` di CSS aplikasi.
Tailwind 4 tidak memindai `vendor/`. Lihat
[Di aplikasi consumer](#di-aplikasi-consumer).

**Komponen interaktif tidak bereaksi, atau muncul error Alpine.** Pastikan
plugin kit didaftarkan sebelum `Livewire.start()`, dan Alpine tidak dimuat
dua kali. Livewire 4 sudah membawa Alpine.

**Muncul error tentang nilai prop yang tidak sah.** Nilainya tidak ada di
pilihan prop itu; pesan error menyebut pilihan yang sah. Ingat, atribut statis
selalu string: `dismissible="false"` berarti **true**. Tulis
`:dismissible="false"`.

**Fokus atau panel yang terbuka hilang setelah Livewire merender ulang.**
Jangan menaruh nilai yang berubah di ekspresi `x-data`, dan jangan membuat ID
kontrol acak. Aturannya ada di [AGENTS.md](AGENTS.md), bagian "Aturan
Livewire".

**Tes gagal karena manifest Vite tidak ditemukan.** Jalankan `npm run build`
sebelum `php artisan test`.

**Tes rute gagal padahal kodenya benar.** Bersihkan cache route dan config
dengan `php artisan optimize:clear`.

**`docker run` gagal karena database SQLite tidak ada.** Image dijalankan
tanpa env dari `compose.yaml`. Pakai `docker compose up --build`, yang
memaksa session, cache, dan queue tanpa database.

**Tag versi baru tidak muncul di Packagist.** Pastikan bagian `## [x.y.z]`
teratas CHANGELOG sudah ada di `main`, dan job "Publikasi paket" di tab
Actions berhasil.

**Apakah aplikasi consumer harus memakai PHP 8.5 atau Node.js 26?** Tidak.
Paket cukup PHP 8.2. PHP 8.5 dan Node.js 26 hanya untuk mengembangkan kit, CI,
dan image Docker.

**Bagaimana melaporkan kerentanan keamanan?** Hubungi maintainer proyek lewat
jalur internal. Jangan memublikasikan detail sensitif di issue umum.
