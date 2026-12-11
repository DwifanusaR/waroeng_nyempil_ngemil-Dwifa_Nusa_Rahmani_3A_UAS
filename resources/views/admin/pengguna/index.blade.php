
@extends('layout.admin')

@section('content')

<div class="container-fluid">

    <!-- START JUDUL PENGGUNA -->
    <div class="mb-4">
        <h3>Data Pengguna</h3>
        <p class="text-muted">
            Daftar pengguna yang telah terdaftar di Waroeng Nyempil Ngemil.
        </p>
    </div>
    <!-- END JUDUL PENGGUNA -->


    <!-- START TABEL PENGGUNA -->
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <!-- START HEADER TABEL -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Daftar Pengguna</h5>

                <span class="badge bg-primary">
                    Total: {{ $pengguna->count() }} Pengguna
                </span>
            </div>
            <!-- END HEADER TABEL -->


            <!-- START TABEL -->
            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="70">No</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th width="150">Role</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($pengguna as $item)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $item->name }}</td>

                                <td>{{ $item->email }}</td>

                                <td>
                                    @if ($item->role == 'admin')
                                        <span class="badge bg-primary">
                                            Admin
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            Pengunjung
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Belum ada data pengguna.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
            <!-- END TABEL -->

        </div>

    </div>
    <!-- END TABEL PENGGUNA -->

</div>

@endsection
