<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Renter;
use App\Models\Property;

class DashboardController extends Controller
{
    public function index() {

        $totalTenants = User::count();
        $totalRenters = Renter::Count();
        $totalProperty = Property::Count();

        $data = [
            "title"         => "Dashboard",
            "totalTenants"    => $totalTenants,
            "totalRenters" => $totalRenters,
            "totalProperty" => $totalProperty,
        ];

        return view('dashboard', $data);
    }
}
