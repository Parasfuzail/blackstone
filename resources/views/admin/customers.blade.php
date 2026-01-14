@extends('admin/layouts.master') @section('content')
<div class="row">
    <div class="col-12">
        <div class="header">
            <div class="d-block d-sm-flex align-items-center justify-content-between">
                <p class="fs-18 mb-0 d-flex align-items-center bg-transparent titlebrown">
                    <span>
                      <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                          d="M0.879412 8.90409H6.15588C6.63956 8.90409 7.03529 8.50341 7.03529 8.01368V0.890409C7.03529 0.400684 6.63956 0 6.15588 0H0.879412C0.395735 0 0 0.400684 0 0.890409V8.01368C0 8.50341 0.395735 8.90409 0.879412 8.90409ZM0.879412 16.0274H6.15588C6.63956 16.0274 7.03529 15.6267 7.03529 15.137V11.5753C7.03529 11.0856 6.63956 10.6849 6.15588 10.6849H0.879412C0.395735 10.6849 0 11.0856 0 11.5753V15.137C0 15.6267 0.395735 16.0274 0.879412 16.0274ZM9.67353 16.0274H14.95C15.4337 16.0274 15.8294 15.6267 15.8294 15.137V8.01368C15.8294 7.52396 15.4337 7.12327 14.95 7.12327H9.67353C9.18985 7.12327 8.79412 7.52396 8.79412 8.01368V15.137C8.79412 15.6267 9.18985 16.0274 9.67353 16.0274ZM8.79412 0.890409V4.45205C8.79412 4.94177 9.18985 5.34245 9.67353 5.34245H14.95C15.4337 5.34245 15.8294 4.94177 15.8294 4.45205V0.890409C15.8294 0.400684 15.4337 0 14.95 0H9.67353C9.18985 0 8.79412 0.400684 8.79412 0.890409Z"
                          fill="#222222"></path>
                      </svg>
                    </span>
                    <span class="mt-1 ms-2">Customers</span>
                </p>
                <button type="button" class="btn btnRed px-3 py-2 fw-500 border-0" data-bs-toggle="modal" data-bs-target="#addcustomerModal">Add Customer</button>
            </div>
        </div>
    </div>
