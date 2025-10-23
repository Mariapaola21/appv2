<div>
    <!-- Header con Filtros -->
    <div class="mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Gestión de Compras</h2>
                <p class="mt-1 text-sm text-gray-500">Administra todas las compras realizadas en el sistema</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <button wire:click="$dispatch('abrir-modal-compra')" 
                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Nueva Compra
                </button>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Búsqueda -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Buscar</label>
                <input type="text" 
                       wire:model.live.debounce.300ms="search" 
                       placeholder="Buscar por cliente o evento..."
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Filtro por Estado -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
                <select wire:model.live="filtroEstado" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Todos los estados</option>
                    <option value="Completada">Completada</option>
                    <option value="Pendiente">Pendiente</option>
                    <option value="Cancelada">Cancelada</option>
                </select>
            </div>

            <!-- Filtro por Fecha -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Desde</label>
                <input type="date" 
                       wire:model.live="fechaDesde" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hasta</label>
                <input type="date" 
                       wire:model.live="fechaHasta" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>
    </div>

    <!-- Lista de Compras con Diseño Mejorado -->
    <div class="space-y-6">
        @forelse($compras as $compra)
            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden group">
                <div class="p-6">
                    <div class="flex items-start justify-between">
                        <!-- Información Principal -->
                        <div class="flex-1">
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-lg flex items-center justify-center">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-lg font-bold text-gray-900">
                                            Compra #{{ $compra->id }}
                                        </h3>
                                        <div class="text-right">
                                            <div class="text-2xl font-bold text-green-600">
                                                ${{ number_format($compra->total, 0, ',', '.') }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ \Carbon\Carbon::parse($compra->fecha_compra)->format('d M Y, H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                        {{ $compra->estado->descripcion === 'Completada' ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-yellow-100 text-yellow-800 border border-yellow-200' }}">
                                        <div class="w-2 h-2 rounded-full mr-2 {{ $compra->estado->descripcion === 'Completada' ? 'bg-green-400' : 'bg-yellow-400' }}"></div>
                                        {{ $compra->estado->descripcion }}
                                    </span>
                                </div>
                            </div>

                            <!-- Detalles de la Compra -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                                <!-- Información del Cliente -->
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <div class="flex items-center space-x-3 mb-3">
                                        <div class="flex-shrink-0">
                                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-medium text-gray-900">Cliente</h4>
                                        </div>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-sm font-medium text-gray-900">{{ $compra->persona->nombre }}</p>
                                        <p class="text-sm text-gray-500">{{ $compra->persona->correo }}</p>
                                        <p class="text-sm text-gray-500">{{ $compra->persona->documento }}</p>
                                    </div>
                                </div>

                                <!-- Información del Evento -->
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <div class="flex items-center space-x-3 mb-3">
                                        <div class="flex-shrink-0">
                                            <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                                                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-medium text-gray-900">Evento</h4>
                                        </div>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-sm font-medium text-gray-900">{{ $compra->evento->nombre }}</p>
                                        <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($compra->evento->fecha)->format('d M Y') }} - {{ $compra->evento->horario }}</p>
                                        <p class="text-sm text-gray-500">{{ $compra->evento->lugar }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Detalles de Boletas -->
                            @if($compra->detalles->count() > 0)
                                <div class="mb-4">
                                    <h4 class="text-sm font-medium text-gray-900 mb-3">Detalles de la Compra</h4>
                                    <div class="space-y-2">
                                        @foreach($compra->detalles as $detalle)
                                            <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg border border-blue-100">
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center">
                                                        <svg class="w-3 h-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path>
                                                        </svg>
                                                    </div>
                                                    <div>
                                                        <p class="text-sm font-medium text-gray-900">{{ $detalle->localidad->tipo_localidad }}</p>
                                                        <p class="text-xs text-gray-500">{{ $detalle->cantidad_boletas }} boletas</p>
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <p class="text-sm font-medium text-gray-900">${{ number_format($detalle->valor, 0, ',', '.') }}</p>
                                                    <p class="text-xs text-gray-500">${{ number_format($detalle->valor / $detalle->cantidad_boletas, 0, ',', '.') }} c/u</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Método de Pago -->
                            @if($compra->metodoPago)
                                <div class="mb-4">
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                                        <div class="flex-shrink-0">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">Método de Pago</p>
                                            <p class="text-sm text-gray-500">{{ $compra->metodoPago->nombre }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Acciones -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <div class="flex items-center space-x-4">
                            <span class="text-sm text-gray-500">
                                Procesada {{ $compra->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button wire:click="$dispatch('ver-compra', { id: {{ $compra->id }} })" 
                                    class="inline-flex items-center px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Ver Detalles
                            </button>
                            <button wire:click="$dispatch('editar-compra', { id: {{ $compra->id }} })" 
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Editar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No hay compras</h3>
                <p class="text-gray-500 mb-6">Las compras realizadas aparecerán aquí para su gestión.</p>
                <button wire:click="$dispatch('abrir-modal-compra')" 
                        class="inline-flex items-center px-6 py-3 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Procesar Nueva Compra
                </button>
            </div>
        @endforelse
    </div>

    <!-- Paginación Mejorada -->
    @if($compras->hasPages())
        <div class="mt-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                {{ $compras->links() }}
            </div>
        </div>
    @endif

    <!-- Mensaje de confirmación -->
    @if (session()->has('message'))
        <div class="fixed bottom-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
            {{ session('message') }}
        </div>
    @endif
</div>
