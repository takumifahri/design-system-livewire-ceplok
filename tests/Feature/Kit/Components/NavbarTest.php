<?php

namespace Tests\Feature\Kit\Components;

use Tests\TestCase;

class NavbarTest extends TestCase
{
    private function brand(): string
    {
        return ":brand=\"['content' => 'Ceplok', 'href' => '/', 'ariaLabel' => 'Ceplok']\"";
    }

    public function test_front_office_merender_destination_disclosure_dan_guest_actions(): void
    {
        $dom = $this->dom('<x-ceplok::navbar navbar-type="front-office" '.$this->brand().' :items="[
            [\'type\' => \'destination\', \'id\' => \'home\', \'label\' => \'Beranda\', \'href\' => \'/\', \'current\' => true],
            [\'type\' => \'disclosure\', \'id\' => \'services\', \'label\' => \'Layanan\', \'children\' => [[\'type\' => \'destination\', \'id\' => \'catalog\', \'label\' => \'Katalog\', \'href\' => \'/katalog\']]],
        ]" :guest-actions="[\'signIn\' => [\'label\' => \'Masuk\', \'href\' => \'/masuk\']]" />');

        $header = $this->find($dom, 'header');
        $this->assertSame('page', $this->find($header, 'a[aria-current="page"]')->getAttribute('aria-current'));
        $this->assertSame('Navigasi utama', $this->find($header, 'nav')->getAttribute('aria-label'));
        $this->assertNotNull($header->querySelector('[popover]'));
        $signIn = $this->find($header, 'a[href="/masuk"]');
        $this->assertSame('/masuk', $signIn->getAttribute('href'));
        $this->assertNotNull($signIn->querySelector('svg'));
        $this->assertStringNotContainsString('ceplok-o-arrow-right-to-bracket', $signIn->textContent);
    }

    public function test_account_search_dark_mode_dan_mobile_dialog(): void
    {
        $dom = $this->dom('<x-ceplok::navbar navbar-type="front-office" dark-mode '.$this->brand().' :search="[\'placeholder\' => \'Cari layanan\']" :account="[\'name\' => \'Ayu\', \'initials\' => \'AY\', \'items\' => [[\'type\' => \'destination\', \'id\' => \'profile\', \'label\' => \'Profil\', \'href\' => \'/profil\']]]" />');
        $root = $this->find($dom, '[x-data="ceplokNavbar"]');
        $header = $this->find($root, 'header');
        $dialog = $this->find($root, 'dialog');

        $this->assertSame('dark', $header->getAttribute('data-theme'));
        $this->assertSame('dialog', $this->find($header, 'button[aria-controls]')->getAttribute('aria-haspopup') ?: 'dialog');
        $this->assertSame($dialog->getAttribute('id'), $this->find($header, 'button[aria-controls]')->getAttribute('aria-controls'));
        $this->assertNotNull($header->querySelector('[role="search"]'));
    }

    public function test_back_office_memakai_sidebar_kiri_drawer_kanan_dan_tema_eksplisit(): void
    {
        $dom = $this->dom('<div data-theme="dark"><x-ceplok::navbar navbar-type="back-office" dark-mode data-theme="light" '.$this->brand().' :items="[[\'type\' => \'destination\', \'id\' => \'report\', \'label\' => \'Laporan\', \'href\' => \'/laporan\']]" :sidebar-items="[[\'label\' => \'Dashboard\', \'href\' => \'/dashboard\']]" :sidebar-user="[\'name\' => \'Ayu\', \'initials\' => \'AY\']" :notification-trigger="[\'ariaLabel\' => \'Notifikasi\']" /></div>');
        $root = $this->find($dom, '[x-data="ceplokNavbar"]');
        $header = $this->find($root, 'header');

        $this->assertSame('light', $header->getAttribute('data-theme'));
        $this->assertNotNull($root->querySelector('aside'));
        $this->assertNotNull($root->querySelector('[x-data="ceplokDrawer()"]'));
        $drawerTrigger = $this->find($header, 'button[aria-label="Buka navigasi Navbar"]');
        $notification = $this->find($header, 'button[aria-label="Notifikasi"]');
        $this->assertSame('Buka navigasi Navbar', $drawerTrigger->getAttribute('aria-label'));
        $this->assertHasClasses($drawerTrigger, 'text-gray-500 hover:bg-gray-100 hover:text-gray-700');
        $this->assertHasClasses($notification, 'text-gray-800');
        $this->assertStringNotContainsString('in-data-[theme=dark]', $drawerTrigger->getAttribute('class'));
        $this->assertStringNotContainsString('in-data-[theme=dark]', $notification->getAttribute('class'));
        $this->assertSame('M5 7h14M5 12h14M5 17h10', $this->find($drawerTrigger, 'path')->getAttribute('d'));
        $this->assertSame('Laporan', trim($this->find($root, 'dialog[aria-label="Menu"] a[href="/laporan"]')->textContent));
    }

    public function test_back_office_menambahkan_table_of_contents_ke_drawer_mobile(): void
    {
        $dom = $this->dom('<x-ceplok::navbar navbar-type="back-office" '.$this->brand().' :table-of-contents="[\'label\' => \'Pada halaman ini\', \'items\' => [[\'id\' => \'ringkasan\', \'label\' => \'Ringkasan\']]]" />');
        $root = $this->find($dom, '[x-data="ceplokNavbar"]');
        $drawer = $this->find($root, '[x-data="ceplokDrawer()"]');
        $trigger = $this->find($root, 'button[aria-label="Buka navigasi Navbar"]');
        $tocToggle = $this->find($drawer, 'nav > button[aria-controls]');
        $toc = $this->find($drawer, 'nav[aria-label="Daftar isi halaman"]');

        $this->assertSame('Pada halaman ini', trim($tocToggle->textContent));
        $this->assertSame("drawerOpen ? 'true' : 'false'", $tocToggle->getAttribute('x-bind:aria-expanded'));
        $this->assertSame('toggleCollapsible()', $tocToggle->getAttribute('x-on:click'));
        $this->assertSame('dialog', $trigger->getAttribute('aria-haspopup'));
        $this->assertSame('Ringkasan', trim($this->find($toc, 'a')->textContent));
        $this->assertSame('close()', $toc->getAttribute('x-on:item-click'));
    }

    public function test_notification_dan_trigger_mobile_mengikuti_metrik_react(): void
    {
        $dom = $this->dom('<x-ceplok::navbar navbar-type="front-office" '.$this->brand().' :account="[\'name\' => \'Ayu\']" :notification-trigger="[\'ariaLabel\' => \'Notifikasi\', \'badge\' => 3]" />');
        $header = $this->find($dom, 'header');
        $notifications = iterator_to_array($header->querySelectorAll('button[aria-label="Notifikasi"]'), false);
        $desktopIdentity = $this->find($header, 'div[data-navbar-identity]');

        $this->assertCount(2, $notifications);
        $this->assertStringNotContainsString('ml-auto', $desktopIdentity->getAttribute('class'));
        foreach ($notifications as $notification) {
            $this->assertHasClasses($notification, 'size-10 text-gray-800 in-data-[theme=dark]:text-gray-400');
            $this->assertHasClasses($this->find($notification, 'svg'), 'size-6');
            $this->assertSame('3', trim($this->find($notification, 'span')->textContent));
        }
        $mobileTrigger = $this->find($header, 'button[x-ref="mobileTrigger"]');
        $this->assertHasClasses($mobileTrigger, 'text-content-subtle focus-visible:outline-offset-2 in-data-[theme=dark]:text-gray-400');
    }

    public function test_guest_buttons_memakai_palet_dark_button_react_di_desktop_dan_mobile(): void
    {
        $dom = $this->dom('<x-ceplok::navbar navbar-type="front-office" '.$this->brand().' dark-mode :guest-actions="[\'signIn\' => [\'label\' => \'Masuk\', \'href\' => \'/masuk\'], \'signUp\' => [\'label\' => \'Daftar\', \'href\' => \'/daftar\']]" />');
        $signIns = iterator_to_array($dom->querySelectorAll('a[href="/masuk"]'), false);
        $signUps = iterator_to_array($dom->querySelectorAll('a[href="/daftar"]'), false);

        $this->assertCount(2, $signIns);
        $this->assertCount(2, $signUps);
        foreach ($signIns as $button) {
            $this->assertHasClasses($button, 'border-gray-50 text-gray-50 hover:bg-white hover:text-gray-700');
            $this->assertStringNotContainsString('--color-primary', $button->getAttribute('class'));
        }
        foreach ($signUps as $button) {
            $this->assertHasClasses($button, 'bg-primary-800 text-white hover:bg-primary-700');
        }

        $ambient = $this->dom('<div data-theme="dark"><x-ceplok::navbar navbar-type="front-office" '.$this->brand().' :guest-actions="[\'signIn\' => [\'label\' => \'Masuk\', \'href\' => \'/masuk\'], \'signUp\' => [\'label\' => \'Daftar\', \'href\' => \'/daftar\']]" /></div>');
        $ambientSignIn = $this->find($ambient, 'header a[href="/masuk"]');
        $ambientSignUp = $this->find($ambient, 'header a[href="/daftar"]');

        $this->assertHasClasses($ambientSignIn, 'in-data-[theme=dark]:border-gray-50 in-data-[theme=dark]:text-gray-50 in-data-[theme=dark]:hover:bg-white');
        $this->assertHasClasses($ambientSignUp, 'in-data-[theme=dark]:bg-primary-800 in-data-[theme=dark]:text-white in-data-[theme=dark]:hover:bg-primary-700');
    }

    public function test_desktop_merender_pengukuran_kapasitas_dan_panel_lainnya(): void
    {
        $dom = $this->dom('<x-ceplok::navbar navbar-type="front-office" '.$this->brand().' :items="[
            [\'type\' => \'destination\', \'id\' => \'home\', \'label\' => \'Beranda\', \'href\' => \'/\'],
            [\'type\' => \'destination\', \'id\' => \'profile\', \'label\' => \'Profil Instansi\', \'href\' => \'/profil\'],
            [\'type\' => \'destination\', \'id\' => \'information\', \'label\' => \'Informasi Publik\', \'href\' => \'/informasi\'],
        ]" />');

        $nav = $this->find($dom, 'nav[aria-label="Navigasi utama"]');
        $this->assertCount(3, $nav->querySelectorAll('[data-navbar-primary-item]'));
        $this->assertCount(3, $nav->querySelectorAll('[data-navbar-overflow-item]'));
        $this->assertNotNull($nav->querySelector('[data-navbar-primary-measure]'));
        $this->assertNotNull($nav->querySelector('[data-navbar-load-more]'));
        $this->assertSame('Navigasi lainnya', $this->find($nav, '[popover][aria-label="Navigasi lainnya"]')->getAttribute('aria-label'));
    }

    public function test_destination_external_current_disabled_diteruskan_dan_icon_tidak_mengubah_baris_desktop(): void
    {
        $dom = $this->dom('<x-ceplok::navbar navbar-type="front-office" '.$this->brand().' :items="[
            [\'type\' => \'destination\', \'id\' => \'external\', \'label\' => \'Portal\', \'href\' => \'https://example.com\', \'target\' => \'_blank\', \'current\' => true, \'icon\' => \'ceplok-o-home\'],
            [\'type\' => \'destination\', \'id\' => \'disabled\', \'label\' => \'Arsip\', \'href\' => \'/arsip\', \'disabled\' => true],
        ]" />');

        $external = $this->find($dom, 'nav a[href="https://example.com"]');
        $this->assertSame('_blank', $external->getAttribute('target'));
        $this->assertSame('noopener noreferrer', $external->getAttribute('rel'));
        $this->assertSame('page', $external->getAttribute('aria-current'));
        // Selaras React: ikon item tersedia bagi komposisi mobile, tetapi baris
        // navigasi desktop utama hanya menampilkan label destination.
        $this->assertNull($external->querySelector('svg'));
        $disabled = $this->find($dom, 'nav a[aria-disabled="true"]');
        $this->assertFalse($disabled->hasAttribute('href'));
    }

    public function test_jenis_navbar_dan_identity_yang_tidak_sah_ditolak(): void
    {
        $this->assertPropError('<x-ceplok::navbar navbar-type="portal" '.$this->brand().' />', 'navbar-type');
        $this->assertPropError('<x-ceplok::navbar navbar-type="front-office" '.$this->brand().' :account="[\'name\' => \'A\']" :guest-actions="[\'signIn\' => [\'label\' => \'Masuk\', \'href\' => \'/\']]" />', 'salah satu');
        $this->assertPropError('<x-ceplok::navbar navbar-type="front-office" '.$this->brand().' :notification-trigger="[\'ariaLabel\' => \'Notifikasi\']" />', 'bersama `account`');
        $this->assertPropError('<x-ceplok::navbar navbar-type="front-office" '.$this->brand().' :table-of-contents="[\'items\' => []]" />', 'tidak memakai `table-of-contents`');
        $this->assertPropError('<x-ceplok::navbar navbar-type="back-office" '.$this->brand().' :table-of-contents="[]" />', 'memerlukan `items`');
        $this->assertPropError('<x-ceplok::navbar navbar-type="back-office" '.$this->brand().' :search="[\'placeholder\' => \'Cari\']" />', 'search.categories');
        $this->assertPropError('<x-ceplok::navbar navbar-type="front-office" '.$this->brand().' :items="[[\'type\' => \'destination\', \'id\' => \'missing-href\', \'label\' => \'Tanpa tujuan\']]" />', 'href');
        $this->assertPropError('<x-ceplok::navbar navbar-type="front-office" '.$this->brand().' :items="[[\'type\' => \'disclosure\', \'id\' => \'group\', \'label\' => \'Grup\', \'href\' => \'/tidak-sah\', \'children\' => [[\'type\' => \'destination\', \'id\' => \'child\', \'label\' => \'Child\', \'href\' => \'/child\']]]]" />', 'tidak menerima `href`');
        $this->assertPropError('<x-ceplok::navbar navbar-type="front-office" '.$this->brand().' :items="[[\'type\' => \'destination\', \'id\' => \'same\', \'label\' => \'A\', \'href\' => \'/a\'], [\'type\' => \'destination\', \'id\' => \'same\', \'label\' => \'B\', \'href\' => \'/b\']]" />', 'id` unik');
    }
}
