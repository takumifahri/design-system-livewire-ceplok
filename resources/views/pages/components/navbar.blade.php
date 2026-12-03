@php
    $docsDark = \App\Docs\Theme::dark();
    $brand = ['content' => new \Illuminate\Support\HtmlString('<span class="text-lg font-black">Ceplok</span>'), 'href' => '#', 'ariaLabel' => 'Ceplok'];
    $items = [
        ['type' => 'destination', 'id' => 'home', 'label' => 'Beranda', 'href' => '#beranda', 'current' => true],
        ['type' => 'destination', 'id' => 'profile', 'label' => 'Profil Instansi', 'href' => '#profil'],
        ['type' => 'disclosure', 'id' => 'services', 'label' => 'Layanan Digital', 'children' => [
            ['type' => 'destination', 'id' => 'service-catalog', 'label' => 'Katalog Layanan', 'href' => '#katalog'],
            ['type' => 'destination', 'id' => 'service-status', 'label' => 'Status Permohonan', 'href' => '#status'],
        ]],
        ['type' => 'destination', 'id' => 'information', 'label' => 'Informasi Publik', 'href' => '#informasi'],
    ];
    $search = ['placeholder' => 'Cari layanan'];
    $guestActions = ['signIn' => ['label' => 'Masuk', 'href' => '#masuk'], 'signUp' => ['label' => 'Daftar', 'href' => '#daftar']];
    $account = ['name' => 'User CEPLOK', 'items' => [
        ['type' => 'destination', 'id' => 'account-profile', 'label' => 'Profil', 'href' => '#profil-akun'],
        ['type' => 'action', 'id' => 'account-logout', 'label' => 'Keluar', 'tone' => 'danger', 'attributes' => ['x-on:click' => '']],
    ]];
    $sidebarUser = ['name' => 'Admin CEPLOK', 'profileLabel' => 'Administrator'];
    $hl = 'text-primary-500 dark:text-primary-400';
    $props = [
        ['navbar-type', '"front-office" | "back-office"', 'required', 'Menentukan jenis dan kontrak komposisi Navbar, bukan ukuran viewport.'],
        ['brand', 'array', 'required', 'Brand consumer. Pada BO desktop, Sidebar aplikasi yang merendernya.'],
        ['items', 'array', '[]', 'Navigasi Navbar desktop. Pada BO, Navbar otomatis menyajikannya di Drawer mobile.'],
        ['sidebar-items', 'array', '[]', 'Khusus BO: navigasi Sidebar aplikasi yang dipakai Navbar pada mobile. Sidebar desktop tetap dirender consumer.'],
        ['sidebar-user', 'array', 'null', 'Khusus BO: identitas dan aksi akun Sidebar yang digunakan kembali oleh Sidebar mobile.'],
        ['table-of-contents', 'array', 'null', 'Khusus BO: section TableOfContents collapsible berjudul On this page setelah separator di bagian terbawah Drawer mobile. TOC desktop tetap dirender consumer.'],
        ['search', 'array', 'null', 'Konfigurasi Search internal. Default FO: compact tanpa kategori/tombol; default BO: compact berkategori dan bertombol, dengan categories wajib.'],
        ['data-theme', '"light" | "dark"', 'null', 'Boundary tema eksplisit pada header. Meng-override dark-mode dan tema pembungkus, lalu menjadi tema efektif seluruh komponen internal.'],
        ['dark-mode', 'bool', 'null', 'Menggelapkan Navbar dan komponen internalnya, termasuk Search, Drawer, Sidebar mobile, dan TOC. Tanpa prop, Navbar mengikuti tema pembungkus.'],
        ['guest-actions', 'array', 'null', 'Hanya FO guest; tidak dapat dikombinasikan dengan account atau notification-trigger.'],
        ['account', 'array', 'null', 'Hanya FO authenticated; identitas tetap tampil tanpa menu ketika items tidak diisi, dan digunakan kembali oleh Sidebar mobile.'],
        ['notification-trigger', 'array', 'null', 'Konfigurasi tombol notifikasi bawaan. Pada BO independen dari identitas Sidebar.'],
        ['mobile-navigation-open', 'bool', 'false', 'State awal navigasi mobile ketika tidak diikat.'],
        ['wire:model / x-model', 'atribut', '—', 'Mengikat state navigasi mobile; padanan mobileNavigationOpen + onMobileNavigationOpenChange.'],
        ['open-change', 'event', '—', 'Dikirim saat navigasi mobile meminta perubahan state, dengan detail.open.'],
        ['class / …atribut', 'atribut HTML', '—', 'Class dan atribut tambahan diteruskan ke elemen header.'],
    ];
    $types = [
        ['NavbarBrand', 'array', '—', 'Brand wajib: content, tujuan href, dan nama aksesibel ariaLabel.'],
        ['NavbarDestination', 'array', '—', 'Item anchor type=destination; mendukung icon, current untuk aria-current, disabled, target, rel, dan attributes.'],
        ['NavbarDisclosure', 'array', '—', 'Grup satu tingkat type=disclosure dengan children berupa NavbarDestination.'],
        ['NavbarAccount', 'array', '—', 'Identitas akun FO; items opsional mengaktifkan menu. Avatar membuat inisial dari name, sedangkan initials hanya untuk override.'],
        ['NavbarAccountItem', 'array', '—', 'Destination atau action; keduanya mendukung tone default atau danger.'],
        ['NavbarGuestActions', 'array', '—', 'Aksi guest; signIn wajib dan signUp opsional. Setiap link berisi label, href, dan attributes opsional. Tampilan tombol ditentukan Navbar.'],
        ['NavbarNotificationTrigger', 'array', '—', 'Konfigurasi tombol Bell bawaan; consumer mengelola interaksi dan state panel.'],
        ['NavbarTableOfContents', 'array', '—', 'Data untuk TableOfContents di disclosure mobile; label bawaan On this page. Gunakan items dan href yang sama dengan TOC desktop.'],
        ['NavbarSearchConfig', 'array', '—', 'Konfigurasi Search FO. Navbar memberi default platform compact, show-button false, dan tema efektif Navbar.'],
        ['NavbarBackOfficeSearchConfig', 'array', '—', 'Konfigurasi Search BO dengan categories wajib. Defaultnya compact, show-button true, dan tema efektif Navbar.'],
        ['SidebarItem', 'array', '—', 'Data navigasi Sidebar BO yang dimiliki layout consumer dan dipakai Navbar pada mobile.'],
    ];
