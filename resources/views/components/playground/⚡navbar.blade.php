<?php

use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    public bool $dark = false;

    public string $platform = 'front-office';

    public string $identity = 'guest';

    public int $menuCount = 4;

    public int|string $viewportWidth = 1440;

    public int|string $viewportHeight = 220;

    public bool $disclosure = true;

    public bool $search = true;

    public bool $disabled = false;

    public bool $icons = true;

    public bool $notification = false;

    public function updatedIdentity(string $identity): void
    {
        if ($identity !== 'authenticated') {
            $this->notification = false;
        }
    }

    public function updatedPlatform(string $platform): void
    {
        if ($platform === 'front-office' && $this->identity !== 'authenticated') {
            $this->notification = false;
        }
    }

    public function updatedViewportWidth(int|string $width): void
    {
        $this->viewportWidth = max(320, min(2560, (int) $width));
    }

    public function updatedViewportHeight(int|string $height): void
    {
        $this->viewportHeight = max(94, min(1200, (int) $height));
    }

    /** @return list<array<string, mixed>> */
    #[Computed]
    public function items(): array
    {
        $items = [
            ['type' => 'destination', 'id' => 'home', 'label' => 'Beranda', 'href' => '#beranda', 'current' => true],
            ['type' => 'destination', 'id' => 'profile', 'label' => 'Profil Instansi', 'href' => '#profil'],
            $this->disclosure
                ? ['type' => 'disclosure', 'id' => 'services', 'label' => 'Layanan Digital', 'children' => [
                    ['type' => 'destination', 'id' => 'service-catalog', 'label' => 'Katalog Layanan', 'href' => '#katalog'],
                    ['type' => 'destination', 'id' => 'service-status', 'label' => 'Status Permohonan', 'href' => '#status'],
                ]]
                : ['type' => 'destination', 'id' => 'services', 'label' => 'Layanan Digital', 'href' => '#layanan'],
            ['type' => 'destination', 'id' => 'information', 'label' => 'Informasi Publik', 'href' => '#informasi', 'disabled' => $this->disabled],
            ['type' => 'destination', 'id' => 'complaints', 'label' => 'Pengaduan Masyarakat', 'href' => '#pengaduan'],
            ['type' => 'destination', 'id' => 'transparency', 'label' => 'Transparansi dan Akuntabilitas', 'href' => '#transparansi'],
            ['type' => 'disclosure', 'id' => 'regulations', 'label' => 'Regulasi dan Kebijakan', 'children' => [
                ['type' => 'destination', 'id' => 'local-regulations', 'label' => 'Peraturan Daerah', 'href' => '#peraturan-daerah'],
                ['type' => 'destination', 'id' => 'public-policy', 'label' => 'Dokumen Kebijakan Publik', 'href' => '#kebijakan-publik'],
            ]],
            ['type' => 'destination', 'id' => 'help', 'label' => 'Pusat Bantuan', 'href' => '#bantuan'],
            ['type' => 'destination', 'id' => 'statistics', 'label' => 'Statistik Pelayanan Publik', 'href' => '#statistik'],
            ['type' => 'destination', 'id' => 'integrated-information', 'label' => 'Informasi Pelayanan Publik Terpadu', 'href' => '#informasi-terpadu'],
        ];

        return array_slice($items, 0, $this->menuCount);
    }

    #[Computed]
    public function usage(): string
    {
        $itemLines = [];
        foreach ($this->items as $index => $item) {
            $icon = $this->icons ? ", '⟦icon⟧' => svg('".($index % 2 ? 'ceplok-o-info-circle' : 'ceplok-o-home')."')" : '';
            if ($item['type'] === 'disclosure') {
                $children = array_map(
                    fn (array $child) => "        ['⟦type⟧' => 'destination', '⟦id⟧' => '{$child['id']}', '⟦label⟧' => '{$child['label']}', '⟦href⟧' => '{$child['href']}'],",
                    $item['children'],
                );
                $itemLines[] = "    ['⟦type⟧' => 'disclosure', '⟦id⟧' => '{$item['id']}', '⟦label⟧' => '{$item['label']}'{$icon}, '⟦children⟧' => [\n".implode("\n", $children)."\n    ]],";

                continue;
            }

            $disabled = ! empty($item['disabled']) ? ", '⟦disabled⟧' => true" : '';
            $itemLines[] = "    ['⟦type⟧' => 'destination', '⟦id⟧' => '{$item['id']}', '⟦label⟧' => '{$item['label']}', '⟦href⟧' => '{$item['href']}'{$icon}{$disabled}],";
        }

        $itemsVariable = $this->platform === 'back-office' ? 'navbarItems' : 'items';
        $backOfficeDefinitions = $this->platform === 'back-office' ? "\$sidebarItems = [\n    ['id' => 'dashboard', 'label' => 'Dasbor', 'href' => '/admin'],\n    ['id' => 'submissions', 'label' => 'Pengajuan', 'href' => '/admin/pengajuan'],\n    ['id' => 'applicants', 'label' => 'Pemohon', 'href' => '/admin/pemohon'],\n    ['id' => 'settings', 'label' => 'Pengaturan', 'href' => '/admin/pengaturan'],\n];\n\$sidebarUser = ['⟦name⟧' => 'Admin CEPLOK', 'profileLabel' => 'Administrator'];\n\$tocItems = [\n    ['id' => 'ringkasan', 'label' => 'Ringkasan'],\n    ['id' => 'penggunaan', 'label' => 'Penggunaan'],\n    ['id' => 'properties', 'label' => 'Properties'],\n];\n\$tableOfContents = ['⟦items⟧' => \$tocItems];" : null;
        $definitions = [
            "@php\nuse Illuminate\\Support\\HtmlString;\n\n\$brand = [\n    '⟦content⟧' => new HtmlString('<span>CEPLOK</span>'),\n    '⟦href⟧' => '/',\n    '⟦ariaLabel⟧' => 'CEPLOK — Beranda',\n];\n\n\${$itemsVariable} = [\n".implode("\n", $itemLines)."\n];",
            $backOfficeDefinitions,
            $this->search ? ($this->platform === 'back-office'
                ? "\$searchCategories = collect(\$sidebarItems)->map(fn (\$item) => [\n    'value' => \$item['id'] ?? \$item['label'],\n    'label' => \$item['label'],\n])->all();\n\n\$search = ['⟦categories⟧' => \$searchCategories, '⟦categoryPlaceholder⟧' => 'Kategori'];"
                : "\$search = ['⟦aria-label⟧' => 'Cari dokumentasi', 'placeholder' => 'Cari dokumentasi ...'];") : null,
            $this->platform === 'front-office' && $this->identity === 'guest' ? "\$guestActions = [\n    'signIn' => ['label' => 'Masuk', 'href' => '/masuk'],\n    'signUp' => ['label' => 'Daftar', 'href' => '/daftar'],\n];" : null,
            $this->platform === 'front-office' && $this->identity === 'authenticated' ? "\$account = [\n    '⟦name⟧' => 'User CEPLOK',\n    '⟦items⟧' => [\n        ['type' => 'destination', 'id' => 'profile', 'label' => 'Profil', 'href' => '/profil'],\n        ['type' => 'action', 'id' => 'logout', 'label' => 'Keluar', 'tone' => 'danger', 'attributes' => ['wire:click' => 'logout']],\n    ],\n];" : null,
            $this->notification ? "\$notificationTrigger = ['⟦ariaLabel⟧' => 'Buka notifikasi', 'attributes' => ['wire:click' => 'bukaNotifikasi']];" : null,
            '@endphp',
        ];

        $component = [
            '<x-ceplok::navbar',
            '    ⟦navbar-type⟧="'.$this->platform.'"',
            $this->dark ? '    ⟦dark-mode⟧' : null,
            '    ⟦:brand⟧="$brand"',
            '    ⟦:items⟧="$'.$itemsVariable.'"',
            $this->search ? '    ⟦:search⟧="$search"' : null,
            $this->platform === 'front-office' && $this->identity === 'guest' ? '    ⟦:guest-actions⟧="$guestActions"' : null,
            $this->platform === 'front-office' && $this->identity === 'authenticated' ? '    ⟦:account⟧="$account"' : null,
            $this->platform === 'back-office' ? '    ⟦:sidebar-items⟧="$sidebarItems"' : null,
            $this->platform === 'back-office' ? '    ⟦:sidebar-user⟧="$sidebarUser"' : null,
            $this->platform === 'back-office' ? '    ⟦:table-of-contents⟧="$tableOfContents"' : null,
            $this->notification ? '    ⟦:notification-trigger⟧="$notificationTrigger"' : null,
            '/>',
        ];

        return implode("\n\n", array_filter($definitions))."\n\n".implode("\n", array_filter($component));
    }

    #[Computed]
    public function previewUrl(): string
    {
        return route('previews.navbar', [
            'navbar-type' => $this->platform,
            'identity' => $this->identity,
            'items' => $this->menuCount,
            'disclosure' => (int) $this->disclosure,
            'search' => (int) $this->search,
            'disabled' => (int) $this->disabled,
            'notification' => (int) $this->notification,
            'icons' => (int) $this->icons,
            'dark' => (int) $this->dark,
        ]);
    }
};
?>

