<?php

namespace App\Services;

use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Support\Csv\CsvReader;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class SupplierProductSyncService
{
    public function __construct(
        protected ProductRepositoryInterface $productRepository
    ) {}

    public function syncFromCsv(string $filePath): array
    {
        $records = (new CsvReader($filePath))->toCollection();

        return $this->sync($records);
    }

    public function sync(Collection $records): array
    {
        $stats = ['processed' => 0, 'errors' => []];

        $valid = $records
            ->filter(fn ($r) => ! empty($r['sku']) && ! empty($r['name']))
            ->unique('sku');

        DB::beginTransaction();

        try {
            $this->productRepository->upsert($valid);
            DB::commit();

            $stats['processed'] = $valid->count();
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Supplier Sync Failed', ['error' => $e->getMessage()]);
            $stats['errors'][] = $e->getMessage();
        }

        return $stats;
    }
}
