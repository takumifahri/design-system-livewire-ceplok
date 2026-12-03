{{--
    Deretan kontrol Playground — tiga per baris mulai xl. Baru di xl karena
    beberapa kontrol berisi banyak tombol; di lebar lg tiap kolom belum cukup.

    Typography selalu menjadi kontrol pertama saat pemilih font aktif, seperti
    di docs React. Kontrol halaman mengikutinya, diawali Tampilan jika tersedia.
    Store `preview` menjaga font panggung tetap selaras tanpa request.
    `:fonts="false"` melepas kontrol Typography untuk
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
