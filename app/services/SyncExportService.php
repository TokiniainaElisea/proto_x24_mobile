<?php

// app/Services/SyncExportService.php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SyncExportService
{
    /**
     * Ordre respectant les dépendances FK
     */
    protected array $tables = [
        'companies', 'numberings', 'categories', 'details', 'providers',
        'expenses', 'users',
        'products',
        'mouvements', 'clients',
        'sales', 'devis',
        'sale_details', 'devis_details',
    ];

    public function export(?string $since = null): string
    {
        $payload = [
            'version'    => 1,
            'app_id'     => config('sync.app_id'), // 'app_a' ou 'app_b'
            'exported_at'=> now()->toIso8601String(),
            'since'      => $since,
            'data'       => [],
        ];

        foreach ($this->tables as $table) {
            $query = DB::table($table);

            if ($since) {
                $query->where('updated_at', '>=', $since);
            }

            // inclure les supprimés (soft delete) pour propager la suppression
            $payload['data'][$table] = $query->get()->map(function ($row) {
                $arr = (array) $row;
                // marquer comme supprimé si deleted_at rempli
                $arr['_deleted'] = !empty($arr['deleted_at'] ?? null);
                return $arr;
            })->toArray();
        }

        // checksum d'intégrité
        $payload['checksum'] = hash('sha256', json_encode($payload['data']));

        $filename = sprintf(
            'sync_export_%s_%s.json',
            $payload['app_id'],
            now()->format('Ymd_His')
        );

        $path = storage_path("app/sync/{$filename}");
        File::ensureDirectoryExists(dirname($path));
        File::put($path, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return $path;
    }
}