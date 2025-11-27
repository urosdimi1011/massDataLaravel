<?php

namespace App\Jobs;

use App\Models\Audit;
use App\Models\Import;
use App\Models\ImportLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

class ProcessImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $import;

    public function __construct(Import $import)
    {
        $this->import = $import;
    }

    public function handle()
    {
        try {
            $this->import->update(['status' => 'processing']);

            $importType = $this->import->import_type;
            $config = config("imports.import_types.{$importType}");

            if (!$config) {
                throw new \Exception("Invalid import type: {$importType}");
            }

            $totalRows = 0;
            $successfulRows = 0;
            $failedRows = 0;

            foreach ($config['files'] as $fileKey => $fileConfig) {
                if (isset($this->import->file_paths[$fileKey])) {
                    $filePath = $this->import->file_paths[$fileKey];

                    $result = $this->processFile($filePath, $fileConfig, $fileKey);

                    $totalRows += $result['total_rows'];
                    $successfulRows += $result['successful_rows'];
                    $failedRows += $result['failed_rows'];
                }
            }

            // KORISTI SAMO DOZVOLJENE STATUSE IZ ENUMA
            $finalStatus = 'successful';
            if ($failedRows > 0) {
                $finalStatus = 'failed'; // 'failed' umesto 'partially_failed'
            }

            $this->import->update([
                'status' => $finalStatus,
                'total_rows' => $totalRows,
                'successful_rows' => $successfulRows,
                'failed_rows' => $failedRows
            ]);

        } catch (\Exception $e) {
            $this->import->update(['status' => 'failed']);
            \Log::error('ProcessImport failed', [
                'import_id' => $this->import->id,
                'error' => $e->getMessage()
            ]);
        }
    }
    protected function processFile($filePath, $fileConfig, $fileKey)
    {
        $data = Excel::toArray([], storage_path('app/' . $filePath))[0];
        $headers = array_shift($data);
        // Mapiranje headera
        $mappedHeaders = $this->mapHeaders($headers, $fileConfig, $fileKey);

        $totalRows = count($data);
        $successfulRows = 0;
        $failedRows = 0;

        foreach ($data as $index => $row) {
            $rowNumber = $index + 2;
            $rowData = array_combine($headers, $row);

            $result = $this->processRow($rowData, $mappedHeaders, $fileConfig, $rowNumber, $fileKey);

            if ($result['success']) {
                $successfulRows++;
            } else {
                $failedRows++;
            }
        }

        return [
            'total_rows' => $totalRows,
            'successful_rows' => $successfulRows,
            'failed_rows' => $failedRows
        ];
    }

    protected function mapHeaders($headers, $fileConfig, $fileKey)
    {
        $mapping = config("imports.import_types.{$this->import->import_type}.header_mapping.{$fileKey}", []);
        $mappedHeaders = [];

        foreach ($headers as $header) {
            $cleanHeader = trim($header);
            $found = false;

            foreach ($mapping as $dbField => $possibleHeaders) {
                if (in_array($cleanHeader, $possibleHeaders)) {
                    $mappedHeaders[$cleanHeader] = $dbField;
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $mappedHeaders[$cleanHeader] = $cleanHeader;
            }
        }

        return $mappedHeaders;
    }

    protected function processRow($rowData, $mappedHeaders, $fileConfig, $rowNumber, $fileKey)
    {
        $mappedData = [];
        $hasError = false;

        // MAPIRANJE PODATAKA
        foreach ($fileConfig['headers_to_db'] as $dbField => $config) {
            // Pronađi koji header u fajlu odgovara ovom db polju
            $fileHeader = array_search($dbField, $mappedHeaders);

            if ($fileHeader === false) {
                // Probaj da nađeš header po imenu
                foreach ($mappedHeaders as $fileHeaderName => $mappedDbField) {
                    if ($mappedDbField === $dbField) {
                        $fileHeader = $fileHeaderName;
                        break;
                    }
                }
            }

            $value = $rowData[$fileHeader] ?? null;

            $validationResult = $this->validateField($value, $config['validation'], $config['label'], $rowNumber);

            if (!$validationResult['valid']) {
                $hasError = true;
                continue;
            }

            $value = $this->castValue($value, $config['type']);
            $mappedData[$dbField] = $value;
        }

        if ($hasError) {
            return ['success' => false];
        }

        try {
            // DINAMIČKO ODLUČIVANJE O MODELU I TABELI
            $importType = $this->import->import_type; // 'orders'
            $modelClass = 'App\\Models\\' . ucfirst(str_singular($importType)); // 'App\Models\Order'
            $tableName = str_plural($importType); // 'orders'

            $updateKeys = $fileConfig['update_or_create'] ?? [];

            DB::transaction(function () use ($mappedData, $modelClass, $tableName, $updateKeys, $rowNumber) {
                if (class_exists($modelClass)) {
                    // KORISTI ELOQUENT MODEL
                    $searchCriteria = [];
                    foreach ($updateKeys as $key) {
                        if (isset($mappedData[$key])) {
                            $searchCriteria[$key] = $mappedData[$key];
                        }
                    }

                    $existingRecord = $modelClass::where($searchCriteria)->first();

                    if ($existingRecord) {
                        // AUDIT LOG ZA PROMENE
                        foreach ($mappedData as $column => $newValue) {
                            $oldValue = $existingRecord->$column;
                            if ($oldValue != $newValue) {
                                \App\Models\Audit::create([
                                    'import_id' => $this->import->id,
                                    'table_name' => $tableName,
                                    'record_id' => $existingRecord->id,
                                    'column_name' => $column,
                                    'old_value' => $oldValue,
                                    'new_value' => $newValue
                                ]);
                            }
                        }
                        $existingRecord->update($mappedData);
                    } else {
                        $modelClass::create($mappedData);
                    }
                } else {
                    // KORISTI DIREKTNO DB (ako model ne postoji)
                    $searchCriteria = [];
                    foreach ($updateKeys as $key) {
                        if (isset($mappedData[$key])) {
                            $searchCriteria[$key] = $mappedData[$key];
                        }
                    }

                    if (!empty($searchCriteria)) {
                        $existingRecord = DB::table($tableName)->where($searchCriteria)->first();

                        if ($existingRecord) {
                            DB::table($tableName)->where('id', $existingRecord->id)->update($mappedData);
                        } else {
                            DB::table($tableName)->insert($mappedData);
                        }
                    } else {
                        // Ako nema update keys, samo insert
                        DB::table($tableName)->insert($mappedData);
                    }
                }
            });

            return ['success' => true];

        } catch (\Exception $e) {
            \App\Models\ImportLog::create([
                'import_id' => $this->import->id,
                'row_number' => $rowNumber,
                'column_name' => 'system',
                'column_value' => '',
                'error_message' => 'Database error: ' . $e->getMessage()
            ]);
            return ['success' => false];
        }
    }
    protected function validateField($value, $rules, $fieldLabel, $rowNumber)
    {
        // Provera za required
        if (in_array('required', $rules) && empty($value)) {
            ImportLog::create([
                'import_id' => $this->import->id,
                'row_number' => $rowNumber,
                'column_name' => $fieldLabel,
                'column_value' => $value,
                'error_message' => 'Field is required'
            ]);
            return ['valid' => false];
        }

        // Provera za nullable - ako je nullable i prazno, preskoči ostale provere
        if (in_array('nullable', $rules) && empty($value)) {
            return ['valid' => true];
        }

        foreach ($rules as $rule) {
            if (is_array($rule) && isset($rule['exists'])) {
                $exists = DB::table($rule['exists']['table'])
                    ->where($rule['exists']['column'], $value)
                    ->exists();

                if (!$exists) {
                    ImportLog::create([
                        'import_id' => $this->import->id,
                        'row_number' => $rowNumber,
                        'column_name' => $fieldLabel,
                        'column_value' => $value,
                        'error_message' => "Value '{$value}' does not exist in {$rule['exists']['table']} table"
                    ]);
                    return ['valid' => false];
                }
            }

            if (is_array($rule) && isset($rule['in'])) {
                if (!in_array($value, $rule['in'])) {
                    ImportLog::create([
                        'import_id' => $this->import->id,
                        'row_number' => $rowNumber,
                        'column_name' => $fieldLabel,
                        'column_value' => $value,
                        'error_message' => "Value must be one of: " . implode(', ', $rule['in'])
                    ]);
                    return ['valid' => false];
                }
            }
        }

        return ['valid' => true];
    }

    protected function castValue($value, $type)
    {
        if (empty($value)) {
            return null;
        }

        switch ($type) {
            case 'integer':
            case 'int':
                return (int) $value;
            case 'double':
            case 'float':
            case 'decimal':
                return (float) $value;
            case 'date':
                return \Carbon\Carbon::parse($value)->format('Y-m-d');
            case 'datetime':
                return \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s');
            case 'boolean':
            case 'bool':
                return filter_var($value, FILTER_VALIDATE_BOOLEAN);
            default:
                return (string) $value;
        }
    }
}
