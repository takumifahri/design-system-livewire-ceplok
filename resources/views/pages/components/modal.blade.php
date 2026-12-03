@php
    $docsDark = \App\Docs\Theme::dark();
    $ceplokCopy = [
        'Ceplok merupakan platform digital yang dirancang untuk mempermudah akses layanan pemerintah dengan pendekatan yang lebih modern, efisien, dan ramah pengguna. Melalui penyederhanaan alur layanan, Ceplok berfokus pada kemudahan pengguna',
        'Dalam pengembangannya, Ceplok mengadopsi prinsip desain berbasis kebutuhan pengguna (user-centered design), memastikan setiap fitur menjawab masalah nyata di lapangan. Elemen seperti navigasi, form input, dan komponen notifikasi ditampilkan secara sederhana tanpa detail visual berlebihan',
    ];
    $sizes = [
        ['value' => 's', 'label' => 'S', 'max' => '416px', 'description' => 'Untuk informasi singkat atau form sederhana.'],
        ['value' => 'm', 'label' => 'M', 'max' => '640px', 'description' => 'Untuk konten panjang, form lebih besar, atau konten dengan gambar.'],
    ];
    $props = [
        ['trigger', 'slot', 'wajib*', 'Dirender sebagai Button kit dalam button mode, atau native <button> dengan raw. Anchor tidak didukung. Wajib pada mode internal; opsional ketika wire:model/x-model diberikan.'],
        ['wire:model', 'atribut', '—', 'Mengikat visibilitas ke properti boolean Livewire (atau x-model untuk Alpine), padanan open + onOpenChange. Dengan ini trigger opsional.'],
        ['wire:open-change', 'event', '—', 'Dipicu saat Modal meminta perubahan visibilitas melalui trigger, tombol tutup, Escape, backdrop, atau close() di footer. Nilai baru tersedia di $event.detail.open.'],
        ['open', 'bool', 'false', 'Membuka Modal sejak halaman dimuat, tanpa pengikatan.'],
        ['variant', '"default" | "popup"', 'default', 'Menentukan struktur Modal. Popup digunakan untuk dialog konfirmasi ringkas.'],
        ['icon', 'string | Htmlable | false', 'tanda seru (Popup)', 'Ganti ikon bawaan Popup. Nama ikon memakai ukuran dan warna preset; Htmlable dapat menentukan presentasinya sendiri. Gunakan false untuk menyembunyikannya. Hanya tersedia untuk Popup.'],
        ['size', '"s" | "m"', 's', 'Ukuran Default Modal. Tidak tersedia untuk Popup.'],
        ['data-theme', '"light" | "dark"', 'null', 'Boundary tema eksplisit pada dialog. Meng-override dark-mode dan tema pembungkus, serta menjadi tema efektif komponen internal.'],
        ['dark-mode', 'bool', 'null', 'Terapkan tema gelap lokal pada dialog dan diwariskan ke Button di dalamnya. data-theme eksplisit menjadi override; trigger milik consumer mengatur temanya sendiri.'],
        ['title', 'string | slot', 'null', 'Judul visual Default sekaligus nama aksesibel. Jika tidak ada judul visual yang sesuai, gunakan aria-label atau aria-labelledby. Tidak tersedia untuk Popup.'],
        ['aria-label', 'string', 'null', 'Nama aksesibel dialog jika title tidak tersedia; wajib pada Popup jika aria-labelledby tidak diberikan.'],
        ['aria-labelledby', 'string', 'null', 'ID elemen yang menjadi nama aksesibel dialog; alternatif untuk title atau aria-label.'],
        ['close-on-backdrop', 'bool', 'true', 'Tutup Modal saat klik backdrop. Tidak memengaruhi klik di dalam dialog.'],
        ['close-on-escape', 'bool', 'true', 'Tutup Modal saat menekan Escape. Jika false, cancel native dicegah.'],
        ['show-close-button', 'bool', 'true', 'Tampilkan tombol X. Jika false, tombol dihapus sepenuhnya.'],
        ['close-label', 'string', 'Tutup modal', 'Nama aksesibel tombol tutup.'],
        ['actions', 'array', 'null', 'Aksi berperan secondary, primary, atau danger. Modal mengatur tampilan dan urutan; label, handler melalui attributes, buttonProps, dan proses ditentukan consumer.'],
        ['footer', 'slot', 'null', 'Mengganti seluruh footer dengan konten kustom. Tidak dapat digunakan bersama actions; footer Popup tidak memakai divider. x-on:click="close()" meminta penutupan.'],
        ['slot', 'slot', '—', 'Isi Modal. Pada Popup, susun pesannya di sini; ikon diatur melalui prop icon.'],
        ['class', 'string', '—', 'Class tambahan pada elemen <dialog>.'],
        ['…atribut', 'atribut HTML <dialog>', '—', 'Atribut dialog native yang didukung diteruskan ke <dialog>. Lifecycle native close dan cancel dikelola Modal; open tersedia sebagai state terkontrol, bukan atribut native langsung. wire:model, x-model, wire:key, dan listener open-change dipasang di pembungkus.'],
    ];
    $hl = 'text-primary-500 dark:text-primary-400';
