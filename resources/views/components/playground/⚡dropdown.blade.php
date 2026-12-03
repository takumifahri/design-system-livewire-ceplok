<?php

use Livewire\Attributes\Computed;
use Livewire\Component;

/*
 * `wire:key` Dropdown memuat mode, contoh, dan `align` karena ketiganya
 * mengubah konfigurasi Alpine atau bentuk panel (menu atau daftar pilihan).
 */
new class extends Component
{
    /** `action` atau `selection`. */
    public string $mode = 'action';

    /** `actions`, `icons`, `radio`, `checkbox`, atau `scroll`. */
    public string $example = 'actions';

    public bool $separator = false;

    public bool $description = false;

    public bool $disabled = false;

    public string $align = 'start';

    public bool $closeOnSelect = true;

    public bool $dark = false;

    /** Pilihan aktif pada mode Selection. */
    public string $selected = 'Terbaru';

    /** Kelompok pada daftar aksi dan daftar pilihan dibuat lewat data; pada isi bebas lewat <hr>. */
    #[Computed]
    public function separatorFromData(): bool
    {
        return $this->mode === 'selection' || in_array($this->example, ['actions', 'icons'], true);
    }

    /** Kode di blok Penggunaan, mengikuti mode dan kontrol Playground. */
    #[Computed]
    public function usage(): string
    {
        $lines = match (true) {
            $this->mode === 'selection' => $this->selectionUsage(),
            $this->mode === 'navigation' => $this->navigationUsage(),
            in_array($this->example, ['actions', 'icons'], true) => $this->actionUsage(),
            default => $this->contentUsage(),
        };

        return implode("\n", array_filter($lines, fn (?string $line) => $line !== null));
    }

    /** @return list<?string> */
    private function actionUsage(): array
    {
        $icons = $this->example === 'icons';
        $item = function (string $label, string $icon, ?string $description = null, ?string $tone = null, bool $disabled = false) use ($icons): string {
            $parts = array_filter([
                "'label' => '{$label}'",
                $icons ? "⟦'icon'⟧ => '{$icon}'" : null,
                $description ? "⟦'description'⟧ => '{$description}'" : null,
                $tone ? "'tone' => '{$tone}'" : null,
                $disabled ? "⟦'disabled'⟧ => true" : null,
            ]);

            return '['.implode(', ', $parts).'],';
        };

        $profil = $item('Profil', 'ceplok-o-user', $this->description ? 'Lihat dan ubah profil.' : null);
        $pengaturan = $item('Pengaturan', 'ceplok-o-cog', $this->description ? 'Atur preferensi akun.' : null);
        $bantuan = $item('Bantuan', 'ceplok-o-question-circle', disabled: $this->disabled);
        $keluar = $item('Keluar', 'ceplok-o-arrow-right-to-bracket', tone: 'danger');

        $list = $this->separator
            ? [
                '    :⟦groups⟧="[',
                '        [',
                "            'id' => 'utama',",
                "            'items' => [",
                '                '.$profil,
                '                '.$pengaturan,
                '                '.$bantuan,
                '            ],',
                '        ],',
                '        [',
                "            'id' => 'keluar',",
                "            ⟦'separator'⟧ => true,",
                "            'items' => [",
                '                '.$keluar,
                '            ],',
                '        ],',
                '    ]"',
            ]
            : [
                '    :⟦items⟧="[',
                '        '.$profil,
                '        '.$pengaturan,
                '        '.$bantuan,
                '        '.$keluar,
                '    ]"',
            ];

        return [
            '<x-ceplok::dropdown',
            $this->dark ? '    ⟦dark-mode⟧' : null,
            "    ⟦align⟧=\"{$this->align}\"",
            '    :⟦close-on-select⟧="'.($this->closeOnSelect ? 'true' : 'false').'"',
            ...$list,
            '>',
            '    <x-slot:trigger ⟦theme⟧="primary"'.($this->dark ? ' ⟦dark-mode⟧' : '').' ⟦right-icon⟧="svg(\'ceplok-o-chevron-down\', \'size-3.5\')">Dropdown button</x-slot:trigger>',
            '</x-ceplok::dropdown>',
        ];
    }

    /** @return list<?string> */
    private function contentUsage(): array
    {
        $hr = $this->separator
            ? '        <hr ⟦class⟧="'.($this->dark ? 'my-1 border-0 border-t border-gray-700' : 'my-1 border-0 border-t border-border').'">'
            : null;
        $disabled = $this->disabled ? ' ⟦disabled⟧' : '';
        $contentLabel = match ($this->example) {
            'radio' => 'Pilih akses',
            'scroll' => 'Pilih notifikasi dengan scroll',
            default => 'Pilih notifikasi',
        };

        $body = match ($this->example) {
            'radio' => [
                '    <div class="flex flex-col gap-4">',
                '        <x-ceplok::⟦radio⟧ :⟦dark-mode⟧="$dark" name="access" value="viewer" label="Viewer" />',
                '        <x-ceplok::⟦radio⟧ :⟦dark-mode⟧="$dark" name="access" value="editor" label="Editor"'.($this->description ? ' ⟦helper-text⟧="Dapat mengubah konten."' : '').' checked />',
                $hr,
                '        <x-ceplok::⟦radio⟧ :⟦dark-mode⟧="$dark" name="access" value="admin" label="Admin"'.$disabled.' />',
                '    </div>',
            ],
            'scroll' => [
                '    <div ⟦class⟧="flex max-h-48 flex-col gap-4 overflow-y-auto overscroll-y-contain'.($this->dark ? ' ds-scroll-y …' : '').'">',
                '        <x-ceplok::checkbox :⟦dark-mode⟧="$dark" label="Email"'.($this->description ? ' ⟦helper-text⟧="Notifikasi melalui email."' : '').' checked />',
                '        <x-ceplok::checkbox :dark-mode="$dark" label="Push notification" />',
                '        {{-- … --}}',
                $hr,
                '        <x-ceplok::checkbox :dark-mode="$dark" label="Pembaruan produk" />',
                '        {{-- … --}}',
                '        <x-ceplok::checkbox :dark-mode="$dark" label="Keamanan"'.$disabled.' />',
                '        {{-- … --}}',
                '        <x-ceplok::checkbox :dark-mode="$dark" label="Sistem" />',
                '    </div>',
            ],
            default => [
                '    <div class="flex flex-col gap-4">',
                '        <x-ceplok::⟦checkbox⟧ :⟦dark-mode⟧="$dark" label="Email"'.($this->description ? ' ⟦helper-text⟧="Kirim pembaruan melalui email."' : '').' />',
                '        <x-ceplok::⟦checkbox⟧ :⟦dark-mode⟧="$dark" label="Push notification" checked />',
                $hr,
                '        <x-ceplok::⟦checkbox⟧ :⟦dark-mode⟧="$dark" label="SMS"'.$disabled.' />',
                '    </div>',
            ],
        };

        return [
            '@php($dark = '.($this->dark ? 'true' : 'false').')',
            '',
            '<x-ceplok::dropdown',
            '    :⟦dark-mode⟧="$dark"',
            "    ⟦align⟧=\"{$this->align}\"",
            "    ⟦content-label⟧=\"{$contentLabel}\"",
            '    ⟦content-class⟧="p-4"',
            '>',
            '    <x-slot:trigger ⟦theme⟧="primary" :⟦dark-mode⟧="$dark" ⟦right-icon⟧="svg(\'ceplok-o-chevron-down\', \'size-3.5\')">Dropdown button</x-slot:trigger>',
            ...$body,
            '</x-ceplok::dropdown>',
        ];
    }

    /** @return list<?string> */
    private function selectionUsage(): array
    {
        $item = fn (string $label, ?string $description = null, bool $disabled = false) => [
            '        [',
            "            'label' => '{$label}',",
            $description ? "            ⟦'description'⟧ => '{$description}'," : null,
            $disabled ? "            ⟦'disabled'⟧ => true," : null,
            "            ⟦'selected'⟧ => \$urut === '{$label}',",
            "            ⟦'attributes'⟧ => ['wire:click' => \"\\\$set('urut', '{$label}')\"],",
            '        ],',
        ];

        $list = $this->separator
            ? [
                '    :⟦groups⟧="[',
                "        ['id' => 'waktu', 'label' => 'Waktu', 'items' => array_slice(\$urutan, 0, 2)],",
                "        ['id' => 'nama', ⟦'separator'⟧ => true, 'items' => array_slice(\$urutan, 2)],",
                '    ]"',
            ]
            : ['    :⟦items⟧="$urutan"'];

        return [
            "{{-- Komponen Livewire: public string \$urut = '{$this->selected}'; --}}",
            '@php',
            '    $urutan = [',
            ...$item('Terbaru', $this->description ? 'Urutkan dari yang paling baru.' : null),
            ...$item('Terlama', $this->description ? 'Urutkan dari yang paling lama.' : null),
            ...$item('Nama A–Z', disabled: $this->disabled),
            '    ];',
            '@endphp',
            '',
            '<x-ceplok::dropdown',
            $this->dark ? '    ⟦dark-mode⟧' : null,
            "    ⟦align⟧=\"{$this->align}\"",
            '    :⟦close-on-select⟧="'.($this->closeOnSelect ? 'true' : 'false').'"',
            '    ⟦content-label⟧="Urutan hasil"',
            ...$list,
            '>',
            '    <x-slot:⟦trigger⟧ theme="primary"'.($this->dark ? ' ⟦dark-mode⟧' : '').' ⟦right-icon⟧="svg(\'ceplok-o-chevron-down\', \'size-3.5\')">Urutkan: {{ $urut }}</x-slot:trigger>',
            '</x-ceplok::dropdown>',
        ];
    }

    /** @return list<?string> */
    private function navigationUsage(): array
    {
        return [
            '<x-ceplok::dropdown',
            $this->dark ? '    ⟦dark-mode⟧' : null,
            "    ⟦align⟧=\"{$this->align}\"",
            '    :⟦close-on-select⟧="'.($this->closeOnSelect ? 'true' : 'false').'"',
            '    :⟦items⟧="[',
            "        ['label' => 'Dropdown', '⟦href⟧' => route('components.dropdown'), '⟦current⟧' => true".($this->description ? ", 'description' => 'Dokumentasi komponen Dropdown.'" : '').'],',
            "        ['label' => 'Button', '⟦href⟧' => route('components.button')".($this->description ? ", 'description' => 'Dokumentasi komponen Button.'" : '').'],',
            "        ['label' => 'Select', '⟦href⟧' => route('form.select')".($this->description ? ", 'description' => 'Dokumentasi form Select.'" : '').'],',
            "        ['label' => 'Paket Composer', '⟦href⟧' => 'https://packagist.org/packages/ceplok-ui/design-kit-livewire', '⟦target⟧' => '_blank', '⟦rel⟧' => 'noopener noreferrer'],",
            "        ['label' => 'Modal', '⟦href⟧' => route('components.modal')".($this->disabled ? ", 'disabled' => true" : '').'],',
            '    ]"',
            '>',
            '    <x-slot:trigger ⟦theme⟧="primary"'.($this->dark ? ' ⟦dark-mode⟧' : '').' ⟦right-icon⟧="svg(\'ceplok-o-chevron-down\', \'size-3.5\')">Buka navigasi</x-slot:trigger>',
            '</x-ceplok::dropdown>',
        ];
    }
};
?>

