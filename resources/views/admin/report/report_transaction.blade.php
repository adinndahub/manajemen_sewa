@extends('layouts/app')

@section('content')

<h1 class="h3 mb-4 text-gray-800">
    Laporan Transaksi
</h1>

<div class="card shadow">
    <div class="card-header">
        <form class="row">
            <div class="col-md-3">
                <label>Periode Mulai</label>
                <input type="date" class="form-control">
            </div>
            <div class="col-md-3">
                <label>Periode Selesai</label>
                <input type="date" class="form-control">
            </div>
            <div class="col-md-3">
                <label>Status</label>
                <select class="form-control">
                    <option value="">Semua</option>
                    <option>Paid</option>
                    <option>Pending</option>
                    <option>Failed</option>
                </select>
            </div>
            <div class="col-md-3">
                <label>&nbsp;</label>
                <button class="btn btn-primary btn-block">Filter</button>
            </div>
        </form>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>No</th>
                        <th>ID Transaksi</th>
                        <th>ID Bill</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Tanggal Bayar</th>
                    </tr>
                </thead>

                <tbody>

                    {{-- Data Manual --}}
                    <tr>
                        <td class="text-center">1</td>
                        <td>TRX001</td>
                        <td>Bill #10</td>
                        <td>Rp 2.500.000</td>
                        <td>
                            <span class="badge badge-success">Paid</span>
                        </td>
                        <td>2025-12-10</td>
                    </tr>

                    <tr>
                        <td class="text-center">2</td>
                        <td>TRX002</td>
                        <td>Bill #11</td>
                        <td>Rp 3.000.000</td>
                        <td>
                            <span class="badge badge-warning">Pending</span>
                        </td>
                        <td>-</td>
                    </tr>

                    <tr>
                        <td class="text-center">3</td>
                        <td>TRX003</td>
                        <td>Bill #12</td>
                        <td>Rp 1.800.000</td>
                        <td>
                            <span class="badge badge-danger">Failed</span>
                        </td>
                        <td>-</td>
                    </tr>

                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection
