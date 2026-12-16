```blade
<div id="slotModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl bg-white p-6 shadow-xl">

        <div class="mb-5 flex items-center justify-between gap-3">
            <h3 id="slotModalTitle" class="text-lg font-extrabold">Tambah Slot</h3>

            <button
                type="button"
                onclick="closeSlotModal()"
                class="flex h-9 w-9 items-center justify-center rounded-lg border border-sajihangat-border text-sajihangat-muted transition hover:border-sajihangat-primary hover:text-sajihangat-primary"
                aria-label="Tutup"
            >
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form
            id="slotForm"
            method="POST"
            action="{{ route('admin.machines.slots.store', $machine) }}"
            class="space-y-4"
        >
            @csrf
            <input type="hidden" name="_method" id="slotMethod" value="POST">

            <div>
                <label for="slot_product" class="form-label">Produk</label>

                <select id="slot_product" name="product_id" class="form-input" required>
                    <option value="">Pilih produk</option>

                    @foreach ($products as $product)
                        <option value="{{ $product->id }}">
                            {{ $product->name }}{{ $product->category ? ' · ' . $product->category->name : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="slot_number" class="form-label">Nomor Slot</label>

                    <input
                        id="slot_number"
                        name="slot_number"
                        type="text"
                        class="form-input"
                        placeholder="A1"
                        maxlength="20"
                        required
                    >
                </div>

                <div>
                    <label for="slot_status" class="form-label">Status</label>

                    <select id="slot_status" name="status" class="form-input" required>
                        <option value="active">Aktif</option>
                        <option value="empty">Kosong</option>
                        <option value="disabled">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="slot_capacity" class="form-label">Kapasitas</label>

                    <input
                        id="slot_capacity"
                        name="capacity"
                        type="number"
                        min="1"
                        max="1000"
                        class="form-input"
                        required
                    >
                </div>

                <div>
                    <label for="slot_current_stock" class="form-label">Stok</label>

                    <input
                        id="slot_current_stock"
                        name="current_stock"
                        type="number"
                        min="0"
                        max="1000"
                        class="form-input"
                        required
                    >
                </div>
            </div>

            <p class="text-xs text-sajihangat-muted">
                Jumlah stok tidak boleh melebihi kapasitas slot.
            </p>

            <div class="flex justify-end gap-2 pt-2">
                <button
                    type="button"
                    onclick="closeSlotModal()"
                    class="btn-secondary"
                >
                    Batal
                </button>

                <button type="submit" class="btn-primary">
                    Simpan
                </button>
            </div>
        </form>

    </div>
</div>

@push('scripts')
    <script>
        const slotStoreUrl = @json(route('admin.machines.slots.store', $machine));

        function openSlotModal(slot = null) {
            const modal = document.getElementById('slotModal');
            const form = document.getElementById('slotForm');
            const method = document.getElementById('slotMethod');

            document.getElementById('slotModalTitle').textContent =
                slot ? 'Edit Slot' : 'Tambah Slot';

            form.action = slot ? slot.update_url : slotStoreUrl;
            method.value = slot ? 'PUT' : 'POST';

            document.getElementById('slot_product').value =
                slot ? slot.product_id : '';

            document.getElementById('slot_number').value =
                slot ? slot.slot_number : '';

            document.getElementById('slot_capacity').value =
                slot ? slot.capacity : 10;

            document.getElementById('slot_current_stock').value =
                slot ? slot.current_stock : 0;

            document.getElementById('slot_status').value =
                slot ? slot.status : 'active';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeSlotModal() {
            const modal = document.getElementById('slotModal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('slotModal').addEventListener('click', function (event) {
            if (event.target === this) {
                closeSlotModal();
            }
        });
    </script>
@endpush
```