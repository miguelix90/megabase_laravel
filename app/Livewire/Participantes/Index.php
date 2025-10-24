<?php

namespace App\Livewire\Participantes;

use App\Enums\CentroEnum;
use App\Enums\GrupoEnum;
use App\Enums\SexoEnum;
use App\Models\Participante;
use App\Imports\ParticipantesImport;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]

class Index extends Component
{
    use WithPagination, WithFileUploads;

    // Propiedades para el formulario manual
    public $participante_id;
    public $codigo_unico;
    public $sexo;
    public $fecha_nacimiento;
    public $externo = false;
    public $adoptado = false;
    public $excluido = false;
    public $motivo_exclusion;
    public $grupo;
    public $centro;

    // Propiedades para búsqueda y filtros
    public $search = '';
    public $filterGrupo = '';
    public $filterCentro = '';
    public $filterExcluido = '';

    // Control de modales
    public $showModal = false;
    public $showImportModal = false;
    public $isEditing = false;

    // Confirmación de eliminación
    public $showDeleteModal = false;
    public $participanteToDelete;

    // Importación CSV
    public $csvFile;
    public $csvDelimiter = ',';
    public $importErrors = [];
    public $importConflicts = [];
    public $importSuccess = 0;

    // Modal de conflictos
    public $showConflictsModal = false;
    public $conflictResolutions = [];

    protected $queryString = ['search', 'filterGrupo', 'filterCentro', 'filterExcluido'];

    protected function rules()
    {
        return [
            'codigo_unico' => 'required|string|unique:participantes,codigo_unico,' . $this->participante_id,
            'sexo' => 'nullable|integer',
            'fecha_nacimiento' => 'nullable|date',
            'externo' => 'nullable|boolean',
            'adoptado' => 'nullable|boolean',
            'excluido' => 'nullable|boolean',
            'motivo_exclusion' => 'nullable|string',
            'grupo' => 'nullable|integer',
            'centro' => 'nullable|string',
        ];
    }

    public function render()
        {
            $this->authorize('viewAny', Participante::class);

            $participantes = Participante::query()
                ->when($this->search, function ($query) {
                    $query->where('codigo_unico', 'like', '%' . $this->search . '%');
                })
                ->when($this->filterGrupo !== '', function ($query) {
                    $query->where('grupo', $this->filterGrupo);
                })
                ->when($this->filterCentro !== '', function ($query) {
                    $query->where('centro', $this->filterCentro);
                })
                ->when($this->filterExcluido !== '', function ($query) {
                    $query->where('excluido', $this->filterExcluido);
                })
                ->orderBy('codigo_unico')
                ->paginate(15);

            return view('livewire.participantes.index', [
                'participantes' => $participantes,
                'sexoOptions' => SexoEnum::options(),
                'grupoOptions' => GrupoEnum::options(),
                'centroOptions' => CentroEnum::options(),
            ]);
        }

    // CREAR/EDITAR MANUAL
    public function create()
    {
        $this->authorize('create', Participante::class);

        $this->resetForm();
        $this->isEditing = false;
        $this->showModal = true;
    }

    public function edit($id)
    {
        $participante = Participante::findOrFail($id);
        $this->authorize('update', $participante);

        $this->participante_id = $participante->id;
        $this->codigo_unico = $participante->codigo_unico;
        $this->sexo = $participante->sexo?->value;
        $this->fecha_nacimiento = $participante->fecha_nacimiento?->format('Y-m-d');
        $this->externo = $participante->externo ?? false;
        $this->adoptado = $participante->adoptado ?? false;
        $this->excluido = $participante->excluido ?? false;
        $this->motivo_exclusion = $participante->motivo_exclusion;
        $this->grupo = $participante->grupo?->value;
        $this->centro = $participante->centro?->value;

        $this->isEditing = true;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->isEditing) {
            $participante = Participante::findOrFail($this->participante_id);
            $this->authorize('update', $participante);
            $message = 'Participante actualizado correctamente.';
        } else {
            $this->authorize('create', Participante::class);
            $participante = new Participante();
            $message = 'Participante creado correctamente.';
        }

        $participante->fill([
            'codigo_unico' => $this->codigo_unico,
            'sexo' => $this->sexo,
            'fecha_nacimiento' => $this->fecha_nacimiento,
            'externo' => $this->externo,
            'adoptado' => $this->adoptado,
            'excluido' => $this->excluido,
            'motivo_exclusion' => $this->motivo_exclusion,
            'grupo' => $this->grupo,
            'centro' => $this->centro,
        ]);

        $participante->save();

