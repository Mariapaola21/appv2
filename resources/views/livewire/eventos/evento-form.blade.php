<div
    style="padding: 20px; font-family: Arial, sans-serif; max-width: 900px; margin: auto; position: relative; border: 1px solid #eee; border-radius: 8px;">

    {{-- Botón de Cerrar (X) --}}
    <button type="button" wire:click="$dispatch('cerrar-modal')"
        style="position: absolute; top: 10px; right: 10px; border: none; background: none; font-size: 24px; cursor: pointer; color: #555;"
        title="Cerrar formulario">&times;</button>

    {{-- Errores generales --}}
    @if (session()->has('error'))
        <div
            style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
            {{ session('error') }}
        </div>
    @endif

    <div style="margin-bottom: 20px; padding-right: 30px;">
        <h2 style="font-size: 24px; font-weight: bold;">
            {{ $eventoId ? 'Editar Evento' : 'Nuevo Evento' }} (Paso {{ $currentStep }} de 4)
        </h2>
        <p style="color: #555;">
            {{ $eventoId ? 'Modifica la información del evento' : 'Completa la información para crear un nuevo evento' }}
        </p>
    </div>

    <form wire:submit.prevent="guardar">

        {{-- ------------------------------------------ --}}
        {{-- PASO 1: Información Básica (RF1: nombre, descripción, estado) --}}
        {{-- ------------------------------------------ --}}
        @if ($currentStep == 1)
            <fieldset style="border: 1px solid #ccc; padding: 15px; margin-bottom: 20px;">
                <legend>1. Información Básica</legend>

                <label>Nombre del Evento *</label><br>
                <input type="text" wire:model.live="nombre"
                    style="width: 100%; padding: 5px; margin-bottom: 10px;"><br>
                @error('nombre')
                    <span style="color:red">{{ $message }}</span>
                @enderror

                <label>Estado del evento</label><br>
                <select wire:model.live="id_estado" style="width: 100%; padding: 5px; margin-bottom: 10px;">
                    <option value="">Seleccionar estado</option>
                    @php
                        // Lista de estados/estatus comunes para un EVENTO
                        $estados = [
                            ['id_estado' => 1, 'descripcion' => ' Disponible'],
                            ['id_estado' => 2, 'descripcion' => 'Pendiente '],
                            ['id_estado' => 3, 'descripcion' => 'Cancelado'],
                            ['id_estado' => 4, 'descripcion' => 'Finalizado'],
                            ['id_estado' => 5, 'descripcion' => 'Agotado'],
                        ];
                    @endphp
                    @foreach ($estados as $estado)
                        <option value="{{ $estado['id_estado'] }}">{{ $estado['descripcion'] }}</option>
                    @endforeach
                </select><br>
                @error('id_estado')
                    <span style="color:red">{{ $message }}</span>
                @enderror


                <label>Descripción *</label><br>
                <textarea wire:model.live="descripcion" rows="3" style="width: 100%; padding: 5px; margin-bottom: 10px;"></textarea><br>
                @error('descripcion')
                    <span style="color:red">{{ $message }}</span>
                @enderror
            </fieldset>

            <div style="text-align: right;">
                <button type="button" wire:click="nextStep"
                    style="padding: 5px 15px; background-color: #007BFF; color: white; border: none; border-radius: 4px;">
                    Siguiente (Next) ➡️
                </button>
            </div>
        @endif

        {{-- ------------------------------------------ --}}
        {{-- PASO 2: Fecha, Hora y Ubicación (RF1: fechas/horarios) --}}
        {{-- ------------------------------------------ --}}
        @if ($currentStep == 2)
            <fieldset style="border: 1px solid #ccc; padding: 15px; margin-bottom: 20px;">
                <legend>2. Fecha, Hora y Ubicación</legend>

                {{-- Fecha y Hora --}}
                <div style="border: 1px solid #ddd; padding: 10px; margin-bottom: 15px;">
                    <label>Fecha Inicio *</label><br>
                    <input type="date" wire:model.live="fecha" style="padding: 5px; margin-bottom: 10px;"><br>
                    @error('fecha')
                        <span style="color:red">{{ $message }}</span>
                    @enderror

                    <label for="horario">Hora Inicio *</label>
                    <input type="time" id="horario" wire:model.live="horario" required>
                    @error('horario')
                        <span>{{ $message }}</span>
                    @enderror
                    @error('horario')
                        <span style="color:red">{{ $message }}</span>
                    @enderror

                    <label>Fecha Fin (Opcional)</label><br>
                    <input type="date" wire:model.live="fecha_fin" style="padding: 5px; margin-bottom: 10px;"><br>
                    @error('fecha_fin')
                        <span style="color:red">{{ $message }}</span>
                    @enderror



                    <label for="hora_fin">Hora Fin (Opcional)</label>
                    <input type="time" id="hora_fin" wire:model.live="hora_fin">
                    @error('hora_fin')
                        <span>{{ $message }}</span>
                    @enderror

                    <p style="font-size: 12px; color: #555;">
                        Si no especifica fecha y hora de fin, el evento se considerará de un solo día.
                    </p>
                </div>

                {{-- Ubicación --}}
                <div style="border: 1px solid #ddd; padding: 10px;">
                    <label>Lugar *</label><br>
                    <input type="text" wire:model.live="lugar"
                        style="width: 100%; padding: 5px; margin-bottom: 10px;"><br>
                    @error('lugar')
                        <span style="color:red">{{ $message }}</span>
                    @enderror

                    <label>Municipio *</label><br>
                    <input type="text" wire:model.live="municipio"
                        style="width: 100%; padding: 5px; margin-bottom: 10px;"><br>
                    @error('municipio')
                        <span style="color:red">{{ $message }}</span>
                    @enderror

                    <label>Departamento *</label><br>
                    <input type="text" wire:model.live="departamento"
                        style="width: 100%; padding: 5px; margin-bottom: 10px;"><br>
                    @error('departamento')
                        <span style="color:red">{{ $message }}</span>
                    @enderror
                </div>
            </fieldset>

            <div style="display: flex; justify-content: space-between;">
                <button type="button" wire:click="prevStep"
                    style="padding: 5px 15px; background-color: #6c757d; color: white; border: none; border-radius: 4px;">
                    ⬅️ Atrás (Back)
                </button>
                <button type="button" wire:click="nextStep"
                    style="padding: 5px 15px; background-color: #007BFF; color: white; border: none; border-radius: 4px;">
                    Siguiente (Next) ➡️
                </button>
            </div>
        @endif

        {{-- ------------------------------------------ --}}
        {{-- PASO 3: Artistas (RF4, RF5) --}}
        {{-- ------------------------------------------ --}}
        @if ($currentStep == 3)
            <fieldset style="border: 1px solid #ccc; padding: 15px; margin-bottom: 20px;">
                <legend>3. Artistas (RF4, RF5)</legend>

                <p style="color: #007BFF; font-weight: bold;">Selecciona artistas. Se validará que no tengan eventos en
                    el mismo horario (RF5).</p>

                @foreach ($artistas as $artista)
                    <label style="display: block; margin-bottom: 5px;">
                        <input type="checkbox" wire:model.live="artistasSeleccionados"
                            value="{{ $artista->id_artistas }}">
                        {{ $artista->nombre }} ({{ $artista->genero_musical }} - {{ $artista->ciudad }})
                    </label>
                @endforeach

                @error('artistasSeleccionados')
                    <div style="color:red; margin-top: 10px; font-weight: bold;">
                        @foreach ($errors->get('artistasSeleccionados') as $message)
                            <p>{{ $message }}</p>
                        @endforeach
                    </div>
                @enderror

                {{-- Botón para mostrar formulario de artista (RF4) --}}
                <div style="margin-top: 10px;">
                    <button type="button" wire:click="$set('showArtistaForm', true)"
                        style="color: white; background-color: #28a745; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer;">
                        + Crear artista (RF4)
                    </button>
                </div>

                {{-- Modal flotante para el formulario de artista (RF4) --}}
                @if ($showArtistaForm)
                    <div
                        style="position: fixed; top:0; left:0; right:0; bottom:0; background: rgba(0,0,0,0.6); display:flex; justify-content:center; align-items:center; z-index: 999;">
                        <div
                            style="
                        background:white; 
                        padding:20px; 
                        border-radius:8px; 
                        width:700px; /* MODIFICADO: Más ancho */
                        max-width:95%; /* MODIFICADO: Permite usar hasta 95% del viewport */
                        position:relative; 
                        max-height: 90vh;
                          overflow-y: auto; 
                        box-shadow:0 10px 15px rgba(0,0,0,0.3);
                         ">

                            <button type="button" wire:click="$set('showArtistaForm', false)"
                                style="position:absolute; top:10px; right:10px; border:none; background:none; font-size:20px; cursor:pointer;">&times;</button>

                            {{-- Este componente es el que se alargará --}}
                            <livewire:artistas.artista-form />
                        </div>
                    </div>
                @endif
            </fieldset>

            <div style="display: flex; justify-content: space-between;">
                <button type="button" wire:click="prevStep"
                    style="padding: 5px 15px; background-color: #6c757d; color: white; border: none; border-radius: 4px;">
                    ⬅️ Atrás (Back)
                </button>
                <button type="button" wire:click="nextStep"
                    style="padding: 5px 15px; background-color: #007BFF; color: white; border: none; border-radius: 4px;">
                    Siguiente (Next) ➡️
                </button>
            </div>
        @endif

        {{-- ------------------------------------------ --}}
        {{-- PASO 4: Localidades y Boletas (RF2, RF3) --}}
        {{-- ------------------------------------------ --}}
        @if ($currentStep == 4)
            <fieldset style="border: 1px solid #ccc; padding: 15px; margin-bottom: 20px;">
                <legend>4. Localidades y Boletas (RF2, RF3)</legend>

                <p style="color: #007BFF; font-weight: bold;">Asigna las localidades (RF3), su cantidad y valor de
                    boletas (RF2).</p>

                @foreach ($localidades as $localidad)
                    <div style="border: 1px solid #aaa; padding: 10px; margin-bottom: 10px;">
                        <label>
                            <input type="checkbox"
                                wire:model.live="localidadesSeleccionadas.{{ $localidad->id_localidades_disponibles }}">
                            {{ $localidad->tipo_localidad }} ({{ $localidad->descripcion ?? 'N/A' }})
                        </label><br>
                        @if (isset($localidadesSeleccionadas[$localidad->id_localidades_disponibles]))
                            Cant.: <input type="number"
                                wire:model.live="localidadesSeleccionadas.{{ $localidad->id_localidades_disponibles }}.cantidad"
                                min="1" style="width: 60px; padding: 3px;">
                            Valor: <input type="number"
                                wire:model.live="localidadesSeleccionadas.{{ $localidad->id_localidades_disponibles }}.valor"
                                min="0" style="width: 80px; padding: 3px;">
                            @error("localidadesSeleccionadas.{$localidad->id_localidades_disponibles}.cantidad")
                                <span style="color:red">{{ $message }}</span>
                            @enderror
                            @error("localidadesSeleccionadas.{$localidad->id_localidades_disponibles}.valor")
                                <span style="color:red">{{ $message }}</span>
                            @enderror
                        @endif
                    </div>
                @endforeach

                {{-- Nota: El formulario de creación de localidad (RF3) no está en el código original, pero podría añadirse aquí como en el paso de artistas. --}}
            </fieldset>

            <div style="display: flex; justify-content: space-between;">
                <button type="button" wire:click="prevStep"
                    style="padding: 5px 15px; background-color: #6c757d; color: white; border: none; border-radius: 4px;">
                    ⬅️ Atrás (Back)
                </button>
                <button type="submit"
                    style="padding: 5px 15px; background-color: #007BFF; color: white; border: none; border-radius: 4px;">
                    {{ $eventoId ? 'Actualizar' : 'Crear' }}
                </button>
            </div>
        @endif

    </form>

</div>
