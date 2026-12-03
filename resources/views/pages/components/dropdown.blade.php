@php
    use App\Docs\Theme;

    $docsDark = Theme::dark();
    $dropdownProps = [
        ['trigger', 'slot', '— (wajib)', 'Tombol pembuka panel. Dirender sebagai Button kit atau <button> raw; Dropdown mengelola popovertarget, popovertargetaction, aria-expanded, dan atribut listbox bila relevan.'],
        ['items', 'array', '— (salah satu sumber isi)', 'Daftar aksi atau opsi Selection tanpa pengelompokan. Pilih tepat satu dari items, groups, atau slot.'],
        ['groups', 'array', '— (salah satu sumber isi)', 'Aksi atau opsi Selection terkelompok, lengkap dengan label dan pemisah antar-kelompok. Pilih tepat satu dari items, groups, atau slot.'],
        ['slot', 'slot', '— (salah satu sumber isi)', 'Isi panel kustom. Pilih tepat satu dari items, groups, atau slot. Gunakan content-label untuk memberi nama panel bila diperlukan; kirim event dropdown-close untuk dismissal eksplisit.'],
        ['dropdown-close', 'event', '—', 'Dari dalam Dropdown, kirim event ini untuk menutup panel. Dari luar, kirim ke window dengan detail.panelId agar hanya panel yang dituju ditutup; padanan close() di React.'],
        ['align', '"start" | "center" | "end"', 'start', 'Menentukan perataan horizontal panel terhadap trigger sebelum penyesuaian batas viewport.'],
        ['close-on-select', 'bool', 'true', 'Bila true, item generated yang aktif menutup panel setelah dijalankan. Bila false, panel tetap terbuka.'],
        ['dark-mode', 'bool', 'false', 'Memaksa tema gelap pada root Dropdown. Tanpa prop ini, Dropdown mewarisi tema pembungkusnya.'],
        ['content-label', 'string', 'null', 'Nama panel bagi pembaca layar pada Selection (wajib saat item memakai selected) dan slot kustom; menu aksi generated tidak mengubah semantiknya.'],
        ['content-class', 'string', 'null', 'Class tambahan pada panelnya.'],
        ['panel-id', 'string', 'otomatis', 'ID panel stabil untuk hubungan trigger dan panel. Bawaannya id Dropdown ditambah -panel atau ID buatan kit.'],
        ['…atribut', 'HTML', '—', 'Atribut <div> standar diteruskan ke pembungkus terluar (class, id, aria-label, wire:key, …).'],
    ];

    $itemProps = [
        ['label', 'string', '— (wajib)', 'Teks aksi.'],
        ['description', 'string', 'null', 'Baris kedua di bawah label.'],
        ['icon', 'string | Htmlable', 'null', 'Ikon kecil di kiri label: nama ikon (mis. ceplok-o-user) atau markup SVG. Ukurannya diatur komponen.'],
        ['href', 'string', 'null', 'Bila diisi, aksinya dirender sebagai tautan.'],
        ['target', 'string', 'null', 'Target native untuk tautan aktif.'],
        ['rel', 'string', 'null', 'Relasi native tautan. target="_blank" memakai noopener noreferrer bila rel tidak diberikan.'],
        ['attributes', 'array', '[]', 'Atribut baris itu, mis. [\'wire:click\' => \'hapus(3)\'] — padanan onClick React.'],
        ['tone', '"default" | "danger"', 'default', 'Warna semantik aksi.'],
        ['disabled', 'bool', 'false', 'Mematikan aksi; atribut barisnya tidak dipasang.'],
        ['current', 'bool | string', 'null', 'Menandai tujuan navigasi saat ini tanpa mengaktifkan semantik listbox. true berarti page.'],
        ['selected', 'bool', 'null', 'Menandai item sebagai opsi terpilih. Jika digunakan pada item, Dropdown menggunakan semantik daftar pilihan (listbox).'],
        ['selected-when', 'string', 'null', 'Ekspresi Alpine untuk aria-selected, supaya tanda terpilihnya ikut berganti di browser tanpa render ulang server.'],
    ];

    $groupProps = [
        ['id', 'string', 'null', 'Penanda kelompok di data; tidak dirender karena Blade tidak memerlukan key React.'],
        ['label', 'string', 'null', 'Judul opsional yang ditampilkan di atas item dalam kelompok.'],
        ['separator', 'bool', 'false', 'Menampilkan garis pemisah sebelum kelompok ini.'],
        ['items', 'array', '— (wajib)', 'Daftar item yang ditampilkan di dalam kelompok.'],
    ];

    // Contoh di halaman ini mengikuti mode docs: Dropdown di pratinjau memakai
    // `dark-mode`, dan Playground mulai dari mode docs. Bagian Dark mode tetap
    // gelap di kedua mode (lihat App\Docs\Theme).
