@extends('admin/layouts.master') @section('content')
<!-- Sidebar -->
<div class="row">
    <div class="col-md-3">
        <div class="rounded p-3 bg-white">
            <div class="add-user d-flex align-items-center justify-content-between pb-2">
                <h4 class="fs-16">Users</h4>
                <button type="button" class="btn btn-dark px-2 py-2 d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#adduserModal">
                    <svg id="fi_3524388" enable-background="new 0 0 512 512" height="15" viewBox="0 0 512 512" width="15" xmlns="http://www.w3.org/2000/svg">
                        <g>
                            <path d="m467 211h-166v-166c0-24.853-20.147-45-45-45s-45 20.147-45 45v166h-166c-24.853 0-45 20.147-45 45s20.147 45 45 45h166v166c0 24.853 
            20.147 45 45 45s45-20.147 45-45v-166h166c24.853 0 45-20.147 45-45s-20.147-45-45-45z" fill="white"></path>
                        </g>
                    </svg>
                </button>
            </div>
            <div class="d-flex align-items-center gap-2">
                <input type="text" class="form-control" placeholder="Search User">
                <div class="dropdown">
                    <span class="filter-bg" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                         <svg id="fi_18445290" enable-background="new 0 0 512 512" height="15" viewBox="0 0 512 512" width="15" xmlns="http://www.w3.org/2000/svg">
                            <path d="m486 31.665v33.959l-178.623 201.473v119.927l-102.753 93.311v-213.238l-178.624-201.484v-33.948z" fill="white"></path>
                        </svg>
                    </span>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                        <li><a class="dropdown-item" href="#">Filter by: All</a></li>
                        <li><a class="dropdown-item" href="#">Active</a></li>
                        <li><a class="dropdown-item" href="#">Inactive</a></li>
                    </ul>
                </div>
            </div>
            <div class="user-list">
                <div class="user-list-item d-flex align-items-center justify-content-between">
                    <div>
                        <div><strong>Admin User</strong></div>
                        <small>admin@admin.com</small>
                    </div>
                    <span class="active-status active">Active</span>
                </div>
                <div class="user-list-item d-flex align-items-center justify-content-between">
                    <div>
                        <div><strong class="fs-18">Test access Sharma</strong></div>
                        <small>deepak@dtechnolawnd.com</small>
                    </div>
                    <span class="active-status inactive">Inactive</span>
                </div>

                <div class="user-list-item d-flex align-items-center justify-content-between">
                    <div>
                        <div><strong>Admin User</strong></div>
                        <small>admin@admin.com</small>
                    </div>
                    <span class="active-status active">Active</span>
                </div>
                <div class="user-list-item d-flex align-items-center justify-content-between">
                    <div>
                        <div><strong class="fs-18">Test access Sharma</strong></div>
                        <small>deepak@dtechnolawnd.com</small>
                    </div>
                    <span class="active-status inactive">Inactive</span>
                </div>
                <!-- Repeat user-list-item -->
            </div>
        </div>
    </div>

    <!-- Profile Section -->
    <div class="col-md-9">
        <div class="bg-white rounded p-3 mb-3 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <div class="profile-img-user">
                    <img src="{{asset('resources/images/user-placeholder.jpg')}}" alt="" />
                </div>
                <div>
                    <h5 class="mb-0">Test access Sharma <span class="badge bg-danger fs-12">Inactive</span></h5>
                    <div class="pb-1 fs-14"><i class="bi bi-person"></i> Test delete</div>
                    <div class="pb-1 fs-14"><i class="bi bi-envelope"></i> deepak@dtechnolawnd.com</div>
                    <div class="pb-1 fs-14"><i class="bi bi-telephone"></i> (342)-342 3423</div>
                    <div class="pb-1 fs-14"><i class="bi bi-briefcase"></i> Information Technology</div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-dark px-2 py-2 d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#edituserModal"><img src="{{asset('resources/images/pencil-white.svg')}}" alt="" /></button>
                <button class="btn btn-danger px-2 py-2 d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#deleteItemsModal">
                    <img src="{{asset('resources/images/trash-white.svg')}}" alt="" />
                </button>
            </div>
        </div>
        <!-- Access & Goals Section -->
        <div class="row">
            <!-- Customer Access -->
            <div class="col-md-6">
                <div class="bg-white rounded p-3">
                    <div class="d-flex justify-content-between mb-2">
                        <h6>Customer Access</h6>
                        <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#addcustomerModal">Add Customer</button>
                    </div>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Deepa new customer</td>
                                <td>
                                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#ConfirmItemsModal">
                                        <img src="{{asset('resources/images/trash-white.svg')}}" alt="" />
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>asdtt ewfr</td>
                                <td>
                                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#ConfirmItemsModal">
                                        <img src="{{asset('resources/images/trash-white.svg')}}" alt="" />
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Goals -->
            <div class="col-md-6">
                <div class="bg-white rounded p-3">
                    <div class="d-flex justify-content-between mb-2">
                        <h6>Goals</h6>
                        <button class="btn btn-dark btn-sm">Add Goal</button>
                    </div>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Amount</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <input type="month" class="form-control form-control-sm">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" placeholder="Enter Amount">
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <button class="btn btn-sm btn-dark">💾</button>
                                        <button class="btn btn-sm btn-danger">❌</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Add customer Modal -->
