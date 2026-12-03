{{--
    Tombol contoh untuk slot `actions` di halaman Card — padanan SampleButton
    di docs React.

    Tombol utama selalu filled primary dan ikut `dark`. Tombol kedua
    (`secondary`) di kartu gelap memakai outline ber-`dark-mode`; di kartu
    terang ia sama dengan tombol utama. Button di slot tidak ikut `dark-mode`
    kartunya, jadi halamannya meneruskan `dark` sendiri.
--}}
@props([
    'variant' => 'primary',
    'dark' => false,
])

@if ($variant === 'secondary' && $dark)
    <x-ceplok::button variant="outline" theme="primary" size="s" dark-mode>Button text</x-ceplok::button>
@elseif ($variant === 'secondary')
    <x-ceplok::button variant="filled" theme="primary" size="s">Button text</x-ceplok::button>
@else
    <x-ceplok::button variant="filled" theme="primary" size="s" :dark-mode="(bool) $dark">Button text</x-ceplok::button>
@endif
