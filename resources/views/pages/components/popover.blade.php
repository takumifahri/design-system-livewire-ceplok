@php
    use App\Docs\Theme;

    $props = [
        ['trigger', 'slot', 'wajib', 'Native <button> dengan raw, atau Button kit dalam button mode. Keduanya merender <button> sebagai root DOM langsung dan meneruskan atribut button native.'],
        ['title', 'string | slot', 'wajib', 'Konten judul pada header Popover.'],
        ['slot', 'slot', 'wajib', 'Konten body Popover.'],
        ['side', '"top" | "right" | "bottom" | "left"', 'right', 'Preferensi posisi panel terhadap trigger; posisi dapat berbalik agar aman di viewport.'],
        ['dark-mode', 'bool', 'false', 'Menerapkan tema gelap pada panel Popover. Tanpa prop ini, Popover mengikuti tema pembungkusnya; data-theme eksplisit menjadi override.'],
        ['wire:model | x-model', 'binding', '—', 'Mengontrol visibilitas Popover dari luar melalui properti boolean Livewire atau state Alpine. Padanan prop open React.'],
        ['open', 'bool', 'false', 'Visibilitas awal saat Popover tidak dikontrol; padanan defaultOpen React.'],
        ['wire:open-change | x-on:open-change', 'event', '—', 'Dikirim saat trigger atau lifecycle native meminta perubahan visibilitas. Nilai baru tersedia di $event.detail.open; padanan onOpenChange React.'],
        ['…atribut', 'atribut HTML', '—', 'Atribut <div> native yang relevan diteruskan. Native title, popover, dan beforetoggle tidak tersedia karena judul serta lifecycle native dikelola oleh Popover.'],
    ];
    $hl = 'text-primary-500 dark:text-primary-400';
    $positionSides = ['top' => 'Top', 'right' => 'Right', 'bottom' => 'Bottom', 'left' => 'Left'];
    $panelClasses = [
        'top' => 'bottom-[calc(50%+26px)] left-1/2 -translate-x-1/2',
        'right' => 'top-1/2 left-[calc(50%+28px)] -translate-y-1/2',
        'bottom' => 'top-[calc(50%+26px)] left-1/2 -translate-x-1/2',
        'left' => 'top-1/2 right-[calc(50%+28px)] -translate-y-1/2',
    ];
    $arrowClasses = [
        'top' => 'bottom-[-8px] left-1/2 -translate-x-1/2 rotate-180',
        'right' => 'top-1/2 left-[-8px] -translate-y-1/2 -rotate-90',
        'bottom' => 'top-[-8px] left-1/2 -translate-x-1/2',
        'left' => 'top-1/2 right-[-8px] -translate-y-1/2 rotate-90',
    ];

    // Contoh mengikuti mode docs; bagian Dark mode tetap gelap di kedua mode.
    $docsDark = Theme::dark();
    $positionCode = implode("\n", array_filter([
        '<x-ceplok::popover',
        $docsDark ? '    ⟦dark-mode⟧' : null,
        '    title="Popover"',
        '    ⟦side⟧="top"',
        '>',
        '    <x-slot:trigger',
        '        raw',
        '        type="button"',
        '        aria-label="Buka informasi"',
        '    >',
        '        <x-ceplok::icon>{{ svg(\'ceplok-o-info-circle\') }}</x-ceplok::icon>',
        '    </x-slot:trigger>',
        '    Popover Body Text',
        '</x-ceplok::popover>',
    ]));
    $stateCode = implode("\n", array_filter([
        '{{-- Di class Livewire --}}',
        'public bool $open = false;',
        '',
        'public function changed(bool $open): void',
        '{',
        '    $this->open = $open;',
        '}',
        '',
        '<x-ceplok::popover',
        $docsDark ? '    ⟦dark-mode⟧' : null,
        '    ⟦wire:model.live⟧="open"',
        '    ⟦wire:open-change⟧="changed($event.detail.open)"',
        '    title="Status pengajuan"',
        '>',
        '    <x-slot:trigger theme="primary"'.($docsDark ? ' ⟦dark-mode⟧' : '').'>',
        '        Lihat informasi',
        '    </x-slot:trigger>',
        '    Pengajuan sedang diverifikasi.',
        '</x-ceplok::popover>',
        '',
        '<p aria-live="polite">Popover {{ $open ? \'terbuka\' : \'tertutup\' }}</p>',
    ], fn ($line) => $line !== null));
@endphp

