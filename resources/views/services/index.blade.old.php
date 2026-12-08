
@extends("layouts.admin")
@section("content")
<div class="row mt-5">
    <div class="col-lg-12 d-flex justify-content-end">
        <a href="{{ route('services.create') }}" class="btn btn-primary"> Tambah Produk </a>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <h1>Service Data</h1>
        @if(session('success'))
                <div class="alert alert-success">{{session('success')}}</div>
                @endif
            <table class="table">

                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Description</th>
                    <th scope="col">Price</th>
                    <th scope="col">Duration Day</th>
                    <th scope="col">Status</th>
                    </tr>
                </thead>
                    <tbody>
                        @php  $no = 1; @endphp
                        @foreach($services as $service)
                        <tr>
                            <td>{{ $no }}</td>
                            <td>{{ $service["name"]}}</td>
                            <td>{{ $service["description"]}}</td>
                            <td>{{ $service["price"]}}</td>
                            <td>{{ $service["duration_days"]}}</td>
                            <td>{{ $service["status"]}}</td>
                            <td>
                                <a href="{{ route('services.show', $service['id']) }}" class="btn btn-primary">View Detail</a>
                                <a href="{{ route('services.edit', $service['id']) }}" class="btn btn-primary">Edit Data</a>
                                <form action="{{ route('services.delete', $service['id']) }}" method="POST" 
                                    style="display:inline;"
                                    onsubmit="return confirm('Apakah anda yakin akan menghapus data ini?')"> 
                                    @csrf
                                    @method('DELETE')

                                <button type="submit" class="btn btn-danger"> Delete </button>
                        </form>
                        </td>
                        </tr>
                        @php $no++; @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>


    {{-- <div class="row">
    <div col-lg-12>
        {{ $customers->links() }}
    </div> 
</div> --}}

@endsection



{{-- <h1>Product Data</h1>
<table class="table">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Nama</th>
            <th scope="col">Harga</th>
            <th scope="col">Stock</th>
        </tr>
    </thead>
    <tbody>
        @php $no = 1; @endphp
        @foreach($services as $service) 
            <tr>
                <td>{{ $no }}</td>
                <td>{{ $service["product"] }}</td>
                <td>{{ $service["price"] }}</td>
                <td>{{ $service["stock"] }}</td>
            </tr>
                @php $no++; @endphp
        @endforeach
    </tbody>
    </table>
@endsection --}}
