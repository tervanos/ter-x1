<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Product;
use App\Models\ProductionBatch;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BatchController extends Controller
{
    public function index(): View
    {
        $products = Product::withCount(['batches', 'inspectionJobs'])->orderBy('sku')->get();
        $batches = ProductionBatch::with(['product', 'facility'])
            ->withCount('inspectionJobs')
            ->latest()
            ->get();
        $facilities = Facility::orderBy('name')->get();

        return view('dashboard.batches.index', compact('products', 'batches', 'facilities'));
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sku' => ['required', 'string', 'max:40', 'unique:products,sku'],
            'name' => ['required', 'string', 'max:160'],
            'category' => ['nullable', 'string', 'max:100'],
            'specification' => ['nullable', 'string', 'max:1000'],
        ]);

        $product = Product::create($data);
        AuditLogger::log('product.created', 'Product', $product->id, "Created product {$product->sku} ({$product->name}).");

        return back()->with('success', "Product {$product->sku} added.");
    }

    public function storeBatch(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'facility_id' => ['nullable', 'exists:facilities,id'],
            'batch_number' => ['required', 'string', 'max:40', 'unique:production_batches,batch_number'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'manufactured_at' => ['nullable', 'date'],
            'status' => ['required', 'in:in_production,in_inspection,released,quarantined'],
        ]);

        $batch = ProductionBatch::create($data);
        AuditLogger::log('batch.created', 'ProductionBatch', $batch->id, "Created production batch {$batch->batch_number}.");

        return back()->with('success', "Batch {$batch->batch_number} created.");
    }

    public function updateBatchStatus(Request $request, ProductionBatch $batch): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:in_production,in_inspection,released,quarantined'],
        ]);

        $batch->update($data);
        AuditLogger::log('batch.status_updated', 'ProductionBatch', $batch->id, "Updated batch {$batch->batch_number} status to {$data['status']}.");

        return back()->with('success', "Batch {$batch->batch_number} marked as {$data['status']}.");
    }
}
