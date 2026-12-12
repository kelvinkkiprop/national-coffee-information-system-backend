<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Add
use App\Models\User;
use App\Models\Main\Farmer;
use App\Models\Main\CoffeePlot;
use App\Models\Main\CoffeeDelivery;

class HomeController extends Controller
{
    /**
     * Index
     */
    public function index()
    {
        $data = [
            'total_farmers' => Farmer::count(),
            'total_plots' => CoffeePlot::count(),
            'total_dealers' => User::where('role_id',10)->count()
        ];
        $response = [
            'status' => 'success',
            'message' => 'Data retrieved successfully',
            'data' => $data
        ];
        return response($response, 201);
    }

}
