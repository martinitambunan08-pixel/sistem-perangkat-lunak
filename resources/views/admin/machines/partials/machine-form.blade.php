<div id="machineModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl bg-white p-6 shadow-xl">

        <div class="mb-5 flex items-center justify-between gap-3">
            <h3 id="machineModalTitle" class="text-lg font-extrabold">Tambah Mesin</h3>
            <button type="button" onclick="closeMachineModal()" class="flex h-9 w-9 items-center justify-center rounded-lg border border-sajihangat-border text-sajihangat-muted transition hover:border-sajihangat-primary hover:text-sajihangat-primary" aria-label="Tutup">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="machineForm" method="POST" action="{{ route('admin.machines.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="_method" id="machineMethod" value="POST">

            <div>
                <label for="machine_name" class="form-label">Nama Mesin</label>
                <input id="machine_name" name="name" type="text" class="form-input" placeholder="Contoh: Vending Machine Kampus A" required>
            </div>

            <div>
                <label for="machine_location" class="form-label">Lokasi</label>
                <input id="machine_location" name="location" type="text" class="form-input" placeholder="Contoh: Gedung A - Lantai 1" required>
            </div>

            <div>
                <label for="machine_ip" class="form-label">IP Address (opsional)</label>
                <input id="machine_ip" name="ip_address" type="text" class="form-input" placeholder="192.168.1.101">
            </div>

            <div>
                <label for="machine_status" class="form-label">Status</label>
                <select id="machine_status" name="status" class="form-input" required>
                    <option value="active">Aktif</option>
                    <option value="inactive">Nonaktif</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="offline">Offline</option>
                </select>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeMachineModal()" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>

    </div>
</div>

@push('scripts')
    <script>
        const machineStoreUrl = @json(route('admin.machines.store'));

        function openMachineModal(machine = null) {
            const modal = document.getElementById('machineModal');
            const form = document.getElementById('machineForm');
            const method = document.getElementById('machineMethod');

            document.getElementById('machineModalTitle').textContent = machine ? 'Edit Mesin' : 'Tambah Mesin';

            form.action = machine ? machine.update_url : machineStoreUrl;
            method.value = machine ? 'PUT' : 'POST';

            document.getElementById('machine_name').value = machine ? machine.name : '';
            document.getElementById('machine_location').value = machine ? machine.location : '';
            document.getElementById('machine_ip').value = machine ? (machine.ip_address || '') : '';
            document.getElementById('machine_status').value = machine ? machine.status : 'active';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeMachineModal() {
            const modal = document.getElementById('machineModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('machineModal').addEventListener('click', function (event) {
            if (event.target === this) {
                closeMachineModal();
            }
        });
    </script>
@endpush