<x-docs.layout title="Popover">
    <x-docs.page eyebrow="Components · Popover" title="Popover"
        description="Panel informasi non-modal yang dibuka dari trigger dan diposisikan berdasarkan ruang di sekitarnya."
        :toc="['popover' => 'Popover', 'state' => 'State Popover', 'positions' => 'Positions', 'dark-mode' => 'Dark mode', 'playground' => 'Playground', 'penggunaan' => 'Penggunaan', 'properties' => 'Properties']">
        <x-docs.section id="popover" title="Popover">
            <x-docs.lead>
                Popover menampilkan informasi tambahan ketika tombol ditekan. Trigger dapat memakai native
                <span class="{{ $hl }}">&lt;button&gt;</span> melalui <span class="{{ $hl }}">raw</span> atau Button kit dalam button mode,
                selama hasil akhirnya berupa <span class="{{ $hl }}">&lt;button&gt;</span> dan atribut dari Popover diteruskan.
                Ikon di bawah hanya contoh.
            </x-docs.lead>
            <x-docs.stage max-width="max-w-[640px]" :dark="$docsDark">
                <div class="flex min-h-32 items-center justify-center gap-0 p-6">
                    <span class="text-sm font-medium text-content dark:text-white">Nomor referensi</span>
                    <x-docs.popover-example label="Informasi nomor referensi" title="Nomor referensi" trigger-class="-ml-1" :dark="$docsDark" :dark-mode="$docsDark">
                        Nomor referensi digunakan untuk melacak status pengajuan.
                    </x-docs.popover-example>
                </div>
            </x-docs.stage>
        </x-docs.section>

        <x-docs.section id="state" title="State Popover">
            <x-docs.lead>
                Tanpa binding, Popover mengelola visibilitasnya sendiri; gunakan <span class="{{ $hl }}">open</span>
                bila panel perlu terbuka sejak awal (padanan <span class="{{ $hl }}">defaultOpen</span>).
                Gunakan <span class="{{ $hl }}">wire:model</span> atau <span class="{{ $hl }}">x-model</span> untuk mengontrol state aplikasi;
                <span class="{{ $hl }}">wire:open-change</span> atau <span class="{{ $hl }}">x-on:open-change</span> menangani perubahan state,
                sebagai padanan <span class="{{ $hl }}">onOpenChange</span>.
            </x-docs.lead>
            <x-docs.stage max-width="max-w-[640px]" :dark="$docsDark">
                <livewire:playground.popover-livewire :dark="$docsDark" />
            </x-docs.stage>
            <x-docs.code :code="$stateCode" />
        </x-docs.section>

        <x-docs.section id="positions" title="Positions">
            <x-docs.lead>
                <span class="{{ $hl }}">side</span> menentukan preferensi posisi panel terhadap trigger. Popover dapat berbalik
                ke sisi berlawanan dan menggeser posisinya ketika ruang viewport tidak cukup.
            </x-docs.lead>
            <div class="grid gap-8">
                @foreach ($positionSides as $value => $label)
                    <article>
                        <h3 class="mb-3 text-sm font-black text-content dark:text-white">{{ $label }}</h3>
                        <div
                            @if ($docsDark) data-theme="dark" @endif
                            @class([
                                'overflow-x-auto rounded-xl border',
                                $docsDark ? 'border-gray-800 bg-gray-900 dark:border-gray-700' : 'border-border bg-surface-subtle',
                            ])
                        >
                            <div class="relative h-80 min-w-[600px]">
                                <span aria-hidden="true" @class([
                                    'absolute top-1/2 left-1/2 inline-flex size-9 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-md',
                                    $docsDark ? 'text-gray-400' : 'text-gray-500',
                                ])>
                                    <x-ceplok::icon>{{ svg('ceplok-o-info-circle') }}</x-ceplok::icon>
                                </span>
                                <div aria-hidden="true" class="absolute w-[255px] shrink-0 [filter:drop-shadow(0_1px_2px_rgb(0_0_0/0.08))] {{ $panelClasses[$value] }}">
                                    <span class="pointer-events-none absolute z-30 size-4 {{ $arrowClasses[$value] }}">
                                        <span class="absolute top-[3.25px] left-[3px] size-2.5 rotate-45 border-t border-l border-popover-border {{ $value === 'bottom' ? 'bg-popover-header-surface' : 'bg-popover-surface' }}"></span>
                                    </span>
                                    <div class="relative z-10 overflow-hidden rounded-md bg-popover-surface">
                                        <div class="border-b border-popover-border bg-popover-header-surface px-3 py-1.5 text-sm leading-[1.5] font-semibold text-popover-header-content">Popover</div>
                                        <div class="bg-popover-surface px-3 py-2 text-sm leading-[1.5] font-medium text-popover-body-content">Popover Body Text, Popover Body Text, Popover Body Text</div>
                                        <span class="pointer-events-none absolute inset-0 z-20 rounded-md border border-popover-border"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            <x-docs.code class="mt-8" :code="$positionCode" />
        </x-docs.section>

        <x-docs.mode-section>
            <x-slot:lead>
                Prop <span class="{{ $hl }}">dark-mode</span> mengubah tema panel Popover. Tanpa prop tersebut, panel mengikuti
                <span class="{{ $hl }}">data-theme</span> dari elemen pembungkus. Atribut
                <span class="{{ $hl }}">data-theme</span> eksplisit menjadi override.
            </x-slot:lead>
            <x-docs.stage max-width="max-w-[640px]" dark>
                <div class="flex min-h-32 items-center justify-center p-6">
                    <x-docs.popover-example label="Buka Popover dark mode" side="top" dark dark-mode />
                </div>
            </x-docs.stage>
            <x-docs.code>
                @verbatim
                <x-ceplok::popover ⟦dark-mode⟧ ⟦title⟧="Popover" ⟦side⟧="top">
                    <x-slot:⟦trigger⟧
                        raw
                        type="button"
                        aria-label="Buka informasi"
                        class="inline-flex size-9 items-center justify-center text-gray-400 focus-visible:outline-2"
                    >
                        <x-ceplok::icon>{{ svg('ceplok-o-info-circle') }}</x-ceplok::icon>
                    </x-slot:trigger>
                    Popover Body Text
                </x-ceplok::popover>
                @endverbatim
            </x-docs.code>
        </x-docs.mode-section>

        <livewire:playground.popover :dark="$docsDark" />

        <x-docs.section id="properties" title="Properties">
            <x-docs.lead>
                Seluruh prop yang diterima komponen, beserta tipe dan nilai bawaannya. Atribut HTML native yang relevan juga dapat diteruskan.
            </x-docs.lead>
            <x-docs.props-table :rows="$props" min-width="46rem" />
        </x-docs.section>
    </x-docs.page>
</x-docs.layout>
