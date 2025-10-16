<?php

namespace App\Console\Commands;

use App\Jobs\ProcessSupplierFeedJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SyncSupplierProduct extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'supplier:sync {--file=} {--queue}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync supplier products from a CSV file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $file = $this->option('file') ?? 'supplier_feeds/sample_feed.csv';

        if (! Storage::exists($file)) {
            $this->error("File not found: {$file}");

            return 1;
        }

        if ($this->option('queue')) {
            ProcessSupplierFeedJob::dispatch($file);
            $this->info("Dispatched queued job for {$file}");
        } else {
            (new ProcessSupplierFeedJob($file))->handle(app('App\Services\SupplierProductSyncService'));
            $this->info('Processed feed directly.');
        }

        return 0;
    }
}
