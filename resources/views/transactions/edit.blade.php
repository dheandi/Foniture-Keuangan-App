@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h4>Edit Transaksi</h4>

        <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label>Tanggal</label>
                            <input type="date" name="date" class="form-control"
                                value="{{ $transaction->date->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label>Nama Pelanggan</label>
                            <input type="text" name="customer_name" class="form-control"
                                value="{{ $transaction->customer_name }}">
                        </div>
                        <div class="col-md-4">
                            <label>Expense</label>
                            <input type="number" name="expense" class="form-control" value="{{ $transaction->expense }}">
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <div class="card shadow-sm">
                <div class="card-body">
                    <table class="table table-bordered" id="itemsTable">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th width="120">Qty</th>
                                <th width="150">Harga</th>
                                <th width="150">Total</th>
                                <th width="50"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaction->items as $i => $item)
                                <tr>
                                    <td>
                                        <select name="items[{{ $i }}][product_id]"
                                            class="form-control product-select" required>
                                            @foreach ($products as $product)
                                                <option value="{{ $product->id }}" data-price="{{ $product->price_sell }}"
                                                    {{ $product->id == $item->product_id ? 'selected' : '' }}>
                                                    {{ $product->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="items[{{ $i }}][qty]"
                                            class="form-control qty" value="{{ $item->qty }}" min="1">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control price" value="{{ $item->price_sell }}"
                                            readonly>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control total" value="{{ $item->total }}"
                                            readonly>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-danger btn-sm remove-row">x</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <button type="button" class="btn btn-secondary mb-3 mt-3" id="addRow">
                + Tambah Barang
            </button>

            <div class="mb-3">
                <label>Catatan</label>
                <textarea name="note" class="form-control">{{ $transaction->note }}</textarea>
            </div>

            <button class="btn btn-primary">Update Transaksi</button>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            let index = {{ count($transaction->items) }};

            function calculate(row) {
                let price = row.find('.product-select option:selected').data('price') || 0;
                let qty = row.find('.qty').val() || 0;

                row.find('.price').val(price);
                row.find('.total').val(price * qty);
            }

            $(document).on('change keyup', '.product-select, .qty', function() {
                calculate($(this).closest('tr'));
            });

            $('#addRow').on('click', function() {
                let row = `
        <tr>
            <td>
                <select name="items[${index}][product_id]"
                        class="form-control product-select" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}"
                            data-price="{{ $product->price_sell }}">
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" name="items[${index}][qty]"
                       class="form-control qty" value="1" min="1">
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
