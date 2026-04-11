<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Registrar Nueva Orden') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('orders.store') }}" class="space-y-6">
                        @csrf

                        <div>
                            <x-input-label for="invoice_number" :value="__('Número de Factura')" />
                            <x-text-input id="invoice_number" name="invoice_number" type="text" class="mt-1 block w-full" required autofocus placeholder="Ej: FAC-1001" />
                            <x-input-error class="mt-2" :messages="$errors->get('invoice_number')" />
                        </div>

                        <div>
                            <x-input-label for="id_client" :value="__('Cliente')" />
                            <select id="id_client" name="id_client" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
                                <option value="">Selecciona un cliente...</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id_client }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('id_client')" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="order_date" :value="__('Fecha de Pedido')" />
                                <x-text-input id="order_date" name="order_date" type="datetime-local" class="mt-1 block w-full" required />
                                <x-input-error class="mt-2" :messages="$errors->get('order_date')" />
                            </div>

                            <div>
                                <x-input-label for="status" :value="__('Estatus Inicial')" />
                                <select id="status" name="status" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="Ordered">Ordered</option>
                                    <option value="In Process">In Process</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <x-input-label for="delivery_address" :value="__('Dirección de Entrega')" />
                            <textarea id="delivery_address" name="delivery_address" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" rows="3" required placeholder="Calle, Número, Colonia..."></textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('delivery_address')" />
                        </div>

                        <div>
                            <x-input-label for="notes" :value="__('Notas Adicionales (Opcional)')" />
                            <x-text-input id="notes" name="notes" type="text" class="mt-1 block w-full" placeholder="Cualquier detalle extra..." />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Guardar Orden') }}</x-primary-button>
                            <a href="{{ route('orders.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 underline">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>