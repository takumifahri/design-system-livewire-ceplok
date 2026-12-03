<?php

namespace Tests\Feature\Kit\Components;

use Livewire\Component;
use Livewire\Livewire;
use Tests\TestCase;

class ModalTest extends TestCase
{
    public function test_modal_default_sama_dengan_kit_react(): void
    {
        $dom = $this->dom(<<<'BLADE'
            <x-ceplok::modal title="Terms of Service" size="m" class="extra" aria-describedby="isi">
                <x-slot:trigger>Buka</x-slot:trigger>
                <p>Isi</p>
                <x-slot:footer><button x-on:click="close()">OK</button></x-slot:footer>
            </x-ceplok::modal>
            BLADE);
        $root = $this->find($dom, 'body > div');
        $trigger = $this->find($dom, 'body > div > button');
        $dialog = $this->find($root, 'dialog');
        [$header, $body, $footer] = $this->childrenOf($dialog);
        $title = $this->find($header, 'h2');

        $this->assertSame('ceplokModal', $root->getAttribute('x-data'));
        $this->assertSame('open', $root->getAttribute('x-modelable'));
        $this->assertSame('false', $root->getAttribute('data-open'));
        $this->assertHasClasses($root, 'contents');

        // Trigger: Button kit dengan atribut dialog.
        $this->assertSame('dialog', $trigger->getAttribute('aria-haspopup'));
        $this->assertSame('false', $trigger->getAttribute('aria-expanded'));
        $this->assertSame('show($event)', $trigger->getAttribute('x-on:click'));
        $this->assertHasClasses($trigger, 'bg-primary-700 text-white');

        // Atribut pemakai ke <dialog>; judul menjadi nama aksesibel.
        $this->assertTrue($dialog->hasAttribute('wire:ignore.self'));
        $this->assertSame($title->getAttribute('id'), $dialog->getAttribute('aria-labelledby'));
        $this->assertSame('isi', $dialog->getAttribute('aria-describedby'));
        $this->assertHasClasses($dialog, 'm-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] rounded-lg border shadow-xl backdrop:bg-gray-900/50 open:flex open:flex-col max-w-[640px] bg-surface extra');
        $this->assertSame('true', $dialog->getAttribute('data-close-on-escape'));

        $this->assertHasClasses($header, 'flex shrink-0 items-start justify-between gap-4 px-6 border-b py-5');
        $this->assertHasClasses($title, 'min-w-0 flex-1 font-alt text-lg leading-[1.5] font-semibold text-content');
        $this->assertSame('Terms of Service', trim($title->textContent));
        $close = $this->find($header, 'button');
        $this->assertSame('Tutup modal', $close->getAttribute('aria-label'));
        $this->assertSame('close()', $close->getAttribute('x-on:click'));
        $this->assertHasClasses($close, '-my-2 -mr-2 size-10');

        $this->assertHasClasses($body, 'min-h-0 flex-1 overflow-y-auto overscroll-y-contain font-sans text-body font-medium text-content-muted px-5 py-6');
        $this->assertHasClasses($footer, 'flex shrink-0 flex-wrap items-center gap-3 border-t px-6 py-4');
    }

    public function test_modal_popup_tanpa_judul_dan_divider(): void
    {
        $dom = $this->dom('<x-ceplok::modal variant="popup" aria-label="Konfirmasi" :close-on-escape="false" :close-on-backdrop="false" :show-close-button="false" x-model="buka">Hapus?<x-slot:footer><button>Ya</button></x-slot:footer></x-ceplok::modal>');
        $root = $this->find($dom, 'body > div');
        $dialog = $this->find($root, 'dialog');
        [$header, $body, $footer] = $this->childrenOf($dialog);

        // x-model di pembungkus pemegang x-data, bukan di dialog.
        $this->assertSame('buka', $root->getAttribute('x-model'));
        $this->assertFalse($dialog->hasAttribute('x-model'));
        $this->assertNull($dom->querySelector('body > div > button'));

        $this->assertSame('Konfirmasi', $dialog->getAttribute('aria-label'));
        $this->assertFalse($dialog->hasAttribute('aria-labelledby'));
        $this->assertSame('false', $dialog->getAttribute('data-close-on-escape'));
        $this->assertSame('false', $dialog->getAttribute('data-close-on-backdrop'));
        $this->assertHasClasses($dialog, 'max-w-[416px] bg-[light-dark(var(--color-surface),var(--color-gray-600))]');
        $this->assertHasClasses($header, 'relative h-7 px-5');
        $this->assertNull($header->querySelector('button'));
        $this->assertHasClasses($body, 'px-5 pb-4 pt-5');
        $this->assertHasClasses($footer, 'px-5 pb-5');
        $this->assertLacksClasses($footer, 'border-t');
    }

