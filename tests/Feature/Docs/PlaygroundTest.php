<?php

namespace Tests\Feature\Docs;

use CeplokUi\DesignKit\Enums\DrawerNavItemTheme;
use Dom\HTMLDocument;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Playground dan contoh Livewire di halaman docs (komponen satu berkas di
 * resources/views/components/playground).
 */
class PlaygroundTest extends TestCase
{
    /** @return array<string, array{string}> */
    public static function playground(): array
    {
        $names = [
            'alert', 'alert-notice', 'avatar', 'avatar-livewire', 'badge', 'badge-filters', 'breadcrumb', 'button', 'card', 'container',
            'footer', 'hero', 'pagination', 'pagination-list', 'table', 'table-demo', 'popover', 'popover-livewire', 'modal', 'modal-livewire', 'navbar', 'navbar-livewire', 'spinner', 'spinner-loading', 'clipboard', 'clipboard-livewire', 'toast', 'toast-saved',
            'dropdown', 'dropdown-actions', 'dropdown-sort', 'drawer', 'drawer-livewire', 'sidebar', 'sidebar-livewire', 'list-view', 'list-view-livewire',
            'input-field', 'input-field-validate', 'floating-label', 'floating-label-fill', 'text-area', 'text-area-send',
            'select', 'select-region', 'search', 'search-live', 'datepicker', 'datepicker-filter', 'upload', 'upload-livewire',
            'radio', 'radio-livewire', 'toggle', 'toggle-livewire', 'checkbox', 'checkbox-livewire',
            'timeline', 'timeline-livewire', 'table-of-contents',
        ];

        return array_combine($names, array_map(fn (string $name) => ["playground.{$name}"], $names));
    }

    #[DataProvider('playground')]
    public function test_playground_dirender(string $name): void
    {
        $this->assertNotSame('', trim(Livewire::test($name)->html()));
    }

    public function test_daftar_playground_di_tes_ini_lengkap(): void
    {
        $files = array_map(
            fn (string $file) => 'playground.'.str_replace('⚡', '', basename($file, '.blade.php')),
            glob(resource_path('views/components/playground/*.blade.php')),
        );

        $this->assertEqualsCanonicalizing(array_column(self::playground(), 0), $files);
    }

    public function test_button_merender_ulang_tombol_dan_kode_penggunaannya(): void
    {
        $component = Livewire::test('playground.button')
            ->set('variant', 'outline')
            ->set('theme', 'green')
            ->set('size', 'xl');

        $dom = $this->domOf($component);

        $this->assertHasClasses($this->find($dom, 'div.min-h-45 > button'), 'border-green-700 text-green-700 h-[46px] text-xl');
        $this->assertSame('Outline', trim($this->find($dom, '[aria-label="Pilih variant"] [aria-pressed="true"]')->textContent));

        $code = $this->code($dom);

        $this->assertStringContainsString('variant="outline"', $code);
        $this->assertStringContainsString('theme="green"', $code);
        $this->assertStringContainsString('size="xl"', $code);
    }

    public function test_button_icon_only_melepas_ikon_kiri_kanan(): void
    {
        $component = Livewire::test('playground.button')->set('iconOnly', true);

        $component->assertSet('icons', 'none');

        $dom = $this->domOf($component);
        $button = $this->find($dom, 'div.min-h-45 > button');

        $this->assertSame('Kirim pesan', $button->getAttribute('aria-label'));
        $this->assertHasClasses($button, 'rounded-full');
        $this->assertStringContainsString('icon-only', $this->code($dom));
        $this->assertStringNotContainsString('left-icon', $this->code($dom));
    }

    public function test_button_playground_mengikuti_dark_mode_terbaru(): void
    {
        $component = Livewire::test('playground.button')
            ->set('dark', true)
            ->set('variant', 'outline')
            ->set('theme', 'purple');

        $dom = $this->domOf($component);
        $button = $this->find($dom, 'div.min-h-45 > button');

        $this->assertHasClasses($button, 'border-gray-50 text-gray-50 hover:bg-white hover:text-gray-700');
        $this->assertLacksClasses($button, 'border-purple-800 text-purple-800');
        $this->assertSame('Dark', trim($this->find($dom, '[aria-label="Pilih tampilan"] [aria-pressed="true"]')->textContent));
        $this->assertStringContainsString('dark-mode', $this->code($dom));
        $this->assertStringNotContainsString('tone=', $this->code($dom));
    }

    public function test_typography_mendahului_tampilan_di_playground(): void
    {
        foreach (['avatar', 'clipboard', 'dropdown', 'modal', 'navbar', 'popover'] as $name) {
            $dom = $this->domOf(Livewire::test("playground.{$name}"));
            $groups = $dom->querySelectorAll('div.mt-4.grid[x-data] [role="group"]');

            $this->assertSame('Pilih font', $groups->item(0)?->getAttribute('aria-label'), $name);
            $this->assertSame('Pilih tampilan', $groups->item(1)?->getAttribute('aria-label'), $name);
        }

        $spinner = $this->domOf(Livewire::test('playground.spinner'));
        $groups = $spinner->querySelectorAll('div.mt-4.grid[x-data] [role="group"]');

        $this->assertSame(1, $groups->length);
        $this->assertSame('Pilih size', $groups->item(0)?->getAttribute('aria-label'));
    }

