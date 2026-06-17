import './bootstrap';

import Alpine from 'alpinejs';
import Cleave from 'cleave.js';

window.Cleave = Cleave;

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('alpine:init', () => {
    Alpine.directive('rupiah', (el) => {

        new Cleave(el, {
            numeral: true,
            numeralThousandsGroupStyle: 'thousand',
            delimiter: '.',
            numeralDecimalMark: ','
        });

    });
});
