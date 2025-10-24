<?php

namespace App\Imports;

use App\Models\Participante;
use Illuminate\Support\Facades\Validator;

class ParticipantesImport
{
    protected $conflicts = [];
    protected $errors = [];
    protected $imported = 0;
    protected $skipped = 0;

    public function import($filePath, $delimiter = ',')
    {
        $file = fopen($filePath, 'r');

        if (!$file) {
            throw new \Exception('No se pudo abrir el archivo CSV');
        }

        // Leer la primera línea (encabezados)
        $headers = fgetcsv($file, 0, $delimiter);

        if (!$headers) {
            fclose($file);
            throw new \Exception('El archivo CSV está vacío o no tiene encabezados');
        }

        // Normalizar encabezados (quitar espacios, convertir a minúsculas)
        $headers = array_map(function($header) {
            // Quitar BOM (Byte Order Mark) UTF-8
            $header = str_replace("\xEF\xBB\xBF", '', $header);
            // Quitar espacios y caracteres invisibles
            $header = trim($header);
            // Convertir a minúsculas
            return strtolower($header);
        }, $headers);

        // Verificar que existe la columna obligatoria
        if (!in_array('codigo_unico', $headers)) {
            fclose($file);
            throw new \Exception('El archivo CSV debe contener la columna "codigo_unico"');
        }

        $lineNumber = 1; // Línea 1 son los encabezados

        // Leer cada línea del CSV
        while (($data = fgetcsv($file, 0, $delimiter)) !== false) {
            $lineNumber++;

            // Convertir array numérico a asociativo usando los encabezados
            $row = array_combine($headers, $data);

            // Procesar la fila
            $this->processRow($row, $lineNumber);
        }

        fclose($file);

        return [
            'imported' => $this->imported,
            'skipped' => $this->skipped,
            'conflicts' => $this->conflicts,
            'errors' => $this->errors,
        ];
    }

    protected function processRow(array $row, int $lineNumber)
    {
        // Validar datos
        $validator = Validator::make($row, [
            'codigo_unico' => 'required|string|regex:/^G\d{2}_[A-Z]\d{4}$/',
            'sexo' => 'nullable|integer',
            'fecha_nacimiento' => 'nullable|date_format:Y-m-d',
            'externo' => 'nullable',
            'adoptado' => 'nullable',
            'excluido' => 'nullable',
            'motivo_exclusion' => 'nullable|string',
            'grupo' => 'nullable|integer',
            'centro' => 'nullable|string',
        ], [
            'codigo_unico.required' => 'El código único es obligatorio',
            'codigo_unico.regex' => 'El código único debe tener el formato G##_L#### (ej: G01_A0001)',
            'fecha_nacimiento.date_format' => 'La fecha debe tener formato Y-m-d (ej: 2000-01-31)',
        ]);

        if ($validator->fails()) {
            $this->errors[] = [
                'line' => $lineNumber,
                'codigo_unico' => $row['codigo_unico'] ?? 'N/A',
                'errors' => $validator->errors()->all(),
            ];
            $this->skipped++;
            return;
        }

        // Buscar si ya existe el participante
        $existingParticipante = Participante::where('codigo_unico', $row['codigo_unico'])->first();

        if ($existingParticipante) {
            // Verificar si hay discrepancias
            $hasConflicts = $this->checkConflicts($existingParticipante, $row);

            if ($hasConflicts) {
                // Guardar conflicto para revisión manual
                $this->conflicts[] = [
                    'line' => $lineNumber,
                    'codigo_unico' => $row['codigo_unico'],
                    'datos_existentes' => $existingParticipante->toArray(),
                    'datos_csv' => $row,
                ];
                $this->skipped++;
                return;
            }

            // Si no hay conflictos, no hacer nada (ya existe con los mismos datos)
            $this->skipped++;
            return;
        }

        // Crear nuevo participante
        try {
            Participante::create([
                'codigo_unico' => $row['codigo_unico'],
                'sexo' => $this->parseValue($row, 'sexo'),
                'fecha_nacimiento' => $this->parseDate($row, 'fecha_nacimiento'),
                'externo' => $this->parseBoolean($row, 'externo'),
                'adoptado' => $this->parseBoolean($row, 'adoptado'),
                'excluido' => $this->parseBoolean($row, 'excluido'),
                'motivo_exclusion' => $this->parseValue($row, 'motivo_exclusion'),
                'grupo' => $this->parseValue($row, 'grupo'),
                'centro' => $this->parseValue($row, 'centro'),
            ]);

            $this->imported++;
        } catch (\Exception $e) {
            $this->errors[] = [
                'line' => $lineNumber,
                'codigo_unico' => $row['codigo_unico'],
                'errors' => [$e->getMessage()],
            ];
            $this->skipped++;
        }
    }

    protected function checkConflicts(Participante $existing, array $newData): bool
    {
        $fields = ['sexo', 'fecha_nacimiento', 'externo', 'adoptado', 'excluido', 'motivo_exclusion', 'grupo', 'centro'];

        foreach ($fields as $field) {
            if (isset($newData[$field]) && $newData[$field] !== '' && $newData[$field] !== null) {
                $existingValue = $existing->$field;
                $newValue = $newData[$field];

                // Normalizar para comparación
                if ($field === 'fecha_nacimiento') {
                    $newValue = $this->parseDate($newData, $field);
                    $existingValue = $existingValue ? $existingValue->format('Y-m-d') : null;
                }

                if (in_array($field, ['externo', 'adoptado', 'excluido'])) {
                    $newValue = $this->parseBoolean($newData, $field);
                }

                if ($field === 'sexo' || $field === 'grupo') {
                    $existingValue = $existingValue?->value;
                }

                if ($field === 'centro') {
                    $existingValue = $existingValue?->value;
                }

                if ($existingValue != $newValue) {
                    return true; // Hay conflicto
                }
            }
        }

        return false; // No hay conflictos
    }

    protected function parseValue(array $row, string $key)
    {
        // Verificar si la clave existe en el array
        if (!isset($row[$key])) {
            return null;
        }

        $value = $row[$key];

        // Si es null, retornar null
        if ($value === null) {
            return null;
        }

        // Limpiar el valor (quitar espacios)
        $value = trim($value);

        // Si está vacío después de limpiar, retornar null
        if ($value === '') {
            return null;
        }

        // Si el valor es numérico, convertirlo a entero
        if (is_numeric($value)) {
            return (int) $value;
        }

        return $value;
    }

    protected function parseDate(array $row, string $key)
    {
        if (!isset($row[$key])) {
            return null;
        }

        $value = trim($row[$key]);

        if ($value === '' || $value === null) {
            return null;
        }

        return $value;
    }

    protected function parseBoolean(array $row, string $key)
    {
        if (!isset($row[$key])) {
            return null;
        }

        $value = trim($row[$key]);

        if ($value === '' || $value === null) {
            return null;
        }

        if (is_bool($value)) {
            return $value;
        }

        return in_array(strtolower($value), ['1', 'true', 'yes', 'si', 'sí', 'verdadero'], true);
    }

    public function getConflicts(): array
    {
        return $this->conflicts;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getImported(): int
    {
        return $this->imported;
    }

    public function getSkipped(): int
    {
        return $this->skipped;
    }
}