    public function test_modal_playground_preview_dan_snippet_selaras(): void
    {
        $default = Livewire::test('playground.modal');
        $defaultDom = $this->domOf($default);
        $defaultDialog = $this->find($defaultDom, 'dialog');
        $defaultButtons = $this->childrenOf($defaultDialog)[2]->querySelectorAll('button');

        $this->assertSame('Ketentuan Layanan', trim($this->find($defaultDialog, 'h2')->textContent));
        $this->assertCount(1, $defaultButtons);
        $this->assertSame('Ya, saya setuju', trim($defaultButtons[0]->textContent));
        $this->assertStringContainsString('⟦title⟧="Ketentuan Layanan"', $default->get('usage'));

        $popup = Livewire::test('playground.modal')->set('variant', 'popup');
        $popupDialog = $this->find($this->domOf($popup), 'dialog');
        $popupButtons = $this->childrenOf($popupDialog)[2]->querySelectorAll('button');

        $this->assertCount(2, $popupButtons);
        $this->assertSame('Tidak, Batalkan', trim($popupButtons[0]->textContent));
        $this->assertSame('Ya, hapus konten ini', trim($popupButtons[1]->textContent));

        $nested = Livewire::test('playground.modal')->set('example', 'nested');
        $nestedDom = $this->domOf($nested);
        $dialogs = $nestedDom->querySelectorAll('dialog');
        $nestedCode = $nested->get('usage');

        $this->assertCount(2, $dialogs);
        $this->assertSame(
            'if (!$event.detail.open) popupOpen = false',
            $dialogs->item(0)->parentElement->getAttribute('x-on:open-change'),
        );
        $this->assertStringContainsString('popupOpen = false', $nestedCode);
        $this->assertStringContainsString("'primary' => ['label' => 'Selesai'", $nestedCode);
        $this->assertStringContainsString("'danger' => ['label' => 'Ya, hapus konten ini'", $nestedCode);
        $this->assertStringContainsString('⟦x-model⟧="defaultOpen"', $nestedCode);
        $this->assertStringContainsString('⟦aria-label⟧="Konfirmasi hapus konten"', $nestedCode);

        $longCode = Livewire::test('playground.modal')->set('example', 'long')->get('usage');
        $this->assertStringContainsString('Modal dapat memuat informasi yang perlu dibaca', $longCode);
        $this->assertStringContainsString('Consumer tetap menentukan hasil aksi', $longCode);
        $this->assertStringNotContainsString('Kalau proses simpannya lama', $longCode);
    }

    public function test_tampilan_adalah_kontrol_pertama_setelah_typography(): void
    {
        foreach (['button', 'list-view', 'drawer'] as $name) {
            $dom = $this->domOf(Livewire::test("playground.{$name}"));
            $font = $this->find($dom, '#playground [aria-label="Pilih font"]')->closest('div.mt-2');
            $tampilan = $this->find($dom, '#playground [aria-label="Pilih tampilan"]')->closest('div.mt-2');

            $this->assertSame('Typography', trim($font->previousElementSibling->textContent));
            $this->assertSame($font->parentElement->nextElementSibling, $tampilan->parentElement);
        }
    }

    public function test_clipboard_playground_mengikuti_kontrol(): void
    {
        $component = Livewire::test('playground.clipboard')
            ->set('variant', 'segmented')
            ->set('platform', 'mobile')
            ->set('withPrefix', true);

        $dom = $this->domOf($component);
        $root = $this->find($dom, 'div[x-data="ceplokClipboard"]');
        $input = $this->find($root, 'input');
        $label = $this->find($root, 'label');
        $prefix = $this->find($root, 'span.bg-clipboard-prefix-surface');
        $button = $this->find($root, 'button[aria-label="Copy to clipboard"]');
        $code = $component->get('usage');

        $this->assertSame('INV-2026-001', $root->getAttribute('data-value'));
        $this->assertSame($input->getAttribute('id'), $label->getAttribute('for'));
        $this->assertSame('Nomor referensi', trim($label->textContent));
        $this->assertHasClasses($input, 'h-9.25 px-3 text-xs');
        $this->assertSame('ID', trim($prefix->textContent));
        $this->assertSame('Copy to clipboard', $button->getAttribute('aria-label'));
        $this->assertStringContainsString('variant⟧="segmented"', $code);
        $this->assertStringContainsString('platform⟧="mobile"', $code);
        $this->assertStringContainsString('prefix⟧="ID"', $code);
    }

