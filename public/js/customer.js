const API_URL = '/api/customers';
const REGION_API = 'https://wilayah-id-api.dhanypedia.com/api/v1';

let currentPage = 1;
let currentSearch = '';

const customerTable = document.getElementById("customerTable");
const pagination = document.getElementById("pagination");
const searchInput = document.getElementById("searchCustomer");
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

let customerModal = null;

document.addEventListener('DOMContentLoaded', function(){
    customerModal = new bootstrap.Modal(
        document.getElementById('customerModal')
    );
    loadCustomers();
    loadProvinces();
});

let searchTimeout;

searchInput.addEventListener("input", function(){
    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() =>{
        currentSearch = this.value;
        loadCustomers(1);
    }, 500);
});

function openCreateModal(){
    document.getElementById("customerForm").reset();
    document.getElementById("customerId").value = '';

    document.getElementById('modalTitle').textContent = 'Tambah Customer';

    clearErrors();

    customerModal.show();
}
async function loadCustomers(page = 1){
    currentPage = page;

    customerTable.textContent = 'Loading data...';

    const params = new URLSearchParams({
        page:currentPage,
        searchCustomer:currentSearch
    });

    try{
        const response = await fetch(`${API_URL}?${params}`, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        });

        if(!response.ok){
            throw new Error("Gagal mengambil data Customer");
        }

        const result = await response.json();

        const customers = result.data.data;
        const paginationData = result.data;

        renderCustomers(customers, paginationData);
        renderPagination(paginationData);

    } catch (error){
        customerTable.textContent = '';

        const row = document.createElement('tr');
        const cell = document.createElement('td');

        cell.colSpan = 5;
        cell.className = 'text-center text-danger';
        cell.textContent = error.message;

        row.appendChild(cell);
        customerTable.appendChild(row);
    }
}

function renderCustomers(customers, paginationData){
    customerTable.textContent = '';

    if(customers.length === 0){
        const row = document.createElement('tr');
        const cell = document.createElement('td');

        cell.colSpan = 5;
        cell.className = 'text-center';
        cell.textContent = 'Data Customer tidak ditemukan';

        row.appendChild(cell);
        customerTable.appendChild(row);

        return;
    }

    customers.forEach((customer, index) => {
        const row = document.createElement('tr');

        const number = index + 1;

        const numberCell = document.createElement('td');
        numberCell.textContent = number;

        const nameCell = document.createElement('td');
        nameCell.textContent = customer.name;

        const emailCell = document.createElement('td');
        emailCell.textContent = customer.email;

        const cityCell = document.createElement('td');
        cityCell.textContent = customer.city;

        const actionCell = document.createElement('td');

        const detailButton = document.createElement('button');
        detailButton.className = 'btn btn-sm btn-primary me-1';
        detailButton.textContent = 'Detail';
        detailButton.addEventListener('click', () => {
            showCustomer(customer.id);
        });

        actionCell.appendChild(detailButton);

        const editButton = document.createElement('button');
        editButton.className = 'btn btn-sm btn-primary me-1';
        editButton.textContent = 'Edit';
        editButton.addEventListener('click', () => {
            editCustomer(customer.id);
        });

        actionCell.appendChild(editButton);

        const deleteButton = document.createElement('button');
        deleteButton.className = 'btn btn-sm btn-primary me-1';
        deleteButton.textContent = 'Delete';
        deleteButton.addEventListener('click', () => {
            deleteCustomer(customer.id);
        });

        actionCell.appendChild(deleteButton);

        row.append(
            numberCell,
            nameCell,
            emailCell,
            cityCell,
            actionCell
        );

        customerTable.appendChild(row);
    });
}

function renderPagination(paginationData){

}

async function showCustomer(id){
    try{
        const response = await fetch(`${API_URL}?${params}`, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        });

        if(!response.ok){
            throw new Error("Customer Tidak DItemukan");
        }

        const result = await response.json();

        const customer = result.data;

        alert(
        'Customer name:' + customer.name +
        '\nemail:' + customer.email +
        '\ncity:' + customer.city 
        );
    }catch (error){
        showAlert(error.message, 'danger');
    }
}

