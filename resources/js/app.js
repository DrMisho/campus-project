import Alpine from 'alpinejs';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import { createIcons, icons } from 'lucide';

window.Alpine = Alpine;
window.L = L;
window.createLucideIcons = () => createIcons({ icons });

document.addEventListener('DOMContentLoaded', () => {
    window.createLucideIcons();
});

Alpine.start();
