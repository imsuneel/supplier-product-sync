<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SupplierFeedRequest;
use App\Services\SupplierProductSyncService;
use Illuminate\Http\JsonResponse;

class SupplierFeedController extends Controller
{
    public function __construct(
        private SupplierProductSyncService $syncService
    ) {}

    public function upload(SupplierFeedRequest $request): JsonResponse
    {
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('supplier_feeds');
            $result = $this->syncService->syncFromCsv(storage_path("app/private/{$path}"));
        } else {
            $result = $this->syncService->sync(collect($request->feed));
        }

        return response()->json(['success' => true, 'result' => $result]);
    }
}
