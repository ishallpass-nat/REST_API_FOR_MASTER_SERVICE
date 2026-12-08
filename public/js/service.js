const API_URL = '/api/services';
const REGION_API = 'https://wilayah-id-api.dhanypedia.com/api/v1';

let currentPage = 1;
let currentSearch = '';

const serviceTable = document.getElementById("serviceTable");
const pagination = document.getElementById("pagination");
const searchInput = document.getElementById("searchService");
const alertMessage = document.getElementById("alertMessage");

const provinceSelect = document.getElementById("province");
const regencySelect = document.getElementById("regency");
const districtSelect = document.getElementById("district");

const provinceName = document.getElementById("province_name");
const regencyName = document.getElementById("regency_name");
const districtName = document.getElementById("district_name");

const csrfToken = document
    .querySelector('meta[name="csrf-token"]')
    .getAttribute('content');

let serviceModal = null;

document.addEventListener('DOMContentLoaded', function(){
    serviceModal = new bootstrap.Modal(
        document.getElementById('serviceModal')
    );
    loadServices();
    loadProvinces();
});

let searchTimeout;

searchInput.addEventListener("input", function(){
    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() =>{
        currentSearch = this.value;
        loadServices(1);
    }, 500);
});

function openCreateModal(){
    document.getElementById("serviceForm").reset();
    document.getElementById("serviceid").value = '';

    document.getElementById('modalTitle').textContent = 'Tambah Service';

    clearErrors();

    serviceModal.show();
}
async function loadServices(page = 1){
    currentPage = page;

    serviceTable.textContent = 'Loading data...';

    const params = new URLSearchParams({
        page:currentPage,
        searchService:currentSearch
    });

    try{
        const response = await fetch(`${API_URL}?${params}`,{
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        });
        if(!response.ok){
            throw new Error("Gagal mengambil data Service");
        }

        const result = await response.json();

        const services = result.data.data;
        const paginationData = result.data;

        renderServices(services, paginationData);
        renderPagination(paginationData);

    } catch (error){
        serviceTable.textContent = '';

        const row = document.createElement('tr');
        const cell = document.createElement('td');

        cell.colSpan = 5;
        cell.className = 'text-center text-danger';
        cell.textContent = error.message;

        row.appendChild(cell);
        serviceTable.appendChild(row);
    }
}

function renderServices(services, paginationData){
    serviceTable.textContent = '';

    if(services.length === 0){
        const row = document.createElement('tr');
        const cell = document.createElement('td');

        cell.colSpan = 5;
        cell.className = 'text-center';
        cell.textContent = 'Data Service tidak ditemukan';

        row.appendChild(cell);
        serviceTable.appendChild(row);

        return;
    }

    services.forEach((service, index) => {
        const row = document.createElement('tr');

        const number = index + 1;

        const numberCell = document.createElement('td');
        numberCell.textContent = number;

        const nameCell = document.createElement('td');
        nameCell.textContent = service.name;

        const descriptionCell = document.createElement('td');
        descriptionCell.textContent = service.description;

        const priceCell = document.createElement('td');
        priceCell.textContent = service.price;

        const duration_daysCell = document.createElement('td');
        duration_daysCell.textContent = service.duration_days;

        const statusCell = document.createElement('td');
        statusCell.textContent = service.status;

        const actionCell = document.createElement('td');

        const detailButton = document.createElement('button');
        detailButton.className = 'btn btn-sm btn-primary me-1';
        detailButton.textContent = 'Detail';
        detailButton.addEventListener('click', () => {
            showService(service.id);
        });

        actionCell.appendChild(detailButton);

        const editButton = document.createElement('button');
        editButton.className = 'btn btn-sm btn-primary me-1';
        editButton.textContent = 'Edit';
        editButton.addEventListener('click', () => {
            editService(service.id);
        });

        actionCell.appendChild(editButton);

        const deleteButton = document.createElement('button');
        deleteButton.className = 'btn btn-sm btn-primary me-1';
        deleteButton.textContent = 'Delete';
        deleteButton.addEventListener('click', () => {
            deleteService(service.id);
        });

        actionCell.appendChild(deleteButton);

        row.append(
            numberCell,
            nameCell,
            descriptionCell,
            priceCell,
            duration_daysCell,
            statusCell,
            actionCell
        );

        serviceTable.appendChild(row);
    });
}

function renderPagination(paginationData){

}

async function showService(id){
    try{
        const response = await fetch (`${API_URL}/${id}`, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        });

        if(!response.ok){
            throw new Error("Service Tidak DItemukan");
        }

        const result = await response.json();

        const service = result.data;

        alert(
        'Service name:' + service.name +
        '\ndescription:' + service.description +
        '\nprice:' + service.price +
        '\nduration_days:' + service.duration_days +
        '\nstatus:' + service.status 
        );
    }catch (error){
        showAlert(error.message, 'danger');
    }
}

