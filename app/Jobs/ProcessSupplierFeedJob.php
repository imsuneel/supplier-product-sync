<?php

namespace App\Jobs;

use App\Services\SupplierProductSyncService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;

class ProcessSupplierFeedJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private string $filePath)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(SupplierProductSyncService $service): void
    {
        $path = storage_path("app/private/{$this->filePath}");
        $result = $service->syncFromCsv($path);

        Log::info('Supplier feed processed', [
            'file' => $this->filePath,
            'processed' => $result['processed'],
            'errors' => $result['errors'],
        ]);
    }
}
