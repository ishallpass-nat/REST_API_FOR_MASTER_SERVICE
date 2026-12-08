<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request){
        
        $query = Customer::query();

        if($request->filled('searchCustomer')){

            $search = $request->searchCustomer;

            $query->where(function ($q) use ($search){
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('city', 'like', "%{$search}%");
            });
        }
        $customers = $query->latest()->paginate(10);

        return response()->json([
            'message' => 'Customers retrieved succesfully',
            'data' => $customers
        ], 200);
    }
    public function show(Customer $customer){
         return response()->json([
            'message' => 'Customers retrieved succesfully',
            'data' => $customer
        ], 200); 
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email'  => 'required|email|unique:customers,email',
            'city' => 'required|string|max:150',
        ]);

        $customer = Customer::create($validated);

        return response()->json([
            'message' => 'Customers created succesfully',
            'data' => $customer
        ], 201); 
    }

  /*  public function update(Request $request, Customer $customer){
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email'  => 'sometimes|email',
            'city' => 'sometimes|string|max:150',
        ]);

        $customer->update($validated);

        return response()->json([
            'message' => 'Customers update succesfully',
            'data' => $customer
        ], 200); 
    }*/

        public function update(Request $request, Customer $customer)
    {
    $validated = $request->validate([
        'name' => 'sometimes|required|string|max:255',

        'email' => [
            'sometimes',
            'required',
            'email',
            Rule::unique('customers', 'email')->ignore($customer->id),
        ],

        'city' => 'sometimes|required|string|max:150',
    ]);

    $customer->update($validated);

    return response()->json([
        'message' => 'Customers updated successfully',
        'data' => $customer
    ], 200);
}



    public function destroy(Customer $customer){
        $customer->delete();
        return response()->noContent();
    }
}