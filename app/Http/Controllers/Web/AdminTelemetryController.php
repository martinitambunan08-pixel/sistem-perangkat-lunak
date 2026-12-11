<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use App\Models\MachineStatusLog;
use App\Models\TelemetryData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminTelemetryController extends Controller
{
    public function index(Request $request)
    {
        $machines = Schema::hasTable('machines')
            ? Machine::orderBy('name')->get()
            : collect();

        if (! Schema::hasTable('telemetry_data')) {
            return view('admin.telemetry', [
                'machines'      => $machines,
                'readings'      => collect(),
                'latestPerMachine' => collect(),
                'statusLogs'    => collect(),
                'sensorStatuses' => collect(),
                'stats'         => $this->emptyStats(),
            ]);
        }

        $query = TelemetryData::query()->with('machine');

        if ($request->filled('machine_id')) {
            $query->where('machine_id', $request->integer('machine_id'));
        }

        if ($request->filled('sensor_status')) {
            $query->where('sensor_status', $request->input('sensor_status'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('recorded_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('recorded_at', '<=', $request->input('date_to'));
        }

        $readings = $query
            ->orderByDesc('recorded_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $todayQuery = TelemetryData::query()->whereDate('recorded_at', today());

        $stats = [
            'total'        => TelemetryData::count(),
            'today'        => (clone $todayQuery)->count(),
            'avg_temp'     => (clone $todayQuery)->avg('temperature'),
            'reporting'    => (clone $todayQuery)->distinct('machine_id')->count('machine_id'),
        ];

        $latestPerMachine = $machines->isNotEmpty()
            ? TelemetryData::query()
                ->whereIn('machine_id', $machines->pluck('id'))
                ->orderByDesc('recorded_at')
                ->orderByDesc('id')
                ->get()
                ->unique('machine_id')
                ->keyBy('machine_id')
            : collect();

        $sensorStatuses = TelemetryData::query()
            ->select('sensor_status')
            ->whereNotNull('sensor_status')
            ->distinct()
            ->orderBy('sensor_status')
            ->pluck('sensor_status');

        $statusLogs = Schema::hasTable('machine_status_logs')
            ? MachineStatusLog::query()
                ->with('machine')
                ->orderByDesc('started_at')
                ->orderByDesc('id')
                ->limit(8)
                ->get()
            : collect();

        return view('admin.telemetry', [
            'machines'         => $machines,
            'readings'         => $readings,
            'latestPerMachine' => $latestPerMachine,
            'statusLogs'       => $statusLogs,
            'sensorStatuses'   => $sensorStatuses,
            'stats'            => $stats,
        ]);
    }

    private function emptyStats(): array
    {
        return [
            'total'     => 0,
            'today'     => 0,
            'avg_temp'  => null,
            'reporting' => 0,
        ];
    }
}