    public function test_clipboard_livewire_mencatat_event_hasil_salin(): void
    {
        $component = Livewire::test('playground.clipboard-livewire');

        $component->assertSeeText('Belum ada aktivitas salin.');
        $component->call('copied', 'INV-2026-001')->assertSeeText('Berhasil disalin: INV-2026-001');
        $component->call('failed')->assertSeeText('Penyalinan gagal.');

        $root = $this->find($this->domOf($component), 'div[x-data="ceplokClipboard"]');
        $this->assertSame('copied($event.detail.value)', $root->getAttribute('wire:copy-success'));
        $this->assertSame('failed', $root->getAttribute('wire:copy-error'));
    }

    public function test_popover_livewire_mengikat_state_dan_event_perubahan(): void
    {
        $component = Livewire::test('playground.popover-livewire');

        $component->assertSeeText('Popover tertutup');
        $component->call('changed', true)
            ->assertSet('open', true)
            ->assertSeeText('Popover terbuka');

        $root = $this->find($this->domOf($component), 'div[x-data="ceplokPopover"]');
        $this->assertSame('open', $root->getAttribute('wire:model.live'));
        $this->assertSame('changed($event.detail.open)', $root->getAttribute('wire:open-change'));
        $this->assertSame('polite', $this->find($this->domOf($component), 'p[aria-live]')->getAttribute('aria-live'));
    }

    public function test_navbar_livewire_meneruskan_aksi_destination_ke_consumer(): void
    {
        $component = Livewire::test('playground.navbar-livewire')
            ->assertSet('pilihan', 'Belum ada')
            ->call('pilih', 'Layanan')
            ->assertSet('pilihan', 'Layanan');

        $dom = $this->domOf($component);
        $this->assertSame("pilih('Layanan')", $this->find($dom, 'a[href="#layanan"]')->getAttribute('wire:click'));
        $this->assertStringContainsString('Item terakhir dipilih: Layanan', preg_replace('/\s+/', ' ', $this->find($dom, 'p[role="status"]')->textContent));
    }

    public function test_avatar_playground_nama_kosong_tetap_valid_dan_kode_mewakili_preview(): void
    {
        $component = Livewire::test('playground.avatar')
            ->set('content', 'auto')
            ->set('name', '   ');

        $component->assertSeeText('Nama kosong memakai inisial UI agar fallback tetap valid.');
        $code = $component->get('usage');
        $this->assertStringContainsString('initials⟧="UI"', $code);
        $this->assertStringContainsString('alt⟧=""', $code);
        $this->assertStringContainsString('<span>Tanpa nama</span>', $code);
        $this->assertStringNotContainsString('name⟧=', $code);

        $dom = $this->domOf($component);
        $avatar = $this->find($dom, 'div.min-h-30 > div.grid');
        $this->assertFalse($avatar->hasAttribute('role'));
        $this->assertSame('UI', trim($this->find($avatar, 'span')->textContent));
    }

    public function test_avatar_profile_fallback_hanya_aktif_pada_mode_profile(): void
    {
        $component = Livewire::test('playground.avatar');
        $buttons = fn () => $this->domOf($component)->querySelectorAll('[aria-label="Pilih ilustrasi profil"] button');

        $this->assertTrue($buttons()->item(0)->hasAttribute('disabled'));
        $this->assertTrue($buttons()->item(1)->hasAttribute('disabled'));

        $component->set('content', 'profile');

        $this->assertFalse($buttons()->item(0)->hasAttribute('disabled'));
        $this->assertFalse($buttons()->item(1)->hasAttribute('disabled'));
    }

    public function test_avatar_livewire_mengikuti_pengguna_aktif(): void
    {
        $component = Livewire::test('playground.avatar-livewire');

        $component->assertSeeText('Putri Handayani');
        $this->assertNotNull($this->domOf($component)->querySelector('img[src="/images/avatar-sample.svg"]'));

        $component->call('select', 1)->assertSet('selected', 1)->assertSeeText('Rafli Arandhana');
        $avatar = $this->find($this->domOf($component), 'div.grid');

        $this->assertNull($avatar->querySelector('img[x-ref="img"]'));
        $this->assertSame('RA', trim($this->find($avatar, 'span[aria-hidden="true"]')->textContent));
    }

    public function test_button_as_anchor_merender_tautan(): void
    {
        $dom = $this->domOf(Livewire::test('playground.button')->set('as', 'anchor'));

        $this->assertSame(route('foundations.colors'), $this->find($dom, 'div.min-h-45 > a')->getAttribute('href'));
    }

