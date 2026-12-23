import * as echarts from 'echarts/core';
import { TooltipComponent } from 'echarts/components';
import { CanvasRenderer } from 'echarts/renderers';
import { Bar3DChart } from 'echarts-gl/charts';
import { Grid3DComponent } from 'echarts-gl/components';

echarts.use([TooltipComponent, CanvasRenderer, Bar3DChart, Grid3DComponent]);

function hasWebGLSupport() {
    try {
        const canvas = document.createElement('canvas');
        return Boolean(
            window.WebGLRenderingContext &&
            (canvas.getContext('webgl2') || canvas.getContext('webgl') || canvas.getContext('experimental-webgl'))
        );
    } catch {
        return false;
    }
}

function formatNumber(value) {
    return new Intl.NumberFormat('id-ID').format(Number(value) || 0);
}

function escapeHtml(text) {
    return String(text ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function computeCamera(containerWidth) {
    if (containerWidth > 0 && containerWidth < 460) {
        return { alpha: 20, beta: 24, distance: 278 };
    }
    return { alpha: 20, beta: 26, distance: 215 };
}

function buildBar3DOption(items, { unitLabel, axisZName, boxWidth, barSize, seriesName, minInterval, camera }) {
    const total = items.reduce((sum, item) => sum + (Number(item.value) || 0), 0);
    const categories = items.map((item) => item.shortLabel || item.label);
    const isNarrow = camera.distance > 240;

    const dataPoints = items.map((item, idx) => ({
        value: [idx, 0, Number(item.value) || 0],
        fullName: item.label,
        sharePct: total > 0 ? (((Number(item.value) || 0) / total) * 100).toFixed(1) : '0.0',
        itemStyle: {
            color: item.color || '#1B4332'
        }
    }));

    return {
        tooltip: {
            trigger: 'item',
            backgroundColor: '#0F172A',
            borderColor: '#334155',
            borderWidth: 1,
            textStyle: {
                color: '#F8FAFC',
                fontFamily: 'Inter, system-ui, sans-serif',
                fontSize: 12
            },
            formatter: (params) => {
                const datum = params?.data || {};
                const value = Array.isArray(datum.value) ? datum.value[2] : 0;
                return [
                    `<div style="font-weight:700;margin-bottom:3px;color:#FBBF24;">${escapeHtml(datum.fullName)}</div>`,
                    `<div>${escapeHtml(seriesName)}: <strong>${formatNumber(value)} ${escapeHtml(unitLabel)}</strong></div>`,
                    `<div style="color:#CBD5E1;font-size:11px;margin-top:2px;">Proporsi: ${escapeHtml(datum.sharePct)}% dari total (${formatNumber(total)} ${escapeHtml(unitLabel)})</div>`
                ].join('');
            }
        },
        xAxis3D: {
            type: 'category',
            data: categories,
            name: '',
            axisLabel: {
                interval: 0,
                rotate: categories.length >= 6 || isNarrow ? 20 : 0,
                color: '#334155',
                fontSize: isNarrow ? 10 : 11,
                fontWeight: 600,
                margin: 12
            },
            axisLine: {
                lineStyle: { color: '#94A3B8', width: 1.5 }
            }
        },
        yAxis3D: {
            type: 'category',
            data: [seriesName],
            name: '',
            axisLabel: { show: false },
            axisTick: { show: false },
            axisLine: {
                lineStyle: { color: '#CBD5E1', width: 1 }
            }
        },
        zAxis3D: {
            type: 'value',
            minInterval: minInterval || 0,
            name: isNarrow ? '' : axisZName,
            nameGap: axisZName === 'Jiwa' ? 44 : 32,
            nameTextStyle: {
                color: '#475569',
                fontSize: 11,
                fontWeight: 600
            },
            axisLabel: {
                color: '#475569',
                fontSize: isNarrow ? 10 : 11,
                margin: 8,
                formatter: (val) => formatNumber(val)
            },
            axisLine: {
                lineStyle: { color: '#94A3B8', width: 1.5 }
            }
        },
        grid3D: {
            boxWidth,
            boxDepth: 46,
            boxHeight: 82,
            environment: 'none',
            splitArea: {
                show: true,
                areaStyle: {
                    color: ['rgba(241, 245, 249, 0.7)', 'rgba(248, 250, 252, 0.7)']
                }
            },
            splitLine: {
                show: true,
                lineStyle: {
                    color: '#CBD5E1',
                    opacity: 0.7
                }
            },
            light: {
                main: {
                    intensity: 1.25,
                    shadow: true,
                    alpha: 38,
                    beta: 42
                },
                ambient: {
                    intensity: 0.48
                }
            },
            viewControl: {
                projection: 'perspective',
                autoRotate: false,
                rotateSensitivity: 1.2,
                zoomSensitivity: 0.85,
                panSensitivity: 0.65,
                alpha: camera.alpha,
                beta: camera.beta,
                distance: camera.distance,
                minDistance: 135,
                maxDistance: 340,
                minAlpha: 5,
                maxAlpha: 75
            }
        },
        series: [
            {
                type: 'bar3D',
                name: seriesName,
                data: dataPoints,
                shading: 'lambert',
                barSize,
                bevelSize: 0.35,
                bevelSmoothness: 2,
                label: {
                    show: true,
                    distance: 4,
                    formatter: (params) => {
                        const val = Array.isArray(params.value) ? params.value[2] : 0;
                        return formatNumber(val);
                    },
                    textStyle: {
                        color: '#0F172A',
                        fontSize: 11,
                        fontWeight: 700,
                        backgroundColor: 'rgba(255, 255, 255, 0.88)',
                        borderRadius: 4,
                        padding: [2, 5]
                    }
                },
                emphasis: {
                    label: {
                        show: true,
                        textStyle: {
                            color: '#0F172A',
                            fontSize: 12,
                            fontWeight: 800,
                            backgroundColor: '#FEF3C7'
                        }
                    },
                    itemStyle: {
                        color: '#F59E0B'
                    }
                }
            }
        ]
    };
}

function createBar3DController(containerEl, initialItems, meta) {
    const chart = echarts.init(containerEl, null, { renderer: 'canvas' });
    let currentItems = initialItems;
    let lastIsNarrow = containerEl.clientWidth > 0 && containerEl.clientWidth < 460;

    const applyOption = (items) => {
        currentItems = items;
        const barCount = Math.max(items.length, 1);
        const boxWidth = barCount <= 2 ? 96 : barCount <= 4 ? 124 : barCount <= 5 ? 136 : 162;
        const barSize = barCount <= 2 ? 26 : barCount <= 5 ? 20 : 14;
        const camera = computeCamera(containerEl.clientWidth);
        chart.setOption(
            buildBar3DOption(items, { ...meta, boxWidth, barSize, camera }),
            true
        );
    };

    applyOption(currentItems);

    const resizeObserver = new ResizeObserver(() => {
        if (containerEl.offsetWidth > 0 && containerEl.offsetHeight > 0) {
            const nowNarrow = containerEl.clientWidth < 460;
            if (nowNarrow !== lastIsNarrow) {
                lastIsNarrow = nowNarrow;
                applyOption(currentItems);
            }
            chart.resize();
        }
    });
    resizeObserver.observe(containerEl);

    return {
        chart,
        update(items) {
            applyOption(items);
        },
        resetCamera() {
            const camera = computeCamera(containerEl.clientWidth);
            chart.setOption({
                grid3D: {
                    viewControl: {
                        alpha: camera.alpha,
                        beta: camera.beta,
                        distance: camera.distance
                    }
                }
            });
        },
        resize() {
            chart.resize();
        }
    };
}

function renderDemografiTableRows(tbodyEl, items, unitLabel) {
    if (!tbodyEl) return;
    const total = items.reduce((sum, item) => sum + (Number(item.value) || 0), 0) || 1;
    tbodyEl.innerHTML = items
        .map((item) => {
            const val = Number(item.value) || 0;
            const pct = ((val / total) * 100).toFixed(1);
            return `
                <tr class="border-b border-slate-100 last:border-b-0">
                    <td class="py-2.5 pr-3">
                        <span class="inline-flex items-center gap-2 font-medium text-slate-800">
                            <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background-color: ${escapeHtml(item.color)}"></span>
                            <span>${escapeHtml(item.label)}</span>
                        </span>
                    </td>
                    <td class="py-2.5 px-3 text-right font-semibold text-slate-900 tabular-nums">${formatNumber(val)} ${escapeHtml(unitLabel)}</td>
                    <td class="py-2.5 pl-3 text-right text-slate-600 tabular-nums">${pct}%</td>
                </tr>
            `;
        })
        .join('');
}

function wireViewToggle({ toggleBtn, chartWrapper, tablePanel, resetBtn, controller }) {
    if (!toggleBtn || !chartWrapper || !tablePanel) return;

    let showingTable = false;
    toggleBtn.addEventListener('click', () => {
        showingTable = !showingTable;
        chartWrapper.classList.toggle('hidden', showingTable);
        tablePanel.classList.toggle('hidden', !showingTable);
        if (resetBtn) {
            resetBtn.classList.toggle('hidden', showingTable);
        }
        toggleBtn.textContent = showingTable ? 'Lihat Grafik 3D' : 'Lihat Tabel';
        toggleBtn.setAttribute('aria-pressed', String(showingTable));
        if (!showingTable && controller) {
            requestAnimationFrame(() => controller.resize());
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const payloadEl = document.getElementById('satu-data-3d-payload');
    if (!payloadEl) return;

    let payload;
    try {
        payload = JSON.parse(payloadEl.textContent || '{}');
    } catch (err) {
        console.error('Gagal mem-parsing payload grafik 3D:', err);
        return;
    }

    const webglReady = hasWebGLSupport();
    const demografiEl = document.getElementById('demografi-chart-3d');
    const fasilitasEl = document.getElementById('fasilitas-chart-3d');

    const demografiWrap = document.getElementById('demografi-3d-wrap');
    const demografiTablePanel = document.getElementById('demografi-table-panel');
    const demografiTableBody = document.getElementById('demografi-table-body');
    const demografiSubtitle = document.getElementById('demografi-dim-subtitle');
    const demografiResetBtn = document.getElementById('demografi-reset-3d-btn');
    const demografiToggleBtn = document.getElementById('demografi-view-toggle-btn');

    const fasilitasWrap = document.getElementById('fasilitas-3d-wrap');
    const fasilitasTablePanel = document.getElementById('fasilitas-table-panel');
    const fasilitasResetBtn = document.getElementById('fasilitas-reset-3d-btn');
    const fasilitasToggleBtn = document.getElementById('fasilitas-view-toggle-btn');

    const dimensions = payload.demografi || {};
    let activeDimKey = 'gender';
    let demografiCtrl = null;
    let fasilitasCtrl = null;

    if (webglReady && demografiEl && dimensions[activeDimKey]) {
        demografiCtrl = createBar3DController(demografiEl, dimensions[activeDimKey].items || [], {
            unitLabel: 'Jiwa',
            axisZName: 'Jiwa',
            seriesName: dimensions[activeDimKey].title || 'Penduduk'
        });
    } else if (!webglReady && demografiWrap && demografiTablePanel) {
        demografiWrap.classList.add('hidden');
        demografiTablePanel.classList.remove('hidden');
        demografiResetBtn?.classList.add('hidden');
        demografiToggleBtn?.classList.add('hidden');
    }

    if (dimensions[activeDimKey]) {
        renderDemografiTableRows(demografiTableBody, dimensions[activeDimKey].items || [], 'Jiwa');
    }

    const dimButtons = document.querySelectorAll('.demografi-dim-btn');
    dimButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const key = btn.dataset.demografiDim;
            const dim = dimensions[key];
            if (!dim) return;

            activeDimKey = key;
            dimButtons.forEach((b) => {
                b.classList.remove('bg-[#1B4332]', 'text-white', 'font-semibold');
                b.classList.add('bg-slate-100', 'text-slate-700', 'hover:bg-slate-200', 'font-medium');
            });
            btn.classList.add('bg-[#1B4332]', 'text-white', 'font-semibold');
            btn.classList.remove('bg-slate-100', 'text-slate-700', 'hover:bg-slate-200', 'font-medium');

            if (demografiSubtitle) {
                demografiSubtitle.textContent = dim.title;
            }
            if (demografiCtrl) {
                demografiCtrl.update(dim.items || []);
            }
            renderDemografiTableRows(demografiTableBody, dim.items || [], 'Jiwa');
        });
    });

    if (demografiResetBtn && demografiCtrl) {
        demografiResetBtn.addEventListener('click', () => demografiCtrl.resetCamera());
    }

    wireViewToggle({
        toggleBtn: demografiToggleBtn,
        chartWrapper: demografiWrap,
        tablePanel: demografiTablePanel,
        resetBtn: demografiResetBtn,
        controller: demografiCtrl
    });

    const fasilitasItems = payload.fasilitas || [];
    if (webglReady && fasilitasEl && fasilitasItems.length > 0) {
        fasilitasCtrl = createBar3DController(fasilitasEl, fasilitasItems, {
            unitLabel: 'Unit',
            axisZName: 'Unit',
            minInterval: 1,
            seriesName: 'Sarana & UMKM'
        });
    } else if (!webglReady && fasilitasWrap && fasilitasTablePanel) {
        fasilitasWrap.classList.add('hidden');
        fasilitasTablePanel.classList.remove('hidden');
        fasilitasResetBtn?.classList.add('hidden');
        fasilitasToggleBtn?.classList.add('hidden');
    }

    if (fasilitasResetBtn && fasilitasCtrl) {
        fasilitasResetBtn.addEventListener('click', () => fasilitasCtrl.resetCamera());
    }

    wireViewToggle({
        toggleBtn: fasilitasToggleBtn,
        chartWrapper: fasilitasWrap,
        tablePanel: fasilitasTablePanel,
        resetBtn: fasilitasResetBtn,
        controller: fasilitasCtrl
    });
});