/*async function saveCustomer(){
    clearErrors();

    const id = document.getElementById('customerid').value;

    const payload = {
        name: document.getElementById("name").value,
        email: document.getElementById("email").value,
        city: document.getElementById("city").value,
    }

    const method = id ? 'PATCH' : 'POST';

    const url = id ? `${API_URL}/${id}` : API_URL;

    try{

        const response = await  fetch(url, {
            method: method,
            headers:{
                'Accept': 'application/json',
                'Content-Type': 'application/json'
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

            throw new Error(result.message || "Gagal menyimpan data customer");

        }
        customerModal.hide();
        
        showAlert(result.message, 'success');
        
        loadCustomers(currentPage);
    }catch (error) {
        showAlert(error.message, 'danger');

    }
    
}
*/
async function saveCustomer() {
    clearErrors();

    const id = document.getElementById('customerId').value;

    const payload = {
        name: document.getElementById("name").value,
        email: document.getElementById("email").value,
        city: document.getElementById("city").value,
    };

    const method = id ? 'PATCH' : 'POST';

    const url = id ? `${API_URL}/${id}` : API_URL;

    try {
        const response = await fetch(url, {
            method: method,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(payload)
        });

        const result = await response.json();

        if (!response.ok) {
            if (response.status === 422) {
                showValidationErrors(result.errors);
                return;
            }

            throw new Error(
                result.message || 'Gagal menyimpan data Customer'
            );
        }

        customerModal.hide();

        showAlert(result.message, 'success');

        loadCustomers(currentPage);
    } catch (error) {
        showAlert(error.message, 'danger');
    }
}