@endphp

<x-docs.layout title="Navbar">
    <x-docs.page
        eyebrow="Components · Navbar"
        title="Navbar"
        description="Header navigasi global yang menyatukan brand, navigasi utama, pencarian, notifikasi, dan akses akun dalam komposisi Front Office atau Back Office yang responsif."
        :toc="[
            'navbar' => 'Navbar',
            'navbar-type' => 'Jenis Navbar',
            'identity-account' => 'Identity & Account',
            'navigation' => 'Navigation & Disclosure',
            'slots' => 'Search & consumer slots',
            'responsive' => 'Responsive behavior',
            'dark-mode' => 'Dark mode',
            'playground' => 'Playground',
            'penggunaan' => 'Penggunaan',
            'livewire' => 'Livewire',
            'properties' => 'Properties',
        ]"
    >
        <x-docs.section id="navbar" title="Navbar">
            <x-docs.lead>
                Navbar menyatukan brand, navigasi utama, pencarian, notifikasi, dan akses akun dalam header
                yang responsif. Consumer memasok data serta menangani navigasi, pencarian, dan aksi pengguna.
            </x-docs.lead>
            <x-docs.navbar-frame title="Front Office" :src="route('previews.navbar', ['dark' => (int) $docsDark])" :dark="$docsDark" loading="eager" />
            <x-docs.code>
                @verbatim
                <x-ceplok::navbar⟨ dark-mode⟩
                    ⟦navbar-type⟧="front-office"
                    :brand="$brand"
                    :items="$items"
                    :search="$search"
                    :guest-actions="$guestActions"
                />
                @endverbatim
            </x-docs.code>
        </x-docs.section>

        <x-docs.section id="navbar-type" title="Jenis Navbar">
            <x-docs.lead>
                Gunakan Front Office untuk halaman publik dan Back Office untuk aplikasi yang memiliki Sidebar.
                Pada Back Office, items mengisi Navbar desktop dan Drawer navigasi mobile; sidebarItems serta
                sidebarUser digunakan kembali dari Sidebar aplikasi.
            </x-docs.lead>
            <div class="space-y-8">
                <x-docs.navbar-frame title="Front Office" :src="route('previews.navbar', ['dark' => (int) $docsDark])" :dark="$docsDark" />
                <x-docs.navbar-frame title="Back Office" :src="route('previews.navbar', ['navbar-type' => 'back-office', 'identity' => 'authenticated', 'notification' => 1, 'dark' => (int) $docsDark])" :width="1184" :dark="$docsDark" />
                <x-docs.code :mark="['navbar-type', 'dark-mode']">@verbatim<x-ceplok::navbar
    navbar-type="back-office"
    :brand="$brand"
    :items="$navbarItems"
    :sidebar-items="$sidebarItems"
    :sidebar-user="$sidebarUser"
    :search="$search"
    :notification-trigger="$notificationTrigger"
    ⟨dark-mode⟩
