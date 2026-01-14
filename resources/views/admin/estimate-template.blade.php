@extends('admin/layouts.master') @section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="global-content position-relative w-100">
            <div class="border-0">
                <div class="card global-shadow p-4 w-100">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <h4 class="mb-0 fw-600">Estimate Templates</h4>
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-primary px-3 py-2 fw-bold border-0" id="addLocationBtn" data-bs-toggle="modal" data-bs-target="#addItemsModal">Add Estimate Template</button>
                            <input type="search" class="form-control" placeholder="Search estimate template" id="customSearchBox" style="width: 200px;">
                        </div>
                    </div>
                    <table class="isplay w-100" id="company-settings-table">
                        <thead>
                            <tr>
                                <th scope="col" class="w-100">Name</th>
                                <th scope="col" class="w-100">Created By</th>
                                <th scope="col" class="w-100">Date Modified</th>
                                <th scope="col" class="w-100">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Bathroom Renovation</td>
                                <td>Admin</td>
                                <td>06-16-2025</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="estimate-template-details.html" class="btn btn-success btn_32">
                                            <img src="{{asset('resources/images/pencil-white.svg')}}" alt="">
                                        </a>
                                        <button class="btn btn-danger btn_32" data-bs-toggle="modal" data-bs-target="#deleteItemsModal">
                                            <img src="{{asset('resources/images/trash-white.svg')}}" alt="">
                                        </button>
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

<!-- Add Estimate Template Modal -->
<div class="modal fade" id="addItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Add Estimate Template</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="" class="row g-4">
                    <div class="col-lg-12">
                        <label for="companyName" class="fieldrequired">Estimate Template Name</label>
                        <input type="text" class="form-control mt-1" id="companyName" placeholder="Enter estimate template name">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="add-estimate-template.html" role="button" class="btn btn-primary">Continue</a>
            </div>
        </div>
    </div>
</div>

<!-- Edit Items Modal -->
<div class="modal fade" id="editItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Item</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="" class="row g-4">
                    <div class="col-lg-12">
                        <label for="companyName" class="fieldrequired">Name</label>
                        <input type="text" class="form-control mt-1" id="companyName" placeholder="Enter items name">
                    </div>
                    <div class="col-lg-6">
                        <label for="companyName" class="fieldrequired block form-label">Category</label>
                        <select class="form-select me-2 mt-1">
                            <option value="">Category</option>
                            <option value="Replaced category">Replaced category</option>
                            <option value="Deepa Category">Deepa Category</option>
                            <option value="Navya">Navya</option>
                            <option value="Jio">Jio</option>
                            <option value="Tap">Tap</option>
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <label for="companyName" class="fieldrequired block form-label">Sub Category</label>
                        <select class="form-select me-2 mt-1">
                            <option value="">Select Sub Category</option>
                            <option value="Replaced category">Replaced category</option>
                            <option value="Deepa Category">Deepa Category</option>
                            <option value="Navya">Navya</option>
                            <option value="Jio">Jio</option>
                            <option value="Tap">Tap</option>
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <div class="d-flex align-items-center gap-2 justify-content-between">
                            <label for="companyName" class="fieldrequired block form-label">Unit</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                                <label class="form-check-label" for="flexCheckDefault">
                                    Not Applicable
                                </label>
                            </div>
                        </div>

                        <select class="form-select me-2 mt-1">
                            <option value="">Select Unit</option>
                            <option value="Sqr ft">Sqr ft</option>
                            <option value="Sqr m">Meter</option>
                        </select>
                    </div>


                    <div class="col-lg-6">
                        <label for="companyName" class="fieldrequired block">Type</label>
                        <select class="form-select me-2 mt-1">
                            <option value="">Select Type</option>
                            <option value="Sqr ft">Labor</option>
                            <option value="Sqr m">Material</option>
                        </select>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked" checked>
                            <label class="form-check-label" for="flexCheckChecked">
                                Do Not Add Margin
                            </label>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <label class="form-label mb-0">Picture:</label>
                        <label class="custom-upload w-100 mt-1">
                            <!-- Upload Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.6a.5.5 0 0 0 .5.5h13a.5.5 0 0 0 .5-.5V10.4a.5.5 0 0 1 1 0v2.6a1.5 1.5 0 0 1-1.5 1.5H1.5A1.5 1.5 0 0 1 0 13V10.4a.5.5 0 0 1 .5-.5z" />
                                <path d="M7.646 1.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 1 1-.708.708L8.5 2.707V10.5a.5.5 0 0 1-1 0V2.707L5.354 4.854a.5.5 0 1 1-.708-.708l3-3z" />
                            </svg>
                            Click to Upload
                            <input type="file" name="file" />
                        </label>
                        <span class="small text-muted">
                                    Only *.png, *.jpg and *.jpeg image files are accepted. Max image size: 500px x 500px
                        </span>
                    </div>
                    <div class=" col-lg-6">
                        <label for="companyName" class=" block">Vendor Link</label>
                        <input type="text" class="form-control mt-1" id="companyName" placeholder="Enter items name">
                    </div>
                    <div class="col-lg-12">
                        <label for="companyName" class=" block">Description</label>
                        <textarea class="form-control mt-1" id="companyName" placeholder="Enter items name"></textarea>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked2">
                            <label class="form-check-label" for="flexCheckChecked2">
                                Active
                            </label>
                        </div>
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

<!-- Delete Items Modal -->
<div class="modal fade" id="deleteItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Item</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="d-flex justify-content-center align-items-center">
                    <img src="{{asset('resources/images/delete-items.svg')}}" alt="delete-location" class="img-fluid mb-3">
                </div>
                <div class="">
                    <h5 class="mb-1 fw-600">Are you sure</h5>
                    <p class="mb-0"> You want to delete this item? This action cannot be undone.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger">Delete</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
                const table = $('#company-settings-table').DataTable({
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
                filterRow.prepend(`
                <span class="fw-600">Filter by:</span>
                <select class="form-select me-2" id="categoryDropdown" style="width: 170px;">
                  <option value="">Category</option>
                  <option value="Replaced category">Replaced category</option>
                  <option value="Deepa Category">Deepa Category</option>
                  <option value="Navya">Navya</option>
                  <option value="Jio">Jio</option>
                  <option value="Tap">Tap</option>
                </select>
                <select class="form-select me-2" id="subCategoryDropdown" style="width: 180px;">
                  <option value="">Sub Category</option>
                  <option value="tap">tap</option>
                  <option value="Replaced sub cate">Replaced sub cate</option>
                  <option value="D-Test Subcategory">D-Test Subcategory</option>
                  <option value="New sub cate">New sub cate</option>
                  <option value="Sub category 3june">Sub category 3june</option>
                  <option value="Water Pipe">Water Pipe</option>
                  <option value="Boll vall">Boll vall</option>
                  <option value="ff">ff</option>
                </select>
                <select class="form-select me-2" id="statusDropdown" style="width: 110px !important;">
                  <option value="">All</option>
                  <option value="Active">Active</option>
                  <option value="Inactive">Inactive</option>
                </select>
              `);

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
@endsection