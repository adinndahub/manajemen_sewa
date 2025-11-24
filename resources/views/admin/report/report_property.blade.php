@extends('layouts/app')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Laporan Properti</h1>

<div class="card">
    <div class="card-header">
        <strong>Filter Laporan</strong>
    </div>

    <div class="card-body">
        <div class="row mb-3">

            <div class="col-md-4">
                <label>Tipe Properti</label>
                <select class="form-control">
                    <option value="">Semua</option>
                    <option value="apartment">Apartment</option>
                    <option value="house">House</option>
                    <option value="kost">Kost</option>
                </select>
            </div>

            <div class="col-md-4">
                <label>Periode Sewa</label>
                <select class="form-control">
                    <option value="">Semua</option>
                    <option value="monthly">Bulanan</option>
                    <option value="yearly">Tahunan</option>
                </select>
            </div>

            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-primary btn-block">Filter</button>
            </div>

        </div>

        <div class="table-responsive mt-3">
            <table class="table table-bordered table-hover">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>No</th>
                        <th>Nama Properti</th>
                        <th>Tipe</th>
                        <th>Alamat</th>
                        <th>Harga</th>
                        <th>Periode</th>
                    </tr>
                </thead>
                <tbody>

                    {{-- Data manual --}}
                    <tr>
                        <td class="text-center">1</td>
                        <td>Sakura Residence</td>
                        <td>Apartment</td>
                        <td>Jl. Merpati No. 18</td>
                        <td>Rp 3.500.000</td>
                        <td>Monthly</td>
                    </tr>

                    <tr>
                        <td class="text-center">2</td>
                        <td>Green Hills</td>
                        <td>House</td>
                        <td>Jl. Kebun Raya</td>
                        <td>Rp 25.000.000</td>
                        <td>Yearly</td>
                    </tr>

                    <tr>
                        <td class="text-center">3</td>
                        <td>Kost Melati</td>
                        <td>Kost</td>
                        <td>Jl. Anggrek No. 12</td>
                        <td>Rp 1.200.000</td>
                        <td>Monthly</td>
                    </tr>

                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
