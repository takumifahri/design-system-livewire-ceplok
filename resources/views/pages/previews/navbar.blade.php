@php
    $navbarType = request('navbar-type') === 'back-office' ? 'back-office' : 'front-office';
    $identity = in_array(request('identity'), ['authenticated', 'none'], true) ? request('identity') : 'guest';
    $dark = request()->boolean('dark');
    $searchEnabled = ! request()->has('search') || request()->boolean('search');
    $disclosure = ! request()->has('disclosure') || request()->boolean('disclosure');
    $disabled = request()->boolean('disabled');
    $notification = request()->boolean('notification');
    $icons = ! request()->has('icons') || request()->boolean('icons');
    $font = in_array(request('font'), ['alt', 'alt2'], true) ? request('font') : 'sans';
    $fontToken = $font === 'alt2' ? '--font-alt-2' : '--font-alt';
    $count = max(2, min(10, (int) request('items', 4)));
    $brand = [
        'content' => new \Illuminate\Support\HtmlString($navbarType === 'back-office'
            ? '<span class="flex size-9 items-center justify-center"><img src="/images/ceplok.svg" alt="" class="size-7 shrink-0 object-contain lg:size-9"></span>'
            : '<span class="flex h-9 w-[114px] items-center gap-2 text-sm font-black tracking-wide lg:h-[46px] lg:w-36 lg:text-base"><img src="/images/ceplok.svg" alt="" class="size-7 shrink-0 object-contain lg:size-9"><span>CEPLOK</span></span>'),
        'href' => '#',
        'ariaLabel' => 'CEPLOK — Beranda',
    ];
    $items = [
        ['type' => 'destination', 'id' => 'home', 'label' => 'Beranda', 'href' => '#beranda', 'current' => true, 'icon' => $icons ? svg('ceplok-o-home') : null],
        $disclosure
            ? ['type' => 'disclosure', 'id' => 'services', 'label' => 'Layanan Digital', 'children' => [
                ['type' => 'destination', 'id' => 'service-catalog', 'label' => 'Katalog Layanan', 'href' => '#katalog'],
                ['type' => 'destination', 'id' => 'service-status', 'label' => 'Status Permohonan', 'href' => '#status'],
            ]]
            : ['type' => 'destination', 'id' => 'services', 'label' => 'Layanan Digital', 'href' => '#layanan', 'icon' => $icons ? svg('ceplok-o-info-circle') : null],
        ['type' => 'destination', 'id' => 'profile', 'label' => 'Profil Instansi', 'href' => '#profil', 'icon' => $icons ? svg('ceplok-o-home') : null],
        ['type' => 'destination', 'id' => 'information', 'label' => 'Informasi Publik', 'href' => '#informasi', 'disabled' => $disabled, 'icon' => $icons ? svg('ceplok-o-info-circle') : null],
        ['type' => 'disclosure', 'id' => 'regulations', 'label' => 'Regulasi dan Kebijakan', 'children' => [
            ['type' => 'destination', 'id' => 'local-regulations', 'label' => 'Peraturan Daerah', 'href' => '#peraturan-daerah'],
            ['type' => 'destination', 'id' => 'public-policy', 'label' => 'Dokumen Kebijakan Publik', 'href' => '#kebijakan-publik'],
        ]],
        ['type' => 'destination', 'id' => 'complaints', 'label' => 'Pengaduan Masyarakat', 'href' => '#pengaduan'],
        ['type' => 'destination', 'id' => 'transparency', 'label' => 'Transparansi dan Akuntabilitas Penyelenggaraan Pemerintahan', 'href' => '#transparansi'],
        ['type' => 'disclosure', 'id' => 'help', 'label' => 'Pusat Bantuan', 'children' => [
            ['type' => 'destination', 'id' => 'faq', 'label' => 'Pertanyaan yang Sering Diajukan', 'href' => '#pertanyaan'],
            ['type' => 'destination', 'id' => 'contact', 'label' => 'Hubungi Petugas Layanan', 'href' => '#hubungi'],
        ]],
        ['type' => 'destination', 'id' => 'statistics', 'label' => 'Statistik dan Data Pelayanan Publik Daerah', 'href' => '#statistik'],
        ['type' => 'destination', 'id' => 'integrated-information', 'label' => 'Informasi dan Dokumentasi Pelayanan Publik Terpadu Nasional', 'href' => '#informasi-terpadu'],
    ];
    $items = array_slice($items, 0, $count);
    $searchCategories = [
        ['value' => 'dashboard', 'label' => 'Dasbor'],
        ['value' => 'submissions', 'label' => 'Pengajuan'],
        ['value' => 'applicants', 'label' => 'Pemohon'],
        ['value' => 'settings', 'label' => 'Pengaturan'],
    ];
    $search = $searchEnabled ? array_filter([
        'placeholder' => 'Cari dokumentasi ...',
        'categories' => $navbarType === 'back-office' ? $searchCategories : null,
        'categoryPlaceholder' => $navbarType === 'back-office' ? 'Kategori' : null,
    ]) : null;
    $guestActions = $navbarType === 'front-office' && $identity === 'guest'
        ? ['signIn' => ['label' => 'Masuk', 'href' => '#masuk'], 'signUp' => ['label' => 'Daftar', 'href' => '#daftar']]
        : null;
    $account = $navbarType === 'front-office' && $identity === 'authenticated'
        ? ['name' => 'User CEPLOK', 'items' => [
            ['type' => 'destination', 'id' => 'account-profile', 'label' => 'Profil', 'href' => '#profil-akun'],
            ['type' => 'action', 'id' => 'account-logout', 'label' => 'Keluar', 'tone' => 'danger', 'attributes' => ['x-on:click' => '']],
        ]]
        : null;
    $sidebarItems = [
        ['id' => 'dashboard', 'label' => 'Dasbor', 'href' => '/admin', 'icon' => svg('ceplok-o-home')],
        ['id' => 'submissions', 'label' => 'Pengajuan', 'href' => '/admin/pengajuan', 'icon' => svg('ceplok-o-info-circle')],
        ['id' => 'applicants', 'label' => 'Pemohon', 'href' => '/admin/pemohon', 'icon' => svg('ceplok-o-home')],
        ['id' => 'settings', 'label' => 'Pengaturan', 'href' => '/admin/pengaturan', 'icon' => svg('ceplok-o-info-circle')],
    ];
    $sidebarUser = ['name' => 'Admin CEPLOK', 'profileLabel' => 'Administrator'];
