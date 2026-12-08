<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index(Request $request){
        
        $query = Service::query();

        if($request->filled('searchService')){

            $search = $request->searchService;

            $query->where(function ($q) use ($search){
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('price', 'like', "%{$search}%")
                ->orWhere('duration_days', 'like', "%{$search}%");
            });
        }
        $services = $query->latest()->paginate(10);

        return response()->json([
            'message' => 'Services retrieved succesfully',
            'data' => $services
        ], 200);
    }
    public function show(Service $service){
         return response()->json([
            'message' => 'Services retrieved succesfully',
            'data' => $service
        ], 200); 
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description'  => 'required|string',
            'price' => 'required|numeric',
            'duration_days' => 'required|integer',
            'status' => 'required|integer|max:150',

        ]);

        $service = Service::create($validated);

        return response()->json([
            'message' => 'Services created succesfully',
            'data' => $service
        ], 201); 
    }

    public function update(Request $request, Service $service){
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description'  => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'duration_days' => 'sometimes|integer|min:1',
            'status' => 'sometimes|string|max:150',
        ]);

        $service->update($validated);

        return response()->json([
            'message' => 'Services update succesfully',
            'data' => $service
        ], 200); 
    }



    public function destroy(Service $service){
        $service->delete();
        return response()->noContent();
    }
}