    public function test_timeline_menulis_isi_lengkap_item_dan_mengikuti_kontrol(): void
    {
        $component = Livewire::test('playground.timeline')
            ->set('count', 2)
            ->set('lampiran', 'unduh')
            ->set('platform', 'mobile');

        $code = $component->get('usage');

        $this->assertStringContainsString("'role' => 'Role / Department',", $code);
        $this->assertStringContainsString("'time' => '2026-01-01 09:05',", $code);
        $this->assertStringContainsString("'elapsed' => '5 minutes',", $code);
        $this->assertStringContainsString("'details' => 'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',", $code);
        $this->assertStringContainsString("['name' => 'sample-document-02.pdf', 'href' => asset('files/sample-document.pdf'), ⟦'download'⟧ => 'sample-document-02.pdf'],", $code);
        $this->assertStringContainsString("'status' => ['label' => 'Badge', 'icon' => 'ceplok-s-clock', 'dismissible' => true],", $code);
        $this->assertStringContainsString('⟦platform⟧="mobile"', $code);
        $this->assertSame(2, substr_count($code, "'name' => 'User 0"));
        $this->assertStringNotContainsString('⟦size⟧', $code);

        $dom = $this->domOf($component);
        $links = $dom->querySelectorAll('ol a');

        $this->assertSame('01 Jan 2026 · 09:05', $dom->querySelectorAll('ol time')->item(1)->textContent);
        $this->assertCount(2, $links);
        $this->assertSame('sample-document-02.pdf', $links->item(0)->getAttribute('download'));
        $this->assertSame(asset('files/sample-document.pdf'), $links->item(0)->getAttribute('href'));
    }

    public function test_timeline_desktop_tidak_menyempit_di_bawah_lebar_minimumnya(): void
    {
        $component = Livewire::test('playground.timeline');
        $timeline = $this->find($this->domOf($component), 'ol');

        $this->assertSame('min-width: 41rem', $timeline->parentElement->getAttribute('style'));
        $this->assertHasClasses($timeline->parentElement->parentElement, 'ds-scroll-x overflow-x-auto');

        // Mobile mengikuti lebar artboard desainnya, jadi panggungnya tidak perlu digeser.
        $timeline = $this->find($this->domOf($component->set('platform', 'mobile')), 'ol');

        $this->assertFalse($timeline->parentElement->hasAttribute('style'));
        $this->assertLacksClasses($timeline->parentElement->parentElement, 'ds-scroll-x overflow-x-auto');
    }

    public function test_timeline_menutup_status_lewat_wire_dismiss(): void
    {
        $component = Livewire::test('playground.timeline-livewire');
        $badges = fn () => $this->domOf($component)->querySelectorAll('ol [wire\:dismiss]');

        $this->assertCount(3, $badges());
        $this->assertSame('tutupStatus(1)', $badges()->item(1)->getAttribute('wire:dismiss'));

        $component->call('tutupStatus', 1);

        $this->assertCount(2, $badges());
        $this->assertStringNotContainsString('Terverifikasi', $component->html());
        $this->assertStringContainsString('1 dari 3 status ditutup.', $component->html());

        $component->call('pulihkan');

        $this->assertCount(3, $badges());
    }

    public function test_filter_badge_terikat_wire_model_dan_wire_dismiss(): void
    {
        $component = Livewire::test('playground.badge-filters')
            ->set('filters.aktif', false)
            ->call('removed', 'Status');

        $component->assertSet('last', 'Status')->assertSeeText('terakhir dihapus: Status');

        $dom = $this->domOf($component);

        $this->assertSame('2', trim($this->find($dom, 'strong')->textContent));
        $this->assertSame('display: none;', $this->find($dom, 'span[wire\:model\.live="filters.aktif"]')->getAttribute('style'));
        $this->assertFalse($this->find($dom, 'span[wire\:model\.live="filters.jakarta"]')->hasAttribute('style'));

        $component->call('restore')->assertSet('filters', ['aktif' => true, 'jakarta' => true, 'tahun' => true])->assertSet('last', null);
    }

    public function test_alert_notice_tersembunyi_dan_tombol_tampilkan_lagi_aktif(): void
    {
        $component = Livewire::test('playground.alert-notice');

        $this->assertTrue($this->find($this->domOf($component), 'button[wire\:click]')->hasAttribute('disabled'));

        $component->set('notice', false)->call('dismissed');
        $dom = $this->domOf($component);

        $alert = $this->find($dom, 'div[role="alert"]');

        $this->assertSame('ceplokDismissible', $alert->getAttribute('x-data'));
        $this->assertSame('display: none;', $alert->getAttribute('style'));
        $this->assertFalse($this->find($dom, 'button[wire\:click]')->hasAttribute('disabled'));
        $component->assertSeeText('ditutup 1×');
    }

    public function test_toast_tersimpan_muncul_setelah_aksi_server(): void
    {
        $component = Livewire::test('playground.toast-saved');

        $this->assertSame('display: none;', $this->find($this->domOf($component), 'div[role="status"]')->getAttribute('style'));

        $component->call('save')->assertSet('saved', true)->assertSet('count', 1);
        $toast = $this->find($this->domOf($component), 'div[role="status"]');

        $this->assertSame('ceplokDismissible', $toast->getAttribute('x-data'));
        $this->assertFalse($toast->hasAttribute('style'));
        $this->assertStringContainsString('Data #1 berhasil disimpan!', $toast->textContent);
    }

    public function test_pagination_menjaga_halaman_aktif_dalam_batas(): void
    {
        Livewire::test('playground.pagination')
            ->set('current', 50)->assertSet('current', 50)
            ->set('total', 20)->assertSet('current', 20)
            ->set('current', 0)->assertSet('current', 1)
            ->set('total', 0)->assertSet('total', 1);
    }

