<x-filament-panels::page>
    <x-filament::section>

        <div class="mb-4 flex items-center gap-2 rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 shadow-sm dark:border-gray-700 dark:bg-gray-800/50">
            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Filter:</span>
            <select id="filterBulan" class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm shadow-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                @foreach(range(1,12) as $b)
                    <option value="{{ $b }}" {{ $b == date('n') ? 'selected' : '' }}>
                        {{ DateTime::createFromFormat('!m', $b)->format('F') }}
                    </option>
                @endforeach
            </select>
            <select id="filterTahun" class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm shadow-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                @foreach($tahunList as $y)
                    <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
            <button onclick="loadPeta()" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-1.5 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                Tampilkan
            </button>
        </div>

        <div id="map" style="height: 650px; width: 100%; border-radius: 8px; isolation: isolate;"></div>

    </x-filament::section>

    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endpush

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        let map = L.map('map').setView([-7.717, 110.355], 11);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            attribution: '© OpenStreetMap contributors © CARTO'
        }).addTo(map);

        let geojsonLayer;

        function getWarna(ir) {
            if (ir >= 3) return '#ef4444';
            if (ir > 1) return '#f59e0b';
            return '#22c55e';
        }

        function loadPeta() {
            const bulan = document.getElementById('filterBulan').value;
            const tahun = document.getElementById('filterTahun').value;

            fetch(`/api/peta-dbd?bulan=${bulan}&tahun=${tahun}`)
                .then(res => res.json())
                .then(data => {
                    if (geojsonLayer) map.removeLayer(geojsonLayer);

                    geojsonLayer = L.geoJSON(data, {
                        style: feature => ({
                            fillColor: getWarna(feature.properties.ir),
                            weight: 1,
                            color: '#fff',
                            fillOpacity: 0.75,
                        }),
                        onEachFeature: (feature, layer) => {
                            const p = feature.properties;
                            layer.bindPopup(`
                                <strong>${p.nama_kecamatan}</strong><br>
                                Laki-laki : ${p.laki_laki}<br>
                                Perempuan : ${p.perempuan}<br>
                                Total     : ${p.total_kasus}<br>
                                IR        : ${p.ir.toFixed(2)}
                            `);
                        }
                    }).addTo(map);

                    map.fitBounds(geojsonLayer.getBounds(), { padding: [20, 20] });
                });
        }

        loadPeta();
    </script>
    @endpush
</x-filament-panels::page>
