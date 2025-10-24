<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Mensajes Flash --}}
        @if (session()->has('message'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        @if (session()->has('warning'))
            <div class="mb-4 bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('warning') }}</span>
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">

                {{-- Encabezado con botones --}}
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-semibold text-gray-800">Participantes</h2>
                    <div class="flex gap-2">
                        @can('import', App\Models\Participante::class)
                            <button wire:click="openImportModal" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Importar CSV
                            </button>
                        @endcan

                        @can('create', App\Models\Participante::class)
                            <button wire:click="create" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Nuevo Participante
                            </button>
                        @endcan
                    </div>
                </div>

                {{-- Filtros y búsqueda --}}
                <div class="mb-4 grid grid-cols-1 md:grid-cols-4 gap-4">
                    {{-- Búsqueda --}}
                    <div>
                        <input wire:model.live="search" type="text" placeholder="Buscar por código..."
                               class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    </div>

                    {{-- Filtro por Grupo --}}
                    <div>
                        <select wire:model.live="filterGrupo" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Todos los grupos</option>
                            @foreach($grupoOptions as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filtro por Centro --}}
                    <div>
                        <select wire:model.live="filterCentro" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Todos los centros</option>
                            @foreach($centroOptions as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filtro por Excluido --}}
                    <div>
                        <select wire:model.live="filterExcluido" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Todos</option>
                            <option value="0">No excluidos</option>
                            <option value="1">Excluidos</option>
                        </select>
                    </div>
                </div>

                {{-- Tabla de participantes --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sexo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Nac.</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grupo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Centro</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Excluido</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($participantes as $participante)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $participante->codigo_unico }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $participante->sexo?->label() ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $participante->fecha_nacimiento?->format('d/m/Y') ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $participante->grupo?->label() ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $participante->centro?->value ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($participante->excluido)
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                Sí
                                            </span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                No
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        @can('update', $participante)
                                            <button wire:click="edit({{ $participante->id }})" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                                Editar
                                            </button>
                                        @endcan

                                        @can('delete', $participante)
                                            <button wire:click="confirmDelete({{ $participante->id }})" class="text-red-600 hover:text-red-900">
                                                Eliminar
                                            </button>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                                        No se encontraron participantes.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Paginación --}}
                <div class="mt-4">
                    {{ $participantes->links() }}
                </div>

            </div>
        </div>
    </div>

    {{-- Modal Crear/Editar --}}
    @if($showModal)
        <div class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form wire:submit.prevent="save">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                                {{ $isEditing ? 'Editar Participante' : 'Nuevo Participante' }}
                            </h3>

                            {{-- Código Único --}}
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Código Único *</label>
                                <input wire:model="codigo_unico" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                                @error('codigo_unico') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            {{-- Sexo --}}
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Sexo</label>
                                <select wire:model="sexo" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">Seleccionar...</option>
                                    @foreach($sexoOptions as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('sexo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            {{-- Fecha Nacimiento --}}
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Fecha de Nacimiento</label>
                                <input wire:model="fecha_nacimiento" type="date" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                @error('fecha_nacimiento') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            {{-- Grupo --}}
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Grupo</label>
                                <select wire:model="grupo" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">Seleccionar...</option>
                                    @foreach($grupoOptions as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('grupo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            {{-- Centro --}}
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Centro</label>
                                <select wire:model="centro" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">Seleccionar...</option>
                                    @foreach($centroOptions as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('centro') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            {{-- Checkboxes --}}
                            <div class="mb-4 space-y-2">
                                <label class="flex items-center">
                                    <input wire:model="externo" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-700">Externo</span>
                                </label>

                                <label class="flex items-center">
                                    <input wire:model="adoptado" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-700">Adoptado</span>
                                </label>

                                <label class="flex items-center">
                                    <input wire:model="excluido" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-700">Excluido</span>
                                </label>
                            </div>

                            {{-- Motivo Exclusión --}}
                            @if($excluido)
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700">Motivo de Exclusión</label>
                                    <textarea wire:model="motivo_exclusion" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                                    @error('motivo_exclusion') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            @endif
                        </div>

                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                                {{ $isEditing ? 'Actualizar' : 'Crear' }}
                            </button>
                            <button type="button" wire:click="closeModal" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Importar CSV --}}
    @if($showImportModal)
        <div class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form wire:submit.prevent="importCsv">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                                Importar Participantes desde CSV
                            </h3>

                            {{-- Archivo CSV --}}
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Archivo CSV *</label>
                                <input wire:model="csvFile" type="file" accept=".csv,.txt" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                @error('csvFile') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            {{-- Separador --}}
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Separador *</label>
                                <select wire:model="csvDelimiter" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value=",">, (coma)</option>
                                    <option value=";">; (punto y coma)</option>
                                    <option value="|">| (pipe)</option>
                                    <option value="{{ chr(9) }}">Tab (tabulador)</option>
                                </select>
                                @error('csvDelimiter') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            {{-- Información --}}
                            <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm text-blue-700">
                                            El archivo CSV debe contener una cabecera con los nombres de las columnas.<br>
                                            La columna <strong>codigo_unico</strong> es obligatoria.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- Mostrar errores de importación --}}
                            @if(count($importErrors) > 0)
                                <div class="mt-4 bg-red-50 border-l-4 border-red-400 p-4 max-h-60 overflow-y-auto">
                                    <h4 class="text-sm font-semibold text-red-800 mb-2">Errores encontrados:</h4>
                                    @foreach($importErrors as $error)
                                        <div class="text-sm text-red-700 mb-2">
                                            <strong>Línea {{ $error['line'] }}</strong> ({{ $error['codigo_unico'] }}):
                                            <ul class="list-disc list-inside ml-4">
                                                @foreach($error['errors'] as $err)
                                                    <li>{{ $err }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                                Importar
                            </button>
                            <button type="button" wire:click="closeImportModal" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif


    {{-- Modal Resolver Conflictos --}}
    @if($showConflictsModal)
        <div class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-6xl sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                            Resolver Conflictos de Importación
                        </h3>

                        <p class="text-sm text-gray-600 mb-4">
                            Los siguientes participantes ya existen en la base de datos con datos diferentes.
                            Puedes editar los valores nuevos y marcar cuáles deseas actualizar.
                        </p>

                        <div class="space-y-6 max-h-96 overflow-y-auto">
                            @foreach($importConflicts as $index => $conflict)
                                <div class="border border-gray-300 rounded-lg p-4 bg-gray-50">
                                    <div class="flex items-center justify-between mb-3">
                                        <h4 class="font-semibold text-gray-900">{{ $conflict['codigo_unico'] }}</h4>
                                        <label class="flex items-center">
                                            <input
                                                type="checkbox"
                                                wire:model="conflictResolutions.{{ $index }}"
                                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                            >
                                            <span class="ml-2 text-sm font-medium text-gray-700">Actualizar este participante</span>
                                        </label>
                                    </div>

                                    <div class="overflow-x-auto">
                                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                                            <thead>
                                                <tr class="bg-gray-100">
                                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Campo</th>
                                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Sexo</th>
                                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fecha Nac.</th>
                                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Grupo</th>
                                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Centro</th>
                                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Externo</th>
                                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Adoptado</th>
                                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Excluido</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                                {{-- Fila con valores actuales (BD) - Solo lectura --}}
                                                <tr class="bg-blue-50">
                                                    <td class="px-3 py-2 font-medium text-gray-700">Actual (BD)</td>
                                                    <td class="px-3 py-2 text-gray-600">{{ $conflict['datos_existentes']['sexo'] ?? '-' }}</td>
                                                    <td class="px-3 py-2 text-gray-600">{{ $conflict['datos_existentes']['fecha_nacimiento'] ?? '-' }}</td>
                                                    <td class="px-3 py-2 text-gray-600">{{ $conflict['datos_existentes']['grupo'] ?? '-' }}</td>
                                                    <td class="px-3 py-2 text-gray-600">{{ $conflict['datos_existentes']['centro'] ?? '-' }}</td>
                                                    <td class="px-3 py-2 text-gray-600">{{ $conflict['datos_existentes']['externo'] ? 'Sí' : 'No' }}</td>
                                                    <td class="px-3 py-2 text-gray-600">{{ $conflict['datos_existentes']['adoptado'] ? 'Sí' : 'No' }}</td>
                                                    <td class="px-3 py-2 text-gray-600">{{ $conflict['datos_existentes']['excluido'] ? 'Sí' : 'No' }}</td>
                                                </tr>

                                                {{-- Fila con valores del CSV - Editables --}}
                                                <tr class="bg-green-50">
                                                    <td class="px-3 py-2 font-medium text-gray-700">Nuevo (CSV)</td>
                                                    <td class="px-3 py-2">
                                                        <input
                                                            type="number"
                                                            wire:model="importConflicts.{{ $index }}.datos_csv.sexo"
                                                            class="w-20 px-2 py-1 text-sm border-gray-300 rounded-md"
                                                            placeholder="-"
                                                        >
                                                    </td>
                                                    <td class="px-3 py-2">
                                                        <input
                                                            type="date"
                                                            wire:model="importConflicts.{{ $index }}.datos_csv.fecha_nacimiento"
                                                            class="w-32 px-2 py-1 text-sm border-gray-300 rounded-md"
                                                        >
                                                    </td>
                                                    <td class="px-3 py-2">
                                                        <input
                                                            type="number"
                                                            wire:model="importConflicts.{{ $index }}.datos_csv.grupo"
                                                            class="w-20 px-2 py-1 text-sm border-gray-300 rounded-md"
                                                            placeholder="-"
                                                        >
                                                    </td>
                                                    <td class="px-3 py-2">
                                                        <input
                                                            type="number"
                                                            wire:model="importConflicts.{{ $index }}.datos_csv.centro"
                                                            class="w-20 px-2 py-1 text-sm border-gray-300 rounded-md"
                                                            placeholder="-"
                                                        >
                                                    </td>
                                                    <td class="px-3 py-2">
                                                        <input
                                                            type="checkbox"
                                                            wire:model="importConflicts.{{ $index }}.datos_csv.externo"
                                                            class="rounded border-gray-300"
                                                        >
                                                    </td>
                                                    <td class="px-3 py-2">
                                                        <input
                                                            type="checkbox"
                                                            wire:model="importConflicts.{{ $index }}.datos_csv.adoptado"
                                                            class="rounded border-gray-300"
                                                        >
                                                    </td>
                                                    <td class="px-3 py-2">
                                                        <input
                                                            type="checkbox"
                                                            wire:model="importConflicts.{{ $index }}.datos_csv.excluido"
                                                            class="rounded border-gray-300"
                                                        >
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button wire:click="resolveConflicts" type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Aplicar Cambios
                        </button>
                        <button wire:click="closeConflictsModal" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Confirmar Eliminación --}}
    @if($showDeleteModal)
        <div class="fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">
                                    Eliminar Participante
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        ¿Estás seguro de que deseas eliminar este participante? Esta acción no se puede deshacer.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button wire:click="delete" type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                            Eliminar
                        </button>
                        <button wire:click="closeDeleteModal" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
