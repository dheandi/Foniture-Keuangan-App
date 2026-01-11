@extends('layouts.app')

@section('content')
    <h4>Tambah Produk</h4>
    <div class="card shadow-sm">
        <div class="card-body">


            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Nama Produk</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Harga Modal</label>
                    <input type="text" id="cost_price" name="cost_price"
                        class="form-control @error('cost_price') is-invalid @enderror" value="{{ old('cost_price') }}">
                    @error('cost_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Harga Jual</label>
                    <input type="text" id="sell_price" name="sell_price"
                        class="form-control @error('sell_price') is-invalid @enderror" value="{{ old('sell_price') }}">
                    @error('sell_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-success">Simpan</button>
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
