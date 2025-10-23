<div style="padding: 20px; font-family: Arial, sans-serif; max-width: 500px; margin: auto; border: 1px solid #ddd; border-radius: 5px;">
    
    <h2 style="font-size: 22px; font-weight: bold; margin-bottom: 20px;">
        RF4: Registrar Nuevo Artista
    </h2>
    <p style="color: #555; margin-bottom: 20px;">
        Ingresa los detalles del artista para que pueda ser asociado a un evento.
    </p>

    <form wire:submit.prevent="guardarArtista">
        
        <fieldset style="border: none; padding: 0;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">Nombre Completo *</label>
            <input type="text" wire:model.defer="nombre" style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">
            @error('nombre') <span style="color:red; font-size: 12px;">{{ $message }}</span> @enderror
            
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">Género Musical *</label>
            <input type="text" wire:model.defer="genero_musical" style="width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px;">
            @error('genero_musical') <span style="color:red; font-size: 12px;">{{ $message }}</span> @enderror

            <label style="display: block; margin-bottom: 5px; font-weight: bold;">Ciudad Natal *</label>
            <input type="text" wire:model.defer="ciudad" style="width: 100%; padding: 8px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px;">
            @error('ciudad') <span style="color:red; font-size: 12px;">{{ $message }}</span> @enderror
        </fieldset>

        <div style="text-align: right;">
            <button type="submit" style="padding: 10px 15px; background-color: #007BFF; color: white; border: none; border-radius: 4px; cursor: pointer;">
                Registrar Artista
            </button>
        </div>

    </form>

    @if (session()->has('message'))
        <div style="margin-top: 20px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px;">
            {{ session('message') }}
        </div>
    @endif

</div>