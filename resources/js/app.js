/*
 * Livewire 4 sudah membawa Alpine. Keduanya dibundel di sini (layout memakai
 * @livewireScriptConfig, bukan @livewireScripts) supaya plugin Alpine kit
 * terdaftar sebelum Alpine berjalan. Jangan muat Alpine terpisah: Alpine yang
 * dimuat dua kali gagal diinisialisasi.
 */
import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';
import ceplok from '../../vendor/ceplok-ui/design-kit-livewire/resources/js/index.js';
import copy from './docs/copy';
import docsDropdownPlayground from './docs/dropdown-playground';
import docsLayout from './docs/layout';
import docsSearch from './docs/search';
import docsToc from './docs/toc';
import setDocsTheme from './docs/theme';
import docsTirai from './docs/transition';
import portalTema from './docs/portal-tema';
import spotlight from './docs/spotlight';
import { codeWindow, countUp, magnetic, parallax, reveal, scrollProgress, splitWords, tilt } from './docs/motion';

Alpine.plugin(ceplok);

// Perilaku situs dokumentasi; bukan bagian dari kit.
Alpine.data('designSystem', copy);
Alpine.data('docsLayout', docsLayout);
Alpine.data('docsDropdownPlayground', docsDropdownPlayground);
Alpine.data('docsSearch', docsSearch);
Alpine.data('docsToc', docsToc);
Alpine.data('docsTirai', docsTirai);
Alpine.data('portalTema', portalTema);
Alpine.directive('spotlight', spotlight);
Alpine.data('docsCodeWindow', codeWindow);
Alpine.directive('reveal', reveal);
Alpine.directive('split-words', splitWords);
Alpine.directive('count-up', countUp);
Alpine.directive('magnetic', magnetic);
Alpine.directive('tilt', tilt);
Alpine.directive('scroll-progress', scrollProgress);
Alpine.directive('parallax', parallax);
Alpine.magic('docsTheme', () => setDocsTheme);

// Font pratinjau Playground (kontrol "Typography" di x-docs.controls, dipakai
// x-docs.stage dan panggung Playground yang dibuat sendiri). Store, karena
// kontrol dan panggungnya elemen terpisah. `fontScope` padanan fontScopeStyle
// di docs React.
const fontVars = { sans: '--font-sans', alt: '--font-alt', alt2: '--font-alt-2' };
Alpine.store('preview', {
    font: 'sans',

    /**
     * Kelas saja tidak cukup: beberapa komponen memasang `font-sans` sendiri
     * (mis. tombol danger Modal), jadi tidak ikut mewarisi. Di panggung, token
     * font lainnya diarahkan ke font pilihan. Token font pilihan sendiri
     * dikosongkan, bukan ditimpa, supaya var() tidak melingkar dan nilai
     * pilihan sebelumnya terhapus.
     */
    get fontScope() {
        const target = `var(${fontVars[this.font]})`;

        return Object.fromEntries(
            Object.entries(fontVars).map(([key, name]) => [name, key === this.font ? '' : target]),
        );
    },
});

Livewire.start();
