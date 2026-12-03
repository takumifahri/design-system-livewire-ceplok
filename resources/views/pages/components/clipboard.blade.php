@php
    use App\Docs\Theme;

    $props = [
        ['value', 'string', '— (wajib)', 'Nilai yang ditampilkan dan disalin.'],
        ['label', 'string | slot', 'null', 'Label di atas nilai sekaligus nama aksesibel input; gunakan aria-label atau aria-labelledby bila label tidak ditampilkan.'],
        ['helper-text', 'string | slot', 'null', 'Keterangan tambahan yang ditampilkan di bawah field.'],
        ['prefix', 'string | slot', 'null', 'Konten sebelum nilai pada tampilan bersegmen. Prefix tidak ikut disalin.'],
        ['variant', '"default" | "segmented"', 'default', 'Menentukan susunan Clipboard.'],
        ['platform', '"default" | "mobile"', 'default', 'Menentukan preset ukuran Default atau Mobile.'],
        ['dark-mode', 'bool', 'false', 'Mengaktifkan tampilan gelap. Tanpa prop ini, Clipboard mengikuti tema pembungkusnya.'],
        ['disabled', 'bool', 'false', 'Menonaktifkan aksi salin dan interaksi pemilihan nilai melalui UI.'],
        ['class', 'string', 'null', 'Kelas CSS untuk pembungkus terluar Clipboard.'],
        ['copy-success', 'event', 'null', 'Dikirim setelah nilai berhasil disalin; nilai tersedia di $event.detail.value. Error listener tidak mengubah status berhasil.'],
        ['copy-error', 'event', 'null', 'Dikirim ketika browser tidak dapat menyalin; error tersedia di $event.detail.error. Error listener tidak mengubah status gagal.'],
        ['atribut input', 'id, aria-label, aria-labelledby, aria-describedby', 'null', 'Hanya atribut ini diteruskan. ID dibuat otomatis jika kosong; aria-describedby digabung dengan helper-text.'],
    ];

    // Contoh mengikuti mode docs; bagian Dark mode tetap gelap di kedua mode.
    $docsDark = Theme::dark();
@endphp

