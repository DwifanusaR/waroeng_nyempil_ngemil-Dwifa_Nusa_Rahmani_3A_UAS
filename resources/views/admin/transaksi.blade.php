
@extends('layout.admin')

@section('content')

    <!-- START DATA TRANSAKSI -->
    <div class="container-fluid">

        <div class="mb-4">
            <h3 class="fw-bold">Data Transaksi</h3>
            <p class="text-muted mb-0">
                Daftar pesanan dari pengunjung Waroeng Nyempil Ngemil.
            </p>
        </div>

        <!-- PESAN BERHASIL -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- PESAN ERROR -->
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode Transaksi</th>
                                <th>Nama Pengunjung</th>
                                <th>Detail Pesanan</th>
                                <th>Total Harga</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($transaksi as $item)

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $item->kode_transaksi }}</td>

                                    <td>
                                        {{ $item->user->name ?? 'Pengunjung' }}
                                    </td>

                                    <td>
                                        @foreach ($item->detailTransaksi as $detail)
                                            <div>
                                                {{ $detail->nama_menu }}
                                                ({{ $detail->jumlah }}x)
                                            </div>
                                        @endforeach
                                    </td>

                                    <td>
                                        Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ $item->created_at->format('d-m-Y H:i') }}
                                    </td>

                                    <td>
                                        @if ($item->status == 'diproses')
                                            <span class="badge bg-warning text-dark">
                                                Diproses
                                            </span>
                                        @elseif ($item->status == 'selesai')
                                            <span class="badge bg-success">
                                                Selesai
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex flex-column gap-2">

                                            <!-- DETAIL -->
                                            <a href="{{ route('admin.transaksi.show', $item->id_transaksi) }}"
                                               class="btn btn-info btn-sm text-white">
                                                <i class="bi bi-eye"></i>
                                                Detail
                                            </a>

                                            <!-- UBAH STATUS -->
                                            @if ($item->status == 'diproses')
                                                <form action="{{ route('admin.transaksi.update', $item->id_transaksi) }}"
                                                      method="POST">

                                                    @csrf
                                                    @method('PATCH')

                                                    <input type="hidden"
                                                           name="status"
                                                           value="selesai">

                                                    <button type="submit"
                                                            class="btn btn-success btn-sm w-100"
                                                            onclick="return confirm('Tandai transaksi ini sebagai selesai?')">

                                                        <i class="bi bi-check-circle"></i>
                                                        Selesaikan

                                                    </button>

                                                </form>
                                            @else
                                                <button type="button"
                                                        class="btn btn-secondary btn-sm"
                                                        disabled>
                                                    Sudah Selesai
                                                </button>
                                            @endif

                                        </div>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        Belum ada transaksi.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>
    <!-- END DATA TRANSAKSI -->

@endsection
