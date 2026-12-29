<x-layouts.admin title="Detail Event">
    <div class="container mx-auto p-10">
        @if (session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error mb-4">{{ $errors->first() }}</div>
        @endif

        <div class="card bg-base-100 shadow-sm">
            <div class="card-body space-y-2">
                <h2 class="card-title text-2xl">Detail Event</h2>
                <label class="font-semibold">Judul Event</label>
                <input class="input input-bordered w-full" value="{{ $event->judul }}" disabled>
                <label class="font-semibold">Deskripsi</label>
                <textarea class="textarea textarea-bordered h-24 w-full" disabled>{{ $event->deskripsi }}</textarea>
                <label class="font-semibold">Tanggal & Waktu</label>
                <input type="datetime-local" class="input input-bordered w-full" value="{{ $event->tanggal_waktu->format('Y-m-d\TH:i') }}" disabled>
                <label class="font-semibold">Lokasi</label>
                <input class="input input-bordered w-full" value="{{ $event->lokasi }}" disabled>
                <label class="font-semibold">Kategori</label>
                <input class="input input-bordered w-full" value="{{ $event->kategori->nama ?? '-' }}" disabled>
                @if ($event->gambar)
                    <label class="font-semibold">Gambar Event</label>
                    <img class="max-w-sm rounded-lg" src="{{ asset('images/events/' . $event->gambar) }}" alt="Gambar event">
                @endif
            </div>
        </div>

        <div class="mt-10">
            <div class="flex">
                <h1 class="text-3xl font-semibold mb-4">List Ticket</h1>
                <button onclick="add_ticket_modal.showModal()" class="btn btn-primary ml-auto">Tambah Ticket</button>
            </div>
            <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">
                <table class="table">
                    <thead>
                        <tr><th>No</th><th class="w-1/3">Tipe</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($tickets as $ticket)
                            <tr>
                                <th>{{ $loop->iteration }}</th>
                                <td>{{ $ticket->tipe }}</td>
                                <td>{{ $ticket->harga }}</td>
                                <td>{{ $ticket->stok }}</td>
                                <td>
                                    <button class="btn btn-sm btn-primary mr-2" onclick="openEditModal(this)"
                                        data-id="{{ $ticket->id }}" data-tipe="{{ $ticket->tipe }}"
                                        data-harga="{{ $ticket->harga }}" data-stok="{{ $ticket->stok }}">Edit</button>
                                    <button class="btn btn-sm bg-red-500 text-white" onclick="openDeleteModal(this)"
                                        data-id="{{ $ticket->id }}">Hapus</button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">Tidak ada ticket tersedia.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <dialog id="add_ticket_modal" class="modal">
        <form method="POST" action="{{ route('admin.tickets.store') }}" class="modal-box space-y-3">
            @csrf
            <h3 class="text-lg font-bold">Tambah Ticket</h3>
            <input type="hidden" name="event_id" value="{{ $event->id }}">
            <select name="tipe" class="select select-bordered w-full" required>
                <option value="reguler">Regular</option>
                <option value="premium">Premium</option>
            </select>
            <input type="number" name="harga" min="0" placeholder="Harga" class="input input-bordered w-full" required>
            <input type="number" name="stok" min="0" placeholder="Stok" class="input input-bordered w-full" required>
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Tambah</button>
                <button class="btn" type="button" onclick="add_ticket_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    <dialog id="edit_ticket_modal" class="modal">
        <form method="POST" class="modal-box space-y-3">
            @csrf
            @method('PUT')
            <h3 class="text-lg font-bold">Edit Ticket</h3>
            <select name="tipe" id="edit_tipe" class="select select-bordered w-full" required>
                <option value="reguler">Regular</option>
                <option value="premium">Premium</option>
            </select>
            <input type="number" name="harga" id="edit_harga" min="0" class="input input-bordered w-full" required>
            <input type="number" name="stok" id="edit_stok" min="0" class="input input-bordered w-full" required>
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <button class="btn" type="button" onclick="edit_ticket_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    <dialog id="delete_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('DELETE')
            <h3 class="text-lg font-bold mb-4">Hapus Ticket</h3>
            <p>Apakah Anda yakin ingin menghapus ticket ini?</p>
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Hapus</button>
                <button class="btn" type="button" onclick="delete_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    <script>
        function openEditModal(button) {
            const data = button.dataset;
            document.getElementById('edit_tipe').value = data.tipe;
            document.getElementById('edit_harga').value = parseInt(data.harga);
            document.getElementById('edit_stok').value = data.stok;
            document.querySelector('#edit_ticket_modal form').action = `/admin/tickets/${data.id}`;
            edit_ticket_modal.showModal();
        }

        function openDeleteModal(button) {
            document.querySelector('#delete_modal form').action = `/admin/tickets/${button.dataset.id}`;
            delete_modal.showModal();
        }
    </script>
</x-layouts.admin>