<div class="modal fade" id="addcustomerModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Add Customer</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="" class="row g-4">
                    <div class="col-lg-12">
                        <select id="select2-categories-1" class="form-select" multiple>
                            <option value="navya">Navya</option>
                            <option value="jio">Jio</option>
                            <option value="deepa">Deepa</option>
                            <option value="replaced">Replaced Category</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Discard</button>
                <button type="button" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="edituserModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Item</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="container py-4">
                    <div class="profile-img-wrapper">
                        <img src="{{asset('resources/images/users/user-03.png')}}" alt="Profile Image">
                        <div class="edit-btn">
                            <img src="{{asset('resources/images/pencil-white.svg')}}" width="20" alt="Edit">
                            <input class="form-control" type="file" id="formFile">
                        </div>
                    </div>
                    <form>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" value="Deepa Ji">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" value="Sharma">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Department <span class="text-danger">*</span></label>
                                <select class="form-select">
                                    <option selected>Information Technology</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Access Role <span class="text-danger">*</span></label>
                                <select class="form-select">
                                    <option selected>Deepa Role</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" value="deepak@dtechnoland.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" value="(342)-352 3523">
                            </div>
                        </div>
                        <fieldset class="rounded">
                            <h5 class="float-none ">Address</h5>
                            <div class="mb-3">
                                <input type="text" class="form-control" value="Andheri East, Marol maroshi road">
                            </div>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" value="Mumbai">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" value="Maharashtra">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" value="400056">
                                </div>
                            </div>
                        </fieldset>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" id="activeCheck" checked>
                            <label class="form-check-label" for="activeCheck">
                                Active
                            </label>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Items Modal -->
<div class="modal fade" id="deleteItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete User</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="d-flex justify-content-center align-items-center">
                    <img src="{{asset('resources/images/delete-items.svg')}}" alt="delete-location" class="img-fluid mb-3">
                </div>
                <div class="">
                    <h5 class="mb-1 fw-600">Confirm Deletion</h5>
                    <p class="mb-0 pb-3"> Are you sure you want to delete this employee?</p>
                    <select id="select2-categories-2" class="form-select" multiple>
                        <option value="mumbai">Mumbai</option>
                        <option value="pune">Pune</option>
                        <option value="delhi">Delhi</option>
                        <option value="bangalore">Bangalore</option>
                        <option value="hyderabad">Hyderabad</option>
                    </select>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- add User Modal -->
<div class="modal fade" id="adduserModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Add Users</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="container py-4">
                    <div class="profile-img-wrapper">
                        <img src="{{asset('resources/images/user-placeholder.jpg')}}" alt="Profile Image">
                        <div class="edit-btn">
                            <img src="{{asset('resources/images/pencil-white.svg')}}" width="20" alt="Edit">
                            <input class="form-control" type="file" id="formFile">
                        </div>
                    </div>
                    <form>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" value="Deepa Ji">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" value="Sharma">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Department <span class="text-danger">*</span></label>
                                <select class="form-select">
                                    <option selected>Information Technology</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Access Role <span class="text-danger">*</span></label>
                                <select class="form-select">
                                    <option selected>Deepa Role</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" value="deepak@dtechnoland.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" value="(342)-352 3523">
                            </div>
                        </div>

                        <fieldset class="rounded">
                            <h5 class="float-none ">Address</h5>
                            <div class="mb-3">
                                <input type="text" class="form-control" value="Andheri East, Marol maroshi road">
                            </div>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" value="Mumbai">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" value="Maharashtra">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" value="400056">
                                </div>
                            </div>
                        </fieldset>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" id="activeCheck" checked>
                            <label class="form-check-label" for="activeCheck">
                                Active
                            </label>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Confirm Deletion Modal -->
<div class="modal fade" id="ConfirmItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-body text-center">
                <div class="d-flex justify-content-center align-items-center">
                    <img src="{{asset('resources/images/delete-items.svg')}}" alt="delete-location" class="img-fluid mb-3">
                </div>
                <div class="">
                    <h5 class="mb-1 fw-600">Confirm Deletion</h5>
                    <p class="mb-0 pb-3"> Are you sure you want to delete this employee?</p>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Confirm Deletion Modal -->
