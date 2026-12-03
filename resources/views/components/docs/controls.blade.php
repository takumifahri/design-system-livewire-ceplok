{{--
    Deretan kontrol Playground — tiga per baris mulai xl. Baru di xl karena
    beberapa kontrol berisi banyak tombol; di lebar lg tiap kolom belum cukup.

    Typography selalu menjadi kontrol pertama. Kontrol halaman mengikutinya, diawali
    Tampilan jika tersedia. Kontrol Typography memakai Alpine store `preview` agar
    font pratinjau berganti tanpa request. `:fonts="false"` melepasnya untuk
    Playground yang tidak memakai x-docs.stage atau tidak berisi teks.
--}}
@props([
    'fonts' => true,
])

<div x-data {{ $attributes->class('mt-4 grid items-start gap-6 sm:grid-cols-2 xl:grid-cols-3') }}>
    @if ($fonts)
        <x-docs.control label="Typography">
            <x-docs.segmented alpine label="Pilih font" model="$store.preview.font" value="sans" :options="[
                ['value' => 'sans', 'label' => 'Lato'],
                ['value' => 'alt', 'label' => 'Inter'],
                ['value' => 'alt2', 'label' => 'Arial'],
            ]" />
        </x-docs.control>
    @endif
    {{ $slot }}
</div>
