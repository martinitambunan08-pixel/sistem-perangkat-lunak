<?php

namespace App\Console\Commands;

use App\Models\Machine;
use App\Models\TelemetryData;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\MqttClient;
use Throwable;

class SubscribeTelemetryMqtt extends Command
{
    protected $signature = 'mqtt:subscribe-telemetry';

    protected $description = 'Menerima telemetry mesin melalui MQTT dan menyimpannya ke database';

    public function handle(): int
    {
        $host = (string) config('services.mqtt.host');
        $port = (int) config('services.mqtt.port');
        $username = (string) config('services.mqtt.username');
        $password = (string) config('services.mqtt.password');
        $topic = (string) config('services.mqtt.telemetry_topic');

        if ($host === '' || $port < 1 || $username === '' ||
            $password === '' || $topic === '') {
            $this->error('Konfigurasi MQTT belum lengkap. Periksa file .env dan config/services.php.');
            return self::FAILURE;
        }

        $clientId = 'laravel-telemetry-' . gethostname();

        $mqtt = new MqttClient($host, $port, $clientId);

        $settings = (new ConnectionSettings())
            ->setUsername($username)
            ->setPassword($password)
            ->setConnectTimeout(5)
            ->setSocketTimeout(10);

        try {
            $mqtt->connect($settings, true);

            $this->info("Terhubung ke broker MQTT {$host}:{$port}");
            $this->info("Mendengarkan topik: {$topic}");
            $this->info('Tekan Ctrl+C untuk menghentikan proses.');

            $mqtt->subscribe($topic, function (
                string $receivedTopic,
                string $message
            ): void {
                try {
                    $data = json_decode($message, true, 512, JSON_THROW_ON_ERROR);

                    if (!is_array($data)) {
                        throw new \UnexpectedValueException('Payload harus berupa objek JSON.');
                    }

                    $validated = validator($data, [
                        'machine_id' => ['required', 'integer', 'min:1'],
                        'temperature' => ['nullable', 'numeric', 'between:-50,200'],
                        'humidity' => ['nullable', 'numeric', 'between:0,100'],
                        'voltage' => ['nullable', 'numeric', 'min:0'],
                        'sensor_status' => ['required', 'string', 'max:50'],
                        'sensor_data' => ['nullable', 'array'],
                        'recorded_at' => ['required', 'date'],
                    ])->validate();

                    if (!Machine::whereKey($validated['machine_id'])->exists()) {
                        throw new \UnexpectedValueException(
                            'Machine ID tidak ditemukan di database.'
                        );
                    }

                    TelemetryData::create($validated);

                    $this->info(
                        "Telemetry tersimpan | Topik: {$receivedTopic} | Mesin: {$validated['machine_id']}"
                    );
                } catch (Throwable $e) {
                    Log::warning('Pesan MQTT telemetry ditolak', [
                        'topic' => $receivedTopic,
                        'reason' => $e->getMessage(),
                    ]);

                    $this->warn('Pesan MQTT tidak disimpan karena payload tidak valid. Periksa log Laravel.');
                }
            }, 0);

            $mqtt->loop(true);

            $mqtt->disconnect();

            return self::SUCCESS;
        } catch (Throwable $e) {
            Log::error('Koneksi atau proses MQTT gagal', [
                'reason' => $e->getMessage(),
            ]);

            $this->error('Proses MQTT gagal. Periksa konfigurasi broker dan storage/logs/laravel.log.');

            try {
                $mqtt->disconnect();
            } catch (Throwable) {
                // Koneksi mungkin belum berhasil dibuat.
            }

            return self::FAILURE;
        }
    }
}