</div>
<div class="row pt-4">
    <div class="col-md-3">
        <div class="rounded p-3 bg-white">
            <div class="add-user d-flex align-items-center justify-content-between pb-2">
                <h4 class="fs-16">Users</h4>
                <button type="button" class="btn btn-dark px-2 py-2 d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addcustomerModal">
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
                        <div><small>test24@yopmail.com</small></div>
                        <div><small>Created Date: 06-24-2025</small> </div>
                        <div><small>Source: <strong>Mutual client</strong> </small></div>
                    </div>
                    <span class="active-status active">Sold</span>
                </div>
                <div class="user-list-item d-flex align-items-center justify-content-between">
                    <div>
                        <div><strong class="fs-18">Test access Sharma</strong></div>
                        <div><small>test24@yopmail.com</small></div>
                        <div><small>Created Date: 06-24-2025</small> </div>
                        <div><small>Source: <strong>Mutual client</strong> </small></div>
                    </div>
                    <span class="active-status active">Sold</span>
                </div>
                <div class="user-list-item d-flex align-items-center justify-content-between">
                    <div>
                        <div><strong>Admin User</strong></div>
                        <div><small>test24@yopmail.com</small></div>
                        <div><small>Created Date: 06-24-2025</small> </div>
                        <div><small>Source: <strong>Mutual client</strong> </small></div>
                    </div>
                    <span class="active-status active">Sold</span>
                </div>
                <div class="user-list-item d-flex align-items-center justify-content-between">
                    <div>
                        <div><strong class="fs-18">Test access Sharma</strong></div>
                        <div><small>test24@yopmail.com</small></div>
                        <div><small>Created Date: 06-24-2025</small> </div>
                        <div><small>Source: <strong>Mutual client</strong> </small></div>
                    </div>
                    <span class="active-status active">Sold</span>
                </div>
                <!-- Repeat user-list-item -->
            </div>
        </div>
    </div>
    <div class="col-md-9">
        <div class="rounded p-2">
            <!-- Header row -->
            <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">
                <div class="d-flex align-items-center gap-2">
                    <strong>Aakash akash</strong>
                    <span class="badge bg-secondary">Sold</span>
                    <div class="form-check ms-3">
                        <input class="form-check-input" type="checkbox" id="enablePortal">
                        <label class="form-check-label" for="enablePortal">Enable Portal</label>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-2 mt-md-0">
                    <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#EditCustomerModal">Edit</button>
                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#DeleteCustomerModal">Delete</button>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addestimateModal">Add Estimate</button>
                </div>
            </div>

            <!-- Info Row 1 -->
            <div class="rounded p-2 mb-2 bg-white">
                <div class="row text-muted small fw-semibold">
                    <div class="col">Customer Code</div>
                    <div class="col">Location</div>
                    <div class="col">Project Type</div>
                    <div class="col">Created Date</div>
                    <div class="col">Source</div>
                </div>
                <div class="row">
                    <div class="col">ID-33</div>
                    <div class="col">aaa</div>
                    <div class="col">Reconstruction</div>
                    <div class="col">06-24-2025</div>
                    <div class="col">Mutual client</div>
                </div>
            </div>

            <!-- Info Row 2 -->
            <div class="rounded p-2 bg-white">
                <div class="row text-muted small fw-semibold">
                    <div class="col">Email</div>
                    <div class="col">Phone</div>
                    <div class="col">Address</div>
                </div>
                <div class="row">
                    <div class="col">test24@yopmail.com</div>
                    <div class="col">8979293301</div>
                    <div class="col">—</div>
                </div>
            </div>
            <!-- Info Row 2 -->
            <div class="rounded p-2 bg-white mt-2">
                <div class="row text-muted small fw-semibold">
                    <div class="col">Note</div>
                </div>

            </div>

            <ul class="nav nav-tabs mt-4" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">Estimate</button>
                </li>
                <!-- <li class="nav-item" role="presentation">
                <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Activity</button>
              </li> -->
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Todo (2)</button>
                </li>
                <!-- <li class="nav-item" role="presentation">
                <button class="nav-link" id="photos-tab" data-bs-toggle="tab" data-bs-target="#photos" type="button" role="tab" aria-controls="photos" aria-selected="false">Photos</button>
              </li> -->
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Documents</button>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active bg-white rounded" id="home" role="tabpanel" aria-labelledby="home-tab">
                    <div class="rounded p-4 bg-white">
                        <div class="d-flex justify-content-between flex-wrap mb-2">
                            <div>
                                <h6 class="mb-0">
                  <strong>test activity2</strong>
                  <span class="badge badge-custom ms-2">Contracted</span>
                </h6>
                                <small class="text-muted">
                  <i class="bi bi-geo-alt"></i> Marol maroshi nwea... tasd3223
                </small>
                                <br>
                                <small class="text-muted">👨‍🎨 Designer: <strong>tester akash ji</strong></small>
                            </div>
                            <a href="#" class="text-primary fw-semibold">Change Order (8)</a>
                        </div>

                        <!-- Estimate Equations -->
                        <div class="d-flex flex-wrap align-items-center mb-3">
                            <div class="info-box">
                                <div class="info-value">$0.00</div>
                                <div class="info-title">Original Estimate</div>
                            </div>
                            <span class="mx-2">+</span>
                            <div class="info-box">
                                <div class="info-value">$193.00</div>
                                <div class="info-title">Change order</div>
                            </div>
                            <span class="mx-2">=</span>
                            <div class="info-box">
                                <div class="info-value">$193.00</div>
                                <div class="info-title">Total Estimate</div>
                            </div>
                            <span class="mx-2">−</span>
                            <div class="info-box">
                                <div class="info-value">$345.00</div>
                                <div class="info-title">Total Cost</div>
                            </div>
                            <span class="mx-2">OR</span>
                            <div class="info-box">
                                <div class="info-value">$12.00</div>
                                <div class="info-title">Final Cost</div>
                            </div>
                            <span class="mx-2">=</span>
                            <div class="info-box">
                                <div class="info-value">$181.00</div>
                                <div class="info-title">Profit</div>
                            </div>
                        </div>

                        <!-- Dates & Margin -->
                        <div class="d-flex flex-wrap mb-3">
                            <div class="info-box">
                                <div class="info-value">Jun 24, 2025</div>
                                <div class="info-title">Expected Start Date</div>
                            </div>
                            <div class="info-box">
                                <div class="info-value">1 Month</div>
                                <div class="info-title">Duration</div>
                            </div>
                            <div class="info-box">
                                <div class="info-value">06-27-2025 ✎</div>
                                <div class="info-title">Finish Date</div>
                            </div>
                            <div class="info-box">
                                <div class="info-value">1508.33</div>
                                <div class="info-title">Margin (%)</div>
                            </div>
                        </div>

                        <!-- Estimated Cost -->
                        <h6>Estimated Cost</h6>
                        <div class="d-flex flex-wrap mb-3">
                            <div class="info-box">
                                <div class="info-value">$164.00</div>
                                <div class="info-title">Labor Cost</div>
                            </div>
                            <div class="info-box">
                                <div class="info-value">$181.00</div>
                                <div class="info-title">Material Cost</div>
                            </div>
                            <div class="info-box">
                                <div class="info-value">$291.11</div>
                                <div class="info-title">Commission</div>
                            </div>
                        </div>

                        <!-- Finance -->
                        <h6>Finance</h6>
                        <div class="d-flex flex-wrap">
                            <div class="info-box">
                                <div class="info-value">$0.00</div>
                                <div class="info-title">Finance Amount</div>
                            </div>
                            <div class="info-box">
                                <div class="info-value">$0.00</div>
                                <div class="info-title">Finance Fee</div>
                            </div>
                        </div>

                        <div class="rounded p-4 bg-white mt-20">

                            <!-- Header Info -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h6 class="mb-1">
                  <strong>Tesint</strong> <span class="badge badge-status">Created</span>
                </h6>
                                    <small class="text-muted">📍 testing, Mumbai, Maharashtra 400056</small>
                                    <br>
                                    <small>🎨 Designer: <strong>Neeraj Singh</strong></small>
                                </div>
                            </div>

                            <!-- Top Financial Row -->
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                <div class="info-box">
                                    <div class="info-value">$289.30</div>
                                    <div class="info-title">Total Estimate</div>
                                </div>
                                <span>−</span>
                                <div class="info-box">
                                    <div class="info-value">$263.00</div>
                                    <div class="info-title">Total Cost</div>
                                </div>
                                <span>=</span>
                                <div class="info-box">
                                    <div class="info-value">$26.30</div>
                                    <div class="info-title">Profit</div>
                                </div>
                            </div>

                            <!-- Timeline & Margin -->
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <div class="info-box">
                                    <div class="info-value">Jun 26, 2025</div>
                                    <div class="info-title">Expected Start Date</div>
                                </div>
                                <div class="info-box">
                                    <div class="info-value">3</div>
                                    <div class="info-title">Duration</div>
                                </div>
                                <div class="info-box">
                                    <div class="info-value">10.00</div>
                                    <div class="info-title">Margin (%)</div>
                                </div>
                            </div>

                            <!-- Estimated Cost -->
                            <h6>Estimated Cost</h6>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <div class="info-box">
                                    <div class="info-value">$0.00</div>
                                    <div class="info-title">Labor Cost</div>
                                </div>
                                <div class="info-box">
                                    <div class="info-value">$263.00</div>
                                    <div class="info-title">Material Cost</div>
                                </div>
                                <div class="info-box">
                                    <div class="info-value">$2.89</div>
                                    <div class="info-title">Commission</div>
                                </div>
                            </div>

                            <!-- Finance -->
                            <h6>Finance</h6>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <div class="info-box">
                                    <div class="info-value">$0.00</div>
                                    <div class="info-title">Finance Amount</div>
                                </div>
                                <div class="info-box">
                                    <div class="info-value">$0.00</div>
                                    <div class="info-title">Finance Fee</div>
                                </div>
                            </div>

                            <!-- Categories -->
                            <h6>tesy</h6>
                            <div class="d-flex gap-3">
                                <div class="category-box">
                                    <img src="https://cdn-icons-png.flaticon.com/512/1995/1995686.png" alt="Jio" width="40">
                                    <br>
                                    <small>Jio</small>
                                </div>
                                <div class="category-box">
                                    <img src="https://cdn-icons-png.flaticon.com/512/1995/1995565.png" alt="Replaced" width="40">
                                    <br>
                                    <small>Replaced category</small>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="tab-pane fade active bg-white rounded" id="profile" role="tabpanel" aria-labelledby="profile-tab">...</div>
                <div class="tab-pane fade active bg-white rounded" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                    <div class="rounded p-4 bg-white">
                        <!-- Row 1 -->
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <div>
                                <div class="fw-bold">alex</div>
                                <div class="text-muted small">
                                    Assign to
                                    <img src="https://i.pravatar.cc/24?img=12" alt="avatar" class="user-img me-1">
                                    <span class="text-dark">tester akash ji</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-success status-badge">Created</span>
                                <span class="small text-muted">25 Jun</span>
                                <button class="btn btn-dark btn-sm"> <img src="assets/images/eye-white.svg" alt=""></button>
                                <button class="btn btn-danger btn_32" data-bs-toggle="modal" data-bs-target="#deleteItemsModal">
                                    <img src="assets/images/trash-white.svg" alt="">
                                </button>
                            </div>
                        </div>

                        <!-- Row 2 -->
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <div>
                                <div class="fw-bold">test Akash</div>
                                <div class="text-muted small">
                                    Assign to
                                    <img src="https://i.pravatar.cc/24?img=20" alt="avatar" class="user-img me-1">
                                    <span class="text-dark">Test access Sharma</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-bold">3</span>
                                <span class="small text-muted">27 Jun</span>
                                <button class="btn btn-dark btn-sm"> <img src="assets/images/eye-white.svg" alt=""></button>
                                <button class="btn btn-danger btn_32" data-bs-toggle="modal" data-bs-target="#deleteItemsModal">
                                    <img src="assets/images/trash-white.svg" alt="">
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="tab-pane fade active bg-white rounded" id="photos" role="tabpanel" aria-labelledby="photos-tab">
                    <div class="d-flex justify-content-between align-items-center p-4">
                        <div>
                            <p class="text-primary">Photos</p>
                        </div>
                        <button class="btn btn-dark btn-sm">
                            <i class="bi bi-plus"></i> New Folder
                        </button>
                    </div>
                    <div class="d-flex gap-3 flex-wrap p-3">
                        <!-- Folder 1 -->
                        <div class="folder-card">
                            <div class="three-dots dropdown">
                                <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                                        <svg id="fi_10172161" enable-background="new 0 0 24 24" height="40" viewBox="0 0 24 24" width="40" xmlns="http://www.w3.org/2000/svg">
                                            <g fill="rgb(0,0,0)">
                                                <path d="m6 13.5c.8 0 1.5-.7 1.5-1.5s-.7-1.5-1.5-1.5-1.5.7-1.5 1.5.7 1.5 1.5 1.5z"></path>
                                                <path d="m12 13.5c.8 0 1.5-.7 1.5-1.5s-.7-1.5-1.5-1.5-1.5.7-1.5 1.5.7 1.5 1.5 1.5z"></path>
                                                <path d="m18 13.5c.8 0 1.5-.7 1.5-1.5s-.7-1.5-1.5-1.5-1.5.7-1.5 1.5.7 1.5 1.5 1.5z"></path>
                                            </g>
                                        </svg>
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                        <li><a class="dropdown-item" href="#">Edit</a></li>
                                        <li><a class="dropdown-item" href="#">Delete</a></li>
                                    </ul>
                                </div>

                            </div>
                            <img src="assets/images/folder.svg" width="60px" alt="" />
                            <a href="#" class="folder-title">sumit</a>
                        </div>

                        <!-- Folder 2 -->
                        <div class="folder-card">
                            <div class="three-dots dropdown">
                                <button class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots-vertical text-white bg-dark p-1 rounded"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#">Rename</a></li>
                                    <li><a class="dropdown-item" href="#">Delete</a></li>
                                </ul>
                            </div>
                            <i class="bi bi-folder-fill folder-icon"></i>
                            <a href="#" class="folder-title">Client Doc</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--Add Customer Modal -->
