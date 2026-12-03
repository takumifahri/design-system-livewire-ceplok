@php
    use App\Docs\Theme;

    $props = [
        ['size', '"default" | "large"', 'default', 'Menentukan ukuran Spinner: 50×50 px untuk default dan 100×100 px untuk large.'],
        ['…atribut', 'HTML (SVG)', '—', 'Atribut SVG native yang relevan diteruskan (class, aria-label, aria-hidden, wire:loading, …). Ukuran dan geometri internal, termasuk width, height, viewBox, dan fill, dikontrol oleh Spinner.'],
    ];

    $docsDark = Theme::dark();
@endphp

<x-docs.layout title="Spinner">
    <x-docs.page
        eyebrow="Components · Spinner"
        title="Spinner"
        description="Indikator proses berputar untuk kondisi loading yang durasinya belum diketahui."
        :toc="[
            'sizes' => 'Sizes',
            'accessibility' => 'Accessibility',
            'playground' => 'Playground',
            'penggunaan' => 'Penggunaan',
            'livewire' => 'Livewire',
            'properties' => 'Properties',
        ]"
    >
        <x-docs.section id="sizes" title="Sizes">
            <div class="grid gap-4 md:grid-cols-2">
                <article>
                    <h3 class="text-sm font-black text-gray-900 dark:text-white">Default</h3>
                    <p class="mt-1 mb-3 text-body-sm text-gray-500 dark:text-gray-400">
                        Ukuran bawaan 50×50 px untuk proses loading di dalam komponen atau area konten.
                        Karena merupakan nilai bawaan, <span class="text-primary-500 dark:text-primary-400">size</span> tidak perlu ditulis.
                    </p>
                    <x-docs.example>
                        <x-ceplok::spinner />
                    </x-docs.example>
                </article>

                <article>
                    <h3 class="text-sm font-black text-gray-900 dark:text-white">Large</h3>
                    <p class="mt-1 mb-3 text-body-sm text-gray-500 dark:text-gray-400">
                        Ukuran 100×100 px untuk indikator yang perlu lebih menonjol.
                        Gunakan <span class="text-primary-500 dark:text-primary-400">size="large"</span> untuk memilihnya.
                    </p>
                    <x-docs.example>
                        <x-ceplok::spinner size="large" />
                    </x-docs.example>
                </article>
            </div>

            <x-docs.code>
                @verbatim
                <x-ceplok::spinner />

                <x-ceplok::spinner ⟦size="large"⟧ />
                @endverbatim
            </x-docs.code>
        </x-docs.section>

        <x-docs.section id="accessibility" title="Accessibility">
            <x-docs.lead>
                Beri tahu pembaca layar bahwa proses sedang berjalan, tetapi hindari mengumumkan informasi yang sama dua kali.
                Jika reduced motion aktif, animasi Spinner berhenti tetapi indikator tetap terlihat.
            </x-docs.lead>

            <h3 class="text-sm font-black text-gray-900 dark:text-white">Tanpa teks pendamping</h3>
            <p class="mt-1 mb-3 max-w-2xl text-body-sm text-gray-500 dark:text-gray-400">
                Spinner memakai <span class="text-primary-500 dark:text-primary-400">role="status"</span> dan label bawaan
                <span class="text-primary-500 dark:text-primary-400">Loading</span>. Gunakan
                <span class="text-primary-500 dark:text-primary-400">aria-label</span> untuk menjelaskan proses secara lebih spesifik.
            </p>
            <x-docs.demo>
                <x-ceplok::spinner aria-label="Memuat daftar pengguna" />
            </x-docs.demo>

            <h3 class="mt-6 text-sm font-black text-gray-900 dark:text-white">Dengan teks pendamping</h3>
            <p class="mt-1 mb-3 max-w-2xl text-body-sm text-gray-500 dark:text-gray-400">
                Jika teks di sebelahnya sudah menjelaskan proses, gunakan
                <span class="text-primary-500 dark:text-primary-400">aria-hidden="true"</span> pada Spinner agar informasi tidak dibacakan dua kali.
                Jika pembungkusnya merupakan region yang sedang diperbarui, pasang
                <span class="text-primary-500 dark:text-primary-400">aria-busy="true"</span> pada pembungkus tersebut.
            </p>
            <x-docs.demo>
                <div class="flex items-center gap-3" aria-busy="true">
                    <x-ceplok::spinner aria-hidden="true" />
                    <span class="text-body-sm text-gray-700 dark:text-gray-300">Memuat data…</span>
                </div>
            </x-docs.demo>

            <x-docs.code>
                @verbatim
                <x-ceplok::spinner ⟦aria-label="Memuat daftar pengguna"⟧ />

                <div class="flex items-center gap-3" ⟦aria-busy="true"⟧>
                    <x-ceplok::spinner ⟦aria-hidden="true"⟧ />
                    <span>Memuat data...</span>
                </div>
                @endverbatim
            </x-docs.code>

        </x-docs.section>

        <livewire:playground.spinner :dark="$docsDark" />

        <x-docs.section id="livewire" title="Livewire">
            <x-docs.lead>
                Pasang <span class="text-primary-500 dark:text-primary-400">wire:loading</span> pada pembungkus Spinner supaya ia hanya tampil selama aksi
                Livewire berjalan, dan <span class="text-primary-500 dark:text-primary-400">wire:target</span> untuk membatasinya ke satu aksi.
            </x-docs.lead>
            <x-docs.example>
                <livewire:playground.spinner-loading />
            </x-docs.example>
            <x-docs.code>
                @verbatim
                <x-ceplok::button wire:click="load" wire:loading.attr="disabled" wire:target="load">
                    Muat data
                </x-ceplok::button>

                <div ⟦wire:loading.flex⟧ ⟦wire:target⟧="load" class="items-center gap-3">
                    <x-ceplok::spinner aria-hidden="true" />
                    <span>Memuat data…</span>
                </div>
                @endverbatim
            </x-docs.code>
        </x-docs.section>

        <x-docs.section id="properties" title="Properties">
            <x-docs.lead>
                Seluruh prop yang diterima komponen, beserta tipe dan nilai bawaannya. Atribut SVG native
                yang relevan tetap dapat diteruskan.
            </x-docs.lead>
            <div class="[&_td:first-child]:whitespace-nowrap [&_td:nth-child(2)]:whitespace-nowrap">
                <x-docs.props-table :rows="$props" min-width="46rem" />
            </div>
        </x-docs.section>
    </x-docs.page>
</x-docs.layout>
