<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Detalles de la Orden #') . $order->id_order }}
            </h2>
            <a href="{{ route('orders.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">
                &larr; Volver al listado
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg border dark:border-gray-700">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-bold text-indigo-600 dark:text-indigo-400 mb-4">Datos del Pedido</h3>
                        <p class="text-gray-700 dark:text-gray-300"><strong>Factura:</strong> {{ $order->invoice_number }}</p>
                        <p class="text-gray-700 dark:text-gray-300"><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y H:i') }}</p>
                        <p class="text-gray-700 dark:text-gray-300"><strong>Estatus:</strong> 
                            <span class="px-2 py-1 rounded text-xs font-bold bg-blue-100 text-blue-800 uppercase">
                                {{ $order->status }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-indigo-600 dark:text-indigo-400 mb-4">Cliente y Entrega</h3>
                        <p class="text-gray-700 dark:text-gray-300"><strong>Nombre:</strong> {{ $order->client->name }}</p>
                        <p class="text-gray-700 dark:text-gray-300"><strong>Dirección:</strong> {{ $order->delivery_address }}</p>
                        <p class="text-gray-700 dark:text-gray-300"><strong>Notas:</strong> {{ $order->notes ?? 'Sin notas adicionales' }}</p>
                    </div>
                </div>
            </div>

            <div class="p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg border dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">Subir Evidencia Fotográfica</h3>
                
                <form action="{{ route('evidence.store', $order->id_order) }}" method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row items-end gap-4">
                    @csrf
                    <div class="flex-1">
                        <x-input-label for="photo" :value="__('Seleccionar Imagen')" />
                        <input type="file" name="photo" id="photo" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:text-gray-400" required>
                    </div>

                    <div>
                        <x-input-label for="type" :value="__('Tipo')" />
                        <select name="type" id="type" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm" required>
                            <option value="loading">Carga (Loading)</option>
                            <option value="delivery">Entrega (Delivery)</option>
                        </select>
                    </div>

                    <x-primary-button>
                        {{ __('Subir Foto') }}
                    </x-primary-button>
                </form>
            </div>

            <div class="p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg border dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-4">Evidencias Registradas</h3>
                
                @if($order->evidences->isEmpty())
                    <p class="text-gray-500 italic">No hay fotos registradas para esta orden.</p>
                @else
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($order->evidences as $evidence)
                            <div class="relative group">
                                <img src="{{ asset($evidence->photo_url) }}" alt="Evidencia" class="w-full h-40 object-cover rounded-lg shadow-md border dark:border-gray-600">
                                <div class="absolute bottom-0 left-0 right-0 bg-black bg-opacity-50 text-white text-[10px] p-1 rounded-b-lg text-center uppercase font-bold">
                                    {{ $evidence->type }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>