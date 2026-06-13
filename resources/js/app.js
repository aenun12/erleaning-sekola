import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

window.notify = (message, type = 'success') => {
    window.dispatchEvent(new CustomEvent('notify', { detail: { message, type } }));
};
