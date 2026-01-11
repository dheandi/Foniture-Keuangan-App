@extends('layouts.app')

@section('content')
    <h4>Edit Produk</h4>
    <h3 class="mb-3">Edit Pemasukan</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Produk</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $product->name) }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Harga Modal</label>
                    <input type="text" id="cost_price" name="cost_price"
                        class="form-control @error('cost_price') is-invalid @enderror"
                        value="{{ old('cost_price', number_format($product->cost_price, 0, ',', '.')) }}">
                    @error('cost_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Harga Jual</label>
                    <input type="text" id="sell_price" name="sell_price"
                        class="form-control @error('sell_price') is-invalid @enderror"
                        value="{{ old('sell_price', number_format($product->sell_price, 0, ',', '.')) }}">
                    @error('sell_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-success">Update</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function formatRupiah(input) {
            let value = input.value.replace(/\D/g, '');
            input.value = new Intl.NumberFormat('id-ID').format(value);
        }

        document.getElementById('cost_price').addEventListener('input', function() {
            formatRupiah(this);
        });

        document.getElementById('sell_price').addEventListener('input', function() {
            formatRupiah(this);
        });
    </script>
@endpush
