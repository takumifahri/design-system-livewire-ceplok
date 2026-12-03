<?php

use App\Docs\Theme;
use CeplokUi\DesignKit\Enums\AvatarFallback;
use CeplokUi\DesignKit\Enums\AvatarSize;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    public AvatarSize $size = AvatarSize::Default;

    public string $content = 'auto';

    public AvatarFallback $profileFallback = AvatarFallback::Female;

    public string $name = 'Putri Handayani';

    public bool $dark = false;

    #[Computed]
    public function usage(): string
    {
        $nama = trim($this->name);
        $initials = $this->content === 'override' || ($this->content !== 'profile' && $nama === '') ? 'UI' : null;
        $lines = ['<div class="flex items-center gap-3">', '    <x-ceplok::avatar'];

        if ($this->size !== AvatarSize::Default) {
            $lines[] = '        ⟦size⟧="'.$this->size->value.'"';
        }

        if ($this->content === 'photo') {
            $lines[] = '        ⟦src⟧="/foto/putri.jpg"';
        }

        if ($nama !== '') {
            $lines[] = '        ⟦name⟧="'.e($nama).'"';
        }

        $lines[] = '        ⟦alt⟧=""';

        if ($initials !== null) {
            $lines[] = '        ⟦initials⟧="UI"';
        }

        if ($this->content === 'profile') {
            $lines[] = '        ⟦fallback⟧="'.$this->profileFallback->value.'"';
        }

        if ($this->dark) {
            $lines[] = '        ⟦dark-mode⟧';
        }

        $lines[] = '    />';
        $lines[] = '    <span>'.e($nama !== '' ? $nama : 'Tanpa nama').'</span>';
        $lines[] = '</div>';
        $avatar = implode("\n", $lines);

        return $avatar;
    }
};
?>

<div class="space-y-16">
    @php
        $nama = trim($name);
        $initials = $content === 'override' || ($content !== 'profile' && $nama === '') ? 'UI' : null;
    @endphp
    <x-docs.section id="playground" title="Playground">
        <x-docs.lead>Ubah Avatar melalui kontrol di bawah. Setiap perubahan langsung terlihat pada preview dan kodenya diperbarui di bagian Penggunaan.</x-docs.lead>

        <x-docs.stage max-width="max-w-[360px]" :dark="$dark">
            <div class="flex min-h-30 items-center justify-center gap-3">
                <x-ceplok::avatar
                    :size="$size"
                    :src="$content === 'photo' ? '/images/avatar-sample.svg' : null"
                    :name="$nama !== '' ? $nama : null"
                    alt=""
                    :initials="$initials"
                    :fallback="$content === 'profile' ? $profileFallback : AvatarFallback::Initials"
                    :dark-mode="$dark"
                />
                <span class="text-sm text-content">{{ $nama !== '' ? $nama : 'Tanpa nama' }}</span>
            </div>
        </x-docs.stage>

        <x-docs.controls>
            <x-docs.control label="Tampilan">
                <x-docs.segmented label="Pilih tampilan" model="dark" :value="$dark" :options="[
                    ['value' => false, 'label' => 'Light'],
                    ['value' => true, 'label' => 'Dark'],
                ]" />
            </x-docs.control>
            <x-docs.control label="Size">
                <x-docs.segmented label="Pilih size" model="size" :value="$size" :options="[
                    ['value' => 'small', 'label' => 'S'],
                    ['value' => 'default', 'label' => 'M'],
                    ['value' => 'large', 'label' => 'L'],
                ]" />
            </x-docs.control>
            <x-docs.control label="Isi">
                <x-docs.segmented label="Pilih isi" model="content" :value="$content" :options="[
                    ['value' => 'photo', 'label' => 'Foto'],
                    ['value' => 'auto', 'label' => 'Inisial'],
                    ['value' => 'override', 'label' => 'Kustom'],
                    ['value' => 'profile', 'label' => 'Profil'],
                ]" />
            </x-docs.control>
            <x-docs.control label="Ilustrasi profil">
                <x-docs.segmented label="Pilih ilustrasi profil" model="profileFallback" :value="$profileFallback" :disabled="$content !== 'profile'" :options="[
                    ['value' => 'female', 'label' => 'Female'],
                    ['value' => 'male', 'label' => 'Male'],
                ]" />
            </x-docs.control>
            <x-docs.control label="Nama">
                <input
                    wire:model.live="name"
                    aria-label="Nama untuk preview Avatar"
                    data-theme="{{ Theme::dark() ? 'dark' : 'light' }}"
                    class="mt-1 w-full rounded-lg border border-field-border bg-field px-3 py-2 text-sm text-content outline-none focus:border-brand"
                />
                @if ($content !== 'profile' && $nama === '')
                    <p class="mt-1 text-xs text-feedback-error" role="status">
                        Nama kosong memakai inisial UI agar fallback tetap valid.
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