<div class="modal fade" id="addcustomerModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 row">
                    <div class="col-lg-6">
                        <label for="formGroupExampleInput" class="form-label">First name</label>
                        <input type="text" class="form-control" placeholder="Enter first name">
                    </div>
                    <div class="col-lg-6">
                        <label for="formGroupExampleInput" class="form-label">Last name</label>
                        <input type="text" class="form-control" placeholder="Enter last name">
                    </div>
                </div>

                <div class="mb-3 row">
                    <div class="col-lg-6">
                        <label for="formGroupExampleInput" class="form-label">Project type</label>
                        <select name="" id="" class="form-control">
                            <option value="Select unit">Select project type</option>
                            <option value="Project type 01">Project type 01</option>
                            <option value="Project type 02">Project type 01</option>
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <label for="formGroupExampleInput" class="form-label">Location</label>
                        <select name="" id="" class="form-control">
                            <option value="Select unit">Select location</option>
                            <option value="">Location 01</option>
                            <option value="">Location 01</option>
                        </select>
                    </div>
                </div>


                <div class="mb-3 row">
                    <div class="col-lg-6">
                        <label for="formGroupExampleInput" class="form-label">Email address</label>
                        <input type="text" class="form-control" placeholder="Enter email address">
                    </div>
                    <div class="col-lg-6">
                        <label for="formGroupExampleInput" class="form-label">Phone number</label>
                        <input type="text" class="form-control" placeholder="Enter phone number">
                    </div>
                </div>

                <div class="mb-3 row">
                    <div class="col-lg-6">
                        <label for="formGroupExampleInput" class="form-label">Lead Source</label>
                        <select name="" id="" class="form-control">
                            <option value="Select type">Select</option>
                            <option value="Lead source 01">Lead source 01</option>
                            <option value="Lead source 02">Lead source 02</option>
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <label for="formGroupExampleInput" class="form-label">Status</label>
                        <select name="" id="" class="form-control">
                            <option value="Select type">Select</option>
                            <option value="">Option 01</option>
                            <option value="">Option 02</option>
                        </select>
                    </div>
                </div>

                <h6>Pricing Visibility to customer</h6>
                <div class="d-flex gap-3 ">

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                        <label class="form-check-label" for="flexCheckDefault">
                            Only Total Price
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked" checked>
                        <label class="form-check-label" for="flexCheckChecked">
                            Price for Each Category
                        </label>
                    </div>
                </div>
                <h6 class="mt-3 mb-2">Confidence</h6>
                <div class="range-slider">
                    <input class="range-slider__range" type="range" min="1" max="3" step="1" value="1">
                    <span class="range-slider__value"></span>

                    <div class="range-labels">
                        <span>Low</span>
                        <span>Medium</span>
                        <span>High</span>
                    </div>
                </div>

                <hr>
                <div class="mb-3">
                    <label for="formGroupExampleInput" class="form-label">Address</label>
                    <input type="text" class="form-control mb-3" placeholder="Address">
                    <div class="row">
                        <div class="col-lg-4">
                            <input type="text" class="form-control" placeholder="City">
                        </div>
                        <div class="col-lg-4">
                            <input type="text" class="form-control" placeholder="State">
                        </div>
                        <div class="col-lg-4">
                            <input type="text" class="form-control" placeholder="Zip">
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="formGroupExampleInput" class="form-label">Notes</label>
                    <textarea name="" id="" rows="2" class="form-control" placeholder="Enter note"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn border p-2 rounded vh bgpurple text-white px-3">Add</button>
            </div>
        </div>
    </div>