    public function test_daftar_pengajuan_membaca_dan_menjepit_halaman_dari_alamat(): void
    {
        $component = Livewire::withQueryParams(['halaman' => 3])->test('playground.pagination-list');

        $component->assertSet('page', 3)->assertSeeText('Pengajuan #011')->assertDontSeeText('Pengajuan #010');

        $component->set('page', 99)->assertSet('page', 9)->assertSeeText('Halaman 9 dari 9 · 42 pengajuan');

        $rows = $this->domOf($component)->querySelectorAll('ul > li');

        $this->assertCount(2, $rows);
        $this->assertStringContainsString('Pengajuan #042', $rows->item(1)->textContent);
    }

    public function test_table_tampilan_mobile_menyempitkan_panggung(): void
    {
        $component = Livewire::test('playground.table');
        $this->assertNotNull($this->domOf($component)->querySelector('.max-w-\[1024px\]'));

        // Tabel di panggung 390px lebih sempit dari 640px, jadi rupa compact-nya muncul sendiri.
        $dom = $this->domOf($component->set('view', 'mobile'));
        $this->assertNotNull($dom->querySelector('.max-w-\[390px\]'));
        $this->assertNull($dom->querySelector('.max-w-\[1024px\]'));
    }

    public function test_table_mode_gelap_memasang_dark_mode_dan_kodenya(): void
    {
        $component = Livewire::test('playground.table')->set('mode', 'dark');
        $dom = $this->domOf($component);

        $this->assertSame('dark', $this->find($dom, '[x-data="ceplokTable"]')->getAttribute('data-theme'));
        $this->assertStringContainsString('dark-mode', $this->code($dom));
    }

    /**
     * Label Playground mengikuti docs React (usulan standar): nama aksesibel
     * kontrol beserta pilihannya, berurutan.
     *
     * @return array<string, array{string, string, list<string>}>
     */
    public static function labelKontrol(): array
    {
        return [
            'container tampilan' => ['container', 'Pilih tampilan', ['Light', 'Dark']],
            'container size' => ['container', 'Pilih size', ['Prose', 'Default', 'Wide', 'Full']],
            'container platform' => ['container', 'Pilih platform', ['Mobile', 'Desktop', 'Custom']],
            'card tampilan' => ['card', 'Pilih tampilan', ['Light', 'Dark']],
            'card platform' => ['card', 'Pilih platform', ['Mobile', 'Desktop']],
            'card image' => ['card', 'Tampilkan gambar', ['Ada', 'Tidak ada']],
            'card actions' => ['card', 'Pilih actions', ['Dua tombol', 'Satu tombol', 'Tautan', 'Tanpa aksi']],
            'hero type' => ['hero', 'Pilih type', ['Image Left', 'Image Right', 'Centered']],
            'hero platform' => ['hero', 'Pilih platform', ['Mobile', 'Desktop']],
            'hero image orientation' => ['hero', 'Pilih image orientation', ['Portrait', 'Landscape']],
            'footer platform' => ['footer', 'Pilih platform', ['Mobile', 'Desktop']],
            'toc platform' => ['table-of-contents', 'Pilih platform', ['Mobile', 'Desktop']],
            'toc title' => ['table-of-contents', 'Tampilkan judul', ['Ada', 'Tidak ada']],
            'toc anchor' => ['table-of-contents', 'Pakai anchor', ['Ya', 'Tidak']],
            'badge size' => ['badge', 'Pilih size', ['S', 'L']],
            'badge ikon kiri' => ['badge', 'Tampilkan ikon kiri', ['Ada', 'Tidak ada']],
            'table align' => ['table', 'Pilih align isi sel', ['Left', 'Center', 'Right']],
            'table max width' => ['table', 'Pakai max width di kolom Catatan', ['Ya', 'Tidak']],
            'table striped' => ['table', 'Pakai baris zebra', ['Ya', 'Tidak']],
            'table selectable' => ['table', 'Tampilkan checkbox baris', ['Ada', 'Tidak ada']],
        ];
    }

    /** @param  list<string>  $pilihan */
    #[DataProvider('labelKontrol')]
    public function test_label_kontrol_playground_sama_dengan_react(string $nama, string $kontrol, array $pilihan): void
    {
        $dom = $this->domOf(Livewire::test('playground.'.$nama));
        $buttons = $dom->querySelectorAll('[aria-label="'.$kontrol.'"] button');

        $this->assertSame($pilihan, array_map(fn ($b) => trim($b->textContent), iterator_to_array($buttons)));
        // Pilihan Platform tanpa ikon.
        foreach ($buttons as $button) {
            $this->assertNull($button->querySelector('svg'), "{$nama} · {$kontrol}");
        }
    }

    public function test_playground_container_tanpa_kontrol_typography(): void
    {
        // Sama dengan docs React (`<Controls fonts={false}>`): Container tidak memasang font.
        $dom = $this->domOf(Livewire::test('playground.container'));

        $this->assertNull($dom->querySelector('[aria-label="Pilih font"]'));
        $this->assertNotNull($dom->querySelector('[aria-label="Pilih tampilan"]'));
    }

