import L from 'leaflet';

const boundaryThemes = {
    streets: {
        halo: {
            color: '#FFFFFF',
            weight: 6,
            opacity: 0.92,
            fill: false
        },
        stroke: {
            color: '#047857',
            weight: 2.5,
            dashArray: '10, 6',
            opacity: 0.95,
            fillColor: '#10B981',
            fillOpacity: 0.06
        },
        hover: {
            weight: 3.5,
            dashArray: '',
            color: '#0284C7',
            fillOpacity: 0.12
        }
    },
    satellite: {
        halo: {
            color: '#0F172A',
            weight: 6,
            opacity: 0.8,
            fill: false
        },
        stroke: {
            color: '#FBBF24',
            weight: 2.75,
            dashArray: '10, 6',
            opacity: 1,
            fillColor: '#F59E0B',
            fillOpacity: 0.05
        },
        hover: {
            weight: 3.75,
            dashArray: '',
            color: '#38BDF8',
            fillOpacity: 0.12
        }
    }
};

export function createBoundaryLayer(geojsonData, initialTheme = 'streets') {
    if (!geojsonData) return null;

    let currentThemeKey = boundaryThemes[initialTheme] ? initialTheme : 'streets';

    const haloLayer = L.geoJSON(geojsonData, {
        interactive: false,
        style: () => ({ ...boundaryThemes[currentThemeKey].halo })
    });

    const strokeLayer = L.geoJSON(geojsonData, {
        style: () => ({ ...boundaryThemes[currentThemeKey].stroke }),
        onEachFeature: (feature, layer) => {
            const props = feature.properties || {};
            const rawNama = props.nama || 'Kelurahan Konda';
            const nama = props.tipe === 'kelurahan' && !/^kelurahan\b/i.test(rawNama)
                ? `Kelurahan ${rawNama}`
                : rawNama;
            const luas = props.luas ? `${props.luas} km²` : null;

            layer.bindTooltip(`
                <div class="px-2.5 py-1.5 font-sans text-xs">
                    <span class="font-bold text-slate-900 block">${nama}</span>
                    ${luas ? `<span class="text-slate-600">Luas wilayah: ${luas}</span>` : ''}
                </div>
            `, {
                sticky: true,
                className: 'bg-white border border-slate-300 text-slate-900'
            });

            layer.on({
                mouseover: (e) => {
                    e.target.setStyle(boundaryThemes[currentThemeKey].hover);
                },
                mouseout: (e) => {
                    e.target.setStyle(boundaryThemes[currentThemeKey].stroke);
                }
            });
        }
    });

    const group = L.featureGroup([haloLayer, strokeLayer]);

    group.setBasemapTheme = (basemapKey = 'streets') => {
        const resolved = basemapKey === 'satellite' ? 'satellite' : 'streets';
        if (currentThemeKey === resolved) return;
        currentThemeKey = resolved;
        haloLayer.setStyle(boundaryThemes[currentThemeKey].halo);
        strokeLayer.setStyle(boundaryThemes[currentThemeKey].stroke);
    };

    return group;
}