    public function test_modal_mewajibkan_nama_aksesibel_dan_menerima_aria_labelledby(): void
    {
        $this->assertPropError(
            '<x-ceplok::modal x-model="open">Isi</x-ceplok::modal>',
            'memerlukan nama aksesibel melalui `title`, `aria-label`, atau `aria-labelledby`',
        );
        $this->assertPropError(
            '<x-ceplok::modal variant="popup" aria-label=" " x-model="open">Isi</x-ceplok::modal>',
            'memerlukan nama aksesibel melalui `title`, `aria-label`, atau `aria-labelledby`',
        );

        $dom = $this->dom('<x-ceplok::modal aria-labelledby="dialog-title" x-model="open">Isi</x-ceplok::modal>');
        $dialog = $this->find($dom, 'dialog');

        $this->assertSame('dialog-title', $dialog->getAttribute('aria-labelledby'));
        $this->assertFalse($dialog->hasAttribute('aria-label'));
    }

    public function test_modal_popup_memiliki_icon_actions_dan_tema_seperti_react(): void
    {
        $dom = $this->dom(<<<'BLADE'
            <x-ceplok::modal
                variant="popup"
                aria-label="Konfirmasi"
                dark-mode
                x-model="open"
                :actions="[
                    'secondary' => ['label' => 'Batal', 'attributes' => ['x-on:click' => 'close()']],
                    'danger' => ['label' => 'Hapus', 'attributes' => ['wire:click' => 'hapus']],
                ]"
            >Hapus data?</x-ceplok::modal>
            BLADE);
        $dialog = $this->find($dom, 'dialog');
        $body = $this->childrenOf($dialog)[1];
        $footer = $this->childrenOf($dialog)[2];
        $buttons = $footer->querySelectorAll('button');

