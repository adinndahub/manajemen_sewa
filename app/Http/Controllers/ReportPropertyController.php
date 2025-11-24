<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportPropertyController extends Controller
{
    public function index() {
        $data = [
            'title'     => 'Report Property',
        ];

        return view('admin.report.report_property', $data);
    }
}
