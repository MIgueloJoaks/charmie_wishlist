import Alpine from 'alpinejs';
import confetti from 'canvas-confetti';
import { createIcons, icons } from 'lucide';

window.Alpine = Alpine;
window.confetti = confetti;

document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons });
});

Alpine.start();