</div>

<!--Edit Customer Modal -->
<div class="modal fade" id="EditCustomerModal" tabindex="-1" aria-labelledby="EditCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 row">
                    <div class="col-lg-6">
                        <label for="formGroupExampleInput" class="form-label">First name</label>
                        <input type="text" class="form-control" placeholder="Enter first name">
                    </div>
                    <div class="col-lg-6">
                        <label for="formGroupExampleInput" class="form-label">Last name</label>
                        <input type="text" class="form-control" placeholder="Enter last name">
                    </div>
                </div>

                <div class="mb-3 row">
                    <div class="col-lg-6">
                        <label for="formGroupExampleInput" class="form-label">Project type</label>
                        <select name="" id="" class="form-control">
                            <option value="Select unit">Select project type</option>
                            <option value="Project type 01">Project type 01</option>
                            <option value="Project type 02">Project type 01</option>
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <label for="formGroupExampleInput" class="form-label">Location</label>
                        <select name="" id="" class="form-control">
                            <option value="Select unit">Select location</option>
                            <option value="">Location 01</option>
                            <option value="">Location 01</option>
                        </select>
                    </div>
                </div>


                <div class="mb-3 row">
                    <div class="col-lg-6">
                        <label for="formGroupExampleInput" class="form-label">Email address</label>
                        <input type="text" class="form-control" placeholder="Enter email address">
                    </div>
                    <div class="col-lg-6">
                        <label for="formGroupExampleInput" class="form-label">Phone number</label>
                        <input type="text" class="form-control" placeholder="Enter phone number">
                    </div>
                </div>

                <div class="mb-3 row">
                    <div class="col-lg-6">
                        <label for="formGroupExampleInput" class="form-label">Lead Source</label>
                        <select name="" id="" class="form-control">
                            <option value="Select type">Select</option>
                            <option value="Lead source 01">Lead source 01</option>
                            <option value="Lead source 02">Lead source 02</option>
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <label for="formGroupExampleInput" class="form-label">Status</label>
                        <select name="" id="" class="form-control">
                            <option value="Select type">Select</option>
                            <option value="">Option 01</option>
                            <option value="">Option 02</option>
                        </select>
                    </div>
                </div>

                <h6>Pricing Visibility to customer</h6>
                <div class="d-flex gap-3 ">

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                        <label class="form-check-label" for="flexCheckDefault">
                            Only Total Price
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked" checked>
                        <label class="form-check-label" for="flexCheckChecked">
                            Price for Each Category
                        </label>
                    </div>
                </div>


                <h6 class="mt-3 mb-2">Confidence</h6>
                <div class="range-slider">
                    <input class="range-slider__range" type="range" min="1" max="3" step="1" value="1">
                    <span class="range-slider__value"></span>

                    <div class="range-labels">
                        <span>Low</span>
                        <span>Medium</span>
                        <span>High</span>
                    </div>
                </div>
                <hr>
                <div class="mb-3">
                    <label for="formGroupExampleInput" class="form-label">Address</label>
                    <input type="text" class="form-control mb-3" placeholder="Address">
                    <div class="row">
                        <div class="col-lg-4">
                            <input type="text" class="form-control" placeholder="City">
                        </div>
                        <div class="col-lg-4">
                            <input type="text" class="form-control" placeholder="State">
                        </div>
                        <div class="col-lg-4">
                            <input type="text" class="form-control" placeholder="Zip">
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="formGroupExampleInput" class="form-label">Notes</label>
                    <textarea name="" id="" rows="2" class="form-control" placeholder="Enter note"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn border p-2 rounded vh bgpurple text-white px-3">Save</button>
            </div>
        </div>
    </div>
