<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detalles del Productor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-8">
                    
                    <div class="flex justify-between items-center pb-4 mb-6 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <h3 class="text-xl font-bold text-gray-700 dark:text-gray-200">Información del Productor</h3>
                        </div>
                        <a href="{{ route('productores.edit', $productore) }}" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Editar Productor
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        
                        <!-- Fila 1 -->
                        <div class="md:col-span-2 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Comité</p>
                            <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">{{ $productore->comite }}</p>
                        </div>

                        <div class="md:col-span-2 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Sector/Comunidad</p>
                            <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">{{ $productore->sector_comunidad }}</p>
                        </div>

                        <!-- Fila 2 -->
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Género</p>
                            <p class="mt-1 text-md text-gray-900 dark:text-white">{{ $productore->genero }}</p>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">DNI</p>
                            <p class="mt-1 text-md text-gray-900 dark:text-white">{{ $productore->dni }}</p>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Ubigeo</p>
                            <p class="mt-1 text-md text-gray-900 dark:text-white">{{ $productore->ubigeo ?: 'No registrado' }}</p>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Teléfono</p>
                            <p class="mt-1 text-md text-gray-900 dark:text-white">{{ $productore->telefono ?: 'No registrado' }}</p>
                        </div>

                        <!-- Fila 3 -->
                        <div class="md:col-span-2 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Nombres Completos</p>
                            <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-white uppercase">{{ $productore->nombres_completos }}</p>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Código</p>
                            <p class="mt-1 text-md text-gray-900 dark:text-white">{{ $productore->codigo ?: 'No registrado' }}</p>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Nº Padrón</p>
                            <p class="mt-1 text-md text-gray-900 dark:text-white">{{ $productore->n_padron ?: 'No registrado' }}</p>
                        </div>

                        <!-- Fila 4 -->
                        <div class="md:col-span-2 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Dirección</p>
                            <p class="mt-1 text-md text-gray-900 dark:text-white">{{ $productore->direccion ?: 'No registrado' }}</p>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">F. Nacimiento</p>
                            <p class="mt-1 text-md text-gray-900 dark:text-white">{{ $productore->fecha_nacimiento ? $productore->fecha_nacimiento->format('d/m/Y') : 'No registrado' }}</p>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Nivel Académico</p>
                            <p class="mt-1 text-md text-gray-900 dark:text-white">{{ $productore->nivel_academico }}</p>
                        </div>

                        <!-- Fila 5 -->
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">F. Ingreso Cert.</p>
                            <p class="mt-1 text-md text-gray-900 dark:text-white">{{ $productore->fecha_ingreso_cert ? $productore->fecha_ingreso_cert->format('d/m/Y') : 'No registrado' }}</p>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">F. Ingreso Emp.</p>
                            <p class="mt-1 text-md text-gray-900 dark:text-white">{{ $productore->fecha_ingreso_emp ? $productore->fecha_ingreso_emp->format('d/m/Y') : 'No registrado' }}</p>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">RUC</p>
                            <p class="mt-1 text-md text-gray-900 dark:text-white">{{ $productore->ruc ?: 'No registrado' }}</p>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</p>
                            <div class="mt-1">
                                @if($productore->status == 'Activo')
                                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Activo
                                    </span>
                                @else
                                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        Inactivo
                                    </span>
                                @endif
                            </div>
                        </div>

                    </div>

                    <div class="mt-8 flex pt-5 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('productores.index') }}" class="bg-white dark:bg-gray-800 py-2 px-4 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Volver al Listado
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