    public function test_urutan_kontrol_table_sama_dengan_react(): void
    {
        $dom = $this->domOf(Livewire::test('playground.table')->set('rowActions', true));
        // Label x-docs.control: span yang langsung diikuti pembungkus isinya.
        $controls = array_filter(
            iterator_to_array($dom->querySelectorAll('span.uppercase')),
            fn ($el) => $el->nextElementSibling?->classList->contains('mt-2') === true,
        );
        $labels = array_values(array_map(fn ($el) => trim($el->textContent), $controls));

        $this->assertSame([
            'Typography', 'Tampilan', 'Platform', 'Jumlah data', 'Size', 'Header align', 'Align', 'Max width',
            'Striped', 'Selectable', 'Search', 'Filter', 'Actions', 'Kolom aksi', 'Icon size', 'Preview',
            'Kolom bertingkat', 'Pagination', 'Theme pagination',
        ], $labels);

        // Icon size dan Theme pagination hanya tampil bila induknya aktif.
        $tanpa = $this->domOf(Livewire::test('playground.table')->set('rowActions', false)->set('paginate', false));
        $this->assertNull($tanpa->querySelector('[aria-label="Pilih icon size tombol aksi"]'));
        $this->assertNull($tanpa->querySelector('[aria-label="Pilih theme pagination"]'));
    }

    public function test_table_align_dan_max_width_catatan_ikut_kode(): void
    {
        $component = Livewire::test('playground.table');
        $dom = $this->domOf($component);

        // Bawaan: isi kiri, Catatan dibatasi 16rem, dan kodenya menuliskannya.
        $this->assertNotNull($dom->querySelector('tbody td.text-left div.line-clamp-2[style="max-width: 16rem"]'));
        $this->assertStringContainsString("['key' => 'catatan', 'header' => 'Catatan', 'align' => 'left', 'max-width' => '16rem'],", $this->code($dom));

        $dom = $this->domOf($component->set('align', 'center')->set('maxWidth', false));
        $this->assertNull($dom->querySelector('tbody .line-clamp-2'));
        $this->assertNotNull($dom->querySelector('tbody td.text-center'));
        $this->assertNull($dom->querySelector('tbody td.text-left'));
        $this->assertStringContainsString("['key' => 'catatan', 'header' => 'Catatan', 'align' => 'center'],", $this->code($dom));
    }

    public function test_contoh_server_tunda_pencarian_dan_hitung_request(): void
    {
        $component = Livewire::test('playground.table-demo', ['example' => 'server']);
        $dom = $this->domOf($component);

        // Bawaan On: pencarian ditunda 300ms, dan request pertama sudah terhitung.
        $this->assertTrue($this->find($dom, 'input[type="search"]')->hasAttribute('wire:model.live.debounce.300ms'));
        $this->assertSame('On', trim($this->find($dom, '[aria-label="Tunda pencarian"] [aria-pressed="true"]')->textContent));
        $this->assertStringContainsString('Request terkirim: 1', preg_replace('/\s+/', ' ', $dom->body->textContent));

        // Pencarian, halaman, dan urutan masing-masing satu request; pencarian kembali ke halaman 1.
        $component->set('page', 3)->assertSet('sent', 2)
            ->set('q', 'record 12')->assertSet('sent', 3)->assertSet('page', 1)
            ->call('sortBy', ['key' => 'field1', 'direction' => 'asc'])->assertSet('sent', 4);

        // Off: setiap huruf langsung dikirim. Mengganti pilihannya sendiri bukan request data.
        $dom = $this->domOf($component->set('debounce', false)->assertSet('sent', 4));
        $input = $this->find($dom, 'input[type="search"]');
        $this->assertTrue($input->hasAttribute('wire:model.live'));
        $this->assertFalse($input->hasAttribute('wire:model.live.debounce.300ms'));
    }

    public function test_contoh_compact_bercheckbox_dan_hapus_lewat_modal(): void
    {
        $component = Livewire::test('playground.table-demo', ['example' => 'compact']);
        $dom = $this->domOf($component);

        // Checkbox baris ada; "Hapus Data" redup sampai ada yang dicentang.
        $this->assertNotNull($dom->querySelector('tbody input[type="checkbox"]'));
        $trigger = $this->find($dom, 'button[aria-haspopup="dialog"]');
        $this->assertTrue($trigger->hasAttribute('disabled'));

        $dom = $this->domOf($component->set('selected', [1]));
        $this->assertFalse($this->find($dom, 'button[aria-haspopup="dialog"]')->hasAttribute('disabled'));
        $this->assertStringContainsString('menghapus 1 data terpilih?', $this->find($dom, 'dialog[aria-label="Konfirmasi hapus data"]')->textContent);

        $component->call('deleteSelected')->assertSet('deleted', [1])->assertSet('selected', []);
        $this->assertNull($this->domOf($component)->querySelector('tbody tr input[aria-label="Pilih baris 1"][checked]'));
    }

