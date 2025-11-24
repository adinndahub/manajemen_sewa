<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BillController extends Controller
{
    public function index() {
        $data = [
            'title'     => 'Data Bills',
        ];

        return view('admin.bills.index', $data);
    }
}
