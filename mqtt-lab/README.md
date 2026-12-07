# Praktikum Keamanan Komunikasi MQTT

## 1. Tujuan
Mengamankan komunikasi MQTT menggunakan broker Mosquitto dengan autentikasi username dan password.

## 2. Lingkungan Pengujian
- Broker: Eclipse Mosquitto 2
- Username pengujian: pblstudent
- Port broker pada host: 1885
- Topic pengujian: pbl/test
- Client: mosquitto_pub dan mosquitto_sub

## 3. Konfigurasi Keamanan
Broker dikonfigurasi agar tidak menerima koneksi anonim.

Konfigurasi pada `config/mosquitto.conf`:

```conf
listener 1883 0.0.0.0
allow_anonymous false
password_file /mosquitto/data/passwd

persistence true
persistence_location /mosquitto/data/

log_dest stdout
```

## 4. Hasil Pengujian

### A. Sebelum autentikasi
Client mencoba terhubung tanpa username dan password. Broker menolak koneksi dengan pesan `Connection Refused: not authorised`.

### B. Setelah autentikasi
Client terhubung menggunakan username dan password yang benar. Broker menerima koneksi dan proses publish/subscribe berhasil.

Pesan pengujian: `MQTT aman berhasil`

### C. Kesimpulan
Pengujian menunjukkan bahwa broker Mosquitto telah membatasi akses anonim dan mengharuskan autentikasi username serta password. Pertukaran pesan MQTT berhasil setelah client memberikan kredensial yang benar.

Catatan: pengujian ini membuktikan autentikasi dan pertukaran pesan, bukan enkripsi TLS. TLS belum diterapkan dalam pengujian ini.