@endphp

<x-docs.layout title="Modal">
    <x-docs.page
        eyebrow="Components · Modal"
        title="Modal"
        description="Dialog untuk informasi atau tindakan yang perlu diselesaikan sebelum kembali ke halaman utama. Gunakan Default untuk konten umum dan Popup untuk konfirmasi ringkas."
        :toc="[
            'modal' => 'Modal',
            'popup' => 'Popup',
            'sizes' => 'Sizes',
            'aksi-footer' => 'Aksi Footer',
            'state-modal' => 'State Modal',
            'dark-mode' => 'Dark mode',
            'playground' => 'Playground',
            'penggunaan' => 'Penggunaan',
            'livewire' => 'Livewire',
            'properties' => 'Properties',
        ]"
    >
        <x-docs.section id="modal" title="Modal">
            <x-docs.lead>
                Gunakan Default untuk informasi, form, atau konten umum. Variant dan ukuran S tidak perlu
                ditulis karena keduanya merupakan nilai bawaan.
            </x-docs.lead>

            <div class="mt-4 mb-4">
                <x-ceplok::modal title="Ketentuan Layanan" :dark-mode="$docsDark" :actions="[
                    'secondary' => ['label' => 'Batal', 'attributes' => ['x-on:click' => 'close()']],
                    'primary' => ['label' => 'Saya Setuju', 'attributes' => ['x-on:click' => 'close()']],
                ]">
                    <x-slot:trigger theme="primary" :dark-mode="$docsDark">Buka Default</x-slot:trigger>
                    <p>{{ $ceplokCopy[0] }}</p>
                </x-ceplok::modal>
            </div>

            <x-docs.code>
                @verbatim
                <x-ceplok::modal⟨ dark-mode⟩ ⟦title⟧="Ketentuan Layanan" :⟦actions⟧="[
                    'secondary' => ['label' => 'Batal', 'attributes' => ['x-on:click' => 'close()']],
                    'primary' => ['label' => 'Saya Setuju', 'attributes' => ['x-on:click' => 'close()']],
                ]">
                    <x-slot:⟦trigger⟧ theme="primary"⟨ dark-mode⟩>Buka Modal</x-slot:trigger>
                    ...
                </x-ceplok::modal>
                @endverbatim
            </x-docs.code>
            <p class="mt-1 max-w-2xl text-body-sm text-content-subtle">
                <span class="{{ $hl }}">title</span> pada Default menjadi judul visual sekaligus nama aksesibel.
                Untuk Popup atau Modal tanpa judul visual yang sesuai, berikan
                <span class="{{ $hl }}">aria-label</span> atau arahkan
                <span class="{{ $hl }}">aria-labelledby</span> ke elemen yang memuat namanya. Modal tidak
                menambahkan <span class="{{ $hl }}">aria-describedby</span> otomatis; teruskan atribut itu
                bila isi dialog memerlukan deskripsi tambahan.
            </p>
        </x-docs.section>

        <x-docs.section id="popup" title="Popup">
            <x-docs.lead>
                Gunakan Popup untuk konfirmasi atau keputusan singkat. Tanda seru tampil secara bawaan;
                ganti melalui prop <span class="{{ $hl }}">icon</span> atau sembunyikan dengan
                <span class="{{ $hl }}">:icon="false"</span>. Gunakan
                <span class="{{ $hl }}">actions</span> untuk tombol standar.
            </x-docs.lead>

            <div @if ($docsDark) data-theme="dark" @endif class="mt-4 mb-4">
                <x-docs.modal-popup :dark-mode="$docsDark" />
            </div>

            <x-docs.code>
                @verbatim
                <x-ceplok::modal⟨ dark-mode⟩
                    ⟦variant⟧="popup"
                    ⟦aria-label⟧="Konfirmasi hapus konten"
                    :⟦actions⟧="[
                        'secondary' => ['label' => 'Tidak, Batalkan', 'attributes' => ['x-on:click' => 'close()']],
                        'danger' => ['label' => 'Ya, hapus konten ini', 'attributes' => ['x-on:click' => 'close()']],
                    ]"
                >
                    <x-slot:trigger theme="primary"⟨ dark-mode⟩>Buka Popup</x-slot:trigger>

                    <p class="mx-auto max-w-xs text-center text-body font-medium text-content-subtle">
                        Apakah anda yakin ingin menghapus konten ini?
                    </p>
                </x-ceplok::modal>
                @endverbatim
            </x-docs.code>
            <p class="mt-3 max-w-2xl text-body-sm text-content-subtle">
                Contoh ini mengganti tanda seru dengan ikon
                <span class="{{ $hl }}">ceplok-o-info-circle</span> dan mengatur ukuran serta warnanya.
                Gunakan <span class="{{ $hl }}">:icon="false"</span> untuk menyembunyikan ikon bawaan.
            </p>
            <x-docs.code>
                @verbatim
                <x-ceplok::modal⟨ dark-mode⟩
                    variant="popup"
                    :icon="svg('ceplok-o-info-circle', 'size-8 text-primary-700')"
                    aria-label="Informasi layanan"
                >
                    <x-slot:trigger theme="primary"⟨ dark-mode⟩>Buka informasi</x-slot:trigger>
                    <p>Periksa kembali informasi layanan sebelum melanjutkan.</p>
                </x-ceplok::modal>

                <x-ceplok::modal⟨ dark-mode⟩ variant="popup" :icon="false" aria-label="Konfirmasi">
                    <x-slot:trigger theme="primary"⟨ dark-mode⟩>Buka konfirmasi</x-slot:trigger>
                    <p>Dialog ini tidak menampilkan ikon.</p>
                </x-ceplok::modal>
                @endverbatim
            </x-docs.code>
        </x-docs.section>

        <x-docs.section id="sizes" title="Sizes">
            <x-docs.lead>
                Ukuran S dan M hanya berlaku pada Default Modal. Popup menggunakan ukuran bawaannya
                sendiri. Kedua ukuran Default tetap menyisakan jarak pada layar sempit.
            </x-docs.lead>

            <div class="mb-4 grid gap-4 sm:grid-cols-2">
                @foreach ($sizes as $item)
                    <article
                        @if ($docsDark) data-theme="dark" @endif
                        @class([
                            'rounded-xl border p-5',
                            'border-gray-800 bg-gray-900 dark:border-gray-700' => $docsDark,
                            'border-border bg-surface' => ! $docsDark,
                        ])
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-sm font-black text-content">Size {{ $item['label'] }}</h3>
                                <p class="mt-1 text-body-sm text-content-muted">{{ $item['description'] }}</p>
                            </div>
                            <span class="shrink-0 rounded-md bg-[light-dark(var(--color-primary-50),var(--color-primary-900))] px-2 py-1 text-xs font-bold text-[light-dark(var(--color-primary-700),var(--color-primary-200))]">{{ $item['max'] }} max</span>
                        </div>
                        <div class="mt-4">
                            <x-ceplok::modal
                                :size="$item['value']"
                                title="Ketentuan Layanan"
                                :dark-mode="$docsDark"
                                :actions="['primary' => ['label' => 'Ya, saya setuju', 'attributes' => ['x-on:click' => 'close()']]]"
                            >
                                <x-slot:trigger theme="primary" :dark-mode="$docsDark">Buka Modal {{ $item['label'] }}</x-slot:trigger>
                                <div class="space-y-4">
                                    @foreach ($ceplokCopy as $paragraph)
                                        <p>{{ $paragraph }}</p>
                                    @endforeach
                                </div>
                            </x-ceplok::modal>
                        </div>
                    </article>
                @endforeach
            </div>

            <x-docs.code>
                @verbatim
                <x-ceplok::modal
                    ⟨dark-mode⟩
                    ⟦size⟧="m"
                    title="Ketentuan Layanan"
                    :actions="['primary' => ['label' => 'Ya, saya setuju', 'attributes' => ['x-on:click' => 'close()']]]"
                >
                    <x-slot:trigger theme="primary"⟨ dark-mode⟩>Buka Modal</x-slot:trigger>
                    <div class="space-y-4">
                        <p>Ceplok merupakan platform digital yang dirancang untuk mempermudah akses layanan pemerintah dengan pendekatan yang lebih modern, efisien, dan ramah pengguna. Melalui penyederhanaan alur layanan, Ceplok berfokus pada kemudahan pengguna</p>
                        <p>Dalam pengembangannya, Ceplok mengadopsi prinsip desain berbasis kebutuhan pengguna (user-centered design), memastikan setiap fitur menjawab masalah nyata di lapangan. Elemen seperti navigasi, form input, dan komponen notifikasi ditampilkan secara sederhana tanpa detail visual berlebihan</p>
                    </div>
                </x-ceplok::modal>
                @endverbatim
            </x-docs.code>

        </x-docs.section>

        <x-docs.section id="aksi-footer" title="Aksi Footer">
            <p class="mt-1 max-w-2xl text-body-sm text-content-subtle">
                Gunakan <span class="{{ $hl }}">actions</span> untuk tombol standar yang konsisten pada
                Default dan Popup. Peran aksi menentukan makna dan tampilan tombol, bukan proses yang dijalankan:
            </p>
            <ul class="mt-2 max-w-2xl list-disc space-y-1 pl-5 text-body-sm text-content-subtle">
                <li><span class="{{ $hl }}">primary</span> untuk aksi utama yang menyelesaikan tujuan, misalnya Simpan atau Lanjutkan.</li>
                <li><span class="{{ $hl }}">secondary</span> untuk aksi alternatif atau pendukung, sering kali Batal atau Kembali.</li>
                <li><span class="{{ $hl }}">danger</span> untuk aksi destruktif atau sulit dibatalkan, misalnya Hapus; bukan sekadar aksen merah.</li>
            </ul>
            <p class="mt-3 max-w-2xl text-body-sm text-content-subtle">
                Modal mengurutkan aksi sebagai <span class="{{ $hl }}">secondary</span>,
                <span class="{{ $hl }}">primary</span>, lalu <span class="{{ $hl }}">danger</span>.
                Consumer menentukan prosesnya. Aksi tidak menutup Modal secara otomatis; panggil
                <span class="{{ $hl }}">close()</span> setelah proses berhasil.
            </p>
            <x-docs.code>
                @verbatim
                public bool $open = false;

                public function simpan(): void
                {
                    $this->validate();
                    // Simpan data; jika proses gagal, jangan tutup Modal.
                    $this->open = false;
                }

                <x-ceplok::button theme="primary"⟨ dark-mode⟩ wire:click="$set('open', true)">
                    Edit data
                </x-ceplok::button>

                <x-ceplok::modal⟨ dark-mode⟩
                    title="Edit data"
                    ⟦wire:model.live⟧="open"
                    :⟦actions⟧="['primary' => ['label' => 'Simpan', 'attributes' => ['wire:click' => 'simpan']]]"
                >
                    {{-- Form milik consumer --}}
                </x-ceplok::modal>
                @endverbatim
            </x-docs.code>
            <p class="mt-3 max-w-2xl text-body-sm text-content-subtle">
                Gunakan <span class="{{ $hl }}">buttonProps</span> untuk mengatur
                <span class="{{ $hl }}">size</span>, <span class="{{ $hl }}">variant</span>,
                <span class="{{ $hl }}">theme</span>, <span class="{{ $hl }}">tone</span>,
                <span class="{{ $hl }}">darkMode</span>, <span class="{{ $hl }}">class</span>,
                <span class="{{ $hl }}">disabled</span>,
                atau <span class="{{ $hl }}">type</span> pada tombol aksi. Pada aksi
                <span class="{{ $hl }}">danger</span>, <span class="{{ $hl }}">theme</span> mengganti
                warna destruktif bawaan. Gunakan <span class="{{ $hl }}">attributes</span> untuk event
                atau atribut HTML tambahan.
            </p>
            <p class="mt-3 max-w-2xl text-body-sm text-content-subtle">
                Gunakan slot <span class="{{ $hl }}">footer</span> untuk mengganti seluruh area footer
                dengan layout atau konten kustom. Slot menerima <span class="{{ $hl }}">close()</span>
                untuk meminta penutupan. Pilih salah satu:
                <span class="{{ $hl }}">actions</span> atau <span class="{{ $hl }}">footer</span>. Tanpa
                keduanya, area footer tidak dirender.
            </p>
            <x-docs.code>
                @verbatim
                <x-ceplok::modal⟨ dark-mode⟩ title="Pilih jadwal">
                    ...
                    <x-slot:⟦footer⟧>
                        <div class="flex items-center justify-between">
                            <p>Perubahan belum disimpan</p>
                            <x-ceplok::button x-on:click="close()">Tutup</x-ceplok::button>
                        </div>
                    </x-slot:footer>
                </x-ceplok::modal>
                @endverbatim
            </x-docs.code>
        </x-docs.section>

        <x-docs.section id="state-modal" title="State Modal">
            <x-docs.lead>
                Gunakan state internal untuk dialog yang dibuka oleh trigger. Gunakan state terkontrol
                ketika visibilitas Modal perlu mengikuti state aplikasi.
            </x-docs.lead>
            <h3 class="mt-8 text-sm font-black text-content dark:text-white">State internal</h3>
            <p class="mt-1 max-w-2xl text-body-sm text-content-subtle">
                Tanpa <span class="{{ $hl }}">wire:model</span> atau <span class="{{ $hl }}">x-model</span>,
                Modal mengelola visibilitas sendiri dan memerlukan slot <span class="{{ $hl }}">trigger</span>.
            </p>
            <p class="mt-3 max-w-2xl text-body-sm text-content-subtle">
                Trigger harus menghasilkan native <span class="{{ $hl }}">&lt;button&gt;</span>. Button kit
                dalam button mode atau native button dengan slot <span class="{{ $hl }}">raw</span>
                didukung; anchor tidak didukung.
            </p>
            <p class="mt-3 max-w-2xl text-body-sm text-content-subtle">
                Modal berikut mengelola visibilitasnya sendiri karena tidak menerima
                <span class="{{ $hl }}">wire:model</span> atau <span class="{{ $hl }}">x-model</span>.
                Trigger membuka dialog, sedangkan aksi eksplisit menutupnya.
            </p>
            <div class="mt-4">
                <x-ceplok::modal
                    :dark-mode="$docsDark"
                    title="Konfirmasi"
                    :close-on-backdrop="false"
                    :close-on-escape="false"
                    :show-close-button="false"
                    :actions="['primary' => ['label' => 'Saya Mengerti', 'attributes' => ['x-on:click' => 'close()']]]"
                >
                    <x-slot:trigger theme="primary" :dark-mode="$docsDark">Buka Modal</x-slot:trigger>
                    <p>Baca informasi sebelum melanjutkan.</p>
                </x-ceplok::modal>
            </div>
            <x-docs.code>
                @verbatim
                <x-ceplok::modal⟨ dark-mode⟩
                    title="Konfirmasi"
                    :close-on-backdrop="false"
                    :close-on-escape="false"
                    :show-close-button="false"
                    :actions="['primary' => ['label' => 'Saya Mengerti', 'attributes' => ['x-on:click' => 'close()']]]"
                >
                    <x-slot:trigger theme="primary"⟨ dark-mode⟩>Buka Modal</x-slot:trigger>
                    <p>Baca informasi sebelum melanjutkan.</p>
                </x-ceplok::modal>
                @endverbatim
            </x-docs.code>

            <h3 class="mt-8 text-sm font-black text-content dark:text-white">State terkontrol</h3>
            <p class="mt-1 max-w-2xl text-body-sm text-content-subtle">
                Gunakan <span class="{{ $hl }}">wire:model</span> atau <span class="{{ $hl }}">x-model</span>
                agar consumer menjadi sumber kebenaran. <span class="{{ $hl }}">wire:open-change</span>
                menyampaikan permintaan perubahan. Pada mode ini, slot
                <span class="{{ $hl }}">trigger</span> bersifat opsional.
            </p>
            <div class="mt-4" x-data="{ open: false }">
                <x-ceplok::button theme="primary" :dark-mode="$docsDark" x-on:click="open = true">Edit data</x-ceplok::button>
                <x-ceplok::modal
                    x-model="open"
                    x-on:open-change="open = $event.detail.open"
                    :dark-mode="$docsDark"
                    title="Edit data"
                    :actions="['primary' => ['label' => 'Simpan', 'attributes' => ['x-on:click' => 'close()']]]"
                >
                    <p>Form milik consumer.</p>
                </x-ceplok::modal>
            </div>
            <x-docs.code>
                @verbatim
                <div x-data="{ open: false }">
                    <x-ceplok::button theme="primary"⟨ dark-mode⟩ x-on:click="open = true">
                        Edit data
                    </x-ceplok::button>

                    <x-ceplok::modal⟨ dark-mode⟩
                        ⟦x-model⟧="open"
                        ⟦x-on:open-change⟧="open = $event.detail.open"
                        title="Edit data"
                        :actions="['primary' => ['label' => 'Simpan', 'attributes' => ['x-on:click' => 'close()']]]"
                    >
                        <p>Form milik consumer.</p>
                    </x-ceplok::modal>
                </div>
                @endverbatim
            </x-docs.code>

            <h3 class="mt-8 text-sm font-black text-content dark:text-white">Modal bertingkat</h3>
            <p class="mt-1 max-w-2xl text-body-sm text-content-subtle">
                Gunakan state terkontrol terpisah untuk Modal pertama dan Popup konfirmasi. Popup yang
                dibuka terakhir berada di top layer; menutupnya tidak menutup Modal pertama. Menutup Modal
                induk juga mereset state Popup.
            </p>
            <div class="mt-4" x-data="{ defaultOpen: false, popupOpen: false }">
                <x-ceplok::button theme="primary" :dark-mode="$docsDark" x-on:click="defaultOpen = true">Buka Modal Bertingkat</x-ceplok::button>
                <x-ceplok::modal
                    x-model="defaultOpen"
                    x-on:open-change="if (!$event.detail.open) popupOpen = false"
                    :dark-mode="$docsDark"
                    title="Kelola konten"
                    :actions="['primary' => ['label' => 'Selesai', 'attributes' => ['x-on:click' => 'close()']]]"
                >
                    <div class="space-y-4">
                        <p>Buka konfirmasi untuk menghapus konten tanpa menutup Modal ini.</p>
                        <x-ceplok::button size="xs" x-on:click="popupOpen = true">Hapus konten</x-ceplok::button>
                    </div>
                </x-ceplok::modal>
                <x-ceplok::modal
                    x-model="popupOpen"
                    :dark-mode="$docsDark"
                    variant="popup"
                    aria-label="Konfirmasi hapus konten"
                    :actions="[
                        'secondary' => ['label' => 'Tidak, Batalkan', 'attributes' => ['x-on:click' => 'close()']],
                        'danger' => ['label' => 'Ya, hapus konten ini', 'attributes' => ['x-on:click' => 'close()']],
                    ]"
                >
                    <p class="mx-auto max-w-xs text-center text-body font-medium text-content-subtle">
                        Apakah anda yakin ingin menghapus konten ini?
                    </p>
                </x-ceplok::modal>
            </div>
            <x-docs.code>
                @verbatim
                <div x-data="{ defaultOpen: false, popupOpen: false }">
                    <x-ceplok::button
                        theme="primary"⟨ dark-mode⟩
                        x-on:click="defaultOpen = true"
                    >
                        Buka Modal Bertingkat
                    </x-ceplok::button>

                    <x-ceplok::modal⟨ dark-mode⟩
                        ⟦x-model⟧="defaultOpen"
                        ⟦x-on:open-change⟧="if (!$event.detail.open) popupOpen = false"
                        title="Kelola konten"
                        :actions="['primary' => ['label' => 'Selesai', 'attributes' => ['x-on:click' => 'close()']]]"
                    >
                        <div class="space-y-4">
                            <p>Buka konfirmasi untuk menghapus konten tanpa menutup Modal ini.</p>
                            <x-ceplok::button size="xs" x-on:click="popupOpen = true">
                                Hapus konten
                            </x-ceplok::button>
                        </div>
                    </x-ceplok::modal>

                    <x-ceplok::modal⟨ dark-mode⟩
                        ⟦x-model⟧="popupOpen"
                        ⟦variant⟧="popup"
                        ⟦aria-label⟧="Konfirmasi hapus konten"
                        :⟦actions⟧="[
                            'secondary' => ['label' => 'Tidak, Batalkan', 'attributes' => ['x-on:click' => 'close()']],
                            'danger' => ['label' => 'Ya, hapus konten ini', 'attributes' => ['x-on:click' => 'close()']],
                        ]"
                    >
                        <p>Apakah anda yakin ingin menghapus konten ini?</p>
                    </x-ceplok::modal>
                </div>
                @endverbatim
            </x-docs.code>

            <p class="mt-3 max-w-2xl text-body-sm text-content-subtle">
                Secara bawaan, backdrop, Escape, dan tombol X meminta penutupan. Atur masing-masing melalui
                <span class="{{ $hl }}">close-on-backdrop</span>,
                <span class="{{ $hl }}">close-on-escape</span>, dan
                <span class="{{ $hl }}">show-close-button</span>. Jika ketiganya false, sediakan aksi eksplisit
                yang memanggil <span class="{{ $hl }}">close()</span>. Dalam mode terkontrol, consumer perlu
                memperbarui properti yang diikat.
            </p>

            <p class="mt-3 max-w-2xl text-body-sm text-content-subtle">
                Elemen native <span class="{{ $hl }}">&lt;dialog&gt;</span> menyediakan perilaku dialog dan top layer;
                Modal menyerahkan perilaku fokus kepada browser tanpa focus trap kustom. Susun
                kontrol awal yang aman, misalnya Batal, dan jangan arahkan fokus awal ke aksi yang merusak data.
            </p>
        </x-docs.section>

        <x-docs.mode-section>
            <x-slot:lead>
                Gunakan <span class="{{ $hl }}">dark-mode</span> untuk menerapkan tema gelap pada dialog
                dan Button di dalamnya. Atribut <span class="{{ $hl }}">data-theme</span> eksplisit
                menjadi override dan memakai tema efektif yang sama untuk keduanya. Trigger milik consumer,
                misalnya Button, mengatur temanya sendiri.
            </x-slot:lead>
            <div class="grid gap-5 lg:grid-cols-2">
                <x-docs.demo label="Default Dark" dark>
                    <div class="grid min-h-[440px] place-items-center p-4">
                        <x-ceplok::modal dark-mode title="Ketentuan Layanan" :actions="['primary' => ['label' => 'Saya Setuju', 'attributes' => ['x-on:click' => 'close()']]]">
                            <x-slot:trigger theme="primary" dark-mode>Buka Default</x-slot:trigger>
                            <p>{{ $ceplokCopy[0] }}</p>
                        </x-ceplok::modal>
                    </div>
                </x-docs.demo>
                <x-docs.demo label="Popup Dark" dark>
                    <div class="grid min-h-[440px] place-items-center p-4">
                        <x-docs.modal-popup dark-mode />
                    </div>
                </x-docs.demo>
            </div>
            <x-docs.code>
                @verbatim
                <x-ceplok::modal ⟦dark-mode⟧ title="Ketentuan Layanan">
                    <x-slot:trigger theme="primary" dark-mode>Buka Modal</x-slot:trigger>
                    ...
                </x-ceplok::modal>
                @endverbatim
            </x-docs.code>
        </x-docs.mode-section>

        <livewire:playground.modal :dark="$docsDark" />

        <x-docs.section id="livewire" title="Livewire">
            <x-docs.lead>
                Ikat visibilitas ke properti boolean dengan <span class="{{ $hl }}">wire:model.live</span> dan
                tangkap permintaan perubahannya melalui <span class="{{ $hl }}">wire:open-change</span> bila
                state perlu diproses di server. Modal mempertahankan dialog yang sedang terbuka saat Livewire
                merender ulang komponen di sekitarnya.
            </x-docs.lead>
            <x-docs.example>
                <livewire:playground.modal-livewire :dark="$docsDark" />
            </x-docs.example>
            <x-docs.code>
                @verbatim
                {{-- Komponen Livewire --}}
                public bool $open = false;

                public function simpan(): void
                {
                    // … simpan data
                    $this->open = false;
                }

                public function changed(bool $open): void
                {
                    // Proses perubahan state bila diperlukan.
                }

                {{-- View-nya --}}
                <x-ceplok::button theme="primary"⟨ dark-mode⟩ wire:click="$set('open', true)">
                    Edit data
                </x-ceplok::button>

                <x-ceplok::modal⟨ dark-mode⟩
                    title="Edit data"
                    ⟦wire:model.live⟧="open"
                    ⟦wire:open-change⟧="changed($event.detail.open)"
                >
                    {{-- Form milik consumer --}}
                    <x-slot:footer>
                        <x-ceplok::button size="xs" ⟦wire:click⟧="simpan">Simpan</x-ceplok::button>
                    </x-slot:footer>
                </x-ceplok::modal>
                @endverbatim
            </x-docs.code>
            <p class="mt-3 max-w-2xl text-body-sm text-content-subtle">
                Elemen <span class="{{ $hl }}">&lt;dialog&gt;</span> memakai
                <span class="{{ $hl }}">wire:ignore.self</span> agar tidak ditutup oleh render ulang; isi Modal
                tetap diperbarui. Jika <span class="{{ $hl }}">variant</span> atau <span class="{{ $hl }}">size</span>
                berubah dari server, ubah juga <span class="{{ $hl }}">wire:key</span> Modal.
            </p>
        </x-docs.section>

        <x-docs.section id="properties" title="Properties">
            <x-docs.lead>
                Daftar prop, tipe, dan nilai bawaannya. Atribut dialog native yang didukung diteruskan;
                state dan lifecycle penutupan dikelola Modal.
            </x-docs.lead>
            <x-docs.props-table :rows="$props" min-width="52rem" />
        </x-docs.section>
    </x-docs.page>
</x-docs.layout>
