<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PaymentControllerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $tables = [
            'heater_settings',
            'telemetry_data',
            'product_inventories',
            'machine_slots',
            'order_items',
            'payments',
            'orders',
            'machines',
        ];

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('machines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location')->default('Test');
            $table->string('ip_address')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('machine_slots', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('machine_id');
            $table->unsignedBigInteger('product_id');
            $table->string('slot_number');
            $table->integer('capacity')->default(10);
            $table->integer('current_stock')->default(10);
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('product_inventories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('machine_id');
            $table->unsignedBigInteger('product_id');
            $table->integer('quantity')->default(0);
            $table->integer('minimum_stock')->default(1);
            $table->integer('maximum_stock')->default(10);
            $table->timestamp('last_restocked_at')->nullable();
            $table->timestamps();

            $table->unique(['machine_id', 'product_id']);
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id')->default(1);
            $table->unsignedBigInteger('machine_id');
            $table->string('order_number')->unique();
            $table->decimal('total_price', 12, 2)->default(20000);
            $table->string('status')->default('paid');
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('product_id');
            $table->integer('quantity')->default(1);
            $table->decimal('price', 12, 2)->default(20000);
            $table->decimal('subtotal', 12, 2)->default(20000);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->string('payment_method')->default('QRIS');
            $table->decimal('amount', 12, 2)->default(20000);
            $table->string('payment_status')->default('paid');
            $table->string('transaction_id')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('telemetry_data', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('machine_id');
            $table->decimal('temperature', 5, 2)->nullable();
            $table->decimal('humidity', 5, 2)->nullable();
            $table->decimal('voltage', 8, 2)->nullable();
            $table->string('sensor_status')->nullable();
            $table->json('sensor_data')->nullable();
            $table->timestamp('recorded_at');
            $table->timestamps();
        });

        Schema::create('heater_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('machine_id')->unique();
            $table->decimal('target_temperature', 5, 2)->default(62);
            $table->decimal('minimum_temperature', 5, 2)->default(60);
            $table->decimal('maximum_temperature', 5, 2)->default(65);
            $table->boolean('heater_status')->default(false);
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        foreach ([
            'heater_settings',
            'telemetry_data',
            'product_inventories',
            'machine_slots',
            'order_items',
            'payments',
            'orders',
            'machines',
        ] as $table) {
            Schema::dropIfExists($table);
        }

        parent::tearDown();
    }

    public function test_stale_telemetry_rejects_dispensing_without_changing_stock_or_status(): void
    {
        $now = now();

        $machineId = DB::table('machines')->insertGetId([
            'name' => 'Mesin Pengujian',
            'location' => 'Test',
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $productId = 999;

        $slotId = DB::table('machine_slots')->insertGetId([
            'machine_id' => $machineId,
            'product_id' => $productId,
            'slot_number' => '1',
            'capacity' => 10,
            'current_stock' => 10,
            'status' => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('heater_settings')->insert([
            'machine_id' => $machineId,
            'target_temperature' => 62,
            'minimum_temperature' => 60,
            'maximum_temperature' => 65,
            'heater_status' => false,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $orderId = DB::table('orders')->insertGetId([
            'customer_id' => 1,
            'machine_id' => $machineId,
            'order_number' => 'TEST-STALE-001',
            'total_price' => 20000,
            'status' => 'paid',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('order_items')->insert([
            'order_id' => $orderId,
            'product_id' => $productId,
            'quantity' => 1,
            'price' => 20000,
            'subtotal' => 20000,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $paymentId = DB::table('payments')->insertGetId([
            'order_id' => $orderId,
            'payment_method' => 'QRIS',
            'amount' => 20000,
            'payment_status' => 'paid',
            'transaction_id' => 'TEST-STALE-TX-001',
            'paid_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('telemetry_data')->insert([
            'machine_id' => $machineId,
            'temperature' => 62,
            'humidity' => 55,
            'voltage' => 5,
            'sensor_status' => 'normal',
            'recorded_at' => $now->copy()->subMinutes(5),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $response = $this->postJson(
            "/api/v1/payments/{$paymentId}/confirm-dispense",
            [
                'machine_id' => $machineId,
                'slot_number' => '1',
                'quantity' => 1,
            ]
        );

        $response
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath(
                'message',
                'Pengeluaran ditolak: data sensor sudah kedaluwarsa.'
            );

        $this->assertSame(
            10,
            (int) DB::table('machine_slots')
                ->where('id', $slotId)
                ->value('current_stock')
        );

        $this->assertSame(
            'paid',
            DB::table('orders')->where('id', $orderId)->value('status')
        );

        $this->assertSame(
            'paid',
            DB::table('payments')
                ->where('id', $paymentId)
                ->value('payment_status')
        );
    }

    public function test_abnormal_sensor_rejects_dispensing_without_changing_stock_or_status(): void
{
    $this->assertUnsafeTelemetryRejected(
        '62',
        'warning',
        'Pengeluaran ditolak: kondisi sensor tidak normal.'
    );
}

public function test_temperature_outside_safe_range_rejects_dispensing_without_changing_stock_or_status(): void
{
    $this->assertUnsafeTelemetryRejected(
        '70',
        'normal',
        'Pengeluaran ditolak: suhu mesin di luar batas aman.'
    );
}


public function test_repeated_confirm_dispense_does_not_reduce_stock_twice(): void
{
    $now = now();

    $machineId = DB::table('machines')->insertGetId([
        'name' => 'Mesin Pengujian',
        'location' => 'Test',
        'status' => 'active',
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $productId = 999;

    $slotId = DB::table('machine_slots')->insertGetId([
        'machine_id' => $machineId,
        'product_id' => $productId,
        'slot_number' => '1',
        'capacity' => 10,
        'current_stock' => 10,
        'status' => 'active',
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    DB::table('product_inventories')->insert([
        'machine_id' => $machineId,
        'product_id' => $productId,
        'quantity' => 10,
        'minimum_stock' => 1,
        'maximum_stock' => 10,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    DB::table('heater_settings')->insert([
        'machine_id' => $machineId,
        'target_temperature' => 62,
        'minimum_temperature' => 60,
        'maximum_temperature' => 65,
        'heater_status' => false,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $orderId = DB::table('orders')->insertGetId([
        'customer_id' => 1,
        'machine_id' => $machineId,
        'order_number' => 'TEST-REPEAT-' . uniqid(),
        'total_price' => 20000,
        'status' => 'paid',
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    DB::table('order_items')->insert([
        'order_id' => $orderId,
        'product_id' => $productId,
        'quantity' => 1,
        'price' => 20000,
        'subtotal' => 20000,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $paymentId = DB::table('payments')->insertGetId([
        'order_id' => $orderId,
        'payment_method' => 'QRIS',
        'amount' => 20000,
        'payment_status' => 'paid',
        'transaction_id' => 'TEST-REPEAT-TX-' . uniqid(),
        'paid_at' => $now,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    DB::table('telemetry_data')->insert([
        'machine_id' => $machineId,
        'temperature' => 62,
        'humidity' => 55,
        'voltage' => 5,
        'sensor_status' => 'normal',
        'recorded_at' => $now,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $payload = [
        'machine_id' => $machineId,
        'slot_number' => '1',
        'quantity' => 1,
    ];

    // Konfirmasi pertama harus berhasil.
    $this->postJson(
        "/api/v1/payments/{$paymentId}/confirm-dispense",
        $payload
    )
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.order_status', 'completed')
        ->assertJsonPath('data.remaining_current_stock', 9);

    // Konfirmasi kedua untuk pembayaran yang sama harus ditolak.
    $this->postJson(
        "/api/v1/payments/{$paymentId}/confirm-dispense",
        $payload
    )
        ->assertStatus(422)
        ->assertJsonPath('success', false)
        ->assertJsonPath(
            'message',
            'Pesanan sudah selesai diproses.'
        );

    // Pastikan stok tidak berkurang untuk kedua kalinya.
    $this->assertSame(
        9,
        (int) DB::table('machine_slots')
            ->where('id', $slotId)
            ->value('current_stock')
    );

    $this->assertSame(
        9,
        (int) DB::table('product_inventories')
            ->where('machine_id', $machineId)
            ->where('product_id', $productId)
            ->value('quantity')
    );

    $this->assertSame(
        'completed',
        DB::table('orders')->where('id', $orderId)->value('status')
    );

    $this->assertSame(
        'paid',
        DB::table('payments')
            ->where('id', $paymentId)
            ->value('payment_status')
    );
}

private function assertUnsafeTelemetryRejected(
    string $temperature,
    string $sensorStatus,
    string $expectedMessage
): void {
    $now = now();

    $machineId = DB::table('machines')->insertGetId([
        'name' => 'Mesin Pengujian',
        'location' => 'Test',
        'status' => 'active',
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $productId = 999;

    $slotId = DB::table('machine_slots')->insertGetId([
        'machine_id' => $machineId,
        'product_id' => $productId,
        'slot_number' => '1',
        'capacity' => 10,
        'current_stock' => 10,
        'status' => 'active',
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    DB::table('heater_settings')->insert([
        'machine_id' => $machineId,
        'target_temperature' => 62,
        'minimum_temperature' => 60,
        'maximum_temperature' => 65,
        'heater_status' => false,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $orderId = DB::table('orders')->insertGetId([
        'customer_id' => 1,
        'machine_id' => $machineId,
        'order_number' => 'TEST-UNSAFE-' . uniqid(),
        'total_price' => 20000,
        'status' => 'paid',
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    DB::table('order_items')->insert([
        'order_id' => $orderId,
        'product_id' => $productId,
        'quantity' => 1,
        'price' => 20000,
        'subtotal' => 20000,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $paymentId = DB::table('payments')->insertGetId([
        'order_id' => $orderId,
        'payment_method' => 'QRIS',
        'amount' => 20000,
        'payment_status' => 'paid',
        'transaction_id' => 'TEST-TX-' . uniqid(),
        'paid_at' => $now,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    DB::table('telemetry_data')->insert([
        'machine_id' => $machineId,
        'temperature' => $temperature,
        'humidity' => 55,
        'voltage' => 5,
        'sensor_status' => $sensorStatus,
        'recorded_at' => $now,
        'created_at' => $now,
        'updated_at' => $now,
    ]);

    $response = $this->postJson(
        "/api/v1/payments/{$paymentId}/confirm-dispense",
        [
            'machine_id' => $machineId,
            'slot_number' => '1',
            'quantity' => 1,
        ]
    );

    $response
        ->assertStatus(422)
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', $expectedMessage);

    $this->assertSame(
        10,
        (int) DB::table('machine_slots')
            ->where('id', $slotId)
            ->value('current_stock')
    );

    $this->assertSame(
        'paid',
        DB::table('orders')
            ->where('id', $orderId)
            ->value('status')
    );

    $this->assertSame(
        'paid',
        DB::table('payments')
            ->where('id', $paymentId)
            ->value('payment_status')
            );
    }
}