import './bootstrap';

import Alpine from 'alpinejs';
import chatbot from './chatbot';

window.Alpine = Alpine;

Alpine.data('chatbot', chatbot);

Alpine.start();
