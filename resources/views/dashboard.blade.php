<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900 dark:text-gray-100">
                    
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                            Resumen del Sistema - Halcón Logistics
                        </h2>
                        <p class="text-gray-500">Bienvenido de nuevo, {{ Auth::user()->name }}</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                        <div class="p-6 bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-100 dark:border-indigo-800 rounded-xl">
                            <div class="flex items-center">
                                <div class="p-3 bg-indigo-600 rounded-lg">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-xs font-bold text-indigo-600 uppercase">Órdenes Activas</p>
                                    <p class="text-3xl font-black">{{ $total }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 bg-amber-50 dark:bg-amber-900/20 border border-amber-100 dark:border-amber-800 rounded-xl">
                            <div class="flex items-center">
                                <div class="p-3 bg-amber-500 rounded-lg">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-xs font-bold text-amber-600 uppercase">En Proceso</p>
                                    <p class="text-3xl font-black">{{ $process }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-100 dark:border-emerald-800 rounded-xl">
                            <div class="flex items-center">
                                <div class="p-3 bg-emerald-500 rounded-lg">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-xs font-bold text-emerald-600 uppercase">Entregadas</p>
                                    <p class="text-3xl font-black">{{ $delivered }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 dark:border-gray-700 pt-8">
                        <div class="bg-gray-50 dark:bg-gray-900/40 p-6 rounded-2xl flex flex-col items-center">
                            <p class="text-gray-600 dark:text-gray-400 mb-4 font-medium">Gestionar los envíos</p>
                            <a href="{{ route('orders.index') }}" class="inline-flex items-center px-8 py-3 bg-gray-900 dark:bg-white dark:text-gray-900 text-white font-bold rounded-xl hover:scale-105 transition-transform shadow-lg">
                                Ver Listado de Órdenes
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>