    public function test_table_hapus_baris_menunggu_konfirmasi_modal(): void
    {
        $component = Livewire::test('playground.table')
            ->call('askDeleteRow', 3)
            ->assertSet('confirmingDelete', true)
            ->assertSet('deleted', []);

        // Modal popup terkontrol menyebut nama barisnya; belum ada yang terhapus.
        $nama = $component->instance()->pendingDeleteName();
        $this->assertNotSame('', $nama);
        $dom = $this->domOf($component);
        $dialog = $this->find($dom, 'dialog[aria-label="Konfirmasi hapus data"][data-open], [wire\\:model="confirmingDelete"] dialog');
        $this->assertStringContainsString("menghapus data {$nama}?", $dialog->textContent);
        $this->assertStringContainsString('Ya, hapus data ini', $dialog->textContent);
        $this->assertNull($dom->querySelector('[wire\\:confirm]'));

        $component->call('confirmDeleteRow')
            ->assertSet('deleted', [3])
            ->assertSet('confirmingDelete', false)
            ->assertSet('deleteId', null);
    }

    public function test_table_hapus_data_terpilih_lewat_modal_toolbar(): void
    {
        $dom = $this->domOf(Livewire::test('playground.table')->set('toolbarActions', true)->set('selectable', true)->set('selected', [1, 2]));
        $toolbar = $this->find($dom, '[x-data="ceplokTable"] > div:first-child');
        $trigger = $this->find($toolbar, 'button[aria-haspopup="dialog"]');
        $dialog = $this->find($toolbar, 'dialog[aria-label="Konfirmasi hapus data"]');

        $this->assertStringContainsString('Hapus Data', $trigger->textContent);
        $this->assertFalse($trigger->hasAttribute('disabled'));
        $this->assertStringContainsString('menghapus 2 data terpilih?', $dialog->textContent);
        $this->assertSame('deleteSelected', $this->find($dialog, 'button[wire\\:click]')->getAttribute('wire:click'));
        $this->assertNull($dom->querySelector('[wire\\:confirm]'));
    }

    public function test_contoh_table_gelap_empat_baris_per_halaman_dan_badge_ikut_gelap(): void
    {
        $dom = $this->domOf(Livewire::test('playground.table-demo', ['example' => 'dark']));

        $this->assertSame('dark', $this->find($dom, '[x-data="ceplokTable"]')->getAttribute('data-theme'));
        $this->assertCount(4, $dom->querySelectorAll('tbody tr'));
        $this->assertNotNull($dom->querySelector('tbody span[class*="-900"][class*="-300"]'));
    }

    public function test_container_menjepit_lebar_ruang_kustom(): void
    {
        Livewire::test('playground.container')
            ->set('width', 100)->assertSet('width', 320)
            ->set('width', 5000)->assertSet('width', 1600);
    }

    public function test_sidebar_playground_menyesuaikan_state(): void
    {
        $component = Livewire::test('playground.sidebar')
            ->set('collapse', 'collapsed')
            ->set('theme', 'dark')
            ->set('separator', 'hide')
            ->call('selectMenu', 'Menu 4');

        $dom = $this->domOf($component);
        $this->assertStringContainsString('collapsed', $this->code($dom));
        $this->assertStringContainsString('dark-mode', $this->code($dom));
        $this->assertStringContainsString(':items="$items"', $this->code($dom));
        $component->assertSet('activeMenu', 'Menu 4')->assertSeeText('Menu 4');
        $this->assertNotNull($this->find($dom, '[wire\\:click*="selectMenu"]'));
        $this->assertStringContainsString("'w-[72px]': collapsed", $component->html());
        // Padanan onCollapse: tombol collapse aktif lewat wire:collapse, bukan show-collapse-button.
        $this->assertStringContainsString('wire:collapse="$toggle(\'collapsed\')"', $this->code($dom));
        $this->assertStringNotContainsString('show-collapse-button', $this->code($dom));
        $this->assertNotNull($this->find($dom, '[x-bind\\:class*="$store.preview.font"]'));
    }

    public function test_list_view_playground_mengirim_slot_badge_hanya_saat_kontrol_aktif(): void
    {
        $withoutBadge = $this->domOf(Livewire::test('playground.list-view')->set('hasBadge', false));
        $withoutCard = $this->find($withoutBadge, 'article');

        $this->assertHasClasses($withoutCard, 'min-h-[81px]');
        $this->assertLacksClasses($withoutCard, 'min-h-[108px]');
        $this->assertStringNotContainsString('<x-slot:badge>', $this->code($withoutBadge));

        $withBadge = $this->domOf(Livewire::test('playground.list-view')->set('hasBadge', true));
        $withCard = $this->find($withBadge, 'article');

        $this->assertHasClasses($withCard, 'min-h-[108px]');
        $this->assertStringContainsString('<x-slot:badge>', $this->code($withBadge));
    }

