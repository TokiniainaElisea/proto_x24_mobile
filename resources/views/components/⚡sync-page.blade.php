<?php
use Native\Mobile\Facades\Share;
use Livewire\Component;
use App\Models\Category;
use App\Models\Client;
use App\Models\Company;
use App\Models\Detail;
use App\Models\Devis;
use App\Models\Devis_details;
use App\Models\Expense;
use App\Models\Mouvement;
use App\Models\Numbering;
use App\Models\Product;
use App\Models\Provider;
use App\Models\Sales;
use App\Models\SaleDetail;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Native\Mobile\Attributes\On;
use Native\Mobile\Facades\Dialog as MobileDialog;
use Smronju\NativephpDocumentPicker\Events\DocumentPicked;
use Smronju\NativephpDocumentPicker\Events\DocumentSaved;
use Smronju\NativephpDocumentPicker\Facades\DocumentPicker;


//use Throwable;

new class extends Component {

   public bool $onlyUnsynced = true;
    public bool $markAsSynced = false;

    /** @var array<string, array{inserted: int, updated: int, skipped: int}> */
    public array $summary = [];

    public ?string $lastExportRelativePath = null;
    public ?string $lastPickedFileName = null;
    public ?string $statusMessage = null;
    public ?string $errorMessage = null;

    private const TABLES_ORDER = [
        'companies',
        'users',
        'numberings',
        'categories',
        'details',
        'providers',
        'clients',
        'products',
        'mouvements',
        'expenses',
        'devis',
        'sales',
        'devis_details',
        'sale_details',
    ];

    private const TABLE_MODELS = [
        'companies'     => Company::class,
        'users'         => User::class,
        'numberings'    => Numbering::class,
        'categories'    => Category::class,
        'details'       => Detail::class,
        'providers'     => Provider::class,
        'clients'       => Client::class,
        'products'      => Product::class,
        'mouvements'    => Mouvement::class,
        'expenses'      => Expense::class,
        'devis'         => Devis::class,
        'sales'         => Sale::class,
        'devis_details' => DevisDetail::class,
        'sale_details'  => SaleDetail::class,
    ];

    private const FK_MAPPINGS = [
        'company_id'   => ['table' => 'companies',  'sync_key' => 'company_sync_id'],
        'user_id'      => ['table' => 'users',      'sync_key' => 'user_sync_id'],
        'numbering_id' => ['table' => 'numberings', 'sync_key' => 'numbering_sync_id'],
        'category_id'  => ['table' => 'categories', 'sync_key' => 'category_sync_id'],
        'detail_id'    => ['table' => 'details',    'sync_key' => 'detail_sync_id'],
        'provider_id'  => ['table' => 'providers',  'sync_key' => 'provider_sync_id'],
        'client_id'    => ['table' => 'clients',    'sync_key' => 'client_sync_id'],
        'product_id'   => ['table' => 'products',   'sync_key' => 'product_sync_id'],
        'mouvement_id' => ['table' => 'mouvements', 'sync_key' => 'mouvement_sync_id'],
        'expense_id'   => ['table' => 'expenses',   'sync_key' => 'expense_sync_id'],
        'devis_id'     => ['table' => 'devis',      'sync_key' => 'devis_sync_id'],
        'sale_id'      => ['table' => 'sales',      'sync_key' => 'sale_sync_id'],
    ];

    public function exportData(): void
    {
        $this->resetFeedback();

        try {
            $data = [];
            $syncedModels = [];
            $exportedSummary = [];

            foreach (self::TABLES_ORDER as $table) {
                if (!Schema::hasTable($table)) {
                    $data[$table] = [];
                    $exportedSummary[$table] = ['inserted' => 0, 'updated' => 0, 'skipped' => 0];
                    continue;
                }

                $modelClass = self::TABLE_MODELS[$table] ?? null;
                $usesHasSyncId = $modelClass
                    && class_exists($modelClass)
                    && in_array('App\Models\Concerns\HasSyncId', class_uses_recursive($modelClass), true);

                if ($usesHasSyncId) {
                    /** @var Model $modelClass */
                    $models = ($this->onlyUnsynced ? $modelClass::query()->unsynced() : $modelClass::query())->get();
                    $data[$table] = [];

                    foreach ($models as $model) {
                        $item = $model->getAttributes();

                        if (empty($item['sync_id'])) {
                            $item['sync_id'] = (string) Str::uuid();
                        }

                        $this->attachParentSyncIds($item);
                        $data[$table][] = $item;

                        if ($this->markAsSynced) {
                            $syncedModels[] = $model;
                        }
                    }
                } else {
                    $query = DB::table($table);

                    if ($this->onlyUnsynced && Schema::hasColumn($table, 'synced_at')) {
                        $query->where(function ($q) use ($table) {
                            $q->whereNull('synced_at');
                            if (Schema::hasColumn($table, 'updated_at')) {
                                $q->orWhereColumn('updated_at', '>', 'synced_at');
                            }
                        });
                    }

                    $rows = $query->get();
                    $data[$table] = [];

                    foreach ($rows as $row) {
                        $item = (array) $row;

                        if (empty($item['sync_id'])) {
                            $item['sync_id'] = (string) Str::uuid();
                        }

                        $this->attachParentSyncIds($item);
                        $data[$table][] = $item;
                    }
                }

                $exportedSummary[$table] = [
                    'inserted' => count($data[$table]),
                    'updated'  => 0,
                    'skipped'  => 0,
                ];
            }

            $payload = [
                'meta' => [
                    'format_version'  => 1,
                    'exported_at'     => now()->toIso8601String(),
                    'source_instance' => config('app.name', 'nativephp-mobile'),
                    'checksum'        => hash('sha256', json_encode($data)),
                ],
                'data' => $data,
            ];

            $fileName = 'sync-mobile-' . now()->format('Y-m-d-His') . '.json';
            $relativePath = 'sync/' . $fileName;

            Storage::disk('local')->put(
                $relativePath,
                json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?: '{}'
            );

            if ($this->markAsSynced) {
                foreach ($syncedModels as $model) {
                    if (method_exists($model, 'markAsSynced')) {
                        $model->markAsSynced();
                    }
                }
            }

            $totalExported = array_sum(array_column($exportedSummary, 'inserted'));
            $this->summary = $exportedSummary;
            $this->lastExportRelativePath = $relativePath;
            $this->statusMessage = "Export prêt ({$totalExported} ligne(s)) : {$fileName}";

            $this->toast("Export terminé : {$fileName}");
        } catch (Throwable $e) {
            report($e);
            $this->errorMessage = $e->getMessage();
            $this->toast("Erreur d'export : " . $e->getMessage());
        }
    }

    public function saveLastExportToDevice(): void
    {
        $this->resetFeedback();

        if (!$this->lastExportRelativePath || !Storage::disk('local')->exists($this->lastExportRelativePath)) {
            $this->errorMessage = 'Aucun fichier d\'export disponible.';
            $this->toast($this->errorMessage);
            return;
        }

        $fullPath = Storage::disk('local')->path($this->lastExportRelativePath);
        $fileName = basename($fullPath);

        try {
            DocumentPicker::save($fullPath, $fileName, 'application/json'); //
        } catch (Throwable $e) {
            report($e);
            $this->errorMessage = 'Erreur lors de l\'enregistrement : ' . $e->getMessage();
            $this->toast($this->errorMessage);
        }
    }

    #[On(DocumentSaved::class)]
    public function handleDocumentSaved(?string $name = null): void //
    {
        if ($name === null) {
            $this->statusMessage = 'Enregistrement annulé.';
            return;
        }

        $cleanName = basename($name);
        $this->statusMessage = "Fichier enregistré : {$cleanName}";
        $this->toast("Fichier enregistré : {$cleanName}");
    }

    public function shareLastExport(): void
    {
        $this->resetFeedback();

        if (!$this->lastExportRelativePath || !Storage::disk('local')->exists($this->lastExportRelativePath)) {
            $this->errorMessage = 'Aucun fichier d\'export disponible à partager.';
            $this->toast($this->errorMessage);
            return;
        }

        $fullPath = Storage::disk('local')->path($this->lastExportRelativePath);
        $fileName = basename($fullPath);

        try {
            if (!class_exists(Share::class)) {
                throw new \RuntimeException('La façade Native\\Mobile\\Facades\\Share n\'est pas disponible.');
            }

            Share::file(
                'Export de synchronisation',
                "Fichier de synchronisation : {$fileName}",
                $fullPath
            );

            $this->statusMessage = "Partage ouvert pour {$fileName}.";
        } catch (Throwable $e) {
            report($e);
            $this->errorMessage = 'Erreur lors du partage : ' . $e->getMessage();
            $this->toast($this->errorMessage);
        }
    }

    /**
     * Ouvre le sélecteur de document système via smronju/nativephp-document-picker.
     */
    public function pickImportFile(): void
    {
        $this->resetFeedback();

        try {
            DocumentPicker::pick(['application/json', 'text/plain']); //
        } catch (Throwable $e) {
            report($e);
            $this->errorMessage = 'Impossible d\'ouvrir le sélecteur de documents : ' . $e->getMessage();
            $this->toast($this->errorMessage);
        }
    }

    /**
     * Réceptionne le fichier choisi et exécute l'import immédiatement.
     */
    #[On(DocumentPicked::class)]
    public function handleDocumentPicked(?string $path = null, ?string $name = null): void //
    {
        if ($path === null) {
            $this->statusMessage = 'Sélection annulée ou fichier non copié.';
            return;
        }

        $this->lastPickedFileName = $name ? basename($name) : basename($path);

        try {
            if (!is_file($path) || !is_readable($path)) {
                throw new \RuntimeException('Le fichier sélectionné est introuvable ou illisible.');
            }

            $rawContent = file_get_contents($path);
            if ($rawContent === false) {
                throw new \RuntimeException('Impossible de lire le fichier sélectionné.');
            }

            $this->processJsonContent($rawContent);
        } catch (Throwable $e) {
            report($e);
            $this->errorMessage = 'Erreur lors de l\'import : ' . $e->getMessage();
            $this->toast("Erreur d'import : " . $e->getMessage());
        }
    }

    private function processJsonContent(string $rawContent): void
    {
        $payload = json_decode($rawContent, true);

        if (!is_array($payload) || !isset($payload['data']) || !is_array($payload['data'])) {
            throw new \RuntimeException('Format de fichier de synchronisation invalide.');
        }

        if (!empty($payload['meta']['checksum'])) {
            $expectedChecksum = hash('sha256', json_encode($payload['data']));
            if (!hash_equals($payload['meta']['checksum'], $expectedChecksum)) {
                throw new \RuntimeException('Le fichier est corrompu ou a été modifié (checksum invalide).');
            }
        }

        $importSummary = [];
        $now = now();

        DB::transaction(function () use ($payload, &$importSummary, $now) {
            foreach (self::TABLES_ORDER as $table) {
                if (!Schema::hasTable($table) || empty($payload['data'][$table])) {
                    $importSummary[$table] = ['inserted' => 0, 'updated' => 0, 'skipped' => 0];
                    continue;
                }

                $inserted = 0;
                $updated = 0;
                $skipped = 0;

                $tableColumns = Schema::getColumnListing($table);

                foreach ($payload['data'][$table] as $row) {
                    if (!is_array($row) || empty($row['sync_id'])) {
                        $skipped++;
                        continue;
                    }

                    $record = $row;

                    foreach (self::FK_MAPPINGS as $fkCol => $mapping) {
                        if (in_array($fkCol, $tableColumns, true)) {
                            $parentSyncId = $record[$mapping['sync_key']] ?? null;

                            if (!empty($parentSyncId)) {
                                $localParentId = DB::table($mapping['table'])
                                    ->where('sync_id', $parentSyncId)
                                    ->value('id');

                                $record[$fkCol] = $localParentId;
                            }
                        }
                    }

                    unset($record['id']);

                    foreach (self::FK_MAPPINGS as $mapping) {
                        unset($record[$mapping['sync_key']]);
                    }

                    $record = array_intersect_key($record, array_flip($tableColumns));

                    if (in_array('synced_at', $tableColumns, true)) {
                        $record['synced_at'] = $now;
                    }

                    $existing = DB::table($table)
                        ->where('sync_id', $record['sync_id'])
                        ->first();

                    if ($existing) {
                        if (
                            isset($record['updated_at'], $existing->updated_at) &&
                            $existing->updated_at > $record['updated_at']
                        ) {
                            $skipped++;
                            continue;
                        }

                        DB::table($table)
                            ->where('sync_id', $record['sync_id'])
                            ->update($record);
                        $updated++;
                    } else {
                        DB::table($table)->insert($record);
                        $inserted++;
                    }
                }

                $importSummary[$table] = [
                    'inserted' => $inserted,
                    'updated'  => $updated,
                    'skipped'  => $skipped,
                ];
            }
        });

        $this->summary = $importSummary;

        $totalInserted = array_sum(array_column($importSummary, 'inserted'));
        $totalUpdated = array_sum(array_column($importSummary, 'updated'));

        $this->statusMessage = "Import réussi : {$totalInserted} ajoutée(s), {$totalUpdated} mise(s) à jour.";
        $this->toast("{$totalInserted} ajoutée(s), {$totalUpdated} mise(s) à jour.");
    }

    private function attachParentSyncIds(array &$item): void
    {
        foreach (self::FK_MAPPINGS as $fkCol => $mapping) {
            if (array_key_exists($fkCol, $item) && !empty($item[$fkCol])) {
                $parentSyncId = DB::table($mapping['table'])
                    ->where('id', $item[$fkCol])
                    ->value('sync_id');

                if ($parentSyncId) {
                    $item[$mapping['sync_key']] = $parentSyncId;
                }
            }
        }
    }

    private function toast(string $message): void
    {
        if (class_exists(MobileDialog::class) && method_exists(MobileDialog::class, 'toast')) {
            MobileDialog::toast($message);
        }
    }

    private function resetFeedback(): void
    {
        $this->statusMessage = null;
        $this->errorMessage = null;
    }

    public function render()
    {
        return view('components.⚡sync-page');
    }
};
?>
<div class="container-fluid px-2 py-3">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Synchronisation Mobile (JSON)</h5>
        </div>

        <div class="card-body">
            {{-- Options d'export --}}
            <div class="mb-3">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="mobileOnlyUnsynced" wire:model="onlyUnsynced">
                    <label class="form-check-label" for="mobileOnlyUnsynced">
                        Exporter uniquement les lignes non synchronisées ou modifiées
                    </label>
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="mobileMarkAsSynced" wire:model="markAsSynced">
                    <label class="form-check-label" for="mobileMarkAsSynced">
                        Marquer les lignes exportées comme synchronisées (<code>synced_at</code>)
                    </label>
                </div>
            </div>

            {{-- Export, Sauvegarde & Partage --}}
            <div class="d-grid gap-2 mb-4">
                <button
                    type="button"
                    class="btn btn-primary btn-lg"
                    wire:click="exportData"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove wire:target="exportData">Générer le fichier d'export</span>
                    <span wire:loading wire:target="exportData">Génération en cours...</span>
                </button>

                @if ($lastExportRelativePath)
                    <button
                        type="button"
                        class="btn btn-outline-primary"
                        wire:click="shareLastExport"
                        wire:loading.attr="disabled"
                    >
                        <span wire:loading.remove wire:target="shareLastExport">
                            Partager ({{ basename($lastExportRelativePath) }})
                        </span>
                        <span wire:loading wire:target="shareLastExport">
                            Ouverture du partage...
                        </span>
                    </button>

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        wire:click="saveLastExportToDevice"
                        wire:loading.attr="disabled"
                    >
                        Enregistrer ailleurs sur l'appareil
                    </button>
                @endif
            </div>

            <hr class="my-4">

            {{-- Import via DocumentPicker --}}
            <div class="mb-4">
                <label class="form-label fw-medium d-block">Importer un fichier JSON</label>

                @if ($lastPickedFileName)
                    <div class="small text-muted mb-2">
                        Dernier fichier choisi : <strong>{{ $lastPickedFileName }}</strong>
                    </div>
                @endif

                <div class="d-grid">
                    <button
                        type="button"
                        class="btn btn-success btn-lg"
                        wire:click="pickImportFile"
                        wire:loading.attr="disabled"
                    >
                        <span wire:loading.remove wire:target="pickImportFile">Choisir et importer un fichier</span>
                        <span wire:loading wire:target="pickImportFile">Ouverture du sélecteur...</span>
                    </button>
                </div>
            </div>

            {{-- Messages --}}
            @if ($statusMessage)
                <div class="alert alert-success py-2">{{ $statusMessage }}</div>
            @endif

            @if ($errorMessage)
                <div class="alert alert-danger py-2">{{ $errorMessage }}</div>
            @endif

            {{-- Résumé par table --}}
            @if (!empty($summary))
                <div class="table-responsive mt-3">
                    <table class="table table-sm table-bordered table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Table</th>
                                <th class="text-end">+</th>
                                <th class="text-end">Maj</th>
                                <th class="text-end">Ign.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($summary as $table => $counts)
                                <tr>
                                    <td><code class="small">{{ $table }}</code></td>
                                    <td class="text-end">{{ $counts['inserted'] ?? 0 }}</td>
                                    <td class="text-end">{{ $counts['updated'] ?? 0 }}</td>
                                    <td class="text-end">{{ $counts['skipped'] ?? 0 }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>