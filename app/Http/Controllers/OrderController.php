<?php

namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Http\Request;
use App\Http\Requests\OrderRequest;
use App\Services\OrderService;

class OrderController extends Controller
{
    
    public function index(Request $request){
        $filter = $request->validate([
            'search' =>['nullable', 'string', 'max:100'],
            'status' =>['nullable', 'string', 'max:100']
        ]);

        $search = $filter['search'] ?? null ;
        $status = $filter['status'] ?? null ;

        $query = Order::query();

        if($status){
            $query->where('status', $status);

        }
        if($search){
            $query->whereHas('customer', function($customerQuery) use ($search){
                $customerQuery->where('name', 'like', "%{$search}%");
            });
        }

        $totalOrders =(clone $query)->count();
        $totalAmount =(clone $query)->sum('total');

        $orders = (clone $query)
                ->with('customer')
                ->latest()
                ->paginate(10)
                ->withQueryString();

        $status_data = Order::Query()
            ->select('status')
            ->distinct()
            ->orderBy('status')
            ->pluck('status');
        
        
        return view("orders.index", compact(
            'orders',
            'search',
            'status',
            'status_data',
            'totalOrders',
            'totalAmount',
        ));
    }

    public function create(){
        $customers = Customer::orderBy('name')->get();
        $services = Service::orderBy('name')->get();
        return view("orders.create", compact('customers' ,'services'));

    }
    
    public function store(OrderRequest $request, OrderService $orderService){
        // kalo mau tambah transaksi
        //DB::Transaction
    
    $validated = $request ->validated();
        $customer = Customer::findOrFail($validated['customer_id']);
        unset($validated['customer_id']);
        $orderService->createOrder($customer, $validated);
        return redirect()->route('orders');
    }


    public function show($id){
        $order = Order::findOrFail($id);
        return view ('orders.show', ['order' => $order]);
    }
    public function edit($id){
        $order = Order::findOrFail($id);
        $customers = Customer::orderBy('name')->get();
        $services = Service::orderBy('name')->get();
        return view ('orders.edit', [
            'order' => $order,
             'customers' => $customers,
             'services'=>$services 
        ]);
    }
    public function update(OrderRequest $request, $id){
    $validated = $request ->validated();
        $order = Order::findOrFail($id);
        $order->update([
            'customer_id' => $request->customer_id,
            'order_number' => $request->order_number,
            'order_date' => $request->order_date,
            'total' => $request->total,
            'status' => $request->status,      
     
        ]);
        return redirect()->route("orders");
    }    
    public function approve(Order $order, OrderService $orderService){
        $orderService->approveOrder($order, auth()->id());
        return redirect()->route("orders")->with('success', "Order Berhasil diapprove");
    }
    public function destroy($id){
        $order = Order::findOrFail($id);
        $order->delete();
        return redirect()->route("orders")->with('success, "Order Berhasil dihapus.');
    }
    
}
