<?php

namespace Tests\Feature;

use App\Http\Controllers\Web\AdminDashboardController;
use App\Http\Controllers\Web\AdminMachineController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminDashboardControllerTest extends TestCase
{
    public function test_dashboard_supports_legacy_machine_slot_stock_column(): void
    {
        $this->createMachineSlotFixture('slot_number', 'current_stock', 2);
        $view = app(AdminDashboardController::class)->index();
        $machine = $view->getData()['machines']->first();

        $this->assertSame(2, (int) $machine->slots_sum_current_qty);
        $this->assertSame(1, $machine->slots_count);
        $this->assertSame(1, $view->getData()['stats']['low_stock_slots']);
    }

    public function test_dashboard_supports_current_machine_slot_stock_column(): void
    {
        $this->createMachineSlotFixture('slot_code', 'current_qty', 8);
        $view = app(AdminDashboardController::class)->index();
        $machine = $view->getData()['machines']->first();

        $this->assertSame(8, (int) $machine->slots_sum_current_qty);
        $this->assertSame(1, $machine->slots_count);
        $this->assertSame(0, $view->getData()['stats']['low_stock_slots']);
    }

    public function test_machine_index_supports_legacy_machine_slot_stock_column(): void
    {
        $this->createMachineSlotFixture('slot_number', 'current_stock', 2);
        Schema::create('telemetry_data', function ($table): void {
            $table->id();
            $table->unsignedBigInteger('machine_id');
            $table->timestamp('recorded_at')->nullable();
        });

        $view = app(AdminMachineController::class)->index();
        $machine = $view->getData()['machines']->first();

        $this->assertSame(2, (int) $machine->slots_sum_current_qty);
        $this->assertSame(1, $machine->slots_count);
        $this->assertSame(1, $view->getData()['stats']['low_stock']);
    }

    private function createMachineSlotFixture(string $slotColumn, string $stockColumn, int $stock): void
    {
        Schema::create('machines', function ($table): void {
            $table->id();
            $table->string('name');
            $table->string('location');
            $table->string('status');
        });

        Schema::create('machine_slots', function ($table) use ($slotColumn, $stockColumn): void {
            $table->id();
            $table->unsignedBigInteger('machine_id');
            $table->string($slotColumn);
            $table->integer($stockColumn);
            $table->string('status');
        });

        DB::table('machines')->insert([
            'id' => 1,
            'name' => 'Mesin Uji',
            'location' => 'Lokasi Uji',
            'status' => 'active',
        ]);

        DB::table('machine_slots')->insert([
            'machine_id' => 1,
            $slotColumn => 'A1',
            $stockColumn => $stock,
            'status' => 'active',
        ]);
    }
}
