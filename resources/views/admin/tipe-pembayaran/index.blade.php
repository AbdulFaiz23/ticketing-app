<x-layouts.admin title="Manajemen Tipe Pembayaran">
    <div class="container mx-auto p-10">
        @if (session('success'))
            <div class="alert alert-success mb-4">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-error mb-4">{{ $errors->first() }}</div>
        @endif

        <div class="flex">
            <h1 class="text-3xl font-semibold mb-4">Manajemen Tipe Pembayaran</h1>
            <button class="btn btn-primary ml-auto" onclick="add_modal.showModal()">Tambah Tipe Pembayaran</button>
        </div>

        <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th class="w-3/4">Nama Tipe Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tipePembayarans as $item)
                        <tr>
                            <th>{{ $loop->iteration }}</th>
                            <td>{{ $item->nama }}</td>
                            <td class="whitespace-nowrap">
                                <button class="btn btn-sm btn-primary mr-2" onclick="openEditModal(this)"
                                    data-id="{{ $item->id }}" data-nama="{{ $item->nama }}">Edit</button>
                                <button class="btn btn-sm bg-red-500 text-white" onclick="openDeleteModal(this)"
                                    data-id="{{ $item->id }}">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">Belum ada tipe pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah -->
    <dialog id="add_modal" class="modal">
        <form method="POST" action="{{ route('admin.tipe-pembayaran.store') }}" class="modal-box">
            @csrf
            <h3 class="text-lg font-bold mb-4">Tambah Tipe Pembayaran</h3>
            <input type="text" name="nama" class="input input-bordered w-full" placeholder="Contoh: Transfer Bank" maxlength="255" required>
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <button class="btn" type="button" onclick="add_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    <!-- Modal Edit -->
    <dialog id="edit_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('PUT')
            <h3 class="text-lg font-bold mb-4">Edit Tipe Pembayaran</h3>
            <input type="text" name="nama" id="edit_nama" class="input input-bordered w-full" maxlength="255" required>
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <button class="btn" type="button" onclick="edit_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    <!-- Modal Hapus -->
    <dialog id="delete_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('DELETE')
            <h3 class="text-lg font-bold mb-4">Hapus Tipe Pembayaran</h3>
            <p>Apakah Anda yakin ingin menghapus tipe pembayaran ini?</p>
            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Hapus</button>
                <button class="btn" type="button" onclick="delete_modal.close()">Batal</button>
            </div>
        </form>
    </dialog>

    <script>
        function openEditModal(button) {
            document.getElementById('edit_nama').value = button.dataset.nama;
            document.querySelector('#edit_modal form').action = `/admin/tipe-pembayaran/${button.dataset.id}`;
            edit_modal.showModal();
        }

        function openDeleteModal(button) {
            document.querySelector('#delete_modal form').action = `/admin/tipe-pembayaran/${button.dataset.id}`;
            delete_modal.showModal();
        }
    </script>
</x-layouts.admin>