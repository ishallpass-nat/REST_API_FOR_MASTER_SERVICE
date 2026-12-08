<?php 
namespace App\Services;

use App\Models\Order;
use App\Models\CUstomer;
use App\Models\OrderLog;
use Illuminate\Support\facades\DB;

class OrderService{
  public function createOrder(Customer $customer, array $data):Order{
    return DB::transaction(function() use($customer, $data){
        
        $data['status'] = Order::requiresApproval(
            (float) $data['total']
        ) ? 'pending' : 'approved';

        $data['approved_by'] = null;
        $data['approved_at'] = null;
        $order = $customer->orders()->create($data);

        OrderLog::create([
                'order_id' => $order->id,
                'activity' => 'New Order Created',
                'Performed_by' => auth()->id(),
        ]);
        
        return $order;
    });
}

    public function approveOrder(Order $order, int $approvedBy){
        $order->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
        ]);

        return $order;
    }
}
?>