@endphp

<!DOCTYPE html>
<html lang="id" @if ($dark) data-docs-theme="dark" @endif>
    <x-docs.head title="Navbar preview" />
    <body
        class="m-0 overflow-hidden bg-gray-50 dark:bg-gray-900"
        @if ($font !== 'sans') style="--font-sans: var({{ $fontToken }});" @endif
    >
        @if (request()->boolean('livewire'))
            <livewire:playground.navbar-livewire :dark="$dark" />
        @else
            <x-ceplok::navbar
                :navbar-type="$navbarType"
                :brand="$brand"
                :items="$items"
                :search="$search"
                :account="$account"
                :guest-actions="$guestActions"
                :notification-trigger="$notification && ($navbarType === 'back-office' || $account) ? ['ariaLabel' => 'Buka notifikasi'] : null"
                :sidebar-items="$navbarType === 'back-office' ? $sidebarItems : []"
                :sidebar-user="$navbarType === 'back-office' ? $sidebarUser : null"
                :table-of-contents="$navbarType === 'back-office' ? ['items' => [['id' => 'ringkasan', 'label' => 'Ringkasan'], ['id' => 'penggunaan', 'label' => 'Penggunaan'], ['id' => 'properties', 'label' => 'Properties']]] : null"
                :dark-mode="$dark"
            />
        @endif
        @livewireScriptConfig
    </body>
</html>
