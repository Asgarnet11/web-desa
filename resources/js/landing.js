import { initCountUp } from './modules/ui/count-up';
import { initMap, switchBasemap } from './modules/peta/init-map';
import { fetchBatasWilayah, fetchFasilitasGeoJson } from './modules/peta/api-client';
import { createBoundaryLayer } from './modules/peta/layers/boundary-layer';
import { createFacilityLayer } from './modules/peta/layers/facility-layer';

document.addEventListener('DOMContentLoaded', async () => {
    // 1. Animated stats numbers
    initCountUp();

    // 2. Interactive Landing Map
    const miniMapElement = document.getElementById('landing-map');
    if (miniMapElement) {
        const lat = parseFloat(miniMapElement.dataset.lat) || -4.096720;
        const lng = parseFloat(miniMapElement.dataset.lng) || 122.455370;

        const map = initMap('landing-map', {
            center: [lat, lng],
            zoom: 14,
            scrollWheelZoom: false
        });

        let boundaryLayer = null;
        let facilityLayer = null;

        try {
            const boundary = await fetchBatasWilayah();
            if (boundary) {
                boundaryLayer = createBoundaryLayer(boundary);
                if (boundaryLayer) {
                    boundaryLayer.addTo(map);
                }
            }

            const fasilitas = await fetchFasilitasGeoJson();
            facilityLayer = createFacilityLayer(fasilitas);
            facilityLayer.addTo(map);

            const facilityLayers = facilityLayer?.getLayers ? facilityLayer.getLayers() : [];
            if (facilityLayers.length > 0) {
                const fg = L.featureGroup(facilityLayers);
                map.fitBounds(fg.getBounds(), { padding: [70, 70], maxZoom: 15 });
            } else if (boundaryLayer) {
                map.fitBounds(boundaryLayer.getBounds(), { padding: [20, 20] });
            }
        } catch (e) {
            console.error('Failed to load landing map:', e);
        }

        // Basemap Switcher on Landing
        const btnStreets = document.getElementById('landing-basemap-streets');
        const btnSatellite = document.getElementById('landing-basemap-satellite');
        const activeBasemapClass = 'px-3 py-1.5 text-sm font-semibold bg-[#0369A1] text-white transition-colors cursor-pointer';
        const inactiveBasemapClass = 'px-3 py-1.5 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer';

        if (btnStreets && btnSatellite) {
            btnStreets.addEventListener('click', () => {
                switchBasemap(map, 'streets');
                if (boundaryLayer && typeof boundaryLayer.setBasemapTheme === 'function') {
                    boundaryLayer.setBasemapTheme('streets');
                }
                btnStreets.className = activeBasemapClass;
                btnSatellite.className = inactiveBasemapClass;
            });
            btnSatellite.addEventListener('click', () => {
                switchBasemap(map, 'satellite');
                if (boundaryLayer && typeof boundaryLayer.setBasemapTheme === 'function') {
                    boundaryLayer.setBasemapTheme('satellite');
                }
                btnSatellite.className = activeBasemapClass;
                btnStreets.className = inactiveBasemapClass;
            });
        }

        // Fit Bounds Button on Landing
        const btnFit = document.getElementById('landing-fit-bounds-btn');
        if (btnFit) {
            btnFit.addEventListener('click', () => {
                if (boundaryLayer) {
                    map.fitBounds(boundaryLayer.getBounds(), { padding: [20, 20] });
                } else {
                    map.setView([lat, lng], 14);
                }
            });
        }

        // Category Filter Pills on Landing
        const catButtons = document.querySelectorAll('.landing-cat-btn');
        catButtons.forEach(btn => {
            btn.addEventListener('click', async () => {
                catButtons.forEach(b => {
                    b.classList.remove('bg-[#0369A1]', 'text-white', 'font-semibold');
                    b.classList.add('bg-white', 'hover:bg-slate-100', 'text-slate-800', 'font-medium');
                });
                btn.classList.add('bg-[#0369A1]', 'text-white', 'font-semibold');
                btn.classList.remove('bg-white', 'hover:bg-slate-100', 'text-slate-800', 'font-medium');

                const catId = btn.dataset.landingCategory;
                const params = catId === 'all' ? {} : { kategori_id: catId };

                try {
                    if (facilityLayer) {
                        map.removeLayer(facilityLayer);
                    }
                    const filteredData = await fetchFasilitasGeoJson(params);
                    facilityLayer = createFacilityLayer(filteredData);
                    facilityLayer.addTo(map);

                    if (filteredData && filteredData.features && filteredData.features.length > 0) {
                        const coords = filteredData.features.map(f => [f.geometry.coordinates[1], f.geometry.coordinates[0]]);
                        if (coords.length > 1) {
                            const maxZoom = catId === 'all' ? 15 : 16;
                            const padding = catId === 'all' ? [70, 70] : [50, 50];
                            map.fitBounds(coords, { padding, maxZoom });
                        } else if (coords.length === 1) {
                            map.flyTo(coords[0], 16);
                        }
                    }
                } catch (err) {
                    console.error('Failed to filter facilities on landing map:', err);
                }
            });
        });
    }
});
