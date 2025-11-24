<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index() {
        $data = [
            'title'     => 'Data Transaction',
        ];

        return view('admin.transaction.index', $data);
    }
}
