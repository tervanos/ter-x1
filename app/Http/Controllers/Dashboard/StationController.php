<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\InspectionStation;
use App\Models\ProductionLine;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StationController extends Controller
{
    public function index(Request $request): View
    {
        $query = InspectionStation::with(['facility', 'productionLine', 'responsibleUser'])
            ->withCount(['inspectionJobs', 'mediaAssets']);

        if ($request->filled('facility_id')) {
            $query->where('facility_id', $request->integer('facility_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $stations = $query->orderBy('code')->get();
        $facilities = Facility::orderBy('name')->get();
        $lines = ProductionLine::orderBy('name')->get();
        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('dashboard.stations.index', compact('stations', 'facilities', 'lines', 'users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:32', 'unique:inspection_stations,code'],
            'facility_id' => ['required', 'exists:facilities,id'],
            'production_line_id' => ['nullable', 'exists:production_lines,id'],
            'name' => ['required', 'string', 'max:160'],
            'equipment_type' => ['required', 'string', 'max:120'],
            'camera_model' => ['nullable', 'string', 'max:120'],
            'lighting_setup' => ['nullable', 'string', 'max:120'],
            'responsible_user_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', 'in:operational,calibration,offline'],
            'last_calibrated_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $station = InspectionStation::create($data);
        AuditLogger::log('station.created', 'InspectionStation', $station->id, "Registered station {$station->code} ({$station->name}).");

        return back()->with('success', "Station {$station->code} registered.");
    }

    public function update(Request $request, InspectionStation $station): RedirectResponse
    {
        $data = $request->validate([
            'facility_id' => ['required', 'exists:facilities,id'],
            'production_line_id' => ['nullable', 'exists:production_lines,id'],
            'name' => ['required', 'string', 'max:160'],
            'equipment_type' => ['required', 'string', 'max:120'],
            'camera_model' => ['nullable', 'string', 'max:120'],
            'lighting_setup' => ['nullable', 'string', 'max:120'],
            'responsible_user_id' => ['nullable', 'exists:users,id'],
            'status' => ['required', 'in:operational,calibration,offline'],
            'last_calibrated_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $station->update($data);
        AuditLogger::log('station.updated', 'InspectionStation', $station->id, "Updated station {$station->code} (status: {$station->status}).");

        return back()->with('success', "Station {$station->code} updated.");
    }

    public function destroy(InspectionStation $station): RedirectResponse
    {
        $code = $station->code;
        $station->delete();
        AuditLogger::log('station.deleted', 'InspectionStation', null, "Removed inspection station {$code}.");

        return back()->with('success', "Station {$code} removed.");
    }
}