@endphp

<x-docs.layout title="Dropdown">
    <x-docs.page
        eyebrow="Components · Dropdown"
        title="Dropdown"
        description="Panel kontekstual yang dibuka dari tombol untuk menjalankan aksi, membuka tujuan, memilih nilai, atau menampilkan konten kustom. Tersedia juga dalam tampilan gelap."
        :toc="[
            'dropdown' => 'Dropdown',
            'separator' => 'Separator',
            'description' => 'Description',
            'disabled' => 'Disabled',
            'navigation' => 'Navigation',
            'selection' => 'Selection',
            'kontrol-penutupan' => 'Mengatur Penutupan',
            'dark-mode' => 'Dark mode',
            'playground' => 'Playground',
            'penggunaan' => 'Penggunaan',
            'livewire' => 'Livewire',
            'properties' => 'Properties',
        ]"
    >
        <x-docs.section id="dropdown" title="Dropdown">
            <x-docs.lead>
                <span class="text-primary-500 dark:text-primary-400">trigger</span> menerima tombol pembuka, sedangkan
                pilih tepat satu sumber isi: <span class="text-primary-500 dark:text-primary-400">items</span> atau
                <span class="text-primary-500 dark:text-primary-400">groups</span> untuk daftar, atau slot bawaan untuk konten kustom.
                Panel dapat ditutup melalui trigger, klik di luar, atau Escape.
            </x-docs.lead>
            <p class="mt-2 mb-4 max-w-2xl text-body-sm text-gray-500">
                Trigger harus menghasilkan satu native <span class="text-primary-500 dark:text-primary-400">&lt;button&gt;</span> sebagai root DOM langsung.
                Livewire menyediakan Button kit dalam button mode atau native button melalui <span class="text-primary-500 dark:text-primary-400">raw</span>.
                Gunakan satu kontrol interaktif dan beri nama aksesibel; trigger icon-only memerlukan <span class="text-primary-500 dark:text-primary-400">aria-label</span>.
                Anchor, elemen non-interaktif, beberapa elemen, dan wrapper tidak didukung.
            </p>
            <p class="mt-2 mb-4 max-w-2xl text-body-sm text-gray-500">
                Panel memiliki lebar minimum mengikuti trigger dan dapat melebar sesuai konten atau class
                tambahan melalui <span class="text-primary-500 dark:text-primary-400">content-class</span>, tetapi tetap dibatasi agar aman di viewport.
            </p>
            <x-docs.stage max-width="max-w-xl" :dark="$docsDark">
                <div class="flex min-h-72 items-start justify-center pt-10">
                    <x-docs.dropdown-example example="actions" group-name="overview-dropdown" :dark="$docsDark" />
                </div>
            </x-docs.stage>
            <x-docs.code>
                @verbatim
                <x-ceplok::dropdown :⟦dark-mode⟧="$docsDark" :⟦items⟧="[
                    ['label' => 'Profil', '⟦attributes⟧' => ['⟦wire:click⟧' => 'openProfile']],
                    ['label' => 'Pengaturan', 'attributes' => ['wire:click' => 'openSettings']],
                    ['label' => 'Keluar', 'tone' => 'danger', 'attributes' => ['wire:click' => 'signOut']],
                ]">
                    <x-slot:trigger theme="primary" :⟦dark-mode⟧="$docsDark" :⟦right-icon⟧="svg('ceplok-o-chevron-down', 'size-3.5')">Dropdown button</x-slot:trigger>
                </x-ceplok::dropdown>
                @endverbatim
            </x-docs.code>
        </x-docs.section>

        <x-docs.section id="separator" title="Separator">
            <x-docs.lead>
                Aksi yang perlu dipisah disusun lewat <span class="text-primary-500 dark:text-primary-400">groups</span>. Prop <span class="text-primary-500 dark:text-primary-400">separator</span> menambahkan
                garis sebelum sebuah kelompok. Untuk panel berisi konten kustom, gunakan pemisah visual
                yang sesuai di dalam slot bawaan.
            </x-docs.lead>
            <div class="grid gap-6 sm:grid-cols-2">
                <x-docs.demo label="Satu daftar" :dark="$docsDark">
                    <div class="flex min-h-72 items-start justify-center pt-3">
                        <x-docs.dropdown-example example="actions" group-name="separator-none" :dark="$docsDark" />
                    </div>
                </x-docs.demo>
                <x-docs.demo label="Dengan separator" :dark="$docsDark">
                    <div class="flex min-h-72 items-start justify-center pt-3">
                        <x-docs.dropdown-example example="actions" group-name="separator-with" separator :dark="$docsDark" />
                    </div>
                </x-docs.demo>
            </div>
            <x-docs.code mark="'separator'">
                @verbatim
                <x-ceplok::dropdown :⟦dark-mode⟧="$docsDark" :⟦groups⟧="[
                    [
                        'id' => 'utama',
                        'items' => [
                            ['label' => 'Profil'],
                            ['label' => 'Pengaturan'],
                        ],
                    ],
                    [
                        'id' => 'keluar',
                        'separator' => true,
                        'items' => [['label' => 'Keluar', 'tone' => 'danger']],
                    ],
                ]">
                    <x-slot:trigger theme="primary" :⟦dark-mode⟧="$docsDark" :⟦right-icon⟧="svg('ceplok-o-chevron-down', 'size-3.5')">Dropdown button</x-slot:trigger>
                </x-ceplok::dropdown>
                @endverbatim
            </x-docs.code>
        </x-docs.section>

        <x-docs.section id="description" title="Description">
            <x-docs.lead>
                Aksi yang perlu konteks tambahan diberi <span class="text-primary-500 dark:text-primary-400">description</span> — baris kedua yang lebih kecil
                di bawah labelnya. Untuk panel berisi Radio atau Checkbox, yang dipakai <span class="text-primary-500 dark:text-primary-400">helper-text</span>
                milik komponen itu sendiri.
            </x-docs.lead>
            <div class="grid gap-6 sm:grid-cols-2">
                <x-docs.demo label="Tanpa description" :dark="$docsDark">
                    <div class="flex min-h-72 items-start justify-center pt-3">
                        <x-docs.dropdown-example example="actions" group-name="description-none" :dark="$docsDark" />
                    </div>
                </x-docs.demo>
                <x-docs.demo label="Dengan description" :dark="$docsDark">
                    <div class="flex min-h-72 items-start justify-center pt-3">
                        <x-docs.dropdown-example example="actions" group-name="description-with" description :dark="$docsDark" />
                    </div>
                </x-docs.demo>
            </div>
            <x-docs.code mark="'description'">
                @verbatim
                <x-ceplok::dropdown :⟦dark-mode⟧="$docsDark" :items="[
                    [
                        'label' => 'Editor',
                        'description' => 'Dapat mengubah konten.',
                    ],
                ]">
                    <x-slot:trigger theme="primary" :⟦dark-mode⟧="$docsDark" :⟦right-icon⟧="svg('ceplok-o-chevron-down', 'size-3.5')">Dropdown button</x-slot:trigger>
                </x-ceplok::dropdown>
                @endverbatim
            </x-docs.code>
        </x-docs.section>

        <x-docs.section id="disabled" title="Disabled">
            <x-docs.lead>
                Tambahkan <span class="text-primary-500 dark:text-primary-400">disabled</span> pada item yang belum dapat dipilih. Pengaturan ini berlaku per
                item, bukan untuk seluruh Dropdown.
            </x-docs.lead>
            <div class="grid gap-6 sm:grid-cols-2">
                <x-docs.demo label="Tanpa item disabled" :dark="$docsDark">
                    <div class="flex min-h-72 items-start justify-center pt-3">
                        <x-docs.dropdown-example example="actions" group-name="disable-none" :dark="$docsDark" />
                    </div>
                </x-docs.demo>
                <x-docs.demo label="Dengan item disabled" :dark="$docsDark">
                    <div class="flex min-h-72 items-start justify-center pt-3">
                        <x-docs.dropdown-example example="actions" group-name="disable-with" disabled :dark="$docsDark" />
                    </div>
                </x-docs.demo>
            </div>
            <x-docs.code mark="'disabled'">
                @verbatim
                <x-ceplok::dropdown :⟦dark-mode⟧="$docsDark" :items="[
                    [
                        'label' => 'Bantuan',
                        'disabled' => true,
                    ],
                ]">
                    <x-slot:trigger theme="primary" :⟦dark-mode⟧="$docsDark" :⟦right-icon⟧="svg('ceplok-o-chevron-down', 'size-3.5')">Dropdown button</x-slot:trigger>
                </x-ceplok::dropdown>
                @endverbatim
            </x-docs.code>
        </x-docs.section>

        <x-docs.section id="navigation" title="Navigation">
            <x-docs.lead>
                Item dengan <span class="text-primary-500 dark:text-primary-400">href</span> menjadi anchor native.
                Gunakan <span class="text-primary-500 dark:text-primary-400">target</span> dan <span class="text-primary-500 dark:text-primary-400">rel</span>
                untuk tujuan eksternal, serta <span class="text-primary-500 dark:text-primary-400">current</span> untuk tujuan yang sedang aktif.
                Berbeda dari <span class="text-primary-500 dark:text-primary-400">selected</span>, current tidak mengubah koleksi
                menjadi listbox dan menghasilkan <span class="text-primary-500 dark:text-primary-400">aria-current</span> pada item tersebut.
            </x-docs.lead>
            <x-docs.stage max-width="max-w-xl" :dark="$docsDark">
                <div class="flex min-h-64 items-start justify-center pt-10">
                    <x-ceplok::dropdown :dark-mode="$docsDark" :items="[
                        ['label' => 'Dropdown', 'href' => route('components.dropdown'), 'current' => true],
                        ['label' => 'Button', 'href' => route('components.button')],
                        ['label' => 'Select', 'href' => route('form.select')],
                        ['label' => 'Paket Composer', 'href' => 'https://packagist.org/packages/ceplok-ui/design-kit-livewire', 'target' => '_blank', 'rel' => 'noopener noreferrer'],
                    ]">
                        <x-slot:trigger theme="primary" :dark-mode="$docsDark" :right-icon="svg('ceplok-o-chevron-down', 'size-3.5')">
                            Buka navigasi
                        </x-slot:trigger>
                    </x-ceplok::dropdown>
                </div>
            </x-docs.stage>
            <x-docs.code>
                @verbatim
                <x-ceplok::dropdown :⟦dark-mode⟧="$docsDark" :⟦items⟧="[
                    ['label' => 'Dropdown', '⟦href⟧' => route('components.dropdown'), '⟦current⟧' => true],
                    ['label' => 'Button', '⟦href⟧' => route('components.button')],
                    ['label' => 'Select', '⟦href⟧' => route('form.select')],
                    [
                        'label' => 'Paket Composer',
                        '⟦href⟧' => 'https://packagist.org/packages/ceplok-ui/design-kit-livewire',
                        '⟦target⟧' => '_blank',
                        '⟦rel⟧' => 'noopener noreferrer',
                    ],
                ]">
                    <x-slot:trigger theme="primary" :⟦dark-mode⟧="$docsDark" :⟦right-icon⟧="svg('ceplok-o-chevron-down', 'size-3.5')">Buka navigasi</x-slot:trigger>
                </x-ceplok::dropdown>
                @endverbatim
            </x-docs.code>
        </x-docs.section>

        <x-docs.section id="selection" title="Selection">
            <x-docs.lead>
                Gunakan Selection ketika Dropdown dipakai untuk memilih nilai. Saat item menggunakan
                <span class="text-primary-500 dark:text-primary-400">selected</span>, koleksinya memakai pola <span class="text-primary-500 dark:text-primary-400">listbox</span>, setiap baris menjadi
                <span class="text-primary-500 dark:text-primary-400">option</span>, dan pilihan aktif menerima fokus saat panel dibuka.
                Prop <span class="text-primary-500 dark:text-primary-400">content-label</span> wajib diberikan sebagai nama aksesibel listbox.
            </x-docs.lead>
            <x-docs.stage max-width="max-w-xl" :dark="$docsDark">
                <div class="flex min-h-56 items-start justify-center pt-10">
                    <livewire:playground.dropdown-sort :dark="$docsDark" />
                </div>
            </x-docs.stage>
            <x-docs.code mark="'selected'">
                @verbatim
                {{-- Pada komponen Livewire: public string $urut = 'Terbaru'; --}}
                @php
                    $urutan = collect(['Terbaru', 'Terlama', 'Nama A–Z'])->map(fn ($label) => [
                        'label' => $label,
                        'selected' => $label === $urut,
                        'attributes' => ['wire:click' => "\$set('urut', '{$label}')"],
                    ])->all();
                @endphp

                <x-ceplok::dropdown :⟦dark-mode⟧="$docsDark" ⟦content-label⟧="Urutan hasil" :⟦items⟧="$urutan">
                    <x-slot:⟦trigger⟧ theme="primary" :⟦dark-mode⟧="$docsDark" :⟦right-icon⟧="svg('ceplok-o-chevron-down', 'size-3.5')">Urutkan: {{ $urut }}</x-slot:trigger>
                </x-ceplok::dropdown>
                @endverbatim
            </x-docs.code>
            <div class="mt-4 max-w-3xl space-y-3 text-body-sm text-gray-500">
                <p>
                    Telusuri pilihan dengan tombol panah, Home, End, atau ketikan. Typeahead menggabungkan
                    ketikan hingga satu detik, mendukung beberapa kata, dan mengabaikan perbedaan diakritik.
                    Perilaku yang sama tersedia pada daftar Action.
                </p>
                <p>
                    Action dan Selection tidak dapat dicampur. Begitu satu item memakai
                    <span class="text-primary-500 dark:text-primary-400">selected</span>, seluruh koleksi diperlakukan sebagai Selection;
                    <span class="text-primary-500 dark:text-primary-400">href</span> hanya tersedia untuk item Action.
                </p>
            </div>
        </x-docs.section>

        <x-docs.section id="kontrol-penutupan" title="Mengatur Penutupan">
            <x-docs.lead>
                Secara bawaan, item dari <span class="text-primary-500 dark:text-primary-400">items</span> atau <span class="text-primary-500 dark:text-primary-400">groups</span> menutup panel setelah
                diaktifkan. Gunakan <span class="text-primary-500 dark:text-primary-400">close-on-select="false"</span> bila penutupannya perlu dikendalikan
                consumer. <span class="text-primary-500 dark:text-primary-400">preventDefault()</span> membatalkan perilaku asli event, tetapi tidak mengubah
                kebijakan penutupan Dropdown.
            </x-docs.lead>
            <div class="space-y-8">
                <div>
                    <h3 class="mb-2 text-sm font-black text-content dark:text-white">Menutup konten kustom</h3>
                    <x-docs.lead>
                        Interaksi di dalam konten kustom tidak menutup panel secara otomatis sehingga form,
                        Radio, atau Checkbox dapat digunakan berulang kali. Kirim event
                        <span class="text-primary-500 dark:text-primary-400">dropdown-close</span> pada aksi final. Berikan
                        <span class="text-primary-500 dark:text-primary-400">content-label</span> untuk menamai panel kustom;
                        fokus kembali ke trigger bila panel ditutup saat fokus masih berada di dalamnya.
                    </x-docs.lead>
                    <x-docs.demo :dark="$docsDark">
                        <div class="flex min-h-56 items-start justify-center pt-10" x-data="{ message: 'Belum diterapkan' }">
                            <div class="text-center">
                                <x-ceplok::dropdown content-label="Pengaturan tampilan" :dark-mode="$docsDark">
                                    <x-slot:trigger theme="primary" :dark-mode="$docsDark" :right-icon="svg('ceplok-o-chevron-down', 'size-3.5')">
                                        Atur tampilan
                                    </x-slot:trigger>
                                    <div class="p-4">
                                        <x-ceplok::button theme="primary" :dark-mode="$docsDark" size="s" x-on:click="message = 'Pengaturan diterapkan'; $dispatch('dropdown-close')">
                                            Terapkan
                                        </x-ceplok::button>
                                    </div>
                                </x-ceplok::dropdown>
                                <p class="mt-3 text-body-sm text-content-subtle" x-text="message"></p>
                            </div>
                        </div>
                    </x-docs.demo>
                    <x-docs.code>
                        @verbatim
                        <x-ceplok::dropdown content-label="Pengaturan tampilan" :⟦dark-mode⟧="$docsDark">
                            <x-slot:trigger theme="primary" :⟦dark-mode⟧="$docsDark" :⟦right-icon⟧="svg('ceplok-o-chevron-down', 'size-3.5')">Atur tampilan</x-slot:trigger>
                            <x-ceplok::button theme="primary" :⟦dark-mode⟧="$docsDark" x-on:click="applyChanges(); $dispatch('⟦dropdown-close⟧')">
                                Terapkan
                            </x-ceplok::button>
                        </x-ceplok::dropdown>
                        @endverbatim
                    </x-docs.code>
                </div>
                <div>
                    <h3 class="mb-2 text-sm font-black text-content dark:text-white">Menutup dari kondisi eksternal</h3>
                    <x-docs.lead>
                        Gunakan <span class="text-primary-500 dark:text-primary-400">panel-id</span> ketika aksi di luar panel perlu menutup Dropdown.
                        Kirim event <span class="text-primary-500 dark:text-primary-400">dropdown-close</span> ke window dengan
                        <span class="text-primary-500 dark:text-primary-400">detail.panelId</span> yang sesuai. Pemanggilan tetap aman ketika panel sudah tertutup.
                    </x-docs.lead>
                    <x-docs.demo :dark="$docsDark">
                        <div class="flex min-h-56 items-start justify-center gap-3 pt-10">
                            <x-ceplok::dropdown panel-id="docs-actions" :dark-mode="$docsDark" :items="[['label' => 'Simpan draf'], ['label' => 'Publikasikan']]">
                                <x-slot:trigger theme="primary" :dark-mode="$docsDark" :right-icon="svg('ceplok-o-chevron-down', 'size-3.5')">
                                    Buka aksi
                                </x-slot:trigger>
                            </x-ceplok::dropdown>
                            <button
                                type="button"
                                @class([
                                    'h-10 rounded-lg border px-4 text-sm font-medium',
                                    'border-gray-50 text-gray-50 hover:bg-white hover:text-gray-700' => $docsDark,
                                    'border-primary-700 text-primary-700 hover:bg-primary-50' => ! $docsDark,
                                ])
                                x-on:click="window.dispatchEvent(new CustomEvent('dropdown-close', { detail: { panelId: 'docs-actions' } }))"
                            >
                                Tutup Dropdown
                            </button>
                        </div>
                    </x-docs.demo>
                    <x-docs.code>
                        @verbatim
                        <x-ceplok::dropdown ⟦panel-id⟧="actions" :⟦dark-mode⟧="$docsDark">
                            <x-slot:trigger theme="primary" :⟦dark-mode⟧="$docsDark" :⟦right-icon⟧="svg('ceplok-o-chevron-down', 'size-3.5')">Buka aksi</x-slot:trigger>
                            {{-- ... --}}
                        </x-ceplok::dropdown>

                        <button
                            type="button"
                            x-on:click="window.dispatchEvent(new CustomEvent('⟦dropdown-close⟧', {
                                detail: { ⟦panelId⟧: 'actions' },
                            }))"
                        >
                            Tutup Dropdown
                        </button>
                        @endverbatim
                    </x-docs.code>
                </div>
            </div>
        </x-docs.section>

        <x-docs.section id="dark-mode" title="Dark mode">
            <x-docs.lead>
                Prop <span class="text-primary-500 dark:text-primary-400">dark-mode</span> mengaktifkan tema gelap lokal pada Dropdown. Tanpa prop tersebut,
                Dropdown mewarisi tema dari boundary pembungkus. Untuk slot kustom, styling konten tetap
                menjadi tanggung jawab consumer. Tampilan trigger juga dikelola consumer; Dropdown hanya
                menyuntikkan atribut dan perilaku yang diperlukan. Bila memakai Button, berikan
                <span class="text-primary-500 dark:text-primary-400">dark-mode</span> yang sama.
            </x-docs.lead>
            <x-docs.stage max-width="max-w-xl" dark>
                <div class="flex min-h-72 items-start justify-center pt-3">
                    <x-docs.dropdown-example example="icons" group-name="dark-actions" dark />
                </div>
            </x-docs.stage>
            <x-docs.code>
                @verbatim
                <x-ceplok::dropdown
                    ⟦dark-mode⟧
                    :⟦items⟧="[
                        ['label' => 'Profil', 'icon' => 'ceplok-o-user'],
                        ['label' => 'Keluar', 'icon' => 'ceplok-o-arrow-right-to-bracket', 'tone' => 'danger'],
                    ]"
                >
                    <x-slot:⟦trigger⟧ theme="primary" dark-mode :⟦right-icon⟧="svg('ceplok-o-chevron-down', 'size-3.5')">Dropdown button</x-slot:trigger>
                </x-ceplok::dropdown>
                @endverbatim
            </x-docs.code>
        </x-docs.mode-section>

        <livewire:playground.dropdown :dark="$docsDark" />

        <x-docs.section id="livewire" title="Livewire">
            <x-docs.lead>
                Aksi Livewire dipasang lewat <span class="text-primary-500 dark:text-primary-400">attributes</span> tiap item, mis. <span class="text-primary-500 dark:text-primary-400">wire:click</span>. Bawaannya panel
                menutup setelah baris ditekan; gunakan <span class="text-primary-500 dark:text-primary-400">close-on-select="false"</span> bila proses asynchronous perlu menentukan waktunya.
                Isi kustom dapat mengirim event <span class="text-primary-500 dark:text-primary-400">dropdown-close</span> untuk menutup panel. Tanpa <span class="text-primary-500 dark:text-primary-400">raw</span>, slot trigger dirender sebagai Button kit, jadi
                atribut slotnya dibaca sebagai props Button. Tombol dan atribut ARIA-nya dirender server, sehingga
                tetap utuh setiap kali Livewire merender ulang komponennya.
            </x-docs.lead>
            <x-docs.example>
                <livewire:playground.dropdown-actions :dark="$docsDark" />
            </x-docs.example>
            <x-docs.code mark="'attributes'">
                @verbatim
                <x-ceplok::dropdown :⟦dark-mode⟧="$docsDark" :items="[
                    ['label' => 'Duplikat', 'attributes' => ['wire:click' => 'duplikat']],
                    ['label' => 'Arsipkan', 'attributes' => ['wire:click' => 'arsipkan']],
                    ['label' => 'Hapus', 'tone' => 'danger', 'attributes' => ['wire:click' => 'hapus']],
                ]" :dark-mode="$docsDark">
                    <x-slot:trigger ⟦variant⟧="outline" :⟦dark-mode⟧="$docsDark" :⟦right-icon⟧="svg('ceplok-o-chevron-down', 'size-3.5')">Aksi dokumen</x-slot:trigger>
                </x-ceplok::dropdown>
                @endverbatim
            </x-docs.code>
        </x-docs.section>

        <x-docs.section id="properties" title="Properties">
            <x-docs.lead>
                Pilih tepat satu sumber isi: <span class="text-primary-500 dark:text-primary-400">items</span>,
                <span class="text-primary-500 dark:text-primary-400">groups</span>, atau slot kustom. Seluruh prop yang diterima komponen,
                beserta tipe dan nilai bawaannya, diikuti bentuk data item dan kelompok.
            </x-docs.lead>

            <div class="space-y-8 [&_td:first-child]:whitespace-nowrap">
                <div>
                    <h3 class="mb-3 text-heading-4 font-bold text-content dark:text-white">Dropdown</h3>
                    <x-docs.props-table :rows="$dropdownProps" min-width="48rem" />
                </div>
                <div>
                    <h3 class="mb-3 text-heading-4 font-bold text-content dark:text-white">DropdownItem</h3>
                    <x-docs.props-table :rows="$itemProps" min-width="46rem" />
                </div>
                <div>
                    <h3 class="mb-3 text-heading-4 font-bold text-content dark:text-white">DropdownGroup</h3>
                    <x-docs.props-table :rows="$groupProps" min-width="42rem" />
                </div>
            </div>
        </x-docs.section>
    </x-docs.page>
</x-docs.layout>
