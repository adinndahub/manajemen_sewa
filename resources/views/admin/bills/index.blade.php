@extends('layouts/app') 

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        Daftar Tagihan
    </h1>

<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-end">
            <a href="#" class="btn btn-sm btn-primary">
                <i class="fas fa-plus mr-2"></i>
                Add Bill
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>No</th>
                        <th>Tenant</th>
                        <th>Renter</th>
                        <th>Property</th>
                        <th>Amount</th>
                        <th>Due Date</th>
                        <th>Payment Link</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    {{-- Baris Data Manual --}}
                    <tr>
                        <td class="text-center">1</td>
                        <td>Tenant A</td>
                        <td>Renter 1</td>
                        <td>Unit 101</td>
                        <td>Rp 2.500.000</td>
                        <td>2025-12-10</td>
                        <td>
                            <a href="https://midtrans.com/pay/123" target="_blank">
                                https://midtrans.com/pay/123
                            </a>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-warning">Pending</span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-center">2</td>
                        <td>Tenant B</td>
                        <td>Renter 2</td>
                        <td>Unit 202</td>
                        <td>Rp 3.000.000</td>
                        <td>2025-12-15</td>
                        <td>
                            <a href="https://midtrans.com/pay/456" target="_blank">
                                https://midtrans.com/pay/456
                            </a>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-success">Paid</span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="text-center">3</td>
                        <td>Tenant C</td>
                        <td>Renter 3</td>
                        <td>Unit 305</td>
                        <td>Rp 1.800.000</td>
                        <td>2025-12-20</td>
                        <td>
                            <a href="https://midtrans.com/pay/789" target="_blank">
                                https://midtrans.com/pay/789
                            </a>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-danger">Overdue</span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>

                </tbody>

            </table>
        </div>
    </div>
</div>
@endsection
