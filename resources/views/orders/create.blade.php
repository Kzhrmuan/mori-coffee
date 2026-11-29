
@extends('layouts.app')

@section('title', 'Tambah Pesanan')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Tambah Pesanan</h2>
        <p class="text-muted">Masukkan detail pesanan pelanggan</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('orders.store') }}" method="POST">
                @csrf

                {{-- Customer --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Customer</label>

                    <select name="customer_id" class="form-select">
                        <option value="">Walk-in Customer</option>

                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}"
                                {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>

                    <small class="text-muted">
                        Kosongkan jika pelanggan tidak terdaftar.
                    </small>
                </div>

                <hr>

                {{-- Products --}}
                <h5 class="fw-bold mb-3">Menu Pesanan</h5>

                <div id="product-container">

                    <div class="product-row row g-2 mb-3">

                        <div class="col-md-8">
                            <label class="form-label">Produk</label>

                            <select name="items[0][product_id]"
                                    class="form-select product-select"
                                    required>

                                <option value="">-- Pilih Menu --</option>

                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}"
                                            data-price="{{ $product->price }}"
                                            data-stock="{{ $product->stock }}">
                                        {{ $product->name }}
                                        - Rp {{ number_format($product->price, 0, ',', '.') }}
                                        (Stok: {{ $product->stock }})
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Jumlah</label>

                            <input type="number"
                                   name="items[0][quantity]"
                                   class="form-control quantity-input"
                                   value="1"
                                   min="1"
                                   required>
                        </div>

                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button"
                                    class="btn btn-danger remove-row w-100"
                                    disabled>
                                X
                            </button>
                        </div>

                    </div>

                </div>

                <button type="button" id="add-product"
                        class="btn btn-outline-primary mb-3">
                    + Tambah Menu
                </button>

                <hr>

                {{-- Notes --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan Pesanan</label>

                    <textarea name="notes"
                              class="form-control"
                              rows="3"
                              placeholder="Contoh: Kurangi gula, tanpa es...">{{ old('notes') }}</textarea>
                </div>

                {{-- Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Periksa kembali data pesanan:</strong>

                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="d-flex justify-content-between mt-4">

                    <a href="{{ route('orders.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Pesanan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

{{-- JavaScript tambah dan hapus menu --}}
<script>
    let productIndex = 1;

    document.getElementById('add-product').addEventListener('click', function () {

        const container = document.getElementById('product-container');

        const firstRow = container.querySelector('.product-row');

        const newRow = firstRow.cloneNode(true);

        // Reset pilihan produk
        newRow.querySelector('.product-select').value = '';

        // Reset jumlah
        newRow.querySelector('.quantity-input').value = 1;

        // Ubah index input supaya tidak bentrok
        newRow.querySelector('.product-select').name =
            'items[' + productIndex + '][product_id]';

        newRow.querySelector('.quantity-input').name =
            'items[' + productIndex + '][quantity]';

        // Aktifkan tombol hapus
        newRow.querySelector('.remove-row').disabled = false;

        container.appendChild(newRow);

        productIndex++;
    });

    document.getElementById('product-container').addEventListener('click', function (event) {

        if (event.target.classList.contains('remove-row')) {

            event.target.closest('.product-row').remove();

        }

    });
</script>
@endsection
