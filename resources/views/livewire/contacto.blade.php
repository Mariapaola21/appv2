<div>
    <div class="max-w-6xl mx-auto p-6">
        <h1 class="text-3xl font-bold mb-4">Contáctanos</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Formulario -->
            <div>
                <form wire:submit.prevent="enviarMensaje">
                    <div class="mb-3">
                        <label class="block text-sm font-medium mb-1">Nombre</label>
                        <input type="text" wire:model="nombre" class="w-full p-2 border rounded-lg">
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm font-medium mb-1">Correo</label>
                        <input type="email" wire:model="correo" class="w-full p-2 border rounded-lg">
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm font-medium mb-1">Mensaje</label>
                        <textarea wire:model="mensaje" class="w-full p-2 border rounded-lg"></textarea>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Enviar
                    </button>
                </form>
            </div>

            <!-- Mapa -->
            <div id="map" class="h-80 w-full rounded-lg shadow"></div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('livewire:load', function () {
        var map = L.map('map').setView([4.7939, -75.7391], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        L.marker([4.7939, -75.7391])
            .addTo(map)
            .bindPopup("<b>CulturaGo</b><br>📍 Expofuturo, Pereira - Risaralda")
            .openPopup();
    });
</script>
@endpush
