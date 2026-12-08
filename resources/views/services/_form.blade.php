
<div class="mb-3">
    <label for="name" class="form-label">Customer Name</label>
    <input type="text" class="form-control" id="name" value="{{ old('name', $service->name ?? '') }}" name="name" placeholder="Contoh : Rudy Setiawan">
</div>
@error('name')
<div class="alert alert-danger">
    {{ $message }}
</div>
@enderror

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi</label>
    <input type="text" class="form-control" id="description" value="{{ old('description', $service->description  ?? '') }}" name="description" placeholder="contoh : UI UX Design">
</div>
@error('description')
<div class="alert alert-danger">
    {{ $message }}
</div>
@enderror

<div class="mb-3">
    <label for="price" class="form-label">Harga</label>
    <input type="text" class="form-control" id="price" value="{{ old('price', $service->price  ?? '') }}" name="price" placeholder="contoh : Rp.300.000">
</div>
@error('price')
<div class="alert alert-danger">
    {{ $message }}
</div>
@enderror

<div class="mb-3">
    <label for="duration_days" class="form-label">Durasi</label>
    <input type="numbert" class="form-control" id="duration_days" value="{{ old('duration_days', $service->duration_days  ?? '') }}" name="duration_days" placeholder="contoh : 7">
</div>
@error('duration_day')
<div class="alert alert-danger"> 
    {{ $message }} 
</div>
@enderror

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select type="status" class="form-control" id="status" name="status" placeholder="Active">
        {{ old('status', $service->status  ?? '') }}
        <option value="">Pilih Status</option>
        @foreach(['active', 'inactive'] as $status)
            <option value="{{ $status }}"
            {{ old('status', $service->status ?? "active") == $status ? 'selected' : '' }}>
            {{ $status }}    
        </option>
        @endforeach
        
</select>
</div>
@error('status')
<div class="alert alert-danger"> 
    {{ $message }} 
</div>
@enderror

<div class="mb-3 d-flex justify-content-end">
    <button type="submit" class="btn btn_primary">{{ $buttontext }}</button>
</div>