function clearErrors(){
        document.getElementById("nameError").textContent = '';
        document.getElementById("emailError").textContent = '';
        document.getElementById("cityError").textContent = '';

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

    async function editCustomer(id){
        try{
            const response = await fetch(`${API_URL}/${id}`, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            });

            if(!response.ok){
                throw new Error("Gagal mengambil data customer");
            }
            const result = await response.json();

            const customer = result.data;

            document.getElementById("customerId").value = customer.id;
            document.getElementById("name").value = customer.name;
            document.getElementById("email").value = customer.email;
            document.getElementById("city").value = customer.city;

            document.getElementById("modalTitle").textContent = "Edit Customer";
            clearErrors();
            customerModal.show();

        }catch(error){
            showAlert(error.message, 'danger');
        }
    }

   /* async function deleteCustomer(id){
        const confirmation = confirm("Apakah anda yakin menghapus data ini?");

        if(!confirmation){
            return;
        }
        try{
            const response = await fetch(`${API_URL}/${id}`,{
                method: 'DELETE',
                headers:{
                    'Accept': 'application/json'
                }
            });
            if(!response.ok){
                throw Error("Gagal menghapus data customer");
            }
            showAlert('Customer berhasil diapus', 'success');
            loadCustomers(currentPage);

        }catch(error){
            showAlert(error.message, 'danger');
        }
    }
 */

    async function deleteCustomer(id) {
    const confirmation = confirm(
        'Apakah Anda yakin akan menghapus data ini?'
    );

    if (!confirmation) {
        return;
    }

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

            throw new Error(
                result.message || 'Gagal menghapus data Customer'
            );
        }

        showAlert('Customer berhasil dihapus', 'success');

        loadCustomers(currentPage);

    } catch (error) {
        showAlert(error.message, 'danger');
    }
}

   /* async function fetchRegions(endpoint){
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

    if (!response.ok) {
        throw new Error(`HTTP Error: ${response.status}`);
    }

    const result = await response.json();

    return result.data;
}


/* function populateDropdown(select, data, placeholder){
        select.innerHTML = '';

        const defaultOption = document.createElement('option');
        
        defaultOption.value = '';
        defaultOption.textContent = placeholder;

        select.appendChild(defaultOption);

        data.foreach(item =>{
                const option = document.createElement('option');

                option.value = item.code;
                option.textContent = item.name;

                select.appendChild(option);
            });
            select.disabled = false;
    }*/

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

    /*function resetDropdown(select, placeholder){
        select.innerHTML = `<option value="">${placeholder}</option>`;
        
        select.disabled = true;
    }*/

    function resetDropdown(select, placeholder) {
    select.innerHTML = `<option value="">${placeholder}</option>`;
    select.disabled = true;
}

    /*function getSelectedName(select){
        return select.selectedOption[0]?.textContent || '';

    }*/

    function getSelectedName(selectElement) {
    const selectedOption = selectElement.options[selectElement.selectedIndex];

    return selectedOption ? selectedOption.textContent : '';
}


   /* async function loadProvinces(){
        try{
            provinceSelect.disabled = true;

            const provinces = await fetchRegions(
                '/regions/provinces'
            );

              populateDropdown(
                provinceSelect,
                provinces,
                'Pilih Provinsi'
              );  
        }catch(error){
            console.error(error);

            provinceSelect.innerHTML = '<option value=""> Gagal memuat provinsi</option>';

        }
    }*/

    async function loadProvinces() {
    try {
        const provinces = await fetchRegions('/regions/provinces');

        populateDropdown(
            provinceSelect,
            provinces,
            'Pilih provinsi',
            'kode_prov',
            'nama_provinsi'
        );

    } catch (error) {
        console.error(error);
        alert('Gagal memuat provinsi');
    }
}

    /*provinceSelect.addEventListener('change',async function(){
        const provinceCode = this.value;

        provinceName.value = getSelectedName(this);

        resetDropdown(regencySelect, 'Pilih Kabupaten/Kota');
        resetDropdown(districtSelect, 'Pilih Kecamatan');

        regencyName.value = '';
        districtName.value = '';
        
        if(!provinceCode) return;

        try{
            const regencies = await fetchRegions(
                `/regions/regencies?province_code=$(encodeURIComponent{provinceCode})`
            );

            populateDropdown(
                regencySelect,
                regencies,
                'Pilih Kabupaten/Kota'
            );
        }catch(error){
            console.error(error);
            alert("gagal memuat Kabupaten/Kota");
        }
    });*/

    provinceSelect.addEventListener('change', async function () {
    const provinceCode = this.value;

    provinceName.value = getSelectedName(this);

    resetDropdown(regencySelect, 'Pilih kabupaten/kota');
    resetDropdown(districtSelect, 'Pilih kecamatan');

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
            'Pilih kabupaten/kota',
            'kode_kab',
            'nama_kabupaten'
        );

    } catch (error) {
        console.error(error);
        alert('Gagal memuat kabupaten/kota');
    }
});

    /*regencySelect.addEventListener('change',async function(){
        const regencyCode = this.value;

        regencyName.value = getSelectedName(this);

        resetDropdown(districtSelect, 'Pilih Kecamatan');

        districtName.value = '';
        
        if(!regencyCode) return;

        try{
            const districts = await fetchRegions(
                `/regions/districts?regency_code=$(encodeURIComponent{regencyCode})`
            );

            populateDropdown(
                districtSelect,
                districts,
                'Pilih Kabupaten/Kota'
            );
        }catch(error){
            console.error(error);
            alert("gagal memuat kecamatan");
        }
    });*/
    
    regencySelect.addEventListener('change', async function () {
    const regencyCode = this.value;

    regencyName.value = getSelectedName(this);

    resetDropdown(districtSelect, 'Pilih kecamatan');
    districtName.value = '';

    if (!regencyCode) return;

    try {
        const districts = await fetchRegions(
            `/regions/districts?regency_code=${encodeURIComponent(regencyCode)}`
        );

        populateDropdown(
            districtSelect,
            districts,
            'Pilih kecamatan',
            'kode_kec',
            'nama_kecamatan'
        );

    } catch (error) {
        console.error(error);
        alert('Gagal memuat kecamatan');
    }
});

    /*districtSelect.addEventListener('change', function(){
        disctricName.value = getSelectedName(this);
    })*/
    districtSelect.addEventListener('change', function () {
    districtName.value = getSelectedName(this);
});