<div class="modal fade" id="deleteItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete User</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="d-flex justify-content-center align-items-center">
                    <img src="{{asset('resources/images/delete-items.svg')}}" alt="delete-location" class="img-fluid mb-3">
                </div>
                <div class="">
                    <h5 class="mb-1 fw-600">Confirm Deletion</h5>
                    <p class="mb-0 pb-3"> Are you sure you want to delete this employee?</p>
                    <select id="select2-categories-2" class="form-select" multiple>
                        <option value="mumbai">Mumbai</option>
                        <option value="pune">Pune</option>
                        <option value="delhi">Delhi</option>
                        <option value="bangalore">Bangalore</option>
                        <option value="hyderabad">Hyderabad</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger">Confirm</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
                $('#upcomingReservation').dataTable({
                    Response: true,
                    language: {
                        paginate: {
                            next: '<img src="{{asset('resources/images/next.svg')}}">',
                            previous: '<img src="{{asset('resources/images/prev.svg')}}">'
                        }
                    }
                });
            });
</script>

<script>
    $(document).ready(function () {
              $('#estimate-template-table').DataTable({
                dom: 't<"bottom"ip><"clear">',
                ordering: false,
                language: {
                  search: "",
                  searchPlaceholder: "Search items..."
                },
                autoWidth: false,
                columnDefs: [
                  { targets: '_all', className: 'text-nowrap' }
                ]
              });
            });
        
            function toggleRow(category, el) {
              const rows = document.querySelectorAll(`.collapse-row.${category}`);
              const isVisible = rows[0]?.classList.contains('show');
              rows.forEach(row => row.classList.toggle('show'));
              el.src = isVisible
                ? "https://datatables.net/examples/resources/details_open.png"
                : "https://datatables.net/examples/resources/details_close.png";
            }
        
            function toggleNestedRow(nestedCategory, el) {
              const rows = document.querySelectorAll(`.collapse-row.${nestedCategory}`);
              const isVisible = rows[0]?.classList.contains('show');
              rows.forEach(row => row.classList.toggle('show'));
              el.src = isVisible
                ? "https://datatables.net/examples/resources/details_open.png"
                : "https://datatables.net/examples/resources/details_close.png";
            }
</script>
<script>
    function toggleSelect(checkbox) {
        const box = checkbox.closest('.category-box');
        if (checkbox.checked) {
          box.classList.add('selected');
        } else {
          box.classList.remove('selected');
        }
      }
</script>
<script>
    function showMoreCategories() {
        document.getElementById("moreCategories").style.display = "block";
      }
    
      function toggleSelect(checkbox) {
        const box = checkbox.closest('.category-box');
        if (checkbox.checked) {
          box.classList.add('selected');
        } else {
          box.classList.remove('selected');
        }
      }
</script>

<script>
    $(document).ready(function () {
                const table = $('#company-settings-table2 , #company-settings-table3').DataTable({
                    dom: 't<"bottom"ip><"clear">',
                    language: {
                        search: "",
                        searchPlaceholder: "Search items..."
                    },
                    autoWidth: false,
                    columnDefs: [
                        { targets: '_all', className: 'text-nowrap' }
                    ]
                });

                const filterRow = $('.datatable-custom-filters');
             

                $('#categoryDropdown, #subCategoryDropdown, #statusDropdown').select2({
                    minimumResultsForSearch: Infinity,
                    width: 'resolve'
                });


                $('#categoryDropdown').on('change', function () {
                    table.column(3).search(this.value).draw();
                });
                $('#subCategoryDropdown').on('change', function () {
                    table.column(4).search(this.value).draw();
                });
                $('#statusDropdown').on('change', function () {
                    table.column(8).search(this.value).draw();
                });

                $('#customSearchBox').on('keyup', function () {
                    table.search(this.value).draw();
                });
            });
</script>

<script>
    function enableEdit() {
        document.getElementById('nameDisplay').style.display = 'none';
        document.getElementById('editInputGroup').style.display = 'flex';
        document.getElementById('nameInput').focus();
      }
    
      function saveName() {
        const newName = document.getElementById('nameInput').value.trim();
        if (newName !== "") {
          document.getElementById('nameDisplay').childNodes[0].textContent = newName + " ";
        }
        cancelEdit(); // hide input and show label
      }
    
      function cancelEdit() {
        document.getElementById('editInputGroup').style.display = 'none';
        document.getElementById('nameDisplay').style.display = 'flex';
      }
</script>
<script>
    $(document).ready(function () {
      $('#select2-categories-1').select2({
        placeholder: "Select categories"
      });

      $('#select2-categories-2').select2({
        placeholder: "Select cities"
      });
    });
</script>

@endsection