        $this->assertSame('dark', $dialog->getAttribute('data-theme'));
        $this->assertNotNull($body->querySelector('svg'));
        $this->assertCount(2, $buttons);
        $this->assertSame('Batal', trim($buttons[0]->textContent));
        $this->assertSame('close()', $buttons[0]->getAttribute('x-on:click'));
        $this->assertHasClasses($buttons[0], 'border-gray-50! text-gray-50!');
        $this->assertSame('Hapus', trim($buttons[1]->textContent));
        $this->assertSame('hapus', $buttons[1]->getAttribute('wire:click'));
        $this->assertHasClasses($footer, 'justify-center gap-4');
        $this->assertHasClasses($buttons[1], 'text-white! font-semibold!');
    }

    public function test_modal_action_danger_outline_dan_button_dark_mode_diteruskan(): void
    {
        $dom = $this->dom(<<<'BLADE'
            <x-ceplok::modal title="Konfirmasi" x-model="open" :actions="[
                'primary' => ['label' => 'Simpan', 'buttonProps' => ['darkMode' => true]],
                'danger' => ['label' => 'Hapus', 'buttonProps' => ['variant' => 'outline', 'darkMode' => true]],
            ]">Isi</x-ceplok::modal>
            BLADE);
        $footer = $this->childrenOf($this->find($dom, 'dialog'))[2];
        $buttons = $footer->querySelectorAll('button');

        $this->assertHasClasses($buttons[0], 'bg-primary-800 text-white');
        $this->assertLacksClasses($buttons[0], 'bg-primary-700');
        $this->assertHasClasses($buttons[1], 'border-[light-dark(var(--color-orange-600),var(--color-red-300))]! text-[light-dark(var(--color-orange-600),var(--color-red-300))]! bg-transparent!');
        $this->assertLacksClasses($buttons[1], 'bg-[light-dark(var(--color-orange-600),var(--color-red-700))]!');
    }

    public function test_modal_icon_dapat_diganti_atau_dihilangkan_dan_actions_tidak_dapat_dicampur_footer(): void
    {
        $custom = $this->dom('<x-ceplok::modal variant="popup" aria-label="Info" icon="ceplok-o-info-circle" x-model="open">Info</x-ceplok::modal>');
        $customPresentation = $this->dom('<x-ceplok::modal variant="popup" aria-label="Info" :icon="svg(\'ceplok-o-info-circle\', \'size-8 text-primary-700\')" x-model="open">Info</x-ceplok::modal>');
        $without = $this->dom('<x-ceplok::modal variant="popup" aria-label="Info" :icon="false" x-model="open">Info</x-ceplok::modal>');

        $this->assertNotNull($this->find($custom, 'dialog')->querySelector('svg'));
        $presentedDialog = $this->find($customPresentation, 'dialog');
        $presentedIcon = $this->childrenOf($presentedDialog)[1]->querySelector('svg');
        $this->assertNotNull($presentedIcon);
        $this->assertHasClasses($presentedIcon, 'size-8 text-primary-700');
        $this->assertLacksClasses($presentedIcon, 'size-12! text-feedback-error');
        $this->assertNull($this->find($without, 'dialog')->querySelector('[class*="text-feedback-error"]'));
        $this->assertPropError(
            '<x-ceplok::modal title="X" :actions="[\'primary\' => [\'label\' => \'Simpan\']]" x-model="open"><x-slot:footer>Footer</x-slot:footer></x-ceplok::modal>',
            'salah satu `actions` atau slot `footer`',
        );
    }

    public function test_modal_terbuka_dari_properti_livewire(): void
    {
        $html = Livewire::test(new class extends Component
        {
            public bool $open = true;

            public function render(): string
            {
                return '<div><x-ceplok::modal wire:model="open" title="Edit">Isi</x-ceplok::modal></div>';
            }
        })->html();
        $root = $this->find($this->parse($html), '[x-data="ceplokModal"]');

        $this->assertSame('true', $root->getAttribute('data-open'));
        $this->assertSame('open', $root->getAttribute('wire:model'));
    }

    public function test_modal_menggabungkan_handler_consumer_event_dan_override_tema_seperti_react(): void
    {
        $dom = $this->dom(<<<'BLADE'
            <div data-theme="dark">
                <x-ceplok::modal
                    :dark-mode="false"
                    title="Edit"
                    wire:open-change="changed($event.detail.open)"
                    x-on:click="track($event)"
                >
                    <x-slot:trigger x-on:click="prepare($event)">Buka</x-slot:trigger>
                    Isi
                </x-ceplok::modal>
            </div>
            BLADE);
        $root = $this->find($dom, '[x-data="ceplokModal"]');
        $trigger = $this->find($root, 'button');
        $dialog = $this->find($root, 'dialog');

        $this->assertSame('changed($event.detail.open)', $root->getAttribute('wire:open-change'));
        $this->assertFalse($dialog->hasAttribute('wire:open-change'));
        $this->assertSame('prepare($event); show($event)', $trigger->getAttribute('x-on:click'));
        $this->assertSame('track($event); if (!$event.defaultPrevented) onClick($event)', $dialog->getAttribute('x-on:click'));
        $this->assertSame('light', $dialog->getAttribute('data-theme'));

        $inherited = $this->dom('<div data-theme="dark"><x-ceplok::modal title="Edit" :actions="[\'secondary\' => [\'label\' => \'Batal\'], \'primary\' => [\'label\' => \'Simpan\']]" x-model="open">Isi</x-ceplok::modal></div>');
        $inheritedDialog = $this->find($inherited, 'dialog');
        $this->assertFalse($inheritedDialog->hasAttribute('data-theme'));
        $inheritedButtons = $this->childrenOf($inheritedDialog)[2]->querySelectorAll('button');
        $this->assertHasClasses($inheritedButtons[0], 'in-data-[theme=dark]:border-gray-50! in-data-[theme=dark]:text-gray-50!');
        $this->assertHasClasses($inheritedButtons[1], 'in-data-[theme=dark]:bg-primary-800! in-data-[theme=dark]:text-white!');

        $explicit = $this->dom('<x-ceplok::modal :dark-mode="false" data-theme="dark" title="Edit"><x-slot:trigger>Buka</x-slot:trigger>Isi</x-ceplok::modal>');
        $this->assertSame('dark', $this->find($explicit, 'dialog')->getAttribute('data-theme'));

        $dark = $this->dom('<x-ceplok::modal dark-mode title="Edit"><x-slot:trigger>Buka</x-slot:trigger>Isi</x-ceplok::modal>');
        $darkTrigger = $this->find($dark, 'body > div > button');
        $this->assertLacksClasses($darkTrigger, 'bg-gray-50! text-gray-700!');
    }

    public function test_modal_memeriksa_prop(): void
    {
        $this->assertPropError('<x-ceplok::modal size="xl"><x-slot:trigger>Buka</x-slot:trigger></x-ceplok::modal>', 'Prop `size` pada <x-ceplok::modal>');
        $this->assertPropError('<x-ceplok::modal variant="popup" title="Judul" aria-label="X"><x-slot:trigger>Buka</x-slot:trigger></x-ceplok::modal>', 'tidak memakai `size` dan `title`');
        $this->assertPropError('<x-ceplok::modal title="Tanpa pembuka">Isi</x-ceplok::modal>', 'memerlukan slot `trigger`');
        $this->assertPropError('<x-ceplok::modal title="Anchor"><x-slot:trigger href="/tujuan">Buka</x-slot:trigger></x-ceplok::modal>', 'anchor tidak didukung');
        $this->assertPropError('<x-ceplok::modal title="Anchor"><x-slot:trigger as="anchor">Buka</x-slot:trigger></x-ceplok::modal>', 'anchor tidak didukung');
    }

    public function test_modal_mengelola_event_native_close_dan_cancel(): void
    {
        foreach (['x-on:close', '@close', 'x-on:cancel', '@cancel'] as $eventAttribute) {
            $this->assertPropError(
                '<x-ceplok::modal title="Dialog" x-model="open" '.$eventAttribute.'="consumer()">Isi</x-ceplok::modal>',
                'mengelola lifecycle native `close` dan `cancel`',
            );
        }

        $dom = $this->dom('<x-ceplok::modal title="Dialog" x-model="open">Isi</x-ceplok::modal>');
        $dialog = $this->find($dom, 'dialog');

        $this->assertSame('onCancel($event)', $dialog->getAttribute('x-on:cancel'));
        $this->assertSame('onNativeClose()', $dialog->getAttribute('x-on:close'));
    }
}
