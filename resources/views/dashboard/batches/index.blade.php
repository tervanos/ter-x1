@extends('layouts.dashboard')

@section('title', 'Products & Batches')
@section('page_title', 'Products & Production Batches')
@section('page_subtitle', 'Catalog SKUs and track batch inspection release status')

@section('page_actions')
  @if (auth()->user()->hasPermission('batches.manage'))
    <button type="button" class="db-btn db-btn--sm" data-bs-toggle="modal" data-bs-target="#addProductModal"><i class="ri-add-line"></i><span>New Product</span></button>
    <button type="button" class="db-btn db-btn--primary db-btn--sm" data-bs-toggle="modal" data-bs-target="#addBatchModal"><i class="ri-add-line"></i><span>New Batch</span></button>
  @endif
@endsection

@section('content')
  <div class="row g-4">
    <div class="col-xl-7">
      <div class="db-card">
        <div class="db-card__head">
          <div>
            <h2 class="db-card__title">Production Batches</h2>
            <p class="db-card__sub">Track manufacturing lots through inspection to release or quarantine</p>
          </div>
        </div>
        <div class="db-table-wrap">
          <table class="db-table">
            <thead>
              <tr>
                <th>Batch</th>
                <th>Product</th>
                <th>Facility</th>
                <th>Qty</th>
                <th>Jobs</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($batches as $batch)
                @php
                  $bCls = match($batch->status) {
                    'released' => 'db-badge--ok',
                    'quarantined' => 'db-badge--bad',
                    'in_inspection' => 'db-badge--accent',
                    default => 'db-badge--muted',
                  };
                @endphp
                <tr>
                  <td>
                    <div class="mono fw-semibold">{{ $batch->batch_number }}</div>
                    <div class="mono text-muted" style="font-size:11px;">{{ $batch->manufactured_at?->format('Y-m-d') ?? '—' }}</div>
                  </td>
                  <td>
                    <div class="fw-medium">{{ $batch->product?->name }}</div>
                    <div class="mono text-muted" style="font-size:11px;">{{ $batch->product?->sku }}</div>
                  </td>
                  <td class="mono">{{ $batch->facility?->code ?? '—' }}</td>
                  <td class="mono">{{ number_format($batch->quantity) }}</td>
                  <td class="mono">{{ $batch->inspection_jobs_count }}</td>
                  <td>
                    @if (auth()->user()->hasPermission('batches.manage'))
                      <form action="{{ route('dashboard.batches.status', $batch) }}" method="POST">
                        @csrf @method('PATCH')
                        <select name="status" class="form-select form-select-sm" style="min-width:130px;font-size:12px;" onchange="this.form.submit()">
                          @foreach (['in_production' => 'In Production', 'in_inspection' => 'In Inspection', 'released' => 'Released', 'quarantined' => 'Quarantined'] as $val => $lbl)
                            <option value="{{ $val }}" @selected($batch->status === $val)>{{ $lbl }}</option>
                          @endforeach
                        </select>
                      </form>
                    @else
                      <span class="db-badge {{ $bCls }}">{{ str_replace('_', ' ', $batch->status) }}</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No batches registered yet.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-xl-5">
      <div class="db-card">
        <div class="db-card__head">
          <div>
            <h2 class="db-card__title">Products Catalog</h2>
            <p class="db-card__sub">Manufactured SKUs subject to visual QA</p>
          </div>
        </div>
        <div class="db-table-wrap">
          <table class="db-table">
            <thead>
              <tr>
                <th>SKU</th>
                <th>Product</th>
                <th>Batches</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($products as $prod)
                <tr>
                  <td class="mono fw-semibold" style="color:var(--db-accent);">{{ $prod->sku }}</td>
                  <td>
                    <div class="fw-medium">{{ $prod->name }}</div>
                    <div class="text-muted" style="font-size:12px;">{{ $prod->category ?? 'General' }}</div>
                  </td>
                  <td class="mono">{{ $prod->batches_count }}</td>
                </tr>
              @empty
                <tr><td colspan="3" class="text-center text-muted py-4">No products added yet.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  @if (auth()->user()->hasPermission('batches.manage'))
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <form action="{{ route('dashboard.products.store') }}" method="POST" class="modal-content">
          @csrf
          <div class="modal-header"><h5 class="modal-title">Add Product SKU</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <div class="mb-3"><label class="form-label">SKU</label><input type="text" name="sku" class="form-control" placeholder="TV-MOD-300" required /></div>
            <div class="mb-3"><label class="form-label">Product Name</label><input type="text" name="name" class="form-control" required /></div>
            <div class="mb-3"><label class="form-label">Category</label><input type="text" name="category" class="form-control" placeholder="Precision Optics" /></div>
            <div class="mb-0"><label class="form-label">Specification</label><textarea name="specification" class="form-control" rows="2"></textarea></div>
          </div>
          <div class="modal-footer"><button type="button" class="db-btn" data-bs-dismiss="modal">Cancel</button><button type="submit" class="db-btn db-btn--primary">Save Product</button></div>
        </form>
      </div>
    </div>

    <div class="modal fade" id="addBatchModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <form action="{{ route('dashboard.batches.store') }}" method="POST" class="modal-content">
          @csrf
          <div class="modal-header"><h5 class="modal-title">Register Production Batch</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <div class="mb-3"><label class="form-label">Batch Number</label><input type="text" name="batch_number" class="form-control" placeholder="B-4111" required /></div>
            <div class="mb-3">
              <label class="form-label">Product</label>
              <select name="product_id" class="form-select" required>
                @foreach ($products as $p)<option value="{{ $p->id }}">{{ $p->sku }} — {{ $p->name }}</option>@endforeach
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Facility</label>
              <select name="facility_id" class="form-select">
                <option value="">Unassigned</option>
                @foreach ($facilities as $f)<option value="{{ $f->id }}">{{ $f->code }} — {{ $f->name }}</option>@endforeach
              </select>
            </div>
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label">Quantity</label><input type="number" name="quantity" class="form-control" min="1" value="100" required /></div>
              <div class="col-md-6"><label class="form-label">Manufactured Date</label><input type="date" name="manufactured_at" class="form-control" value="{{ now()->toDateString() }}" /></div>
            </div>
            <div class="mt-3">
              <label class="form-label">Initial Status</label>
              <select name="status" class="form-select" required>
                <option value="in_production">In Production</option>
                <option value="in_inspection">In Inspection</option>
                <option value="released">Released</option>
                <option value="quarantined">Quarantined</option>
              </select>
            </div>
          </div>
          <div class="modal-footer"><button type="button" class="db-btn" data-bs-dismiss="modal">Cancel</button><button type="submit" class="db-btn db-btn--primary">Create Batch</button></div>
        </form>
      </div>
    </div>
  @endif
@endsection
