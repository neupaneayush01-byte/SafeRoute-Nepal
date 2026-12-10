import '../css/app.css';
import L from 'leaflet';

// Make Leaflet available globally
window.L = L;

// Initialize the SafeRoute Nepal map
document.addEventListener('DOMContentLoaded', () => {
    const mapElement = document.getElementById('saferoute-map');

    if (!mapElement) {
        return;
    }

    const map = L.map(mapElement).setView([27.7172, 85.3240], 7);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19,
    }).addTo(map);

    window.safeRouteMap = map;
});
