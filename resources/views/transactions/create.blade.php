@extends('layouts.app')

@section('title', 'New Transaction')

@section('styles')
<style>
    #product-list {
        max-height: 400px;
        overflow-y: auto;
    }
    .product-item {
        transition: all 0.2s;
        position: relative;
        z-index: 1;
    }
    .product-item:hover {
        background-color: #f8f9fa;
        transform: translateY(-2px);
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .cart-item {
        transition: all 0.2s;
    }
    .cart-item:hover {
        background-color: #f8f9fa;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Tambah Transaksi</h1>
        <div>
            <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali Ke Transaksi
            </a>
        </div>
    </div>

    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="row">
        <!-- Products Section -->
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Produk</h5>
                    <div class="input-group" style="width: 300px;">
                        <form action="{{ route('transactions.create') }}" method="GET" class="d-flex w-100">
                            <input type="text" class="form-control" name="search" placeholder="Mencari Produk...." value="{{ request('search') }}">
                            <button class="btn btn-light" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <!-- Daftar Produk -->
<div class="card-body" id="product-list">
    <div class="row">
        @if(count($products) > 0)
            @foreach($products as $product)
            <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                <div class="card product-item">
                    <div class="card-body text-center p-2">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid mb-2" style="height: 80px; object-fit: contain;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center mb-2" style="height: 80px;">
                                <i class="fas fa-box fa-2x text-secondary"></i>
                            </div>
                        @endif
                        <h6 class="card-title text-truncate">{{ $product->name }}</h6>
                        <p class="card-text text-primary mb-0">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <small class="text-muted">Stok: {{ $product->stock }}</small>

                        <form action="{{ route('transactions.add-product') }}" method="POST" class="mt-2">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-sm btn-primary w-100">
                                <i class="fas fa-cart-plus"></i> Tambah
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    @if(request('search'))
                        Produk dengan kata kunci "{{ request('search') }}" tidak ditemukan.
                    @else
                        Tidak ada produk yang tersedia.
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
</div>
</div>

<!-- Bagian Keranjang -->
<div class="col-md-4">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Transaksi Saat Ini</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="invoice_number" class="form-label">Nomor Faktur</label>
                <input type="text" class="form-control" id="invoice_number" value="{{ $invoice }}" readonly>
            </div>

            <div class="mb-3">
                <label for="cart-table" class="form-label">Item di Keranjang</label>
                <div class="table-responsive">
                    <table class="table table-sm" id="cart-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th width="70">Jumlah</th>
                                <th width="100">Subtotal</th>
                                <th width="30"></th>
                            </tr>
                        </thead>
                        <tbody id="cart-items">
                            @php
                                $cart = session('cart', []);
                                $total = 0;
                            @endphp

                            @forelse($cart as $index => $item)
                                @php $total += $item['subtotal']; @endphp
                                <tr class="cart-item">
                                    <td>
                                        <div>{{ $item['name'] }}</div>
                                        <small class="text-muted">Rp {{ number_format($item['price'], 0, ',', '.') }}</small>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center justify-content-center">
                                            <form action="{{ route('transactions.add-product') }}" method="POST" class="me-1">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                                <input type="hidden" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                            </form>
                                            <span class="mx-1"><strong>{{ $item['quantity'] }}</strong></span>
                                            <form action="{{ route('transactions.add-product') }}" method="POST" class="ms-1">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                                <input type="hidden" name="quantity" value="{{ min($item['stock'], $item['quantity'] + 1) }}">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" {{ $item['quantity'] >= $item['stock'] ? 'disabled' : '' }}>
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    <td>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('transactions.add-product') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                                            <input type="hidden" name="quantity" value="0">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr id="empty-cart">
                                    <td colspan="4" class="text-center">Keranjang kosong</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mb-3">
                <label for="total_price" class="form-label">Total</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" class="form-control" id="total_price" value="{{ $total }}" readonly>
                </div>
            </div>

            <form id="transaction-form" action="{{ route('transactions.store') }}" method="POST">
                @csrf
                <input type="hidden" name="invoice_number" value="{{ $invoice }}">
                <input type="hidden" name="total" value="{{ $total }}">

                <div class="mb-3">
                    <label for="paid_amount" class="form-label">Jumlah Bayar</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" class="form-control" id="paid_amount" name="cash" value="{{ $total }}" min="{{ $total }}" step="1000" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="note" class="form-label">Catatan</label>
                    <textarea class="form-control" id="note" name="note" rows="2"></textarea>
                </div>

                @foreach($cart as $index => $item)
                    <input type="hidden" name="products[{{ $index }}][id]" value="{{ $item['id'] }}">
                    <input type="hidden" name="products[{{ $index }}][quantity]" value="{{ $item['quantity'] }}">
                @endforeach

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success" id="submit-transaction" {{ count($cart) == 0 ? 'disabled' : '' }}>
                        <i class="fas fa-save"></i> Selesaikan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Hitung kembalian saat nilai pembayaran berubah
        const paidAmountInput = document.getElementById('paid_amount');
        const totalPriceInput = document.getElementById('total_price');
        const changeAmountInput = document.getElementById('change_amount');

        if (paidAmountInput) {
            paidAmountInput.addEventListener('input', function() {
                const total = parseFloat(totalPriceInput.value) || 0;
                const paid = parseFloat(paidAmountInput.value) || 0;
                const change = paid - total;

                changeAmountInput.value = change < 0 ? 0 : change;
            });
        }

        // Mencegah form quantity mengirimkan form induk
        document.querySelectorAll('.quantity-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.stopPropagation(); // Mencegah event submit menyebar ke form induk
            });
        });
    });
</script>
@endsection
