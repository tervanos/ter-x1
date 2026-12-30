<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\ProductionLine;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::with(['productionLines', 'stations'])
            ->withCount(['productionLines', 'stations', 'inspectionJobs', 'batches'])
            ->orderBy('code')
            ->get();

        return view('dashboard.facilities.index', compact('facilities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:32', 'unique:facilities,code'],
            'name' => ['required', 'string', 'max:160'],
            'location' => ['required', 'string', 'max:200'],
            'country' => ['required', 'string', 'max:100'],
            'manager_name' => ['nullable', 'string', 'max:120'],
            'status' => ['required', 'in:active,maintenance,inactive'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $facility = Facility::create($data);
        AuditLogger::log('facility.created', 'Facility', $facility->id, "Registered facility {$facility->code} ({$facility->name}).");

        return back()->with('success', "Facility {$facility->code} registered successfully.");
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'location' => ['required', 'string', 'max:200'],
            'country' => ['required', 'string', 'max:100'],
            'manager_name' => ['nullable', 'string', 'max:120'],
            'status' => ['required', 'in:active,maintenance,inactive'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $facility->update($data);
        AuditLogger::log('facility.updated', 'Facility', $facility->id, "Updated facility {$facility->code}.");

        return back()->with('success', "Facility {$facility->code} updated.");
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $code = $facility->code;
        $facility->delete();
        AuditLogger::log('facility.deleted', 'Facility', null, "Removed facility {$code}.");

        return back()->with('success', "Facility {$code} removed.");
    }

    public function storeLine(Request $request, Facility $facility): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:32'],
            'name' => ['required', 'string', 'max:160'],
            'shift_pattern' => ['nullable', 'string', 'max:120'],
            'status' => ['required', 'in:active,maintenance,inactive'],
        ]);

        $line = $facility->productionLines()->create($data);
        AuditLogger::log('line.created', 'ProductionLine', $line->id, "Added production line {$line->code} to {$facility->code}.");

        return back()->with('success', "Production line {$line->code} added to {$facility->name}.");
    }

    public function destroyLine(ProductionLine $line): RedirectResponse
    {
        $code = $line->code;
        $line->delete();
        AuditLogger::log('line.deleted', 'ProductionLine', null, "Deleted production line {$code}.");

        return back()->with('success', "Production line {$code} removed.");
    }
}
