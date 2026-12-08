@extends("layouts.admin")
@section("content")   
    <div class="row mt-5">
        <div class="col-lg-12 d-flex justify-content-end">
            @can('manage-services')
                <button class="btn btn-primary" onclick="openCreateModal()">
                    Tambah Service
                </button>
            @endcan
            
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <h1>Service Data</h1>

            <div class="mb-3">
                <input type="text" name="searchService" id="searchService" class="form-control" placeholder="Cari service...">
            </div>

            <div id="alertMessage" class="alert alert-success d-none"></div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col">Description</th>
                            <th scope="col">Price</th>
                            <th scope="col">Duration Day</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody id="serviceTable"> 
                    </tbody>
                </table>   
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
           <div id="pagination" class="d-flex justify-content-between align-items-center">

           </div>
        </div>
    </div>

    <div class="modal fade" id="serviceModal" tabindex="1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">

                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="serviceForm">
                    <input type="hidden" name="serviceid" id="serviceid">
                        <div class="mb-3">
                            <label for="name" class="form-label"> Service Name</label>
                            <input type="text" name="name" id="name" class="form-control">
                            <div class="text-danger small" id="nameError"></div>
                        </div> 
                        <div class="mb-3">
                            <label for="description" class="form-label"> Service description</label>
                            <input type="text" name="description" id="description" class="form-control">
                            <div class="text-danger small" id="descriptionError"></div>
                        </div> 
                        <div class="mb-3">
                            <label for="price" class="form-label"> Service Price</label>
                            <input type="text" name="price" id="price" class="form-control">
                            <div class="text-danger small" id="priceError"></div>
                        </div> 
                        <div class="mb-3">
                            <label for="duration_days" class="form-label"> Service Duration</label>
                            <input type="text" name="duration_days" id="duration_days" class="form-control">
                            <div class="text-danger small" id="duration_daysError"></div>
                        </div> 
                        <!-- <div class="mb-3">
                            <label for="status" class="form-label"> Service Status</label>
                            <input type="" name="status" id="status" class="form-control">
                            <div class="text-danger small" id="statusError"></div>
                        </div>  -->
                        <div class="mb-3">
                            <label for="status" class="form-label">Service Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                            <div class="text-danger small" id="statusError"></div>
                        </div>
                        <div class="mb-3">
                        <label for="province" class="form-label">Provinsi</label>
                        <select id="province" class="form-select">
                            <option value="">Pilih Provinsi</option>
                        </select>
                        <input type="hidden" name="province_name" id="province_name">
                    </div>

                    <div class="mb-3">
                        <label for="regency" class="form-label">Kabupaten/Kota</label>
                        <select id="regency" class="form-select">
                            <option value="">Pilih Kabupaten/Kota</option>
                        </select>
                        <input type="hidden" name="regency_name" id="regency_name">
                    </div>

                    <div class="mb-3">
                        <label for="district" class="form-label">Kecamatan</label>
                        <select id="district" class="form-select">
                            <option value="">Pilih Kecamatan</option>
                        </select>
                        <input type="hidden" name="district_name" id="district_name">
                    </div>
                        </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="saveService()">Save</button>
                </div>
            </div>
        </div>

    </div>
@endsection
@section('scripts')
    <script src="{{ asset('js/service.js') }}"></script>
@endsection