    public function test_list_view_livewire_memperbarui_detail_dokumen_tanpa_navigasi(): void
    {
        $component = Livewire::test('playground.list-view-livewire')
            ->call('selectDocument', 'meeting-notes');

        $component
            ->assertSet('selectedId', 'meeting-notes')
            ->assertSet('interactionCount', 1)
            ->assertSeeText('Catatan keputusan dan tindak lanjut rapat tim terbaru.')
            ->assertSeeText('Interaksi:');

        $dom = $this->domOf($component);
        $item = $this->find($dom, 'div[x-bind\:class*="selectedId"]');
        $button = collect(iterator_to_array($dom->querySelectorAll('button'), false))
            ->first(fn ($element) => $element->getAttribute('wire:click') === "selectDocument('meeting-notes')");

        $this->assertStringContainsString('ring-primary-500', $item->getAttribute('x-bind:class'));
        $this->assertNotNull($button);
        $this->assertSame("selectDocument('meeting-notes')", $button->getAttribute('wire:click'));
        $this->assertFalse($item->hasAttribute('wire:click'));
    }

    public function test_sidebar_livewire_memperbarui_skeleton_dan_state_tanpa_navigasi(): void
    {
        $component = Livewire::test('playground.sidebar-livewire')
            ->call('navigasi', 'Pesanan')
            ->set('collapsed', true);

        $component
            ->assertSet('halaman', 'Pesanan')
            ->assertSet('jumlahKlik', 1)
            ->assertSet('collapsed', true)
            ->assertSeeText('Konten Pesanan');

        $dom = $this->domOf($component);
        $sidebar = $this->find($dom, 'aside[x-data="ceplokSidebar"]');

        // Klik menu lewat `attributes` per item (padanan onClick), tanpa hack x-on:click.capture.
        $this->assertFalse($sidebar->hasAttribute('x-on:click.capture'));
        $menu = $this->find($sidebar, 'a[wire\\:click="navigasi(\'Pesanan\')"]');
        $this->assertSame('page', $menu->getAttribute('aria-current'));
        $this->assertTrue($menu->hasAttribute('x-on:click.prevent'));
        $this->assertStringContainsString('$wire.set(\'collapsed\'', $component->html());
        $this->assertStringNotContainsString('Tutup Sidebar', $component->html());
    }

    public function test_drawer_playground_merender_ulang_kontrol_dan_bisa_ditutup(): void
    {
        $component = Livewire::test('playground.drawer');

        $component->assertSet('open', false)
            ->set('open', true)
            ->set('theme', 'purple')
            ->set('icons', false)
            ->set('dark', true)
            ->set('open', false);

        $component->assertSet('theme', DrawerNavItemTheme::Purple)
            ->assertSet('icons', false)
            ->assertSet('dark', true)
            ->assertSet('open', false);

        $dom = $this->domOf($component);

        $this->assertSame('Dark', trim($this->find($dom, '[aria-label="Pilih tampilan"] [aria-pressed="true"]')->textContent));
        $this->assertSame('Tidak ada', trim($this->find($dom, '[aria-label="Tampilkan ikon"] [aria-pressed="true"]')->textContent));
        $this->assertNotNull($this->find($dom, '[data-preview]'));
        $this->assertNotNull($this->find($dom, '.bg-gray-950'));
    }

    public function test_drawer_playground_memindahkan_sorotan_aktif_ke_menu_yang_dipilih(): void
    {
        // Seperti React: klik menu memindahkan sorotan dan Playground menutup Drawer lewat `attributes`.
        $component = Livewire::test('playground.drawer')->call('pilih', 'Menu 1');
        $dom = $this->domOf($component);

        $menu1 = $this->find($dom, '[data-preview] button[wire\\:click="pilih(\'Menu 1\')"]');
        $this->assertHasClasses($menu1, 'bg-blue-50 text-blue-600');
        $this->assertSame('drawerOpen = false', $menu1->getAttribute('x-on:click'));
        $this->assertLacksClasses($this->find($dom, '[data-preview] button[wire\\:click="pilih(\'Menu 3 - sub menu 1\')"]'), 'bg-blue-50/70');
        $this->assertStringNotContainsString('drawer-navigate', $component->html());
        $component->assertSeeText('Anda sedang berada di halaman utama Menu 1.');
    }

    public function test_canvas_livewire_drawer_membuka_panel_dan_memilih_menu(): void
    {
        $component = Livewire::test('playground.drawer-livewire');

        $component->assertSet('buka', false)
            ->set('buka', true)
            ->assertSeeText('Beranda')
            ->assertSeeText('Pesan Masuk')
            ->call('pilihMenu', 'Laporan')
            ->assertSet('buka', false)
            ->assertSet('menuTerpilih', 'Laporan')
            ->assertSeeText('Menu terpilih:')
            ->assertDontSee('<dialog', false);
    }

    private function domOf(Testable $component): HTMLDocument
    {
        return $this->parse($component->html());
    }

    /** Teks kode pada blok Penggunaan, tanpa markup sorotannya. */
    private function code(HTMLDocument $dom): string
    {
        return $this->find($dom, 'pre > code')->textContent;
    }
}
