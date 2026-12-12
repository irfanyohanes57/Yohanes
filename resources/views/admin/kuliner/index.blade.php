@extends('layouts.admin')
@section('title', 'Data Tempat Kuliner')
@section('crumb', 'Beranda / Data Tempat Kuliner')

@push('styles')
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
<div class="judul-halaman">
    <h1>Data Tempat Kuliner</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.kuliner.pdf') }}" target="_blank" class="btn btn-outline-danger"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
        <a href="{{ route('admin.kuliner.create') }}" class="btn btn-utama"><i class="bi bi-plus-lg"></i> Tambah data</a>
    </div>
</div>

<div class="panel">
    <div class="table-responsive">
        <table id="tabel" class="table table-hover align-middle w-100">
            <thead>
                <tr>
                    <th>No</th><th>Gambar</th><th>ID Tempat</th><th>Nama Tempat</th><th>Alamat</th>
                    <th>Jenis Makanan</th><th>Jam Operasional</th><th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($items as $i => $t)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><img class="thumb" src="{{ $t->gambar_url }}" alt="Foto {{ $t->nama_tempat }}"></td>
                    <td>{{ $t->id_tempat }}</td>
                    <td class="fw-semibold">{{ $t->nama_tempat }}</td>
                    <td>{{ $t->alamat }}</td>
                    <td><span class="badge-jenis">{{ $t->jenis_makanan }}</span></td>
                    <td>{{ $t->jam_operasional }}</td>
                    <td class="text-center text-nowrap">
                        <a href="{{ route('admin.kuliner.show', $t) }}" class="btn btn-sm btn-outline-secondary" title="Lihat"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.kuliner.edit', $t) }}" class="btn btn-sm btn-success" title="Edit"><i class="bi bi-pencil-square"></i></a>
                        <form action="{{ route('admin.kuliner.destroy', $t) }}" method="POST" class="d-inline form-hapus" data-nama="{{ $t->nama_tempat }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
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
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script>
$(function () {
    $('#tabel').DataTable({
        dom: "<'row mb-3'<'col-md-6'B><'col-md-6'f>>t<'row mt-3'<'col-md-5'i><'col-md-7'p>>",
        buttons: [{ extend: 'excelHtml5', text: '<i class="bi bi-file-earmark-excel"></i> Excel', className: 'btn btn-success btn-sm',
                    title: 'Data Tempat Kuliner', exportOptions: { columns: [0, 2, 3, 4, 5, 6] },
                    // Tampilkan preview dulu, download hanya jika dikonfirmasi
                    action: function (e, dt, node, config) {
                        const self = this;
                        const d = dt.buttons.exportData(config.exportOptions);
                        const esc = t => String(t).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                        let html = '<div style="max-height:55vh;overflow:auto;text-align:left"><table class="table table-sm table-bordered mb-0" style="font-size:.85rem"><thead class="table-light"><tr>'
                                 + d.header.map(h => '<th>' + esc(h) + '</th>').join('') + '</tr></thead><tbody>'
                                 + d.body.map(r => '<tr>' + r.map(c => '<td>' + esc(c) + '</td>').join('') + '</tr>').join('')
                                 + '</tbody></table></div>';
                        Swal.fire({
                            title: 'Preview Data Tempat Kuliner',
                            html: html, width: '80%',
                            showCancelButton: true,
                            confirmButtonText: 'Download Excel', cancelButtonText: 'Batal',
                            confirmButtonColor: '#198754'
                        }).then(r => {
                            if (r.isConfirmed) {
                                $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt, node, config);
                            }
                        });
                    } }],
        columnDefs: [{ orderable: false, targets: [1, 7] }],
        pageLength: 10,
        language: {
            search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data', infoEmpty: 'Tidak ada data',
            infoFiltered: '(disaring dari _MAX_ data)', zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada data. Klik "Tambah data" untuk mulai.',
            paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
        }
    });
});
</script>
@endpush