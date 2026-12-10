<?php

// app/Services/SyncImportService.php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SyncImportService
{
    // Ordre respectant les dépendances
    protected array $tables = [
        'companies', 'numberings', 'categories', 'details', 'providers',
        'expenses', 'users',
        'products',
        'mouvements', 'clients',
        'sales', 'devis',
        'sale_details', 'devis_details',
    ];

    public function import(string $jsonPath, bool $dryRun = false): array
    {
        $payload = json_decode(file_get_contents($jsonPath), true);

        // 1. Vérifier intégrité
        $expected = hash('sha256', json_encode($payload['data']));
        if ($expected !== $payload['checksum']) {
            throw new \RuntimeException('Checksum invalide : fichier corrompu.');
        }

        // 2. Éviter d'importer ses propres exports (boucle)
        if ($payload['app_id'] === config('sync.app_id')) {
            return ['skipped' => true, 'reason' => 'Auto-import'];
        }

        $stats = ['inserted' => 0, 'updated' => 0, 'deleted' => 0, 'conflicts' => []];

        if (!$dryRun) {
            DB::beginTransaction();
        }

        try {
            foreach ($this->tables as $table) {
                foreach ($payload['data'][$table] ?? [] as $row) {
                    $this->upsertRow($table, $row, $stats, $dryRun);
                }
            }

            if (!$dryRun) {
                DB::commit();
            }
        } catch (\Throwable $e) {
            if (!$dryRun) {
                DB::rollBack();
            }
            throw $e;
        }

        return $stats;
    }

    protected function upsertRow(string $table, array $row, array &$stats, bool $dryRun): void
    {
        $deleted = $row['_deleted'] ?? false;
        unset($row['_deleted']);

        $syncId = $row['sync_id'] ?? null;
        if (!$syncId) {
            $stats['conflicts'][] = ['table' => $table, 'reason' => 'sync_id manquant', 'row' => $row];
            return;
        }

        // Détecter les FK en attente (ex: parent pas encore présent)
        // On ignore pour simplifier, mais à faire idéalement
        $existing = DB::table($table)->where('sync_id', $syncId)->first();

        if (!$existing) {
            // Insert
            if (!$dryRun) {
                // retirer id auto-incrémenté pour laisser la base le générer
                unset($row['id']);
                DB::table($table)->insert($row);
            }
            $stats['inserted']++;
            return;
        }

        // Conflict resolution : last-write-wins sur updated_at
        $incomingTs = $row['updated_at'] ?? null;
        $existingTs = $existing->updated_at ?? null;

        if ($incomingTs && $existingTs && strtotime($incomingTs) <= strtotime($existingTs)) {
            $stats['conflicts'][] = [
                'table' => $table,
                'sync_id' => $syncId,
                'reason' => 'local plus récent ou égal',
            ];
            return;
        }

        if ($deleted) {
            if (!$dryRun) {
                DB::table($table)->where('sync_id', $syncId)->update([
                    'deleted_at' => now(),
                    'updated_at' => $incomingTs ?? now(),
                ]);
            }
            $stats['deleted']++;
        } else {
            if (!$dryRun) {
                $update = $row;
                unset($update['id'], $update['created_at']);
                DB::table($table)->where('sync_id', $syncId)->update($update);
            }
            $stats['updated']++;
        }
    }
}