@extends('layouts.admin')
@section('title', 'Data Menu')
@section('heading', 'Data Menu Restoran')

@section('content')
<div class="panel">
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('menu.create') }}" class="btn btn-chili"><i class="bi bi-plus-lg"></i> Tambah menu</a>
        <a href="{{ route('menu.pdf') }}" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
    </div>

    <div class="table-responsive">
        <table id="tabelMenu" class="table table-hover align-middle w-100">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>ID Menu</th>
                    <th>Gambar</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Level Pedas</th>
                    <th>Deskripsi</th>
                    <th class="text-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($menus as $m)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="text-nowrap">{{ $m->kode_menu }}</td>
                    <td><img src="{{ $m->gambar_url }}" class="thumb" alt="{{ $m->nama_menu }}"></td>
                    <td class="fw-semibold">{{ $m->nama_menu }}</td>
                    <td>{{ $m->kategori }}</td>
                    <td class="text-nowrap" data-order="{{ $m->harga }}">{{ $m->harga_rupiah }}</td>
                    <td><span class="heat heat-{{ $m->level_index }}">{{ $m->level_pedas }}</span></td>
                    <td style="min-width:220px">{{ \Illuminate\Support\Str::limit($m->deskripsi, 70) }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('menu.show', $m) }}" class="btn btn-sm btn-outline-secondary" title="Detail"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('menu.edit', $m) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                        <form action="{{ route('menu.destroy', $m) }}" method="POST" class="d-inline form-hapus" data-nama="{{ $m->nama_menu }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#tabelMenu').DataTable({
        columnDefs: [{ orderable: false, targets: [2, 8] }],
        order: [[1, 'desc']],
        pageLength: 10,
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(disaring dari _MAX_ data)',
            zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada data menu',
            paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
        }
    });

    $(document).on('submit', '.form-hapus', function (e) {
        e.preventDefault();
        const form = this;
        Swal.fire({
            title: 'Hapus menu ini?',
            text: '"' + $(form).data('nama') + '" akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#c8201f',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then(r => { if (r.isConfirmed) form.submit(); });
    });
});
</script>
@endpush
