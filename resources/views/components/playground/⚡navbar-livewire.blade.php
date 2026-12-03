<?php

use Illuminate\Support\HtmlString;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    public bool $dark = false;

    public string $pilihan = 'Belum ada';

    public function mount(bool $dark = false): void
    {
        $this->dark = $dark;
    }

    public function pilih(string $label): void
    {
        $this->pilihan = $label;
    }

    #[Computed]
    public function brand(): array
    {
        return [
            'content' => new HtmlString('<span class="flex h-9 w-[114px] items-center gap-2 text-sm font-black tracking-wide lg:h-[46px] lg:w-36 lg:text-base"><img src="/images/ceplok.svg" alt="" class="size-7 shrink-0 object-contain lg:size-9"><span>CEPLOK</span></span>'),
            'href' => '#',
            'ariaLabel' => 'CEPLOK — Beranda',
        ];
    }

    #[Computed]
    public function items(): array
    {
        return [
            ['id' => 'home', 'type' => 'destination', 'label' => 'Beranda', 'href' => '#beranda', 'attributes' => ['wire:click' => "pilih('Beranda')"]],
            ['id' => 'services', 'type' => 'destination', 'label' => 'Layanan', 'href' => '#layanan', 'attributes' => ['wire:click' => "pilih('Layanan')"]],
        ];
    }

    #[Computed]
    public function search(): array
    {
        return [
            'placeholder' => 'Cari dokumentasi ...',
            'attributes' => ['aria-label' => 'Cari dokumentasi'],
        ];
    }

    #[Computed]
    public function guestActions(): array
    {
        return [
            'signIn' => ['label' => 'Masuk', 'href' => '#masuk'],
            'signUp' => ['label' => 'Daftar', 'href' => '#daftar'],
        ];
    }
};
?>

<div class="space-y-4">
    <div>
        <x-ceplok::navbar
            navbar-type="front-office"
            :brand="$this->brand"
            :items="$this->items"
            :search="$this->search"
            :guest-actions="$this->guestActions"
            :dark-mode="$dark"
        />
    </div>
    <div class="flex flex-wrap items-center gap-3 px-4">
        <p class="text-body-sm text-gray-500 dark:text-gray-400" role="status">
            Item terakhir dipilih: <span class="font-bold text-gray-700 dark:text-gray-300">{{ $pilihan }}</span>
        </p>
    </div>
</div>