</div>

<!--Delete customer Modal -->
<div class="modal fade" id="DeleteCustomerModal" tabindex="-1" aria-labelledby="DeleteCustomerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <span>


              <img src="assets/images/trash.svg" alt="" class="img-fluid mb-3">

            </span>
                <h4>Are you sure</h4>
                <p class="mb-0">You want to delete this customer?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger rounded text-white px-3">Yes, Sure</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Estimate Template Modal -->
<div class="modal fade" id="addestimateModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Add Estimate Template</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Stepper Header -->
                <!-- Stepper Header -->
                <div class="d-flex justify-content-between mb-4" id="stepperHeader">
                    <div class="text-center flex-fill step-header active" id="step-header-0">
                        <div class="step-circle">1</div><small>Customer</small>
                    </div>
                    <div class="text-center flex-fill step-header" id="step-header-1">
                        <div class="step-circle">2</div><small>Estimate</small>
                    </div>
                    <div class="text-center flex-fill step-header" id="step-header-2">
                        <div class="step-circle">3</div><small>Options</small>
                    </div>
                </div>

                <!-- Step Content -->
                <div class="step active" id="step-0">
                    <div class="New_Section mb-4">
                        <div class="row g-4">
                            <div class="mb-3 text-start">
                                <label class="form-label fw-bold pe-4">Create Estimate for</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="customerType" id="existingCustomer" value="existing" checked>
                                    <label class="form-check-label" for="existingCustomer">Existing Customer</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="customerType" id="newCustomer" value="new">
                                    <label class="form-check-label" for="newCustomer">New Customer</label>
                                </div>
                            </div>

                            <!-- Existing Customer Form -->
                            <div id="existingCustomerForm" class="form-section active mt-0 pt-0">
                                <div class="mb-3">
                                    <label class="form-label text-start w-100">Select Customer</label>
                                    <select class="form-select">
                                        <option>Select...</option>
                                        <option>Customer A</option>
                                        <option>Customer B</option>
                                    </select>
                                </div>
                            </div>

                            <!-- New Customer Form -->
                            <div id="newCustomerForm" class="form-section">
                                <div class="row g-3">
                                    <form>
                                        <div class="row g-3 mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label text-start w-100">First Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" placeholder="First Name">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label text-start w-100">Last Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" placeholder="Last Name">
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label text-start w-100">Project Type <span class="text-danger">*</span></label>
                                            <select class="form-select">
                                                <option selected disabled>Select Project Type</option>
                                            </select>
                                        </div>

                                        <div class="mb-1">
                                            <label class="form-label text-start w-100">Assign User <span class="text-danger">*</span></label>
                                            <div class="form-text text-primary text-start w-100"><i class="bi bi-info-circle"></i> By default, the admin has access to this customer.</div>
                                        </div>
                                        <div class="mb-3">
                                            <select class="form-select">
                                                <option selected disabled>Select Assign User</option>
                                            </select>
                                        </div>

                                        <div class="row g-3 mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label text-start w-100">Location <span class="text-danger">*</span></label>
                                                <select class="form-select">
                                                    <option selected disabled>Select Location</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label text-start w-100">Email <span class="text-danger">*</span></label>
                                                <input type="email" class="form-control" placeholder="Email">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label text-start w-100">Phone <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" placeholder="(999)-999 9999">
                                            </div>
                                        </div>

                                        <div class="row g-3 mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label text-start w-100">Lead Source</label>
                                                <select class="form-select">
                                                    <option selected disabled>Select Lead Source</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label text-start w-100">Status <span class="text-danger">*</span></label>
                                                <select class="form-select">
                                                    <option>Sold</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label text-start w-100">Confidence</label>
                                                <div class="confidence-bar mt-2">
                                                    <span>Low</span>
                                                    <span>Medium</span>
                                                    <span>High</span>
                                                </div>
                                                <input type="range" class="form-range" min="0" max="100">
                                            </div>
                                        </div>

                                        <div class="mb-3 dotted-box">
                                            <label class="form-label text-start w-100">Address</label>
                                            <input type="text" class="form-control mb-2" placeholder="Address">
                                            <div class="row g-2">
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control" placeholder="City">
                                                </div>
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control" placeholder="State">
                                                </div>
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control" placeholder="Zip">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label text-start w-100">Notes</label>
                                            <textarea class="form-control" rows="3" placeholder="Add any additional notes"></textarea>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                    <button class="btn btn-primary" onclick="nextStep()">Next</button>
                </div>

                <div class="step" id="step-1">
                    <h5>Step 2: Contact</h5>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-start w-100">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" value="Deepa Ji">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-start w-100">Designer</label>
                            <input type="text" class="form-control" value="Sharma">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-start w-100">Expected Start Date<span class="text-danger">*</span></label>
                            <input type="date" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-start w-100">Duration <span class="text-danger">*</span></label>
                            <select class="form-select">
                                <option selected>Select duration</option>
                                <option selected>Select duration1</option>
                                <option selected>Select duration2</option>
                            </select>
                        </div>
                        <div class="dotted-box mb-3">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="financeToggle" onchange="toggleFinanceDetails()">
                                <label class="form-check-label fw-bold text-start w-100" for="financeToggle">
                                    Finance Details
                                </label>
                            </div>

                            <!-- Finance Fields -->
                            <div id="financeFields" style="display: none;">
                                <div class="mb-3">
                                    <label class="form-label text-start w-100">Finance Company <span class="text-danger">*</span></label>
                                    <select class="form-select">
                                        <option selected disabled>Select finance company</option>
                                        <option>Company A</option>
                                        <option>Company B</option>
                                    </select>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label text-start w-100">Tenure <span class="text-danger">*</span></label>
                                        <select class="form-select">
                                            <option selected disabled>Select tenure</option>
                                            <option>6 months</option>
                                            <option>12 months</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label text-start w-100">Amount <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" placeholder="Amount">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label text-start w-100">Finance Fee</label>
                                        <p class="mt-2 text-start w-100">$0.00</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="text-start w-100 pb-0 mb-0 text-start w-100">Pricing Visibility to Customer</p>
                        <div class="d-flex justify-content-start">
                            <div class="d-flex align-items-center gap-2">
                                <input class="form-check-input" type="checkbox" id="checkboxNoLabel2" value="" aria-label="...">
                                <label class="form-check-label text-start w-100" for="checkboxNoLabel2">Only Total Price</label>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <input class="form-check-input" type="checkbox" id="checkboxNoLabel2" value="" aria-label="...">
                                <label class="form-check-label text-start w-100" for="checkboxNoLabel2">Price for Each Category</label>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <input class="form-check-input" type="checkbox" id="checkboxNoLabel2" value="" aria-label="...">
                                <label class="form-check-label text-start w-100" for="checkboxNoLabel2">Complete Breakdown</label>
                            </div>
                        </div>
                        <div class="address-box">
                            <div class="d-flex align-items-center mb-2">
                                <label class="form-label me-2 mb-0 text-start">Billing Address <span class="text-danger">*</span></label>
                                <div class="form-check d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="checkbox" id="sameAddress">
                                    <label class="form-check-label text-start w-100" for="sameAddress">
                                        Same as Customer Address
                                    </label>
                                </div>
                            </div>

                            <div class="mb-2">
                                <input type="text" class="form-control" placeholder="Address Line 1">
                            </div>

                            <div class="row g-2">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" placeholder="City">
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select">
                                        <option selected>Select State</option>
                                        <option>Maharashtra</option>
                                        <option>Delhi</option>
                                        <option>Karnataka</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" placeholder="Pincode">
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-secondary" onclick="prevStep()">Back</button>
                    <button class="btn btn-primary" onclick="nextStep()">Next</button>
                </div>

                <div class="step" id="step-2">
                    <p>Create estimate from</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button class="btn btn-dark" onclick="addStep('Scratch')">Scratch</button>
                        <button class="btn btn-dark" onclick="addStep('Using Template')">Using Template</button>
                    </div>
                    <button class="btn btn-secondary mt-3" onclick="prevStep()">Back</button>
                </div>

                <!-- Placeholder for Step 4 -->
                <div class="step" id="step-3"></div>



            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const settings = {
        fill: '#c49d59',
        background: '#F4F4F4'
      }

      const sliders = document.querySelectorAll('.range-slider');

      Array.prototype.forEach.call(sliders, (slider) => {

        slider.querySelector('input').addEventListener('input', (event) => {
          slider.querySelector('span').innerHTML = event.target.value;
          applyFill(event.target);
        });
        applyFill(slider.querySelector('input'));
      });
      function applyFill(slider) {
        const percentage = 100 * (slider.value - slider.min) / (slider.max - slider.min);
        const bg = `linear-gradient(90deg, ${settings.fill} ${percentage}%, ${settings.background} ${percentage + 0.1}%)`;
        slider.style.background = bg;
      }
