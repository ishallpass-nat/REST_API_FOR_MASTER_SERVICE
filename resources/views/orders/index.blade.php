@extends("layouts.admin")
@section("content")
<div class="row mt-5">
    <div class="col-lg-12 d-flex justify-content-end">
        @can('manage-orders')
        <a href="{{ route('orders.create') }}" class="btn btn-primary"> Tambah Order </a>
        @endcan
    </div>
</div>
<div class="row">
    <div class="row">
        <col class="col-lg-12">
        <form action="{{ route('orders') }}" method="GET" class="mb-4">
            <div class="row g-2">
                <div class="col-md-5">
                    <input type="text" name="search" id="search" class="form-control" placeholder="Cari Nama Customer" value="{{ $search ?? ''}}" >
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach($status_data as $data)
                            <option value="{{ $data }}" {{ ($status ?? '') === $data ? 'selected' : ''}}>{{ $data }}</option>
                        @endforeach
                        </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        Cari
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('orders')}}" class="btn btn-secondary w-100">
                    reset
                    </a>
                </div>
            </div>
        </form>
    </div>
    <div class="row mt-2">
        <div class="col md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Total Order</h6>
                    <h3>
                        {{ number_format($totalOrders, 0, ',', '.') }}
                    </h3>
                    <small class="text-muted">
                        Jumlah Order sesuai Filter aktif
                    </small>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Total Transaksi</h6>
                    <h3>
                        {{ number_format($totalAmount, 0, ',', '.') }}
                    </h3>
                    <small class="text-muted">
                        Total Transaksi Order
                    </small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <h1>Order Data</h1>                
        @if(session('success'))
                <div class="alert alert-success">{{session('success')}}</div>
                @endif
            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Order Number</th>
                    <th scope="col">Customer Name</th>
                    <th scope="col">Customer Email</th>
                    <th scope="col">Order Date</th>
                    <th scope="col">Total</th>
                    <th scope="col">Status</th>
                    <th scope="col">Action</th>
                    </tr>
                </thead>
                    <tbody>
                        @php  $no = 1; @endphp
                        @foreach($orders as $order)
                        <tr>
                            <td>{{ $no }}</td>
                            <td>{{ $order["order_number"]}}</td>
                            <td>{{ $order['customer']["name"]}}</td>
                            <td>{{ $order['customer']["email"]}}</td>
                            <td>{{ $order["order_date"]}}</td>
                            <td>{{ $order["total"]}}</td>
                            <td>{{ $order["status"]}}</td>
                            <td>
                                
                                @can('approve-order', $order)
                                <form action="{{ route('orders.approve', $order['id']) }}" method="POST" 
                                    style="display:inline;"
                                    onsubmit="return confirm('Apakah anda yakin akan menerima data ini?')"> 
                                    @csrf
                                    <button type="submit" class="btn btn-danger">Approve</button>
                                </form>
                                @endcan

                                @can('view-orders')
                                <a href="{{ route('orders.show', $order['id']) }}" class="btn btn-primary">View Detail</a>
                                @endcan
                                @can('manage-orders')
                                <a href="{{ route('orders.edit', $order['id']) }}" class="btn btn-primary">Edit Data</a>
                                @endcan
                                
                                @can('delete-orders')
                                <form action="{{ route('orders.delete', $order['id']) }}" method="POST" 
                                    style="display:inline;"
                                    onsubmit="return confirm('Apakah anda yakin akan menghapus data ini?')"> 
                                    @csrf
                                    @method('DELETE')
                                <button type="submit" class="btn btn-danger"> Delete </button>
                        </form>
                        @endcan
                        </td>
                        </tr>
                        @php $no++; @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>
<div class="row">
    <div col-lg-12>
        {{ $orders->links() }}
    </div> 
</div>

@endsection