        $this->closeModal();
        session()->flash('message', $message);
        $this->resetPage();
    }

    // IMPORTACIÓN CSV
    public function openImportModal()
    {
        $this->authorize('import', Participante::class);
        $this->showImportModal = true;
        $this->resetImport();
    }

    public function importCsv()
    {
        $this->validate([
            'csvFile' => 'required|mimes:csv,txt|max:10240', // 10MB max
            'csvDelimiter' => 'required|string|max:1',
        ]);

        try {
            $import = new ParticipantesImport();
            $result = $import->import($this->csvFile->getRealPath(), $this->csvDelimiter);

            $this->importConflicts = $result['conflicts'];
            $this->importErrors = $result['errors'];
            $this->importSuccess = $result['imported'];

            if (count($this->importConflicts) > 0) {
                // Hay conflictos, mostrar modal para resolver
                $this->showConflictsModal = true;
                $this->showImportModal = false;
                session()->flash('warning', "Se importaron {$this->importSuccess} participantes. Hay " . count($this->importConflicts) . " conflictos que requieren revisión.");
            } elseif (count($this->importErrors) > 0) {
                // Hay errores de validación
                session()->flash('error', "Se importaron {$this->importSuccess} participantes. Se encontraron " . count($this->importErrors) . " errores.");
            } else {
                // Importación exitosa
                session()->flash('message', "Se importaron {$this->importSuccess} participantes correctamente.");
                $this->closeImportModal();
                $this->resetPage();
            }

        } catch (\Exception $e) {
            session()->flash('error', 'Error al importar el archivo: ' . $e->getMessage());
        }
    }

    public function resolveConflicts()
    {
        foreach ($this->importConflicts as $index => $conflict) {
            // Solo actualizar si el usuario marcó el checkbox
            if (isset($this->conflictResolutions[$index]) && $this->conflictResolutions[$index] === true) {
                $participante = Participante::where('codigo_unico', $conflict['codigo_unico'])->first();

                if ($participante) {
                    // Obtener los datos editados del conflicto (que están en $conflict['datos_csv'])
                    $datosEditados = $this->importConflicts[$index]['datos_csv'];

                    $participante->update([
                        'sexo' => !empty($datosEditados['sexo']) ? (int)$datosEditados['sexo'] : null,
                        'fecha_nacimiento' => !empty($datosEditados['fecha_nacimiento']) ? $datosEditados['fecha_nacimiento'] : null,
                        'externo' => !empty($datosEditados['externo']) ? $this->parseBoolean($datosEditados['externo']) : null,
                        'adoptado' => !empty($datosEditados['adoptado']) ? $this->parseBoolean($datosEditados['adoptado']) : null,
                        'excluido' => !empty($datosEditados['excluido']) ? $this->parseBoolean($datosEditados['excluido']) : null,
                        'motivo_exclusion' => $datosEditados['motivo_exclusion'] ?? null,
                        'grupo' => !empty($datosEditados['grupo']) ? (int)$datosEditados['grupo'] : null,
                        'centro' => !empty($datosEditados['centro']) ? (int)$datosEditados['centro'] : null,
                    ]);
                }
            }
        }

        $countUpdated = count(array_filter($this->conflictResolutions));
        session()->flash('message', "Se actualizaron {$countUpdated} participantes con conflictos.");
        $this->closeConflictsModal();
        $this->closeImportModal();
        $this->resetPage();
    }

    // ELIMINAR
    public function confirmDelete($id)
    {
        $participante = Participante::findOrFail($id);
        $this->authorize('delete', $participante);

        $this->participanteToDelete = $id;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        $participante = Participante::findOrFail($this->participanteToDelete);
        $this->authorize('delete', $participante);

        $participante->delete();

        $this->showDeleteModal = false;
        $this->participanteToDelete = null;
        session()->flash('message', 'Participante eliminado correctamente.');
        $this->resetPage();
    }

    // CERRAR MODALES
    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
        $this->resetValidation();
    }

    public function closeImportModal()
    {
        $this->showImportModal = false;
        $this->resetImport();
    }

    public function closeDeleteModal()
    {
        $this->showDeleteModal = false;
        $this->participanteToDelete = null;
    }

    public function closeConflictsModal()
    {
        $this->showConflictsModal = false;
        $this->importConflicts = [];
        $this->conflictResolutions = [];
    }

    // HELPERS
    private function resetForm()
    {
        $this->participante_id = null;
        $this->codigo_unico = '';
        $this->sexo = null;
        $this->fecha_nacimiento = null;
        $this->externo = false;
        $this->adoptado = false;
        $this->excluido = false;
        $this->motivo_exclusion = '';
        $this->grupo = null;
        $this->centro = null;
    }

    private function resetImport()
    {
        $this->csvFile = null;
        $this->csvDelimiter = ',';
        $this->importErrors = [];
        $this->importConflicts = [];
        $this->importSuccess = 0;
    }

    private function parseBoolean($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_bool($value)) {
            return $value;
        }

        return in_array(strtolower($value), ['1', 'true', 'yes', 'si', 'sí', 'verdadero'], true);
    }

    // ACTUALIZACIONES DE FILTROS
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterGrupo()
    {
        $this->resetPage();
    }

    public function updatingFilterCentro()
    {
        $this->resetPage();
    }

    public function updatingFilterExcluido()
    {
        $this->resetPage();
    }
}