</script>

<script>
    let current = 0;
    function showStep(i) {
      document.querySelectorAll('.step').forEach((s, idx) =>
        s.classList.toggle('active', idx === i)
      );
      document.querySelectorAll('.step-header').forEach((h, idx) =>
        h.classList.toggle('active', idx === i)
      );
      current = i;
    }

    function nextStep() {
      showStep(current + 1);
    }

    function prevStep() {
      showStep(current - 1);
    }

    function addStep(type) {
      // Add header
      if (!document.getElementById('step-header-3')) {
        const header = document.createElement('div');
        header.className = 'text-center flex-fill step-header';
        header.id = 'step-header-3';
        header.innerHTML = `<div class="step-circle">4</div><small>${type}</small>`;
        document.getElementById('stepperHeader').appendChild(header);
      }

      // Add content
      const content = document.getElementById('step-3');
      content.innerHTML = `<p> <button class="btn btn-secondary">Add New Area</button></p>
      <div><img src="assets/images/noArea.png" alt=""/></div>
        <button class="btn btn-secondary" onclick="prevStep()">Back</button>
        <button class="btn btn-success">Submit</button>`;
      showStep(3);
    }
    showStep(0);
</script>
<script>
    const existingRadio = document.getElementById('existingCustomer');
    const newRadio = document.getElementById('newCustomer');
    const existingForm = document.getElementById('existingCustomerForm');
    const newForm = document.getElementById('newCustomerForm');
    function toggleForms() {
      if (existingRadio.checked) {
        existingForm.classList.add('active');
        newForm.classList.remove('active');
      } else {
        existingForm.classList.remove('active');
        newForm.classList.add('active');
      }
    }

    existingRadio.addEventListener('change', toggleForms);
    newRadio.addEventListener('change', toggleForms);
</script>

<script>
    function toggleFinanceDetails() {
      const checkbox = document.getElementById('financeToggle');
      const details = document.getElementById('financeFields');
      details.style.display = checkbox.checked ? 'block' : 'none';
    }
</script>
@endsection