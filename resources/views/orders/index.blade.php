
@extends('layouts.app')

@section('title', 'Orders')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Orders</h2>
            <p class="text-muted">Kelola pesanan Mori Coffee</p>
        </div>

        <a href="{{ route('orders.create') }}" class="btn btn-primary">
            + Tambah Pesanan
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Order Number</th>
                            <th>Customer</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>{{ $order->order_number }}</strong>
                                </td>

                                <td>
                                    {{ $order->customer->name ?? 'Walk-in Customer' }}
                                </td>

                                <td>
                                    {{ $order->order_date->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if ($order->status == 'Pending')
                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>
                                    @elseif ($order->status == 'Completed')
                                        <span class="badge bg-success">
                                            Completed
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Cancelled
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-1">

                                        <a href="{{ route('orders.show', $order->id) }}"
                                           class="btn btn-sm btn-info text-white">
                                            Detail
                                        </a>

                                        <form action="{{ route('orders.updateStatus', $order->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <select name="status"
                                                    class="form-select form-select-sm"
                                                    onchange="this.form.submit()">

                                                <option value="Pending"
                                                    {{ $order->status == 'Pending' ? 'selected' : '' }}>
                                                    Pending
                                                </option>

                                                <option value="Completed"
                                                    {{ $order->status == 'Completed' ? 'selected' : '' }}>
                                                    Completed
                                                </option>

                                                <option value="Cancelled"
                                                    {{ $order->status == 'Cancelled' ? 'selected' : '' }}>
                                                    Cancelled
                                                </option>

                                            </select>
                                        </form>

                                        <form action="{{ route('orders.destroy', $order->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada pesanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
@endsection