/>@endverbatim</x-docs.code>
            </div>
        </x-docs.section>

        <x-docs.section id="identity-account" title="Identity & Account">
            <x-docs.lead>
                Pada Front Office, gunakan guestActions untuk pengunjung atau account untuk pengguna yang sudah
                masuk. Pada Back Office, identitas dan aksi akun berasal dari sidebarUser. Consumer memasok isi
                dan handler; Navbar menentukan tampilan tombolnya.
            </x-docs.lead>
            <div class="space-y-8">
                <div class="space-y-4"><x-docs.navbar-frame title="FO guest" :src="route('previews.navbar', ['identity' => 'guest', 'dark' => (int) $docsDark])" :dark="$docsDark" /><x-docs.code :mark="[':guest-actions', 'dark-mode']">@verbatim<x-ceplok::navbar
    navbar-type="front-office"
    :brand="$brand"
    :items="$items"
    :search="$search"
    :guest-actions="$guestActions"
    ⟨dark-mode⟩
/>@endverbatim</x-docs.code></div>
                <div class="space-y-4"><x-docs.navbar-frame title="FO authenticated" :src="route('previews.navbar', ['identity' => 'authenticated', 'notification' => 0, 'dark' => (int) $docsDark])" :dark="$docsDark" /><x-docs.code :mark="[':account', 'dark-mode']">@verbatim<x-ceplok::navbar
    navbar-type="front-office"
    :brand="$brand"
    :items="$items"
    :search="$search"
    :account="$account"
    ⟨dark-mode⟩
/>@endverbatim</x-docs.code></div>
            </div>
        </x-docs.section>

        <x-docs.section id="navigation" title="Navigation & Disclosure">
            <x-docs.lead>
                Gunakan destination untuk tautan dan disclosure untuk submenu. Tandai halaman aktif dengan
                current dan nonaktifkan item dengan disabled. Item yang tidak muat dipindahkan ke Lainnya.
                Navbar menangani pembukaan panel, Escape, dan pemulihan fokus; consumer tetap menangani
                perpindahan halaman serta state aktif.
            </x-docs.lead>
            <div class="space-y-8">
                <div class="space-y-4"><x-docs.navbar-frame title="Destination" :src="route('previews.navbar', ['identity' => 'authenticated', 'disclosure' => 0, 'dark' => (int) $docsDark])" :dark="$docsDark" /><x-docs.code mark="type">@verbatim[
    'type' => 'destination',
    'id' => 'home',
    'label' => 'Beranda',
    'href' => '/beranda',
]@endverbatim</x-docs.code></div>
                <div class="space-y-4"><x-docs.navbar-frame title="Disclosure" :src="route('previews.navbar', ['identity' => 'authenticated', 'disclosure' => 1, 'dark' => (int) $docsDark])" :dark="$docsDark" /><x-docs.code :mark="['type', 'children']">@verbatim[
    'type' => 'disclosure',
    'id' => 'services',
    'label' => 'Layanan Digital',
    'children' => $destinations,
]@endverbatim</x-docs.code></div>
                <div class="space-y-4"><x-docs.navbar-frame title="Disabled" :src="route('previews.navbar', ['identity' => 'authenticated', 'disclosure' => 0, 'disabled' => 1, 'dark' => (int) $docsDark])" :dark="$docsDark" /><x-docs.code mark="disabled">@verbatim[
    'type' => 'destination',
    'id' => 'information',
    'label' => 'Informasi Publik',
    'href' => '/informasi-publik',
    'disabled' => true,
]@endverbatim</x-docs.code></div>
            </div>
        </x-docs.section>

        <x-docs.section id="slots" title="Search & consumer slots">
            <x-docs.lead>
                Gunakan search untuk pencarian dan notificationTrigger untuk notifikasi. Search Back Office dapat
                memakai kategori dari sidebarItems atau daftar khusus. tableOfContents menambahkan daftar isi ke
                navigasi mobile Back Office.
            </x-docs.lead>
            <div class="space-y-8">
                <div class="space-y-4">
                    <x-docs.navbar-frame title="Front Office Search & notification" :src="route('previews.navbar', ['identity' => 'authenticated', 'notification' => 1, 'dark' => (int) $docsDark])" :dark="$docsDark" />
                    <x-docs.code :mark="[':search', ':notification-trigger', 'dark-mode']">@verbatim<x-ceplok::navbar
    navbar-type="front-office"
    :brand="$brand"
    :items="$items"
    :search="$search"
    :account="$account"
    :notification-trigger="$notificationTrigger"
    ⟨dark-mode⟩
