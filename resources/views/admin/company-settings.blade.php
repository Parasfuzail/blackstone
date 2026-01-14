@extends('admin/layouts.master') 
@section('content') 
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert" id="alertSuccess">
    <div class="alert-body">
        {{ session('success') }}
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
     <div class="row">
                        <div class="col-12">
                            <div class="card global-shadow p-3 w-100">
                                <div class="d-block d-sm-flex align-items-center justify-content-between">
                                    <p class="fs-18 mb-0 d-flex align-items-center bg-transparent titlebrown">
                                        <span>
                                            <img src="{{asset('resources/images/buildings.svg')}}" alt="">
                                        </span>
                                        <span class="mt-0 ms-2 fw-600">Company Settings</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row pt-4">
                        <div class="col-lg-4 position-relative">
                            <div class="border-0">
                                <div class="card global-shadow p-4 w-100">
                                    <h4 class="mb-3 fw-600">Logo</h4>
                                    <div class="company-logo position-relative logo-shadow">
                                        <div class="company-logo overflow-hidden "
                                            style="display: flex; justify-content: center; align-items: center;">
                                            <img id="logoPreview"
                                                src="https://static.vecteezy.com/system/resources/previews/011/883/296/non_2x/modern-graphic-leaf-abstrack-with-water-drop-colorful-logo-good-for-technology-logo-fruits-logo-fresh-logo-nature-logo-company-logo-dummy-logo-bussiness-logo-vector.jpg"
                                                alt="" class="w-100 h-100 object-fit-cover">
                                            <input type="file" id="logoUpload" accept="image/*" style="display:none">
                                        </div>
                                        <button type="button" id="uploadBtn">
                                            <svg width="24" height="24" fill="none" stroke="black" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                                <path d="M12 17V7" />
                                                <path d="M7 12l5-5 5 5" />
                                                <rect x="3" y="17" width="18" height="4" rx="2" />
                                            </svg>
                                        </button>
                                    </div>
                                    <p class="text-center fs-12 opacity-75">
                                        For a better view, ensure the image is in .png .jpg or .jpeg formate and has a
                                        resolution of 500 * 500 pixel
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8 position-relative">
                            <div class="border-0">
                                <div class="card global-shadow p-4 w-100">
                                    <form action="{{route('save.company.settings')}}" method="post" >
                                        @csrf
                                           <div class="row g-3">
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label for="companyName">Company Name</label>
                                                    <input type="text" class="form-control mt-1" id="companyName" name="name" value="{{ $companySettings->name}}"
                                                        placeholder="Enter company name">
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label for="upfrontCommission">Upfornt commission (%)*</label>
                                                    <input type="text" class="form-control mt-1" id="upfrontCommission" name="upfront_commission" value="{{ $companySettings->upfront_commission}}"
                                                        placeholder="Upfornt commission">
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <label for="defaultMargin">Default Margin (%)*</label>
                                                    <input type="text" class="form-control mt-1" id="defaultMargin" name="default_margin" value="{{ $companySettings->default_margin}}"
                                                        placeholder="Default Margin">
                                                </div>
                                            </div>
                                            <div class="col-lg-12 d-flex justify-content-end">
                                                <button class="btn btnRed px-4 py-2 fw-500 border-0">Update</button>
                                            </div>
                                    </form>
                                </div>
                            </div>
                            <div class="border-0 mt-3">
                                <div class="card global-shadow p-4 w-100">
                                    <div
                                        class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-3">
                                        <h5 class="mb-0">Locations</h5>
                                        <button class="btn btnRed px-4 py-2 fw-500 border-0" id="addLocationBtn"
                                            data-bs-toggle="modal" data-bs-target="#addLocationModal">Add
                                            Location</button>
                                    </div>
                                    <table class="isplay w-100" id="company-settings-table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Location</th>
                                                <th scope="col">Phone</th>
                                                <th scope="col">Email</th>
                                                <th scope="col">Address</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($companyLocations as $companyLocation )
                                            <tr>
                                                <td>{{ $companyLocation->name }}</td>
                                                <td>{{ $companyLocation->phone }}</td>
                                                <td>{{ $companyLocation->email }}</td>
                                                <td>{{ $companyLocation->address }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <button class="btn btn-success btn_32" data-bs-toggle="modal"
                                                            data-bs-target="#editLocationModal">
                                                            <img src="{{asset('resources/images/pencil-white.svg')}}" alt="">
                                                        </button>
                                                        <button class="btn btn-danger btn_32 delete-btn" data-bs-toggle="modal"
                                                            data-bs-target="#deleteLocationModal" data-id="{{ $companyLocation->id }}">
                                                            <img src="{{asset('resources/images/trash-white.svg')}}" alt="">
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <!-- Add Location Modal -->
        <div class="modal fade" id="addLocationModal" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Add Location</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('company.location') }}" method="post">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="companyName">Location Name</label>
                                <input type="text" class="form-control mt-1" id="companyName" name="name"
                                    placeholder="Enter location name">
                            </div>
                            <div class="form-group mb-3">
                                <label for="phoneNumber">Phone Number</label>
                                <input type="text" class="form-control mt-1" id="phoneNumber"
                                 name="phone" placeholder="Enter phone number">
                            </div>

                            <div class="form-group mb-3">
                                <label for="mailAddress">Email Address</label>
                                <input type="text" class="form-control mt-1" id="mailAddress" name="email"
                                    placeholder="Enter email address">
                            </div>
                            <div class="form-group mb-3">
                                <label for="address">Address</label>
                                <input type="text" class="form-control mt-1" id="address" name="address"
                                    placeholder="Enter address">
                            </div>
                            <select id="country" class="form-select mb-3" name="country" >
                                <option value="">Select Country</option>
                            </select>
                            
                            <select id="state" class="form-select mb-3"  name="state" disabled>
                                <option value="">Select State</option>
                            </select>
                            
                            <select id="city" class="form-select" name="city" disabled>
                                <option value="">Select City</option>
                            </select>


                       
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add</button>
                    </div>
                     </form>
                </div>
            </div>
        </div>
           <!-- Edit Location Modal -->
        <div class="modal fade" id="editLocationModal" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Location</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="">
                            <div class="form-group mb-3">
                                <label for="companyName">Location Name</label>
                                <input type="text" class="form-control mt-1" id="companyName"
                                    placeholder="Enter location name" value="Location 1">
                            </div>
                            <div class="form-group mb-3">
                                <label for="companyName">Phone Number</label>
                                <input type="text" class="form-control mt-1" id="companyName"
                                    placeholder="Enter phone number" value="0123456789">
                            </div>

                            <div class="form-group mb-3">
                                <label for="companyName">Email Address</label>
                                <input type="text" class="form-control mt-1" id="companyName"
                                    placeholder="Enter email address" value="example@gmail.com">
                            </div>
                            <div class="form-group mb-3">
                                <label for="companyName">Address</label>
                                <input type="text" class="form-control mt-1" id="companyName"
                                    placeholder="Enter address" value="Address 1">
                            </div>
                            <div class="form-group mb-3">
                                <label for="companyName">Select City</label>
                                <select class="form-control mt-1" id="companyName">
                                    <option value="">Select City</option>
                                    <option value="1" selected>City 1</option>
                                    <option value="2">City 2</option>
                                    <option value="3">City 3</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label for="companyName">Select State</label>
                                <select class="form-control mt-1" id="companyName">
                                    <option value="">Select State</option>
                                    <option value="1" selected>State 1</option>
                                    <option value="2">State 2</option>
                                    <option value="3">State 3</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="companyName">Select Country</label>
                                <select class="form-control mt-1" id="companyName">
                                    <option value="">Select Country</option>
                                    <option value="1" selected>Country 1</option>
                                    <option value="2">Country 2</option>
                                    <option value="3">Country 3</option>
                                </select>
                            </div>


                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </div>  
        <!-- Delete Location Modal -->
        <div class="modal fade" id="deleteLocationModal" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Location</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                         <form id="deleteForm"  method="post">
                     @csrf
                        <div class="d-flex justify-content-center align-items-center">
                            <img src="{{asset('resources/images/delete-items.svg')}}" alt="delete-location" class="img-fluid mb-3">
                        </div>
                        <div class="">
                            <h5 class="mb-1 fw-600">Are you sure</h5>
                            <p class="mb-0"> You want to delete this location? This action cannot be undone.</p>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        
          <script>
                $(document).ready(function () {
                    $('#company-settings-table').DataTable();
                });
            </script>
            <script>
                document.getElementById('uploadBtn').onclick = function () {
                    document.getElementById('logoUpload').click();
                };
                document.getElementById('logoUpload').onchange = function (event) {
                    const [file] = event.target.files;
                    if (file) {
                        document.getElementById('logoPreview').src = URL.createObjectURL(file);
                    }
                };
            </script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {

    // 1️⃣ Load all countries
    $.get("https://countriesnow.space/api/v0.1/countries/positions", function(response) {
        const countries = response.data;
        countries.forEach(function(c) {
            $('#country').append(`<option value="${c.name}">${c.name}</option>`);
        });
    });

    // 2️⃣ When country changes, load states
    $('#country').on('change', function() {
        const country = $(this).val();
        $('#state').prop('disabled', true).html('<option>Loading...</option>');
        $('#city').prop('disabled', true).html('<option>Select City</option>');

        if (country) {
            $.ajax({
                url: "https://countriesnow.space/api/v0.1/countries/states",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify({ country }),
                success: function(response) {
                    $('#state').empty().append('<option value="">Select State</option>');
                    response.data.states.forEach(function(state) {
                        $('#state').append(`<option value="${state.name}">${state.name}</option>`);
                    });
                    $('#state').prop('disabled', false);
                }
            });
        } else {
            $('#state').html('<option value="">Select State</option>').prop('disabled', true);
        }
    });

    // 3️⃣ When state changes, load cities
    $('#state').on('change', function() {
        const country = $('#country').val();
        const state = $(this).val();
        $('#city').prop('disabled', true).html('<option>Loading...</option>');

        if (state) {
            $.ajax({
                url: "https://countriesnow.space/api/v0.1/countries/state/cities",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify({ country, state }),
                success: function(response) {
                    $('#city').empty().append('<option value="">Select City</option>');
                    response.data.forEach(function(city) {
                        $('#city').append(`<option value="${city}">${city}</option>`);
                    });
                    $('#city').prop('disabled', false);
                }
            });
        } else {
            $('#city').html('<option value="">Select City</option>').prop('disabled', true);
        }
    });

});
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".delete-btn").forEach(button => {
            button.addEventListener("click", function () {
                let id = this.getAttribute("data-id");
                let form = document.getElementById("deleteForm");
                form.setAttribute("action", `{{ route('delete.company.location', ':id') }}`.replace(':id', id));
            });
        });
    });
</script>

@endsection