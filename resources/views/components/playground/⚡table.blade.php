<?php

use CeplokUi\DesignKit\Enums\PaginationTheme;
use CeplokUi\DesignKit\Enums\TableActionIconSize;
use CeplokUi\DesignKit\Enums\TableAlign;
use CeplokUi\DesignKit\Enums\TableSize;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\Computed;
use Livewire\Component;

/*
 * Playground halaman Table: data pengajuan layanan yang jumlahnya bisa
 * dipilih, port PlaygroundTable di docs React. Mulai dari tabel dasar — data,
 * zebra, dan pagination — lalu fitur lain dinyalakan lewat kontrol.
 *
 * Urutan, halaman, pencarian, dan baris yang dicentang adalah properti
 * Livewire; Table mengirim event, komponen ini menyimpannya lalu merender
 * ulang. Kolom berisi closure, jadi dibuat di setiap render.
 */
new class extends Component
{
    public int $count = 50;

    public bool $selectable = false;

    public bool $search = false;

    public bool $filter = false;

    public bool $toolbarActions = false;

    public bool $striped = true;

    /** `light` atau `dark`. */
    public string $mode = 'light';

    /**
     * Table tidak punya prop platform: rupa mobile muncul sendiri saat tabel
     * lebih sempit dari 640px, jadi pratinjaunya cukup menyempitkan panggung.
     * `desktop` atau `mobile`.
     */
    public string $view = 'desktop';

    public TableSize $size = TableSize::Normal;

    public bool $paginate = true;

    public PaginationTheme $theme = PaginationTheme::Primary;

    public bool $rowActions = false;

    public TableActionIconSize $iconSize = TableActionIconSize::Base;

    public bool $preview = true;

    public bool $grouped = false;

    public TableAlign $headerAlign = TableAlign::Left;

    /** `align` setiap kolom, terpisah dari `headerAlign`, sama dengan kontrol "Align" di React. */
    public TableAlign $align = TableAlign::Left;

    /** `max-width` kolom Catatan: Ya = 2 baris lalu "…", Tidak = melebar satu baris. */
    public bool $maxWidth = true;

    /** @var array{key: string, direction: string}|null */
    public ?array $sort = null;

    public int $page = 1;

    public int $pageSize = 10;

    public string $q = '';

    /** @var list<int> */
    public array $selected = [];

    /** @var list<int> */
    public array $deleted = [];

    /** Baris yang menunggu konfirmasi hapus dari tombol aksi barisnya. */
    public ?int $deleteId = null;

    /** Modal konfirmasi hapus per baris, diikat `wire:model` ke Modal. */
    public bool $confirmingDelete = false;

    /** Mode awal mengikuti mode docs halaman; sesudahnya diatur kontrol Tampilan. */
    public function mount(bool $dark = false): void
    {
        $this->mode = $dark ? 'dark' : 'light';
    }

    /** Data baru saat jumlahnya diganti, seperti `key={count}` di React. */
    public function updatedCount(): void
    {
        $this->reset('page', 'selected', 'deleted', 'sort');
    }

    public function updatedQ(): void
    {
        $this->page = 1;
    }

    public function updatedPageSize(): void
    {
        $this->page = 1;
    }

    public function sortBy(?array $sort): void
    {
        $this->sort = $sort;
        $this->page = 1;
    }

    public function deleteSelected(): void
    {
        $this->deleted = array_values(array_unique([...$this->deleted, ...$this->selected]));
        $this->selected = [];
    }

    /** Tombol hapus di baris: buka Modal konfirmasi, belum menghapus apa pun. */
    public function askDeleteRow(int $id): void
    {
        $this->deleteId = $id;
        $this->confirmingDelete = true;
    }

    /** "Ya, hapus data ini" di Modal. */
    public function confirmDeleteRow(): void
    {
        if ($this->deleteId !== null) {
            $this->deleteRow($this->deleteId);
        }

        $this->deleteId = null;
        $this->confirmingDelete = false;
    }

    /** Nama baris yang menunggu konfirmasi, untuk pesan di Modal. */
    public function pendingDeleteName(): string
    {
        return collect(self::pengajuan($this->count))->firstWhere('id', $this->deleteId)['nama'] ?? '';
    }

    public function deleteRow(int $id): void
    {
        $this->deleted[] = $id;
        $this->selected = array_values(array_diff($this->selected, [$id]));
    }

    /**
     * Catatan bergantian per baris, untuk mencoba `max-width`: pendek (1 baris),
     * pas 2 baris, panjang (dipotong "…"), alamat tanpa spasi (dipatahkan lalu
     * "…"), dan kosong ("—"). Sama dengan contohCatatan di docs React.
     */
    public const CONTOH_CATATAN = [
        'Berkas lengkap.',
        'Fotokopi KK belum dilegalisir, mohon legalisir di kelurahan.',
        'Surat pengantar RT dan RW sudah diterima, tetapi surat keterangan pindah dari daerah asal belum dilampirkan. Pengajuan ditunda sampai berkas dilengkapi dalam 14 hari kerja.',
        'https://layanan.contoh.go.id/berkas/kartu-keluarga/2024/11/KK-3273012345670001-revisi-ketiga.pdf',
        '',
    ];

    /** Data contoh yang sama setiap kali dibuat. @return list<array<string, mixed>> */
    public static function pengajuan(int $count): array
    {
        $depan = ['Andi', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fitri', 'Gilang', 'Hana', 'Indra', 'Joko', 'Kartika', 'Lukman', 'Maya', 'Nanda', 'Oki', 'Putri', 'Rizky', 'Sari', 'Taufik', 'Wulan'];
        $belakang = ['Saputra', 'Santoso', 'Lestari', 'Anggraini', 'Prasetyo', 'Rahmawati', 'Ramadhan', 'Pertiwi', 'Kurniawan', 'Susanto', 'Wijaya', 'Hakim', 'Permata', 'Utami', 'Firmansyah'];
        $layanan = ['Pembuatan KTP', 'Akta Kelahiran', 'Kartu Keluarga', 'Surat Pindah', 'Akta Kematian', 'Surat Keterangan Usaha'];
        $status = ['Disetujui', 'Diproses', 'Disetujui', 'Ditolak', 'Diproses'];
        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $start = gmmktime(0, 0, 0, 1, 5, 2026);

        return array_map(function (int $i) use ($depan, $belakang, $layanan, $status, $bulan, $start) {
            $d = $depan[$i % count($depan)];
            $b = $belakang[($i * 7) % count($belakang)];
            $time = $start + $i * 86400;

            return [
                'id' => $i + 1,
                'nama' => "{$d} {$b}",
                'email' => strtolower("{$d}.{$b}".($i + 1).'@mail.com'),
                'layanan' => $layanan[($i * 5) % count($layanan)],
                'tanggal' => gmdate('d', $time).' '.$bulan[(int) gmdate('n', $time) - 1].' '.gmdate('Y', $time),
                'waktu' => $time,
                'dokumen' => sprintf('berkas-%04d.png', $i + 1),
                'status' => $status[$i % count($status)],
                'catatan' => self::CONTOH_CATATAN[$i % count(self::CONTOH_CATATAN)],
            ];
        }, range(0, $count - 1));
    }

    /** @return list<array<string, mixed>> */
    public function columns(): array
    {
        $badge = ['Disetujui' => 'success', 'Diproses' => 'warning', 'Ditolak' => 'danger'];
        $style = $this->iconSize === TableActionIconSize::Base ? [] : ['icon-size' => $this->iconSize->value];
        $align = $this->align->value;
        $nama = ['key' => 'nama', 'header' => 'Nama', 'align' => $align, 'emphasis' => true, 'sortable' => true, 'sort-resettable' => false];
        $email = ['key' => 'email', 'header' => 'Email', 'align' => $align];

        return [
            ...($this->grouped ? [['key' => 'pemohon', 'header' => 'Pemohon', 'children' => [$nama, $email]]] : [$nama, $email]),
            ['key' => 'layanan', 'header' => 'Layanan', 'align' => $align, 'sortable' => true, 'sort-resettable' => false],
            ['key' => 'tanggal', 'header' => 'Tanggal', 'align' => $align, 'sortable' => true, 'sort-resettable' => false, 'sort-value' => fn ($row) => $row['waktu']],
            ['key' => 'dokumen', 'header' => 'Dokumen', 'align' => $align, 'image' => [
                'src' => fn ($row) => asset('images/Placeholder/'.((($row['id'] - 1) % 5) + 1).'.png'),
                'alt' => fn ($row) => 'Dokumen '.$row['nama'],
                'caption' => fn ($row) => $row['dokumen'],
                'preview' => $this->preview,
            ]],
            ['key' => 'status', 'header' => 'Status', 'align' => $align, 'cell' => fn ($row) => new HtmlString(
                Blade::render('<x-ceplok::badge :variant="$v">{{ $s }}</x-ceplok::badge>', ['v' => $badge[$row['status']], 's' => $row['status']]),
            )],
            ['key' => 'catatan', 'header' => 'Catatan', 'align' => $align] + ($this->maxWidth ? ['max-width' => '16rem'] : []),
            ...($this->rowActions ? [['key' => 'aksi', 'header' => 'Aksi', 'align' => $align, 'hideable' => false, 'actions' => [
                ['key' => 'ubah', 'icon' => 'ceplok-s-edit', 'label' => 'Ubah', 'theme' => 'yellow'] + $style,
                ['key' => 'unduh', 'icon' => 'ceplok-s-download', 'label' => 'Unduh'] + $style,
                ['key' => 'cetak', 'icon' => 'ceplok-s-printer', 'label' => 'Cetak', 'theme' => 'green'] + $style,
                ['key' => 'hapus', 'icon' => 'ceplok-s-trash-bin', 'label' => 'Hapus', 'theme' => 'orange', 'attributes' => fn ($row) => [
                    'wire:click' => 'askDeleteRow('.$row['id'].')',
                ]] + $style,
            ]]] : []),
        ];
    }

    /** @return list<array<string, mixed>> */
    public function rows(): array
    {
        $q = mb_strtolower($this->q);

        return array_values(array_filter(
            self::pengajuan($this->count),
            fn ($row) => ! in_array($row['id'], $this->deleted, true)
                && (str_contains(mb_strtolower($row['nama']), $q) || str_contains($row['email'], $q) || str_contains(mb_strtolower($row['layanan']), $q)),
        ));
    }

    /** Kode di blok Penggunaan, mengikuti pengaturan Playground. */
    #[Computed]
    public function usage(): string
    {
        $style = $this->iconSize === TableActionIconSize::Base ? '' : ", ⟦'icon-size'⟧ => '{$this->iconSize->value}'";
        $darkModal = $this->mode === 'dark' ? ' ⟦dark-mode⟧' : '';
        // Setiap kolom menuliskan `align`, sama dengan cuplikan React.
        $a = "'align' => '{$this->align->value}'";

        return implode("\n", array_filter([
            '@php',
            '    $columns = [',
            ...($this->grouped
                ? [
                    "        ['key' => 'pemohon', 'header' => 'Pemohon', ⟦'children'⟧ => [",
                    "            ['key' => 'nama', 'header' => 'Nama', {$a}, 'sortable' => true, 'emphasis' => true],",
                    "            ['key' => 'email', 'header' => 'Email', {$a}],",
                    '        ]],',
                ]
                : [
                    "        ['key' => 'nama', 'header' => 'Nama', {$a}, 'sortable' => true, 'emphasis' => true],",
                    "        ['key' => 'email', 'header' => 'Email', {$a}],",
                ]),
            "        ['key' => 'layanan', 'header' => 'Layanan', {$a}, 'sortable' => true],",
            "        ['key' => 'tanggal', 'header' => 'Tanggal', {$a}, 'sortable' => true, 'sort-value' => fn (\$row) => \$row->created_at->timestamp],",
            "        ['key' => 'dokumen', 'header' => 'Dokumen', {$a}, 'image' => ['src' => fn (\$row) => \$row->dokumen_url".($this->preview ? '' : ", ⟦'preview'⟧ => false").']],',
            "        ['key' => 'status', 'header' => 'Status', {$a}, 'cell' => fn (\$row) => view('pengajuan.status', ['row' => \$row])],",
            "        ['key' => 'catatan', 'header' => 'Catatan', {$a}".($this->maxWidth ? ", ⟦*'max-width'⟧ => '16rem'" : '').'],',
            $this->rowActions ? "        ['key' => 'aksi', 'header' => 'Aksi', {$a}, 'hideable' => false, ⟦'actions'⟧ => [" : null,
            $this->rowActions ? "            ['key' => 'ubah', 'icon' => 'ceplok-s-edit', 'label' => 'Ubah', 'theme' => 'yellow'{$style}]," : null,
            $this->rowActions ? "            ['key' => 'hapus', 'icon' => 'ceplok-s-trash-bin', 'label' => 'Hapus', 'theme' => 'orange'{$style}," : null,
            $this->rowActions ? "                'attributes' => fn (\$row) => ['wire:click' => \"tanyaHapus({\$row->id})\"]]," : null,
            $this->rowActions ? '        ]],' : null,
            '    ];',
            '@endphp',
            '',
            '<x-ceplok::table',
            '    :columns="$columns"',
            '    :data="$rows"',
            '    row-key="id"',
            $this->size === TableSize::Compact ? '    ⟦size⟧="compact"' : null,
            // Judul induk kolom bertingkat bawaannya di tengah, jadi "left" perlu ditulis.
            $this->headerAlign !== TableAlign::Left || $this->grouped ? '    ⟦header-align⟧="'.$this->headerAlign->value.'"' : null,
            $this->striped ? '    ⟦striped⟧' : null,
            $this->mode === 'dark' ? '    ⟦dark-mode⟧' : null,
            $this->selectable ? '    ⟦selectable⟧' : null,
            $this->selectable ? '    ⟦wire:model.live⟧="selected"' : null,
            $this->search ? "    :⟦search⟧=\"['placeholder' => 'Cari nama, email, atau layanan', 'wire:model.live.debounce.300ms' => 'q']\"" : null,
            $this->filter ? '    :⟦filter⟧="[]"' : null,
            '    :sort="$sort"',
            '    wire:sort-change="$set(\'sort\', $event.detail.sort)"',
            $this->paginate ? "    :⟦pagination⟧=\"['page' => \$page, 'page-size' => \$pageSize, 'page-size-options' => [5, 10, 25, 50, 100]".($this->theme === PaginationTheme::Primary ? '' : ", 'theme' => '{$this->theme->value}'").']"' : null,
            $this->paginate ? '    wire:page-change="$set(\'page\', $event.detail.page)"' : null,
            $this->paginate ? '    wire:page-size-change="$set(\'pageSize\', $event.detail.pageSize)"' : null,
            $this->toolbarActions ? '>' : '/>',
            $this->toolbarActions ? '    <x-slot:⟦actions⟧>' : null,
            $this->toolbarActions ? '        <x-ceplok::button size="s" :left-icon="svg(\'ceplok-o-plus\')">Tambah Data</x-ceplok::button>' : null,
            $this->toolbarActions ? '        <x-ceplok::modal variant="popup" aria-label="Konfirmasi hapus data"'.$darkModal.' :actions="[' : null,
            $this->toolbarActions ? "            'secondary' => ['label' => 'Tidak, Batalkan', 'attributes' => ['x-on:click' => 'close()']]," : null,
            $this->toolbarActions ? "            'danger' => ['label' => 'Ya, hapus data', 'attributes' => ['wire:click' => 'hapusTerpilih', 'x-on:click' => 'close()']]," : null,
            $this->toolbarActions ? '        ]">' : null,
            $this->toolbarActions ? '            <x-slot:⟦trigger⟧ size="s" theme="orange" :left-icon="svg(\'ceplok-s-trash-bin\')" '.($this->selectable ? ':disabled="$selected === []"' : 'disabled').'>Hapus Data</x-slot:trigger>' : null,
            $this->toolbarActions ? '            <p>Apakah anda yakin ingin menghapus data terpilih?</p>' : null,
            $this->toolbarActions ? '        </x-ceplok::modal>' : null,
            $this->toolbarActions ? '    </x-slot:actions>' : null,
            $this->toolbarActions ? '</x-ceplok::table>' : null,
            $this->rowActions ? '' : null,
            $this->rowActions ? '{{-- Konfirmasi hapus per baris: tanyaHapus($id) mengisi $hapusId dan $konfirmasiHapus = true. --}}' : null,
            $this->rowActions ? '<x-ceplok::modal variant="popup" aria-label="Konfirmasi hapus data" ⟦wire:model⟧="konfirmasiHapus"'.$darkModal.' :actions="[' : null,
            $this->rowActions ? "    'secondary' => ['label' => 'Tidak, Batalkan', 'attributes' => ['x-on:click' => 'close()']]," : null,
            $this->rowActions ? "    'danger' => ['label' => 'Ya, hapus data ini', 'attributes' => ['wire:click' => 'hapus', 'x-on:click' => 'close()']]," : null,
            $this->rowActions ? ']">' : null,
            $this->rowActions ? '    <p>Apakah anda yakin ingin menghapus data ini?</p>' : null,
            $this->rowActions ? '</x-ceplok::modal>' : null,
        ], fn (?string $line) => $line !== null));
    }
};
?>

<div class="space-y-16">
    <x-docs.section id="playground" title="Playground">
        <x-docs.lead>
            Tabel yang bisa kamu utak-atik lewat pengaturan di bawahnya. Setiap perubahan langsung
            terlihat di sini, dan bagian Penggunaan menuliskan kodenya.
        </x-docs.lead>

        <x-docs.stage :max-width="$view === 'mobile' ? 'max-w-[390px]' : 'max-w-[1024px]'" :dark="$mode === 'dark'">
            <x-ceplok::table
                wire:key="playground-table-{{ $count }}"
                :columns="$this->columns()"
                :data="$this->rows()"
                row-key="id"
                :size="$size"
                :header-align="$headerAlign"
                :striped="$striped"
                :dark-mode="$mode === 'dark'"
                :selectable="$selectable"
                :sort="$sort"
                :search="$search ? ['placeholder' => 'Cari nama, email, atau layanan', 'wire:model.live.debounce.300ms' => 'q'] : null"
                :filter="$filter ? [] : null"
                :pagination="$paginate ? ['page' => $page, 'page-size' => $pageSize, 'page-size-options' => [5, 10, 25, 50, 100], 'theme' => $theme] : null"
                wire:model.live="selected"
                wire:sort-change="sortBy($event.detail.sort)"
                wire:page-change="$set('page', $event.detail.page)"
                wire:page-size-change="$set('pageSize', $event.detail.pageSize)"
            >
                @if ($toolbarActions)
                    <x-slot:actions>
                        <x-ceplok::button size="s" :left-icon="svg('ceplok-o-plus')">Tambah Data</x-ceplok::button>
                        {{-- Konfirmasi hapus memakai Modal popup, seperti DeleteSelectedButton di docs React. --}}
                        <x-ceplok::modal
                            variant="popup"
                            aria-label="Konfirmasi hapus data"
                            :dark-mode="$mode === 'dark'"
                            :actions="[
                                'secondary' => ['label' => 'Tidak, Batalkan', 'attributes' => ['x-on:click' => 'close()']],
                                'danger' => ['label' => 'Ya, hapus '.count($selected).' data', 'attributes' => ['wire:click' => 'deleteSelected', 'x-on:click' => 'close()']],
                            ]"
                        >
                            <x-slot:trigger size="s" theme="orange" :left-icon="svg('ceplok-s-trash-bin')" :disabled="$selected === []">Hapus Data</x-slot:trigger>
                            <div class="text-center">
                                <p class="mx-auto max-w-xs text-body font-medium text-content-subtle">Apakah anda yakin ingin menghapus {{ count($selected) }} data terpilih?</p>
                            </div>
                        </x-ceplok::modal>
                    </x-slot:actions>
                @endif
            </x-ceplok::table>

            {{-- Konfirmasi hapus dari tombol aksi baris: Modal terkontrol, dibuka askDeleteRow(). --}}
            <x-ceplok::modal
                variant="popup"
                aria-label="Konfirmasi hapus data"
                wire:model="confirmingDelete"
                :dark-mode="$mode === 'dark'"
                :actions="[
                    'secondary' => ['label' => 'Tidak, Batalkan', 'attributes' => ['x-on:click' => 'close()']],
                    'danger' => ['label' => 'Ya, hapus data ini', 'attributes' => ['wire:click' => 'confirmDeleteRow', 'x-on:click' => 'close()']],
                ]"
            >
                <div class="text-center">
                    <p class="mx-auto max-w-xs text-body font-medium text-content-subtle">Apakah anda yakin ingin menghapus data {{ $this->pendingDeleteName() }}?</p>
                </div>
            </x-ceplok::modal>
        </x-docs.stage>

        @php
            // Label, urutan, dan pilihannya sama dengan Playground Table di docs React.
            $alignOptions = [['value' => 'left', 'label' => 'Left'], ['value' => 'center', 'label' => 'Center'], ['value' => 'right', 'label' => 'Right']];
            $adaTidakAda = [['value' => true, 'label' => 'Ada'], ['value' => false, 'label' => 'Tidak ada']];
            $yaTidak = [['value' => true, 'label' => 'Ya'], ['value' => false, 'label' => 'Tidak']];
        @endphp

        <x-docs.controls>
            <x-docs.control label="Tampilan">
                <x-docs.segmented label="Pilih tampilan" model="mode" :value="$mode" :options="[['value' => 'light', 'label' => 'Light'], ['value' => 'dark', 'label' => 'Dark']]" />
            </x-docs.control>
            <x-docs.control label="Platform">
                <x-docs.segmented label="Pilih platform" model="view" :value="$view" :options="[['value' => 'mobile', 'label' => 'Mobile'], ['value' => 'desktop', 'label' => 'Desktop']]" />
            </x-docs.control>
            <x-docs.control label="Jumlah data">
                <x-docs.segmented label="Pilih jumlah data" model="count" :value="$count" :options="array_map(fn ($n) => ['value' => $n, 'label' => (string) $n], [50, 100, 1000])" />
            </x-docs.control>
            <x-docs.control label="Size">
                <x-docs.segmented label="Pilih size" model="size" :value="$size" :options="[['value' => 'normal', 'label' => 'Normal'], ['value' => 'compact', 'label' => 'Compact']]" />
            </x-docs.control>
            <x-docs.control label="Header align">
                <x-docs.segmented label="Pilih header align" model="headerAlign" :value="$headerAlign" :options="$alignOptions" />
            </x-docs.control>
            <x-docs.control label="Align">
                <x-docs.segmented label="Pilih align isi sel" model="align" :value="$align" :options="$alignOptions" />
            </x-docs.control>
            <x-docs.control label="Max width">
                <x-docs.segmented label="Pakai max width di kolom Catatan" model="maxWidth" :value="$maxWidth" :options="$yaTidak" />
            </x-docs.control>
            <x-docs.control label="Striped">
                <x-docs.segmented label="Pakai baris zebra" model="striped" :value="$striped" :options="$yaTidak" />
            </x-docs.control>
            <x-docs.control label="Selectable">
                <x-docs.segmented label="Tampilkan checkbox baris" model="selectable" :value="$selectable" :options="$adaTidakAda" />
            </x-docs.control>
            <x-docs.control label="Search">
                <x-docs.segmented label="Tampilkan search" model="search" :value="$search" :options="$adaTidakAda" />
            </x-docs.control>
            <x-docs.control label="Filter">
                <x-docs.segmented label="Tampilkan filter" model="filter" :value="$filter" :options="$adaTidakAda" />
            </x-docs.control>
            <x-docs.control label="Actions">
                <x-docs.segmented label="Tampilkan tombol Tambah dan Hapus Data" model="toolbarActions" :value="$toolbarActions" :options="$adaTidakAda" />
            </x-docs.control>
            <x-docs.control label="Kolom aksi">
                <x-docs.segmented label="Tampilkan kolom aksi" model="rowActions" :value="$rowActions" :options="$adaTidakAda" />
            </x-docs.control>
            @if ($rowActions)
                <x-docs.control label="Icon size">
                    <x-docs.segmented label="Pilih icon size tombol aksi" model="iconSize" :value="$iconSize" :options="[['value' => 's', 'label' => 'S'], ['value' => 'base', 'label' => 'Base'], ['value' => 'l', 'label' => 'L'], ['value' => 'xl', 'label' => 'XL']]" />
                </x-docs.control>
            @endif
            <x-docs.control label="Preview">
                <x-docs.segmented label="Pakai pratinjau gambar" model="preview" :value="$preview" :options="$yaTidak" />
            </x-docs.control>
            <x-docs.control label="Kolom bertingkat">
                <x-docs.segmented label="Kelompokkan kolom Nama dan Email" model="grouped" :value="$grouped" :options="$yaTidak" />
            </x-docs.control>
            <x-docs.control label="Pagination">
                <x-docs.segmented label="Tampilkan pagination" model="paginate" :value="$paginate" :options="$adaTidakAda" />
            </x-docs.control>
            @if ($paginate)
                <x-docs.control label="Theme pagination">
                    <x-docs.segmented label="Pilih theme pagination" model="theme" :value="$theme" :options="[['value' => 'default', 'label' => 'Default'], ['value' => 'primary', 'label' => 'Primary'], ['value' => 'purple', 'label' => 'Purple']]" />
                </x-docs.control>
            @endif
        </x-docs.controls>
    </x-docs.section>

    <x-docs.section id="penggunaan" title="Penggunaan">
        <x-docs.lead>
            Kode ini mengikuti pengaturan di Playground. Ubah pengaturannya, kodenya ikut berubah.
            Pengaturan yang masih bawaan sengaja tidak ditulis.
            <span class="text-primary-500 dark:text-primary-400">$rows</span>, <span class="text-primary-500 dark:text-primary-400">$sort</span>,
            <span class="text-primary-500 dark:text-primary-400">$page</span>, dan <span class="text-primary-500 dark:text-primary-400">$selected</span> adalah properti komponen Livewire Anda.
        </x-docs.lead>
        <x-docs.code :code="$this->usage" flush />
    </x-docs.section>
</div>
