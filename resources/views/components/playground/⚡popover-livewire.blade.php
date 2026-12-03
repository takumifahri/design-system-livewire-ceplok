<?php

use Livewire\Component;

new class extends Component
{
    /** Tampilan gelap, mengikuti mode docs halamannya. */
    public bool $dark = false;

    public bool $open = false;

    public function changed(bool $open): void
    {
        $this->open = $open;
    }
};
?>

<div class="flex min-h-32 flex-col items-center justify-center gap-3 p-6">
    <x-ceplok::popover title="Status pengajuan" wire:model.live="open" wire:open-change="changed($event.detail.open)" :dark-mode="$dark">
        <x-slot:trigger theme="primary" :dark-mode="$dark">
            Lihat informasi
        </x-slot:trigger>
        Pengajuan sedang diverifikasi.
    </x-ceplok::popover>
    <p class="text-sm text-content-subtle" aria-live="polite">
        Popover {{ $open ? 'terbuka' : 'tertutup' }}
    </p>
</div>
