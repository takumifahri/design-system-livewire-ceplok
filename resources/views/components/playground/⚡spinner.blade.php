<?php

use CeplokUi\DesignKit\Enums\SpinnerSize;
use Livewire\Attributes\Computed;
use Livewire\Component;

/*
 * Playground dan Penggunaan halaman Spinner.
 */
new class extends Component
{
    public SpinnerSize $size = SpinnerSize::Default;
    public bool $dark = false;

    /** Nilai bawaan tidak perlu ditulis. */
    #[Computed]
    public function usage(): string
    {
        return $this->size === SpinnerSize::Default
            ? '<x-ceplok::spinner />'
            : '<x-ceplok::spinner ⟦size="large"⟧ />';
    }
};
?>

<div class="space-y-16">
    <x-docs.section id="playground" title="Playground">
        <p class="mb-4 max-w-2xl text-body-sm text-gray-500 dark:text-gray-400">
            Pilih ukuran Spinner. Nilai bawaan tidak ditulis pada contoh penggunaan.
        </p>
        <x-docs.stage max-width="max-w-[100px]" :dark="$dark">
            <x-ceplok::spinner :size="$size" />
        </x-docs.stage>

        <x-docs.controls :fonts="false">
            <x-docs.control label="Size">
                <x-docs.segmented label="Pilih size" model="size" :value="$size" :options="[
                    ['value' => 'default', 'label' => 'Default'],
                    ['value' => 'large', 'label' => 'Large'],
                ]" />
            </x-docs.control>
        </x-docs.controls>
    </x-docs.section>

    <x-docs.section id="penggunaan" title="Penggunaan">
        <p class="mb-4 max-w-2xl text-body-sm text-gray-500 dark:text-gray-400">
            Blok ini mengikuti kontrol di Playground. Prop yang nilainya masih bawaan sengaja tidak ditulis.
        </p>
        <x-docs.code :code="$this->usage" flush />
    </x-docs.section>
</div>
