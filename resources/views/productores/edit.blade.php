<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editar Productor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-8">
                    
                    <div class="flex items-center pb-4 mb-6 border-b border-gray-200 dark:border-gray-700">
                        <svg class="w-6 h-6 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <h3 class="text-xl font-bold text-gray-700 dark:text-gray-200">Editar Información del Productor</h3>
                    </div>

                    @if ($errors->any())
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm leading-5 font-medium text-red-800">Hay {{ $errors->count() }} errores con tu envío</h3>
                                    <div class="mt-2 text-sm leading-5 text-red-700">
                                        <ul class="list-disc pl-5">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('productores.update', $productore) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            
                            <!-- Fila 1 -->
                            <div class="md:col-span-2">
                                <label for="comite" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Comité <span class="text-red-500">*</span></label>
                                <div class="flex rounded-md shadow-sm">
                                    <input type="text" name="comite" id="comite" value="{{ old('comite', $productore->comite) }}" required class="flex-1 min-w-0 block w-full px-3 py-2 rounded-none rounded-l-md border border-gray-300 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="Ej: Puerto Bermúdez">
                                    <button type="button" class="inline-flex items-center px-4 py-2 border border-l-0 border-gray-300 dark:border-gray-600 rounded-r-md bg-[#2a3c94] text-white hover:bg-blue-800 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                                        +
                                    </button>
                                </div>
                            </div>

                            <div class="md:col-span-2">
                                <label for="sector_comunidad" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sector/Comunidad <span class="text-red-500">*</span></label>
                                <div class="flex rounded-md shadow-sm">
                                    <input type="text" name="sector_comunidad" id="sector_comunidad" value="{{ old('sector_comunidad', $productore->sector_comunidad) }}" required class="flex-1 min-w-0 block w-full px-3 py-2 rounded-none rounded-l-md border border-gray-300 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="Ej: Santo Domingo">
                                    <button type="button" class="inline-flex items-center px-4 py-2 border border-l-0 border-gray-300 dark:border-gray-600 rounded-r-md bg-[#2a3c94] text-white hover:bg-blue-800 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                                        +
                                    </button>
                                </div>
                            </div>

                            <!-- Fila 2 -->
                            <div>
                                <label for="genero" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Género <span class="text-red-500">*</span></label>
                                <select id="genero" name="genero" required class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                                    <option value="Masculino" {{ old('genero', $productore->genero) == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                                    <option value="Femenino" {{ old('genero', $productore->genero) == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                                </select>
                            </div>

                            <div>
                                <label for="dni" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">DNI <span class="text-red-500">*</span></label>
                                <div class="flex rounded-md shadow-sm">
                                    <input type="text" name="dni" id="dni" value="{{ old('dni', $productore->dni) }}" required class="flex-1 min-w-0 block w-full px-3 py-2 rounded-none rounded-l-md border border-gray-300 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                                    <button type="button" class="inline-flex items-center px-3 py-2 border border-l-0 border-gray-300 dark:border-gray-600 rounded-r-md bg-[#2a3c94] text-white hover:bg-blue-800">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="ubigeo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ubigeo</label>
                                <input type="text" name="ubigeo" id="ubigeo" value="{{ old('ubigeo', $productore->ubigeo) }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="060601">
                            </div>

                            <div>
                                <label for="telefono" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Teléfono</label>
                                <input type="text" name="telefono" id="telefono" value="{{ old('telefono', $productore->telefono) }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                            </div>

                            <!-- Fila 3 -->
                            <div class="md:col-span-2">
                                <label for="nombres_completos" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nombres Completos <span class="text-red-500">*</span></label>
                                <input type="text" name="nombres_completos" id="nombres_completos" value="{{ old('nombres_completos', $productore->nombres_completos) }}" required class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white uppercase">
                            </div>

                            <div>
                                <label for="codigo" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Código</label>
                                <input type="text" name="codigo" id="codigo" value="{{ old('codigo', $productore->codigo) }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="JSA-00001">
                            </div>

                            <div>
                                <label for="n_padron" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nº Padrón</label>
                                <input type="text" name="n_padron" id="n_padron" value="{{ old('n_padron', $productore->n_padron) }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                            </div>

                            <!-- Fila 4 -->
                            <div class="md:col-span-2">
                                <label for="direccion" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Dirección</label>
                                <input type="text" name="direccion" id="direccion" value="{{ old('direccion', $productore->direccion) }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="Dirección completa">
                            </div>

                            <div>
                                <label for="fecha_nacimiento" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">F. Nacimiento</label>
                                <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" value="{{ old('fecha_nacimiento', $productore->fecha_nacimiento ? $productore->fecha_nacimiento->format('Y-m-d') : '') }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                            </div>

                            <div>
                                <label for="nivel_academico" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nivel Académico <span class="text-red-500">*</span></label>
                                <select id="nivel_academico" name="nivel_academico" required class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                                    <option value="No aplica" {{ old('nivel_academico', $productore->nivel_academico) == 'No aplica' ? 'selected' : '' }}>No aplica</option>
                                    <option value="Primaria" {{ old('nivel_academico', $productore->nivel_academico) == 'Primaria' ? 'selected' : '' }}>Primaria</option>
                                    <option value="Secundaria" {{ old('nivel_academico', $productore->nivel_academico) == 'Secundaria' ? 'selected' : '' }}>Secundaria</option>
                                    <option value="Superior" {{ old('nivel_academico', $productore->nivel_academico) == 'Superior' ? 'selected' : '' }}>Superior</option>
                                </select>
                            </div>

                            <!-- Fila 5 -->
                            <div>
                                <label for="fecha_ingreso_cert" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">F. Ingreso Cert.</label>
                                <input type="date" name="fecha_ingreso_cert" id="fecha_ingreso_cert" value="{{ old('fecha_ingreso_cert', $productore->fecha_ingreso_cert ? $productore->fecha_ingreso_cert->format('Y-m-d') : '') }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                            </div>

                            <div>
                                <label for="fecha_ingreso_emp" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">F. Ingreso Emp.</label>
                                <input type="date" name="fecha_ingreso_emp" id="fecha_ingreso_emp" value="{{ old('fecha_ingreso_emp', $productore->fecha_ingreso_emp ? $productore->fecha_ingreso_emp->format('Y-m-d') : '') }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                            </div>

                            <div>
                                <label for="ruc" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">RUC</label>
                                <input type="text" name="ruc" id="ruc" value="{{ old('ruc', $productore->ruc) }}" class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                            </div>

                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status <span class="text-red-500">*</span></label>
                                <select id="status" name="status" required class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                                    <option value="Activo" {{ old('status', $productore->status) == 'Activo' ? 'selected' : '' }}>Activo</option>
                                    <option value="Inactivo" {{ old('status', $productore->status) == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                                </select>
                            </div>

                        </div>

                        <div class="mt-8 flex justify-end pt-5 border-t border-gray-200 dark:border-gray-700">
                            <a href="{{ route('productores.index') }}" class="bg-white dark:bg-gray-800 py-2 px-4 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-3">
                                Cancelar
                            </a>
                            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Actualizar Productor
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
