@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h4>Tambah Transaksi Penjualan</h4>

        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label>Nama Pelanggan</label>
                            <input type="text" name="customer_name" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label>Ongkos Kirim / Bensin</label>
                            <input type="number" name="expense" class="form-control" value="0">
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <h5>Detail Barang</h5>

            <div class="card shadow-sm">
                <div class="card-body">
                    <table class="table table-bordered" id="itemsTable">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th width="100">Qty</th>
                                <th width="150">Harga</th>
                                <th width="150">Total</th>
                                <th width="50"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <select name="items[0][product_id]" class="form-control product-select" required>
                                        <option value="">-- Pilih Produk --</option>
                                        @foreach ($products as $product)
                                            <option value="{{ $product->id }}" data-price="{{ $product->sell_price }}">
                                                {{ $product->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                </td>
                                <td>
                                    <input type="number" name="items[0][qty]" class="form-control qty" value="1"
                                        min="1">
                                </td>
                                <td>
                                    <input type="text" class="form-control price" readonly>
                                </td>
                                <td>
                                    <input type="text" class="form-control total" readonly>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm remove-row">x</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <button type="button" class="btn btn-secondary mb-3 mt-3" id="addRow">
                + Tambah Barang
            </button>

            <div class="mb-3">
                <label>Catatan</label>
                <textarea name="note" class="form-control"></textarea>
            </div>

            <button class="btn btn-primary">Simpan Transaksi</button>
        </form>

    </div>


    </div>
@endsection

@push('scripts')
    <script>
        $(function() {

            let index = 1;

            function formatRupiah(angka) {
                return new Intl.NumberFormat('id-ID').format(angka);
            }

            function calculate(row) {
                let price = row.find('.product-select option:selected').data('price') || 0;
                let qty = parseInt(row.find('.qty').val()) || 0;

                row.find('.price').val(formatRupiah(price));
                row.find('.total').val(formatRupiah(price * qty));
            }

            $(document).on('change', '.product-select', function() {
                calculate($(this).closest('tr'));
            });

            $(document).on('keyup change', '.qty', function() {
                calculate($(this).closest('tr'));
            });

            $('#addRow').on('click', function() {
                let row = `
        <tr>
            <td>
                <select name="items[${index}][product_id]" class="form-control product-select" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}"
                                data-price="{{ $product->sell_price }}">
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" name="items[${index}][qty]" class="form-control qty" value="1" min="1">
            </td>
            <td>
                <input type="text" class="form-control price" readonly>
            </td>
            <td>
                <input type="text" class="form-control total" readonly>
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm remove-row">x</button>
            </td>
        </tr>`;

                $('#itemsTable tbody').append(row);
                index++;
            });

            $(document).on('click', '.remove-row', function() {
                $(this).closest('tr').remove();
            });

        });
    </script>
@endpush