<div class="space-y-16">
    <x-docs.section id="playground" title="Playground">
        <x-docs.lead>
            Ubah kontrol untuk melihat hasilnya; bagian Penggunaan mengikuti konfigurasi yang dipilih.
            Gunakan trigger pada preview untuk membuka panel.
        </x-docs.lead>

        <x-docs.stage max-width="max-w-xl" :dark="$dark">
            <div class="flex min-h-80 items-start justify-center pt-10">
                @if ($mode === 'selection')
                    <x-docs.dropdown-example
                        wire:key="dropdown-selection-{{ $align }}-{{ (int) $closeOnSelect }}"
                        example="selection"
                        model="selected"
                        :selected="$selected"
                        :separator="$separator"
                        :description="$description"
                        :disabled="$disabled"
                        :align="$align"
                        :close-on-select="$closeOnSelect"
                        :dark="$dark"
                    />
                @elseif ($mode === 'navigation')
                    <x-ceplok::dropdown
                        wire:key="dropdown-navigation-{{ $align }}-{{ (int) $closeOnSelect }}"
                        :dark-mode="$dark"
                        :align="$align"
                        :close-on-select="$closeOnSelect"
                        :items="[
                            ['label' => 'Dropdown', 'description' => $description ? 'Dokumentasi komponen Dropdown.' : null, 'href' => route('components.dropdown'), 'current' => true],
                            ['label' => 'Button', 'description' => $description ? 'Dokumentasi komponen Button.' : null, 'href' => route('components.button')],
                            ['label' => 'Select', 'description' => $description ? 'Dokumentasi form Select.' : null, 'href' => route('form.select')],
                            ['label' => 'Paket Composer', 'href' => 'https://packagist.org/packages/ceplok-ui/design-kit-livewire', 'target' => '_blank', 'rel' => 'noopener noreferrer'],
                            ['label' => 'Modal', 'href' => route('components.modal'), 'disabled' => $disabled],
                        ]"
                    >
                        <x-slot:trigger theme="primary" :dark-mode="$dark" :right-icon="svg('ceplok-o-chevron-down', 'size-3.5')">Buka navigasi</x-slot:trigger>
                    </x-ceplok::dropdown>
                @else
                    <x-docs.dropdown-example
                        wire:key="dropdown-{{ $example }}-{{ $align }}-{{ (int) $closeOnSelect }}"
                        :example="$example"
                        group-name="playground-dropdown"
                        :separator="$separator"
                        :description="$description"
                        :disabled="$disabled"
                        :align="$align"
                        :close-on-select="$closeOnSelect"
                        :dark="$dark"
                    />
                @endif
            </div>
        </x-docs.stage>

        <x-docs.controls>
            <x-docs.control label="Tampilan">
                <x-docs.segmented label="Pilih tampilan" model="dark" :value="$dark" :options="[
                    ['value' => false, 'label' => 'Light'],
                    ['value' => true, 'label' => 'Dark'],
                ]" />
            </x-docs.control>
            <x-docs.control label="Jenis penggunaan">
                <x-docs.segmented label="Pilih jenis penggunaan" model="mode" :value="$mode" :options="[
                    ['value' => 'action', 'label' => 'Action'],
                    ['value' => 'navigation', 'label' => 'Navigation'],
                    ['value' => 'selection', 'label' => 'Selection'],
                ]" />
                <p class="mt-2 text-xs text-content-subtle">
                    Action, Navigation, dan Selection adalah kategori contoh, bukan prop mode pada API Dropdown.
                </p>
            </x-docs.control>

            <x-docs.control label="Align">
                <x-docs.segmented label="Pilih align" model="align" :value="$align" :options="[
                    ['value' => 'start', 'label' => 'Start'],
                    ['value' => 'center', 'label' => 'Center'],
                    ['value' => 'end', 'label' => 'End'],
                ]" />
            </x-docs.control>

            <x-docs.control label="Tutup setelah dipilih">
                <x-docs.segmented
                    label="Tampilkan perilaku tutup setelah dipilih"
                    model="closeOnSelect"
                    :value="$closeOnSelect"
                    :disabled="$mode === 'action' && ! in_array($example, ['actions', 'icons'], true)"
                    :options="[
                        ['value' => true, 'label' => 'Ada'],
                        ['value' => false, 'label' => 'Tidak Ada'],
                    ]"
                />
                @if ($mode === 'action' && ! in_array($example, ['actions', 'icons'], true))
                    <p class="mt-2 text-xs text-content-subtle">
                        Hanya berlaku pada item dari items atau groups; aksi final konten kustom memakai dropdown-close.
                    </p>
                @endif
            </x-docs.control>

            <x-docs.control label="Separator">
                <x-docs.segmented label="Tampilkan separator" model="separator" :value="$separator" :disabled="$mode === 'navigation'" :options="[
                    ['value' => true, 'label' => 'Ada'],
                    ['value' => false, 'label' => 'Tidak Ada'],
                ]" />
                <p class="mt-2 text-xs text-content-subtle">
                    {{ $mode === 'navigation' ? 'Navigation memakai satu daftar items agar contoh link tetap ringkas.' : ($this->separatorFromData ? 'Separator dibuat melalui groups dengan separator: true.' : 'Separator dibuat dengan garis pemisah (border) di antara custom children.') }}
                </p>
            </x-docs.control>

            <x-docs.control label="Description">
                <x-docs.segmented label="Tampilkan description" model="description" :value="$description" :options="[
                    ['value' => true, 'label' => 'Ada'],
                    ['value' => false, 'label' => 'Tidak Ada'],
                ]" />
            </x-docs.control>

            <x-docs.control label="Disabled item">
                <x-docs.segmented label="Tampilkan disabled item" model="disabled" :value="$disabled" :options="[
                    ['value' => true, 'label' => 'Ada'],
                    ['value' => false, 'label' => 'Tidak Ada'],
                ]" />
            </x-docs.control>

            <x-docs.control label="Contoh">
                <x-docs.segmented
                    label="Pilih contoh"
                    model="example"
                    :value="$example"
                    item-class="basis-1/2 justify-center px-2.5 sm:basis-1/3"
                    :disabled="$mode !== 'action'"
                    wrap
                    :options="[
                        ['value' => 'actions', 'label' => 'Tanpa ikon'],
                        ['value' => 'icons', 'label' => 'Dengan ikon'],
                        ['value' => 'radio', 'label' => 'Radio'],
                        ['value' => 'checkbox', 'label' => 'Checkbox'],
                        ['value' => 'scroll', 'label' => 'Dengan scroll'],
                    ]"
                />
                @if ($mode !== 'action')
                    <p class="mt-2 text-xs text-content-subtle">
                        Contoh konten kustom hanya tersedia pada Action. Navigation dan Selection memakai items.
                    </p>
                @endif
            </x-docs.control>
        </x-docs.controls>
    </x-docs.section>

    <x-docs.section id="penggunaan" title="Penggunaan">
        <x-docs.lead>
            Blok ini mengikuti kontrol di Playground. Prop yang nilainya masih bawaan sengaja tidak ditulis.
        </x-docs.lead>
        <x-docs.code :code="$this->usage" flush />
    </x-docs.section>
</div>
