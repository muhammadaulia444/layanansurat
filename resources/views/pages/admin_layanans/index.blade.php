@extends('layouts.app')

@section('main')
    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Layanan Surat</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Layanan</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!--end::App Content Header-->

        <!--begin::App Content-->
        <div class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <h5>Layanan
                                    </h5>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Nama Layanan</th>
                                                <th>Nama / NIK</th>
                                                <th>TTL</th>
                                                <th>Agama</th>
                                                <th>Pekerjaan</th>
                                                <th>Status / Jenkel</th>
                                                <th>Alamat</th>
                                                <th>Keperluan</th>
                                                <th>Keterangan</th>
                                                <th>Status Verifikasi</th>
                                                <th>Action</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($layanan as $index => $row)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $row->jenisLayanan->nama_layanan ?? '-' }}</td>
                                                    <td>{{ $row->nama }} <br> {{ $row->nik ?? '-' }} </td>
                                                    <td>{{ $row->tempat }} <br>
                                                        {{ \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') }} </td>
                                                    <td>{{ $row->agama }}</td>
                                                    <td>{{ $row->pekerjaan ?? '-' }}</td>
                                                    <td>{{ $row->status_perkawinan }} <br> {{ $row->jenis_kelamin }} </td>
                                                    <td>{{ $row->alamat }}</td>
                                                    <td>{{ $row->keperluan ?? '-' }}</td>


                                                    <td>
                                                        @if ($row->jenisLayanan->initial_name == 'SKK')
                                                            Meninggal Tgl
                                                            :{{ $row->tanggal_meninggal ? \Carbon\Carbon::parse($row->tanggal_meninggal)->format('d-m-Y') : '-' }}
                                                            Tempat : {{ $row->tempat_meninggal ?? '-' }}
                                                            Penyebab : {{ $row->penyebab_meninggal ?? '-' }}
                                                        @else
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($row->status == true)
                                                            <button class="btn btn-sm btn-success">Sudah</button>
                                                        @else
                                                            <button class="btn btn-sm btn-warning">Belum</button>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-flex justify-content-left">
                                                            <a href="{{ route('layanan.show', $row->id) }}"
                                                                title="lihat dokumen" class="btn btn-primary btn-sm"
                                                                target="_blank">
                                                                <i class="fas fa-file-alt"></i>
                                                            </a> &nbsp;
                                                            @if ($row->status == true)
                                                            @else
                                                                <form id="status-form-{{ $row->id }}"
                                                                    action="{{ route('update.status', $row->id) }}"
                                                                    method="POST" style="display:inline;">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <button type="button" class="btn btn-warning btn-sm"
                                                                        onclick="confirmUpdate({{ $row->id }})" title="ubah status">
                                                                        <i class="fa-regular fa-circle-check"></i>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @if ($layanan->isEmpty())
                                                <tr>
                                                    <td colspan="16" class="text-center">Tidak ada data layanan</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    {{-- SweetAlert2 CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    function confirmUpdate(id) {
        Swal.fire({
            title: 'Yakin Ubah Status?',
            text: "Anda akan mengubah status surat",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Ubah!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('status-form-' + id).submit();
            }
        });
    }
    </script>

    {{-- Alert sukses --}}
    @if(session('success'))
    <script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session("success") }}',
        timer: 2000,
        showConfirmButton: false
    });
    </script>
    @endif

@endpush