/>@endverbatim</x-docs.code>
                </div>
                <div class="space-y-4">
                    <x-docs.navbar-frame title="Back Office categorized Search" :src="route('previews.navbar', ['navbar-type' => 'back-office', 'identity' => 'authenticated', 'dark' => (int) $docsDark])" :width="1184" :dark="$docsDark" />
                    <x-docs.code :mark="['categories', 'categoryPlaceholder', ':search', 'dark-mode']">@verbatim@php
$searchCategories = collect($sidebarItems)
    ->map(fn ($item) => [
        'value' => $item['id'] ?? $item['label'],
        'label' => $item['label'],
    ])->all();
@endphp

<x-ceplok::navbar
    navbar-type="back-office"
    :brand="$brand"
    :items="$navbarItems"
    :search="['categories' => $searchCategories, 'categoryPlaceholder' => 'Kategori']"
    ⟨dark-mode⟩
/>@endverbatim</x-docs.code>
                </div>
            </div>
        </x-docs.section>

        <x-docs.section id="responsive" title="Responsive behavior">
            <x-docs.lead>
                Navbar menyesuaikan susunan berdasarkan lebar viewport. Pada Back Office mobile, sidebarItems dan
                sidebarUser tampil di Sidebar, sedangkan items dan tableOfContents tampil di Drawer navigasi.
                Sidebar dan daftar isi desktop tetap dirender oleh consumer.
            </x-docs.lead>
            <div class="grid gap-5 lg:grid-cols-2">
                <div class="space-y-4">
                    <x-docs.navbar-frame title="FO mobile · 440px" :src="route('previews.navbar', ['identity' => 'authenticated', 'dark' => (int) $docsDark])" :width="440" :height="140" :dark="$docsDark" />
                    <x-docs.code :mark="['navbar-type', 'dark-mode']">@verbatim<x-ceplok::navbar
    navbar-type="front-office"
    :brand="$brand"
    :items="$items"
    :search="$search"
    :account="$account"
    ⟨dark-mode⟩
/>@endverbatim</x-docs.code>
                </div>
                <div class="space-y-4">
                    <x-docs.navbar-frame title="BO mobile · 440px" :src="route('previews.navbar', ['navbar-type' => 'back-office', 'identity' => 'authenticated', 'dark' => (int) $docsDark])" :width="440" :height="140" :dark="$docsDark" />
                    <x-docs.code :mark="['navbar-type', 'dark-mode']">@verbatim<x-ceplok::navbar
    navbar-type="back-office"
    :brand="$brand"
    :items="$navbarItems"
    :sidebar-items="$sidebarItems"
    :sidebar-user="$sidebarUser"
    :table-of-contents="$tableOfContents"
    :search="$searchWithSidebarCategories"
    ⟨dark-mode⟩
