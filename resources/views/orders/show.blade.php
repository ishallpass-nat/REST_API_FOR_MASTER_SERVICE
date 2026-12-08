@extends("layouts.admin")
@section("content")
<div class="row mt-5">
    <div class="col-lg-12 d-flex justify-content-end">
        <a href="{{ route('orders') }}" class="btn btn-primary"> Back </a>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <h1>Detail Order Data</h1>
                <div class="mb-3 d-flex">
                    <label class="form-label">Order Name :</label>
                    <div>{{$order->customer_id}}</div>
                </div>
                <div class="mb-3 d-flex">
                    <label class="form-label">Order Number :</label>
                    <div>{{$order->order_number}}</div>
                </div>              
                <div class="mb-3 d-flex">
                    <label class="form-label">Order Date :</label>
                    <div>{{$order->order_date}}</div>
                </div>
                <div class="mb-3 d-flex">
                    <label class="form-label">Service</label>
                    <div>{{$order->total}}</div>
                </div>  
                <div class="mb-3 d-flex">
                    <label class="form-label">Total :</label>
                    <div>{{$order->total}}</div>
                </div>   
                <div class="mb-3 d-flex">
                    <label class="form-label">Status :</label>
                    <div>{{$order->status}}</div>
                </div>                
            </form>
            </div>

@endsection
 
     