<x-docs.layout title="Clipboard">
    <x-docs.page
        eyebrow="Components · Clipboard"
        title="Clipboard"
        description="Menampilkan nilai yang dapat disalin melalui tombol aksi, dengan dukungan label dan keterangan tambahan."
        :toc="[
            'default' => 'Default',
            'platform' => 'Platform',
            'segmen' => 'Dengan segmen',
            'states' => 'States',
            'callbacks' => 'Event',
            'dark-mode' => 'Dark mode',
            'playground' => 'Playground',
            'penggunaan' => 'Penggunaan',
            'livewire' => 'Livewire',
            'properties' => 'Properties',
        ]"
    >
        <x-docs.section id="default" title="Default">
            <x-docs.lead>Clipboard menampilkan nilai hanya-baca yang dapat disalin melalui tombol aksi. Saat aktif, nilai tetap dapat dipilih untuk disalin secara manual. Berikan nama aksesibel melalui <span class="text-primary-500 dark:text-primary-400">label</span>, <span class="text-primary-500 dark:text-primary-400">aria-label</span>, atau <span class="text-primary-500 dark:text-primary-400">aria-labelledby</span>.</x-docs.lead>
            <x-docs.demo label="Default"><div class="mx-auto w-full max-w-[384px]"><x-ceplok::clipboard value="INV-2026-001" label="Nomor referensi" helper-text="Gunakan nomor ini saat menghubungi layanan." :dark-mode="$docsDark" /></div></x-docs.demo>
            <x-docs.code>@verbatim
                <x-ceplok::clipboard
                    ⟦value⟧="INV-2026-001"
                    ⟦label⟧="Nomor referensi"
                    ⟦helper-text⟧="Gunakan nomor ini saat menghubungi layanan."
                    ⟨dark-mode⟩
                />
            @endverbatim</x-docs.code>
        </x-docs.section>

        <x-docs.section id="platform" title="Platform">
            <x-docs.lead><span class="text-primary-500 dark:text-primary-400">platform</span> memilih ukuran Desktop atau Mobile. Preset dipilih melalui prop, bukan otomatis berdasarkan lebar viewport. Lebar Clipboard tetap mengikuti container.</x-docs.lead>
            <div class="grid gap-5">
                <x-docs.demo label="Desktop"><div class="mx-auto w-full max-w-[384px]"><x-ceplok::clipboard value="npm i komdigi" label="Perintah instalasi" :dark-mode="$docsDark" /></div></x-docs.demo>
                <x-docs.demo label="Mobile"><div class="mx-auto w-full max-w-[380px]"><x-ceplok::clipboard value="npm i komdigi" label="Perintah instalasi" platform="mobile" :dark-mode="$docsDark" /></div></x-docs.demo>
            </div>
            <x-docs.code>@verbatim
                <x-ceplok::clipboard value="npm i komdigi" ⟦platform⟧="mobile" label="Perintah instalasi"⟨ dark-mode⟩ />
            @endverbatim</x-docs.code>
        </x-docs.section>

        <x-docs.section id="segmen" title="Dengan segmen">
            <x-docs.lead>Variant <span class="text-primary-500 dark:text-primary-400">segmented</span> menampilkan <span class="text-primary-500 dark:text-primary-400">prefix</span>, nilai, dan tombol salin dalam satu baris. Prefix hanya menjadi penanda visual dan tidak ikut disalin. Tooltip muncul saat tombol diarahkan atau menerima fokus; setelah berhasil, ikon berubah menjadi centang.</x-docs.lead>
            <div class="grid gap-5">
                <x-docs.demo label="Dengan prefix"><div class="mx-auto w-full max-w-[452px]"><x-ceplok::clipboard value="https://komdigi.go.id/" label="Alamat situs" variant="segmented" prefix="URL" :dark-mode="$docsDark" /></div></x-docs.demo>
                <x-docs.demo label="Tanpa prefix"><div class="mx-auto w-full max-w-[452px]"><x-ceplok::clipboard value="INV-2026-001" label="Nomor referensi" variant="segmented" :dark-mode="$docsDark" /></div></x-docs.demo>
            </div>
            <x-docs.code>@verbatim
                <x-ceplok::clipboard ⟦value⟧="https://komdigi.go.id/" ⟦label⟧="Alamat situs" ⟦variant⟧="segmented" ⟦prefix⟧="URL"⟨ dark-mode⟩ />
            @endverbatim</x-docs.code>
        </x-docs.section>

        <x-docs.section id="states" title="States">
            <x-docs.lead>Tekan tombol salin untuk melihat status berhasil. Saat dinonaktifkan, tombol, tooltip, serta pemilihan dan penyalinan nilai melalui UI tidak tersedia. Nilai tetap berada di halaman, sehingga kondisi ini bukan mekanisme keamanan data.</x-docs.lead>
            <div class="grid gap-5 lg:grid-cols-2">
                <x-docs.demo label="Copied interaktif">
                    <div class="mx-auto w-full max-w-[452px]">
                        <x-ceplok::clipboard value="https://komdigi.go.id/" variant="segmented" prefix="URL" aria-label="Alamat situs" :dark-mode="$docsDark" />
                    </div>
                </x-docs.demo>
                <x-docs.demo label="Disabled">
                    <div class="mx-auto w-full max-w-[384px]">
                        <x-ceplok::clipboard value="INV-2026-001" label="Nomor referensi" disabled :dark-mode="$docsDark" />
                    </div>
                </x-docs.demo>
            </div>
        </x-docs.section>

        <x-docs.section id="callbacks" title="Event">
            <x-docs.lead>
                Listener untuk event <span class="text-primary-500 dark:text-primary-400">copy-success</span> menerima nilai yang berhasil disalin.
                Listener untuk event <span class="text-primary-500 dark:text-primary-400">copy-error</span> menerima error ketika browser tidak dapat menyalin.
                Error yang terjadi di dalam kedua listener tidak mengubah status Clipboard.
            </x-docs.lead>
            <x-docs.code>@verbatim
                <x-ceplok::clipboard
                    value="INV-2026-001"
                    label="Nomor referensi"
                    ⟦x-on:copy-success⟧="saveAudit($event.detail.value)"
                    ⟦x-on:copy-error⟧="reportCopyError($event.detail.error)"
                    ⟨dark-mode⟩
                />
            @endverbatim</x-docs.code>
        </x-docs.section>

        <x-docs.mode-section>
            <x-slot:lead>Gunakan <span class="text-primary-500 dark:text-primary-400">dark-mode</span> untuk tampilan gelap. Tanpa prop tersebut, Clipboard mengikuti <span class="text-primary-500 dark:text-primary-400">data-theme</span> pembungkusnya.</x-slot:lead>
            <x-docs.demo dark><div class="mx-auto w-full max-w-[452px]"><x-ceplok::clipboard value="https://komdigi.go.id/" label="Alamat situs" helper-text="Gunakan alamat ini untuk mengunjungi situs." variant="segmented" prefix="URL" dark-mode /></div></x-docs.demo>
            <x-docs.code>@verbatim
                <x-ceplok::clipboard
                    ⟦dark-mode⟧
                    value="https://komdigi.go.id/"
                    ⟦label⟧="Alamat situs"
                    ⟦helper-text⟧="Gunakan alamat ini untuk mengunjungi situs."
                    variant="segmented"
                    prefix="URL"
                />
            @endverbatim</x-docs.code>
        </x-docs.mode-section>

        <livewire:playground.clipboard :dark="$docsDark" />

        <x-docs.section id="livewire" title="Livewire">
            <x-docs.lead>
                Tangkap <span class="text-primary-500 dark:text-primary-400">copy-success</span> dan <span class="text-primary-500 dark:text-primary-400">copy-error</span>
                lewat atribut <span class="text-primary-500 dark:text-primary-400">wire:</span> untuk mencatat hasil penyalinan di state server.
            </x-docs.lead>
            <x-docs.demo>
                <livewire:playground.clipboard-livewire :dark="$docsDark" />
            </x-docs.demo>
            <x-docs.code>@verbatim
                <x-ceplok::clipboard
                    value="INV-2026-001"
                    label="Nomor referensi"
                    variant="segmented"
                    prefix="ID"
                    ⟦wire:copy-success⟧="copied($event.detail.value)"
                    ⟦wire:copy-error⟧="failed"
                    ⟨dark-mode⟩
                />
            @endverbatim</x-docs.code>
        </x-docs.section>

        <x-docs.section id="properties" title="Properties">
            <x-docs.lead>Daftar prop, tipe, dan nilai bawaannya. Berikan salah satu dari <span class="text-primary-500 dark:text-primary-400">label</span>, <span class="text-primary-500 dark:text-primary-400">aria-label</span>, atau <span class="text-primary-500 dark:text-primary-400">aria-labelledby</span>. <span class="text-primary-500 dark:text-primary-400">id</span> dan atribut ARIA yang didukung diterapkan pada input hanya-baca.</x-docs.lead>
            <x-docs.props-table :rows="$props" min-width="46rem" />
        </x-docs.section>
    </x-docs.page>
</x-docs.layout>
