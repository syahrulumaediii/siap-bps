

import Alpine from 'alpinejs';
import { initLiveSearch } from './live-search';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    initLiveSearch();
});
