
@extends('layout.admin')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3>Detail Transaksi</h3>
        <p>Informasi lengkap pesanan pengunjung.</p>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h5 class="mb-3">Informasi Pesanan</h5>

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Kode Transaksi</strong>
                    <p>{{ $transaksi->kode_transaksi }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Nama Pengunjung</strong>
                    <p>{{ $transaksi->user->name ?? 'Pengunjung' }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Email</strong>
                    <p>{{ $transaksi->user->email ?? '-' }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Tanggal Transaksi</strong>
                    <p>{{ $transaksi->created_at->format('d-m-Y H:i') }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Status</strong>
                    <p>{{ ucfirst($transaksi->status) }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Catatan</strong>
                    <p>{{ $transaksi->catatan ?? '-' }}</p>
                </div>
            </div>

            <hr>

            <h5 class="mb-3">Rincian Pesanan</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Makanan</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($transaksi->detailTransaksi as $detail)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $detail->nama_menu }}</td>
                            <td>Rp{{ number_format($detail->harga, 0, ',', '.') }}</td>
                            <td>{{ $detail->jumlah }}</td>
                            <td>Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Total Harga</th>
                            <th>
                                Rp{{ number_format($transaksi->total_harga, 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <a href="{{ route('admin.transaksi.index') }}"
               class="btn btn-secondary mt-3">
                Kembali ke Transaksi
            </a>

        </div>
    </div>

</div>

@endsection