/>@endverbatim</x-docs.code>
                </div>
            </div>
        </x-docs.section>

        <x-docs.section id="dark-mode" title="Dark mode">
            <x-docs.lead>
                Gunakan <span class="{{ $hl }}">dark-mode</span> untuk menerapkan tampilan gelap pada Navbar dan
                komponen internalnya. Tanpa prop ini, Navbar mengikuti tema dari elemen pembungkus.
            </x-docs.lead>
            <div class="space-y-8">
                <div class="space-y-8">
                    <x-docs.navbar-frame title="FO desktop Dark" :src="route('previews.navbar', ['dark' => 1])" dark />
                    <div class="space-y-4"><x-docs.navbar-frame title="BO desktop Dark" :src="route('previews.navbar', ['navbar-type' => 'back-office', 'identity' => 'authenticated', 'notification' => 1, 'dark' => 1])" :width="1184" dark /><x-docs.code :mark="['dark-mode']">@verbatim<x-ceplok::navbar navbar-type="back-office" :brand="$brand" :items="$items" :notification-trigger="$notificationTrigger" dark-mode />@endverbatim</x-docs.code></div>
                </div>
                <div class="grid gap-5 lg:grid-cols-2">
                    <x-docs.navbar-frame title="FO mobile Dark" :src="route('previews.navbar', ['identity' => 'authenticated', 'dark' => 1])" :width="440" :height="140" dark />
                    <x-docs.navbar-frame title="BO mobile Dark" :src="route('previews.navbar', ['navbar-type' => 'back-office', 'identity' => 'authenticated', 'notification' => 1, 'dark' => 1])" :width="440" :height="140" dark />
                </div>
            </div>
        </x-docs.section>

        <livewire:playground.navbar :dark="$docsDark" />

        <x-docs.section id="livewire" title="Livewire">
            <x-docs.lead>
                Pasang <span class="{{ $hl }}">wire:click</span> melalui kunci
                <span class="{{ $hl }}">attributes</span> pada destination agar aksi tetap dimiliki consumer.
                Navbar mempertahankan anchor, tujuan, serta perilaku responsifnya; Livewire hanya menangani
                aksi server yang dipasok. Untuk status Sidebar mobile, gunakan
                <span class="{{ $hl }}">wire:model.live</span> pada Navbar.
            </x-docs.lead>
            <x-docs.navbar-frame
                title="Aksi navigasi desktop · 1440px"
                :src="route('previews.navbar', ['livewire' => 1, 'dark' => (int) $docsDark])"
                :width="1440"
                :height="150"
                :dark="$docsDark"
            />
            <x-docs.code mark="'attributes'">@verbatim@php
$navbarItems = [
    [
        'id' => 'home',
        'type' => 'destination',
        'label' => 'Beranda',
        'href' => '#beranda',
        'attributes' => ['wire:click' => "pilih('Beranda')"],
    ],
    [
        'id' => 'services',
        'type' => 'destination',
        'label' => 'Layanan',
        'href' => '#layanan',
        'attributes' => ['wire:click' => "pilih('Layanan')"],
    ],
];
@endphp

<x-ceplok::navbar
    navbar-type="front-office"
    :brand="$brand"
    :items="$navbarItems"
    :search="$search"
    :guest-actions="$guestActions"
/>
@endverbatim</x-docs.code>
        </x-docs.section>

        <x-docs.section id="properties" title="Properties">
            <x-docs.lead>Daftar prop, tipe, dan nilai bawaan berdasarkan jenis Navbar. Tabel kedua merangkum bentuk data yang dipasok consumer.</x-docs.lead>
            <div class="space-y-8">
                <div><h3 class="mb-3 text-heading-4 font-bold text-content dark:text-white">NavbarProps</h3><x-docs.props-table :rows="$props" min-width="54rem" /></div>
                <div><h3 class="mb-3 text-heading-4 font-bold text-content dark:text-white">Supporting types</h3><x-docs.props-table :rows="$types" min-width="54rem" /></div>
            </div>
        </x-docs.section>
    </x-docs.page>
</x-docs.layout>