@php
    $brand = ['content' => new \Illuminate\Support\HtmlString('<span class="text-lg font-black">Ceplok</span>'), 'href' => '#', 'ariaLabel' => 'Ceplok'];
    $searchConfig = $search
        ? array_filter([
            'placeholder' => 'Cari layanan',
            'categories' => $platform === 'back-office' ? [['value' => 'all', 'label' => 'Semua']] : null,
        ])
        : null;
    $guestActions = ['signIn' => ['label' => 'Masuk', 'href' => '#masuk'], 'signUp' => ['label' => 'Daftar', 'href' => '#daftar']];
    $account = ['name' => 'User CEPLOK', 'items' => [
        ['type' => 'destination', 'id' => 'account-profile', 'label' => 'Profil', 'href' => '#profil-akun'],
        ['type' => 'action', 'id' => 'account-logout', 'label' => 'Keluar', 'tone' => 'danger', 'attributes' => ['x-on:click' => '']],
    ]];
    $sidebarItems = [
        ['id' => 'dashboard', 'label' => 'Dasbor', 'href' => '/admin'],
        ['id' => 'submissions', 'label' => 'Pengajuan', 'href' => '/admin/pengajuan'],
        ['id' => 'applicants', 'label' => 'Pemohon', 'href' => '/admin/pemohon'],
        ['id' => 'settings', 'label' => 'Pengaturan', 'href' => '/admin/pengaturan'],
    ];
    $sidebarUser = ['name' => 'Admin CEPLOK', 'profileLabel' => 'Administrator'];
    $notificationTrigger = $notification ? ['ariaLabel' => 'Buka notifikasi'] : null;