async function saveService(){
    clearErrors();

    const id = document.getElementById('serviceid').value;

    const payload = {
        name: document.getElementById("name").value,
        description: document.getElementById("description").value,
        price: document.getElementById("price").value,
        duration_days: document.getElementById("duration_days").value,
        status: document.getElementById("status").value,
    }

    const method = id ? 'PATCH' : 'POST';

    const url = id ? `${API_URL}/${id}` : API_URL;

    try{

        const response = await  fetch(url, {
            method: method,
            headers:{
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json();

        if(!response.ok){
            if(response.status === 422){
                //alert('test');
                showValidationErrors(result.errors);
                return;
            }

            throw new Error(
                result.message || "Gagal menyimpan data service"
            );
        }

        serviceModal.hide();
        
        showAlert(result.message, 'success');
        
        loadServices(currentPage);
    } catch (error) {
        showAlert(error.message, 'danger');
    } 
}
function clearErrors(){
        document.getElementById("nameError").textContent = '';
        document.getElementById("descriptionError").textContent = '';
        document.getElementById("priceError").textContent = '';
        document.getElementById("duration_daysError").textContent = '';
        document.getElementById("statusError").textContent = '';

    }
    function showValidationErrors(errors){
        //alert('test');
        Object.keys(errors).forEach(field => {
            const errorElement = document.getElementById(field + 'Error');
            if(errorElement){
            errorElement.textContent = errors[field][0];
            }    
        });
    }

    function showAlert(message, type){
        alertMessage.textContent = '';
        const alert = document.createElement('div');

        alert.className = `alert alert-$(type)`;
        alert.textContent = message;

        alertMessage.appendChild(alert)
    }

    async function editService(id){
        try{
            const response = await fetch(`${API_URL}/${id}`, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            });

            if(!response.ok){
                throw new Error("Gagal mengambil data service");
            }
            const result = await response.json();

            const service = result.data;

            document.getElementById("serviceid").value = service.id;
            document.getElementById("name").value = service.name;
            document.getElementById("description").value = service.description;
            document.getElementById("price").value = service.price;
            document.getElementById("duration_days").value = service.duration_days;
            document.getElementById("status").value = service.status;

            document.getElementById("modalTitle").textContent = "Edit Service";
            clearErrors();
            serviceModal.show();

        }catch(error){
            showAlert(error.message, 'danger');
        }
    }

    // async function deleteService(id){
    //     const confirmation = confirm("Apakah anda yakin menghapus data ini?");

    //     if(!confirmation){
    //         return;
    //     }
    //     try{
    //         const response = await fetch(`${API_URL}/${id}`,{
    //             method: 'DELETE',
    //             headers:{
    //                 'Accept': 'application/json'
    //             }
    //         });
    //         if(!response.ok){
    //             throw Error("Gagal menghapus data service");
    //         }
    //         showAlert('Service berhasil diapus', 'success');
    //         loadServices(currentPage);

    //     }catch(error){
    //         showAlert(error.message, 'danger');
    //     }
    // }

    async function deleteService(id) {
    const confirmation = confirm('Apakah anda yakin menghapus data ini?');
    if (!confirmation) 
        return;

    try {
        const response = await fetch(`${API_URL}/${id}`, {
            method: 'DELETE',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        if (!response.ok) {
            const result = await response.json();
            throw new Error(result.message || 'Gagal menghapus data service');
        }

        showAlert('Service berhasil dihapus', 'success');
        loadServices(currentPage);
    } catch (error) {
        showAlert(error.message, 'danger');
    }
}

    /*async function fetchRegions(endpoint){
        const response = await fetch(
            `${REGION_API}${endpoint}`,
            {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                }
            }
        );
        if(!response.ok){
            throw new Error(`HTTP Error: ${response.status}`);
        }
        
        const result = await response.json();

        if(!result.is_success){
            throw new Error('Gagal mengambil Data Wilayah')
        }

        return result.data
    }*/

    async function fetchRegions(endpoint) {
    const response = await fetch(`${REGION_API}${endpoint}`);
    if (!response.ok) throw new Error(`HTTP Error: ${response.status}`);
    const result = await response.json();
    console.log(result);
    return result.data;
}

function populateDropdown(select, data, placeholder, codeField, nameField) {
    select.innerHTML = `<option value="">${placeholder}</option>`;
    data.forEach(item => {
        const option = document.createElement('option');
        option.value = item[codeField];
        option.textContent = item[nameField];
        select.appendChild(option);
    });
    select.disabled = false;
}

    /*function populateDropdown(select, data, placeholder){
        select.innerHTML = '';

        const defaultOption = document.createElement('option');
        
        defaultOption.value = '';
        defaultOption.textContent = placeholder;

        select.appendChild(defaultOption);

        data.forEach(item =>{
                const option = document.createElement('option');

                option.value = item.code;
                option.textContent = item.name;

                select.appendChild(option);
            });
            select.disabled = false;
    }*/

    function resetDropdown(select, placeholder){
        select.innerHTML = `<option value="">${placeholder}</option>`;
        
        select.disabled = true;
    }
    function getSelectedName(select){
        return select.selectedOptions[0]?.textContent || '';

    }

    // async function loadProvinces(){
    //     try{
    //         provinceSelect.disabled = true;

    //         const provinces = await fetchRegions(
    //             '/regions/provinces'
    //         );

    //           populateDropdown(
    //             provinceSelect,
    //             provinces,
    //             'Pilih Provinsi'
    //           );  
    //     }catch(error){
    //         console.error(error);

    //         provinceSelect.innerHTML = '<option value=""> Gagal memuat provinsi</option>';

    //     }
    // }

        async function loadProvinces() {
        try {
            const provinces = await fetchRegions('/regions/provinces');

            populateDropdown(
                provinceSelect,
                provinces,
                'Pilih Provinsi',
                'kode_prov',
                'nama_provinsi'
            );
        } catch (error) {
            console.error(error);
            provinceSelect.innerHTML = '<option value="">Gagal memuat provinsi</option>';
        }
    }

    // provinceSelect.addEventListener('change',async function(){
    //     const provinceCode = this.value;

    //     provinceName.value = getSelectedName(this);

    //     resetDropdown(regencySelect, 'Pilih Kabupaten/Kota');
    //     resetDropdown(districtSelect, 'Pilih Kecamatan');

    //     regencyName.value = '';
    //     districtName.value = '';
        
    //     if(!provinceCode) return;

    //     try{
    //         const regencies = await fetchRegions(
    //             `/regions/regencies?province_code=$(encodeURIComponent{provinceCode})`
    //         );

    //         populateDropdown(
    //             regencySelect,
    //             regencies,
    //             'Pilih Kabupaten/Kota'
    //         );
    //     }catch(error){
    //         console.error(error);
    //         alert("gagal memuat Kabupaten/Kota");
    //     }
    // });
        provinceSelect.addEventListener('change', async function () {
        const provinceCode = this.value;

        provinceName.value = getSelectedName(this);

        resetDropdown(regencySelect, 'Pilih Kabupaten/Kota');
        resetDropdown(districtSelect, 'Pilih Kecamatan');

        regencyName.value = '';
        districtName.value = '';

        if (!provinceCode) return;

        try {
            const regencies = await fetchRegions(
                `/regions/regencies?province_code=${encodeURIComponent(provinceCode)}`
            );

            populateDropdown(
                regencySelect,
                regencies,
                'Pilih Kabupaten/Kota',
                'kode_kab',
                'nama_kabupaten'
            );
        } catch (error) {
            console.error(error);
            alert('Gagal memuat Kabupaten/Kota');
        }
    });

    // regencySelect.addEventListener('change',async function(){
    //     const regencyCode = this.value;

    //     regencyName.value = getSelectedName(this);

    //     resetDropdown(districtSelect, 'Pilih Kecamatan');

    //     districtName.value = '';
        
    //     if(!regencyCode) return;

    //     try{
    //         const districts = await fetchRegions(
    //             `/regions/districts?regency_code=${encodeURIComponent(regencyCode)}`
    //         );

    //         populateDropdown(
    //             districtSelect,
    //             districts,
    //             'Pilih Kabupaten/Kota'
    //         );
    //     }catch(error){
    //         console.error(error);
    //         alert("gagal memuat kecamatan");
    //     }
    // });

        regencySelect.addEventListener('change', async function () {
        const regencyCode = this.value;

        regencyName.value = getSelectedName(this);

        resetDropdown(districtSelect, 'Pilih Kecamatan');
        districtName.value = '';

        if (!regencyCode) return;

        try {
            const districts = await fetchRegions(
                `/regions/districts?regency_code=${encodeURIComponent(regencyCode)}`
            );

            populateDropdown(
                districtSelect,
                districts,
                'Pilih Kecamatan',
                'kode_kec',
                'nama_kecamatan'
            );
        } catch (error) {
            console.error(error);
            alert('Gagal memuat kecamatan');
        }
    });

    // districtSelect.addEventListener('change', function(){
    //     districName.value = getSelectedName(this);
    // })
    districtSelect.addEventListener('change', function () {
        districtName.value = getSelectedName(this);
    });