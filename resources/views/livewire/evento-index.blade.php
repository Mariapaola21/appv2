<div>
    {{-- The whole world belongs to you. --}}
</div>
<script>
  var eventos = @json($eventos);

  eventos.forEach(evento => {
    L.marker([evento.latitud, evento.longitud])
      .addTo(map)
      .bindPopup(`<b>${evento.nombre}</b><br>${evento.ciudad}, ${evento.departamento}`);
  });
</script>
