<?php

namespace App\Http\Controllers\Department;

use App\Models\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class TouristAttractionAdminController extends Controller
{
    public function index()
    {
        $touristAttraction = Admin::with(['touristAttractions', 'electronicTickets'])->get();
        return view('department.tourist_attraction_admin', compact('touristAttraction'));
    }

}
