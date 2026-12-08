<?php

namespace App\Http\Controllers;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Http\Requests\ServiceRequest; 

class ServiceController extends Controller
{
      public function index(){

        return view("services.index");
    }
    public function create(){
        
        return view("services.create");
    }
    public function store(ServiceRequest $request){
        Service::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'duration_day' => $request->duration_day,
            'order_date' => $request->order_date,
            'status' => $request->status
        ]);
        return redirect()->route("services");
    }
    public function show($id){
        $service = Service::findOrFail($id);
        return view ('services.show', ['service' => $service]);
        //services.show awalnya Services.show
    }
        public function edit($id){
        $service = Service::findOrFail($id);
        return view ('services.edit', ['service' => $service]);
    }
    public function update(ServiceRequest $request, $id){
            $validated = $request ->validated();
            $service = Service::findOrFail($id);
            $service->update([
                'description' => $request->description,
                'price' => $request->price,
                'duration_day' => $request->duration_day,
                'order_date' => $request->order_date,
                'status' => $request->status
                /*'name' => $request->name,
                'stock' => $request->stock,
                'price' => $request->price,*/
            ]);
        return redirect()->route("services");
    }    
    public function destroy($id){
    $service = Service::findOrFail($id);
    $service->delete();
            return redirect()->route("services")->with('success, "Data Service Berhasil dihapus.');
    }
}


