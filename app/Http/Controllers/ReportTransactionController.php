<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportTransactionController extends Controller
{
    public function index() {
        $data = [
            'title'     => 'Report Transaction',
        ];

        return view('admin.report.report_transaction', $data);
    }
}
