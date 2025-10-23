<div style="padding: 20px; font-family: Arial, sans-serif; max-width: 500px; margin: auto; border: 1px solid #ddd; border-radius: 5px;">
    
    <h2 style="font-size: 22px; font-weight: bold; margin-bottom: 20px;">
        RF3: Crear Nuevo Tipo de Localidad
    </h2>
    <p style="color: #555; margin-bottom: 20px;">
        Define un tipo de localidad que luego podrás asignar a tus eventos.
    </p>

    <form wire:submit.prevent="guardarLocalidad">
        
        <fieldset style="border: none; padding: 0;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">Nombre de Localidad * (Ej: VIP, General)</label>
            <input type="text" wire:model.defer="tipo_localidad" style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">
            @error('tipo_localidad') <span style="color:red; font-size: 12px;">{{ $message }}</span> @enderror
            
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">Valor Base Sugerido</label>
            <input type="number" wire:model.defer="valor_base" min="0" style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">
            @error('valor_base') <span style="color:red; font-size: 12px;">{{ $message }}</span> @enderror

            <label style="display: block; margin-bottom: 5px; font-weight: bold;">Capacidad Máxima de Referencia (Opcional)</label>
            <input type="number" wire:model.defer="cantidad_maxima" min="0" style="width: 100%; padding: 8px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px;">
            @error('cantidad_maxima') <span style="color:red; font-size: 12px;">{{ $message }}</span> @enderror
        </fieldset>

        <div style="text-align: right;">
            <button type="submit" style="padding: 10px 15px; background-color: #007BFF; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Crear Localidad
            </button>
        </div>

    </form>

    @if (session()->has('message'))
        <div style="margin-top: 20px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px;">
            {{ session('message') }}
        </div>
    @endif

</div>