import '../css/app.css';
import L from 'leaflet';

import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

// Configure Leaflet's default marker images
delete L.Icon.Default.prototype._getIconUrl;

L.Icon.Default.mergeOptions({
    iconRetinaUrl: markerIcon2x,
    iconUrl: markerIcon,
    shadowUrl: markerShadow,
});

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

    const locationControl = L.control({ position: 'topright' });

    locationControl.onAdd = function () {
        const button = L.DomUtil.create('button', 'current-location-button');

        button.type = 'button';
        button.title = 'Show my current location';
        button.setAttribute('aria-label', 'Show my current location');
        button.innerHTML = '◎';

        L.DomEvent.disableClickPropagation(button);

        button.addEventListener('click', () => {
            if (!navigator.geolocation) {
                alert('Geolocation is not supported by your browser.');
                return;
            }

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;

                    map.setView([latitude, longitude], 15);

                    L.marker([latitude, longitude])
                        .addTo(map)
                        .bindPopup('Your current location')
                        .openPopup();
                },
                () => {
                    alert('Unable to get your location. Please allow location access and try again.');
                }
            );
        });

        return button;
    };

    locationControl.addTo(map);

    window.safeRouteMap = map;
});
