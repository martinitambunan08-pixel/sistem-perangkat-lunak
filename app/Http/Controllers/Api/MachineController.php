<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use Illuminate\Http\Request;

class MachineController extends Controller
{
    public function index()
    {
        $machines = Machine::with([
            'slots.product',
            'inventories.product',
            'statusLogs',
            'telemetryData',
            'maintenanceLogs',
        ])->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar mesin berhasil diambil.',
            'data' => $machines,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'ip_address' => ['nullable', 'string', 'max:45'],
            'status' => ['required', 'string', 'max:50'],
        ]);

        $machine = Machine::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Mesin berhasil dibuat.',
            'data' => $machine,
        ], 201);
    }

    public function show(Machine $machine)
    {
        $machine->load([
            'slots.product',
            'inventories.product',
            'statusLogs',
            'telemetryData',
            'maintenanceLogs',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Detail mesin berhasil diambil.',
            'data' => $machine,
        ]);
    }

    

public function monitoring(Machine $machine)
{
    $telemetry = $machine->telemetryData()
        ->orderByDesc('recorded_at')
        ->orderByDesc('id')
        ->first();

    $heaterSetting = $machine->heaterSetting;

    $temperature = $telemetry !== null
        && $telemetry->temperature !== null
        ? (float) $telemetry->temperature
        : null;

    $sensorStatus = $telemetry
        ? strtolower(trim((string) $telemetry->sensor_status))
        : 'no_data';

    $recordedAt = $telemetry?->recorded_at;

    $isFresh = $recordedAt !== null
        && $recordedAt->between(
            now()->subSeconds(60),
            now()->addSeconds(5)
        );

    $temperatureStatus = 'no_data';

    if ($heaterSetting === null) {
        $temperatureStatus = 'no_settings';
    } elseif ($temperature === null || $telemetry === null) {
        $temperatureStatus = 'no_data';
    } elseif (!$isFresh) {
        $temperatureStatus = 'stale';
    } elseif ($sensorStatus !== 'normal') {
        $temperatureStatus = 'sensor_error';
    } elseif (
        $temperature < (float) $heaterSetting->minimum_temperature
        || $temperature > (float) $heaterSetting->maximum_temperature
    ) {
        $temperatureStatus = 'warning';
    } else {
        $temperatureStatus = 'normal';
    }

    return response()->json([
        'success' => true,
        'message' => 'Data monitoring mesin berhasil diambil.',
        'data' => [
            'machine_id' => $machine->id,
            'machine_name' => $machine->name,
            'machine_status' => $machine->status,
            'location' => $machine->location,

            'temperature' => $temperature,
            'temperature_status' => $temperatureStatus,

            'target_temperature' => $heaterSetting
                ? (float) $heaterSetting->target_temperature
                : null,
            'minimum_temperature' => $heaterSetting
                ? (float) $heaterSetting->minimum_temperature
                : null,
            'maximum_temperature' => $heaterSetting
                ? (float) $heaterSetting->maximum_temperature
                : null,
            'heater_status' => $heaterSetting
                ? (bool) $heaterSetting->heater_status
                : null,

            'humidity' => $telemetry?->humidity,
            'voltage' => $telemetry?->voltage,
            'sensor_status' => $sensorStatus,
            'sensor_data' => $telemetry?->sensor_data,
            'recorded_at' => $recordedAt,
            'telemetry_is_fresh' => $isFresh,
        ],
    ]);
}


    public function update(Request $request, Machine $machine)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'location' => ['sometimes', 'string', 'max:255'],
            'ip_address' => ['nullable', 'string', 'max:45'],
            'status' => ['sometimes', 'string', 'max:50'],
        ]);

        $machine->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Mesin berhasil diperbarui.',
            'data' => $machine,
        ]);
    }

    public function destroy(Machine $machine)
    {
        $machine->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mesin berhasil dihapus.',
        ]);
    }
}