@endphp

<div class="space-y-16">
<x-docs.section id="playground" title="Playground">
    <x-docs.lead>
        Ubah jenis Navbar, identitas, navigasi, dan ukuran viewport untuk melihat hasilnya.
    </x-docs.lead>
    <x-docs.navbar-frame
        wire:key="navbar-preview-{{ $platform }}-{{ $identity }}-{{ $menuCount }}-{{ $viewportWidth }}-{{ $viewportHeight }}-{{ (int) $disclosure }}-{{ (int) $search }}-{{ (int) $disabled }}-{{ (int) $icons }}-{{ (int) $notification }}-{{ (int) $dark }}"
        :src="$this->previewUrl"
        :width="$viewportWidth"
        :height="$viewportHeight"
        :dark="$dark"
        centered
        loading="eager"
    />

    <x-docs.controls>
        <x-docs.control label="Tampilan"><x-docs.segmented label="Pilih tampilan" model="dark" :value="$dark" :options="[['value' => false, 'label' => 'Light'], ['value' => true, 'label' => 'Dark']]" /></x-docs.control>
        <x-docs.control label="Jenis Navbar"><x-docs.segmented label="Pilih jenis Navbar" model="platform" :value="$platform" :options="[['value' => 'front-office', 'label' => 'Front Office'], ['value' => 'back-office', 'label' => 'Back Office']]" /></x-docs.control>
        @if ($platform === 'front-office')
            <x-docs.control label="Identity"><x-docs.segmented label="Pilih identity" model="identity" :value="$identity" :options="[['value' => 'guest', 'label' => 'Guest'], ['value' => 'authenticated', 'label' => 'Authenticated'], ['value' => 'none', 'label' => 'No actions']]" /></x-docs.control>
        @endif
        <x-docs.control label="Viewport">
            <div class="space-y-3">
                <x-docs.segmented label="Pilih viewport" model="viewportWidth" :value="$viewportWidth" wrap :options="collect([375, 412, 440, 768, 1024, 1280, 1440])->map(fn ($width) => ['value' => $width, 'label' => $width.'px'])->all()" />
                <div class="flex flex-wrap gap-3">
                    <label class="grid w-40 gap-1 text-sm font-medium text-content dark:text-gray-100">
                        Lebar custom
                        <input type="number" min="320" max="2560" wire:model.live.blur="viewportWidth" class="h-9 rounded-lg border border-border bg-surface px-3 text-content focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100" />
                    </label>
                    <label class="grid w-40 gap-1 text-sm font-medium text-content dark:text-gray-100">
                        Tinggi custom
                        <input type="number" min="94" max="1200" wire:model.live.blur="viewportHeight" class="h-9 rounded-lg border border-border bg-surface px-3 text-content focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100" />
                    </label>
                </div>
            </div>
        </x-docs.control>
        <x-docs.control label="Jumlah menu"><x-docs.segmented label="Pilih jumlah menu" model="menuCount" :value="$menuCount" wrap :options="collect(range(2, 10))->map(fn ($count) => ['value' => $count, 'label' => $count.' items'])->all()" /></x-docs.control>
        <x-docs.control label="Disclosure"><x-docs.segmented label="Tampilkan disclosure" model="disclosure" :value="$disclosure" :options="[['value' => true, 'label' => 'Ada'], ['value' => false, 'label' => 'Tidak Ada']]" /></x-docs.control>
        <x-docs.control label="Search"><x-docs.segmented label="Tampilkan search" model="search" :value="$search" :options="[['value' => true, 'label' => 'Ada'], ['value' => false, 'label' => 'Tidak Ada']]" /></x-docs.control>
        <x-docs.control label="Disabled item"><x-docs.segmented label="Tampilkan disabled item" model="disabled" :value="$disabled" :options="[['value' => true, 'label' => 'Ada'], ['value' => false, 'label' => 'Tidak Ada']]" /></x-docs.control>
        @if ($platform === 'back-office' || $identity === 'authenticated')
            <x-docs.control label="Notification"><x-docs.segmented label="Tampilkan notification" model="notification" :value="$notification" :options="[['value' => true, 'label' => 'Ada'], ['value' => false, 'label' => 'Tidak Ada']]" /></x-docs.control>
        @endif
    </x-docs.controls>
</x-docs.section>

<x-docs.section id="penggunaan" title="Penggunaan">
    <x-docs.lead>Blok ini mengikuti kontrol di Playground. Prop yang nilainya masih bawaan sengaja tidak ditulis.</x-docs.lead>
    <x-docs.code :code="$this->usage" flush />
</x-docs.section>
</div>
