@extends('backend.v_layouts.app')
@section('content')
<!-- contentAwal -->
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $judul }}</h5>
                <a href="{{ route('backend.user.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i> Tambah User
                </a>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
                <div class="table-responsive p-3">
                    <table id="user-table" class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Role</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($index as $row)
                            <tr>
                                <td class="align-middle">
                                    <span class="text-secondary text-xs font-weight-bold ps-3">{{ $loop->iteration }}</span>
                                </td>
                                <td class="align-middle">
                                    <span class="text-secondary text-xs font-weight-bold">{{ $row->nama }}</span>
                                </td>
                                <td class="align-middle">
                                    <span class="text-secondary text-xs font-weight-bold">{{ $row->email }}</span>
                                </td>
                                <td class="align-middle">
                                    @if ($row->role == 1)
                                    <span class="badge bg-gradient-success" style="font-size: 0.75rem; padding: 0.5rem 0.75rem;">
                                        <i class="fas fa-crown me-1"></i> Super Admin
                                    </span>
                                    @elseif($row->role == 0)
                                    <span class="badge bg-gradient-primary" style="font-size: 0.75rem; padding: 0.5rem 0.75rem;">
                                        <i class="fas fa-user-shield me-1"></i> Admin
                                    </span>
                                    @elseif($row->role == 2)
                                    <span class="badge bg-gradient-info" style="font-size: 0.75rem; padding: 0.5rem 0.75rem;">
                                        <i class="fas fa-user me-1"></i> Customer
                                    </span>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    @if ($row->status == 1)
                                    <span class="badge bg-gradient-success" style="font-size: 0.75rem; padding: 0.5rem 0.75rem;">
                                        <i class="fas fa-check-circle me-1"></i> Aktif
                                    </span>
                                    @elseif($row->status == 0)
                                    <span class="badge bg-gradient-secondary" style="font-size: 0.75rem; padding: 0.5rem 0.75rem;">
                                        <i class="fas fa-times-circle me-1"></i> NonAktif
                                    </span>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('backend.user.edit', $row->id) }}" class="btn btn-sm btn-outline-info mb-0" title="Ubah Data">
                                            <i class="far fa-edit me-1"></i> Ubah
                                        </a>
                                        <form method="POST" action="{{ route('backend.user.destroy', $row->id) }}" class="d-inline">
                                            @method('delete')
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger mb-0 show_confirm" data-konf-delete="{{ $row->nama }}" title="Hapus Data">
                                                <i class="fas fa-trash me-1"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- contentAkhir -->
@endsection