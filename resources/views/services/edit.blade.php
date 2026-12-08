@extends("layouts.admin")
@section("content")
<div class="row mt-5">
    <div class="col-lg-12 d-flex justify-content-end">
        <a href="{{ route('services') }}" class="btn btn-primary"> Back </a>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <h1>Input Service Data</h1>
            <form action="{{ route('services.update', $service->id) }}" method="POST">
                @csrf
                @method("PUT")
                @include('services._form', [
                    'buttontext' => 'Update Service Data',
                    'service' => $service
                ])
            </form>
            </div>

@endsection