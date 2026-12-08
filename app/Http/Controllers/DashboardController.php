<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
class DashboardController extends Controller

{
      public function index(){
        $customers = Customer::paginate(1);
        return view("customers.index", ["customers" => $customers]);
    }
}
