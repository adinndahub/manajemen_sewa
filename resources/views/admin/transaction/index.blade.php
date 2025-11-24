@extends('layouts/app') 

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        Daftar Transactions
    </h1>

<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-end">
            <a href="#" class="btn btn-sm btn-primary">
                <i class="fas fa-plus mr-2"></i>
                Add Transaction
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>No</th>
                        <th>Bill ID</th>
                        <th>Midtrans Response</th>
                        <th>Status</th>
                        <th>Paid At</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    {{-- Data Manual 1 --}}
                    <tr>
                        <td class="text-center">1</td>
                        <td>#101</td>
                        <td>
                            {"order_id":"INV-2025-001","gross_amount":"2500000","transaction_status":"settlement"}
                        </td>
                        <td class="text-center">
                            <span class="badge badge-success">Settled</span>
                        </td>
                        <td>2025-12-11 14:22</td>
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

                    {{-- Data Manual 2 --}}
                    <tr>
                        <td class="text-center">2</td>
                        <td>#102</td>
                        <td>
                            {"order_id":"INV-2025-002","gross_amount":"3000000","transaction_status":"pending"}
                        </td>
                        <td class="text-center">
                            <span class="badge badge-warning">Pending</span>
                        </td>
                        <td>-</td>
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

                    {{-- Data Manual 3 --}}
                    <tr>
                        <td class="text-center">3</td>
                        <td>#103</td>
                        <td>
                            {"order_id":"INV-2025-003","gross_amount":"1800000","transaction_status":"expire"}
                        </td>
                        <td class="text-center">
                            <span class="badge badge-danger">Expired</span>
                        </td>
                        <td>-</td>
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
