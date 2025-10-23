<div>
    <div id="map" style="height: 500px; border-radius: 10px;"></div>

    <div class="mt-4">
        <h3 class="text-lg font-bold mb-2">Eventos disponibles</h3>
        @foreach($eventos as $evento)
            <button 
                wire:click="centrarMapa({{ $evento['lat'] }}, {{ $evento['lng'] }})" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded m-1">
                {{ $evento['nombre'] }}
            </button>
        @endforeach
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('livewire:load', () => {
            var map = L.map('map').setView(@json($centro), 6);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            // Agregar marcadores iniciales
            @this.eventos.forEach(e => {
                L.marker([e.lat, e.lng])
                    .addTo(map)
                    .bindPopup(`<b>${e.nombre}</b>`);
            });

            // Escuchar cuando Livewire pide centrar el mapa
            window.addEventListener('centrar-mapa', event => {
                map.setView([event.detail.lat, event.detail.lng], 13);
            });
        });
    </script>
</div>
