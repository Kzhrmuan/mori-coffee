
@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Detail Pesanan</h2>
            <p class="text-muted">Informasi lengkap pesanan Mori Coffee</p>
        </div>

        <a href="{{ route('orders.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    {{-- Informasi Order --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Nomor Pesanan</label>
                    <h5 class="fw-bold">{{ $order->order_number }}</h5>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Customer</label>
                    <h5>{{ $order->customer->name ?? 'Walk-in Customer' }}</h5>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Tanggal Pesanan</label>
                    <h5>{{ $order->order_date->format('d/m/Y H:i') }}</h5>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Status</label>

                    @if ($order->status == 'Pending')
                        <span class="badge bg-warning text-dark fs-6">
                            Pending
                        </span>
                    @elseif ($order->status == 'Completed')
                        <span class="badge bg-success fs-6">
                            Completed
                        </span>
                    @else
                        <span class="badge bg-danger fs-6">
                            Cancelled
                        </span>
                    @endif
                </div>

                <div class="col-12">
                    <label class="text-muted">Catatan</label>
                    <p>{{ $order->notes ?? '-' }}</p>
                </div>

            </div>

        </div>
    </div>

    {{-- Daftar Produk --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Daftar Menu Pesanan</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($order->items as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $item->product->name ?? 'Produk telah dihapus' }}
                                </td>

                                <td>
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </td>

                                <td>{{ $item->quantity }}</td>

                                <td>
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach

                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">
                                Total Pesanan
                            </th>

                            <th>
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>

                </table>
            </div>

        </div>
    </div>

</div>
@endsection
