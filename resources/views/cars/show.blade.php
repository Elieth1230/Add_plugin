<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $car->brand }} {{ $car->model }} ({{ $car->year }})
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('cars.edit', $car) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Editar
                </a>
                <a href="{{ route('cars.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Volver a la Lista
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Imagen del Carro -->
                        <div>
                            @if($car->image)
                                <img src="{{ $car->image }}" alt="{{ $car->brand }} {{ $car->model }}" 
                                     class="w-full h-96 object-cover rounded-lg shadow-lg">
                            @else
                                <div class="w-full h-96 bg-gray-200 rounded-lg shadow-lg flex items-center justify-center">
                                    <div class="text-center">
                                        <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <p class="mt-2 text-sm text-gray-500">Sin imagen disponible</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Información del Carro -->
                        <div class="space-y-6">
                            <div class="border-b border-gray-200 pb-4">
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">
                                    {{ $car->brand }} {{ $car->model }}
                                </h3>
                                <div class="flex items-center space-x-4">
                                    <span class="text-3xl font-bold text-green-600">
                                        ${{ number_format($car->price, 2) }}
                                    </span>
                                    <span class="px-3 py-1 text-sm font-semibold rounded-full 
                                        {{ $car->is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $car->is_available ? 'Disponible' : 'Vendido' }}
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-gray-50 p-3 rounded">
                                    <label class="block text-sm font-medium text-gray-500">Año</label>
                                    <div class="text-lg font-semibold text-gray-900">{{ $car->year }}</div>
                                </div>

                                @if($car->color)
                                <div class="bg-gray-50 p-3 rounded">
                                    <label class="block text-sm font-medium text-gray-500">Color</label>
                                    <div class="text-lg font-semibold text-gray-900">{{ ucfirst($car->color) }}</div>
                                </div>
                                @endif

                                @if($car->mileage)
                                <div class="bg-gray-50 p-3 rounded">
                                    <label class="block text-sm font-medium text-gray-500">Kilometraje</label>
                                    <div class="text-lg font-semibold text-gray-900">{{ number_format($car->mileage) }} km</div>
                                </div>
                                @endif

                                <div class="bg-gray-50 p-3 rounded">
                                    <label class="block text-sm font-medium text-gray-500">Combustible</label>
                                    <div class="text-lg font-semibold text-gray-900">
                                        @switch($car->fuel_type)
                                            @case('gasoline')
                                                Gasolina
                                                @break
                                            @case('diesel')
                                                Diésel
                                                @break
                                            @case('electric')
                                                Eléctrico
                                                @break
                                            @case('hybrid')
                                                Híbrido
                                                @break
                                            @default
                                                {{ ucfirst($car->fuel_type) }}
                                        @endswitch
                                    </div>
                                </div>

                                <div class="bg-gray-50 p-3 rounded">
                                    <label class="block text-sm font-medium text-gray-500">Transmisión</label>
                                    <div class="text-lg font-semibold text-gray-900">
                                        {{ $car->transmission === 'manual' ? 'Manual' : 'Automática' }}
                                    </div>
                                </div>
                            </div>

                            @if($car->description)
                            <div>
                                <label class="block text-sm font-medium text-gray-500 mb-2">Descripción</label>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <p class="text-gray-900">{{ $car->description }}</p>
                                </div>
                            </div>
                            @endif

                            <div class="text-sm text-gray-500">
                                <p><strong>Creado:</strong> {{ $car->created_at->format('d/m/Y H:i') }}</p>
                                @if($car->updated_at != $car->created_at)
                                    <p><strong>Actualizado:</strong> {{ $car->updated_at->format('d/m/Y H:i') }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Acciones -->
                    <div class="mt-8 flex justify-between items-center border-t border-gray-200 pt-6">
                        <form action="{{ route('cars.destroy', $car) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded"
                                    onclick="return confirm('¿Estás seguro de que quieres eliminar este carro?')">
                                Eliminar Carro
                            </button>
                        </form>

                        <div class="space-x-2">
                            <a href="{{ route('cars.edit', $car) }}" 
                               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Editar Carro
                            </a>
                            <a href="{{ route('cars.index') }}" 
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Volver a la Lista
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>