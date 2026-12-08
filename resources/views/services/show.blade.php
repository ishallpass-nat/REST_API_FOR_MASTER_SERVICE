@extends("layouts.admin")
@section("content")
<div class="row mt-5">
    <div class="col-lg-12 d-flex justify-content-end">
        <a href="{{ route('services') }}" class="btn btn-primary"> Back </a>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <h1>Detail Service Data</h1>
                <div class="mb-3 d-flex">
                    <label class="form-label">Service Name</label>
                    <div>{{$service->name}}</div>
                </div>
                <div class="mb-3 d-flex">
                    <label class="form-label">Service Stock:</label>
                    <div>{{$service->stock}}</div>
                </div>              
                <div class="mb-3 d-flex">
                    <label class="form-label">Service Price:</label>
                    <div>{{$service->price}}</div>
                </div>

            </form>
            </div>

@endsection