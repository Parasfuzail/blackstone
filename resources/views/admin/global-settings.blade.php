@extends('admin/layouts.master') 
@section('content')
<div class="row">
    <div class="d-flex gap-4 items-start">
        <div class="global-sidebar position-relative">
            <div class="card global-shadow p-0 w-300">
                <p class="fs-18 mb-0 d-flex align-items-center bg-transparent titlebrown p-3 border-bottom">
                    <span>
                        <img src="{{asset('resources/images/globe.svg')}}" alt="Global Settings" width="24px" height="24px">
                    </span>
                    <span class="mt-0 ms-2 fw-600">Global Settings</span>
                </p>
                @include('admin.layouts.settings-nav')
            </div>
        </div>
        <div class="global-content position-relative w-100">
            <div class="border-0">
                <div class="card global-shadow p-4 w-100">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
                        <div class="d-flex align-items-center gap-2">
                            <h5 class="mb-0 fw-600">Items</h5>
                            <button class="btn btn-primary px-3 py-2 fw-bold border-0" id="addLocationBtn" data-bs-toggle="modal" data-bs-target="#addItemsModal">Add Items</button>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="datatable-custom-filters d-flex align-items-center"></div>
                            <input type="search" class="form-control" placeholder="Search items..." id="customSearchBox" style="width: 200px;">
                        </div>
                    </div>
                    <table class="display w-100" id="company-settings-table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope=" col">Unit</th>
                                <th scope="col">Type</th>
                                <th scope=" col">Category</th>
                                <th scope="col">Sub Category</th>
                                <th scope=" col">Unit</th>
                                <th scope="col">Unit Price</th>
                                <th scope=" col">Picture</th>
                                <th scope="col">Status</th>
                                <th scope=" col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->type }}</td>
                                <td>{{ $item->category ? $item->category->category_name : ''  }}</td>
                                <td>{{ $item->subCategory ? $item->subCategory->sub_category_name : ''  }}</td>
                                <td>{{ $item->unit ? $item->unit->unit_name : ''  }}</td>
                                <td>${{ $item->unit_price }}</td>
                                <td>
                                    @if($item->picture == null)
                                    <a href="{{asset('resources/images/PlaceHolderImage.jpg')}}" data-lightbox="item-gallery" data-title="Item Image">
                                        <img src="{{asset('resources/images/PlaceHolderImage.jpg')}}" alt="Preview" class="img-thumbnail" style="width: 40px; height: 40px; object-fit: cover;" />
                                    </a>
                                    @else
                                        <a href="{{ asset('/storage/app/public/' . ($item->picture)) }}" data-lightbox="item-gallery" data-title="Item Image">
                                            <img src="{{ asset('/storage/app/public/' . ($item->picture)) }}" alt="Preview" class="img-thumbnail" style="width: 40px; height: 40px; object-fit: cover;" />
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $item->is_active ? 'Active' : 'Inactive' }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <button class="btn btn-success btn_32 editBtn" data-bs-toggle="modal"  data-id="{{ $item->id }}" data-bs-target="#editItemsModal">
                                            <img src="{{asset('resources/images//pencil-white.svg')}}" alt="">
                                        </button>
                                        <button class="btn btn-danger btn_32 delete-btn" data-bs-toggle="modal" data-bs-target="#deleteItemsModal" data-id="{{ $item->id }}">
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

<!-- Add Items Modal -->
<div class="modal fade" id="addItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Add Item</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('item.store') }}" method="post" class="row g-4" enctype="multipart/form-data"> 
                     @csrf
                    <div class="col-lg-12">
                        <label for="companyName" class="fieldrequired">Name</label>
                        <input type="text" class="form-control mt-1" id="companyName" name="name" placeholder="Enter items name">
                    </div>
                    <div class="col-lg-6">
                        <label class="fieldrequired block form-label">Category</label>
                        <select class="form-select me-2 mt-1" name="category_id" id="categorySelect">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-lg-6">
                        <label class="fieldrequired block form-label">Sub Category</label>
                        <select class="form-select me-2 mt-1" name="sub_category_id" id="subcategorySelect">
                            <option value="">Select Sub Category</option>
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <div class="d-flex align-items-center gap-2 justify-content-between">
                            <label for="companyName" class="fieldrequired block form-label">Unit</label>
                            <div class="form-check">
                                   <!-- hidden always sends false -->
                            <input type="hidden" name="is_unit_applicable" value="0">
                            
                                <input class="form-check-input" type="checkbox" name="is_unit_applicable" value="1" id="flexCheckDefault">
                                <label class="form-check-label" for="flexCheckDefault">
                                    Not Applicable
                                </label>
                            </div>
                        </div>

                        <select class="form-select me-2 mt-1" name="unit_id">
                            <option value="">Select Unit</option>
                             @foreach($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->unit_name }}</option>
                             @endforeach
                        </select>
                    </div>


                    <div class="col-lg-6">
                        <label for="companyName" class="fieldrequired block">Type</label>
                        <select class="form-select me-2 mt-1" name="type">
                            <option value="">Select Type</option>
                            <option value="labor">Labor</option>
                            <option value="material">Material</option>
                             <option value="permit">Permit</option>
                        </select>
                    </div>
                      <div class=" col-lg-6">
                        <label for="unitPrice" class=" block">Unit Price</label>
                        <input type="text" class="form-control mt-1" id="unitPrice" name="unit_price" placeholder="0.0">
                    </div>
                    <div class="col-lg-12">
                        <div class="form-check">
                             
                             <!-- hidden always sends false -->
                            <input type="hidden" name="add_margin" value="0">
                            
                            <input class="form-check-input" type="checkbox" name="add_margin" value="1" id="flexCheckChecked" checked>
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
                            <input type="file" name="picture" id="pictureInput" accept="image/png, image/jpeg, image/jpg" />
                        </label>
                    
                        <!-- Preview -->
                        <div class="mt-2">
                            <img id="picturePreview" src="#" alt="Preview" style="max-width:150px; display:none;" />
                        </div>
                    
                        <span class="small text-muted">
                            Only *.png, *.jpg and *.jpeg image files are accepted. Max image size: 500px x 500px
                        </span>
                    </div>
                    <div class=" col-lg-6">
                        <label for="companyName" class=" block">Vendor Link</label>
                        <input type="url" class="form-control mt-1" id="companyName" name="vendor_link" placeholder="Enter items name">
                    </div>
                    <div class="col-lg-12">
                        <label for="companyName" class=" block">Description</label>
                        <textarea class="form-control mt-1" id="companyName" name="description" placeholder="Enter items name"></textarea>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-check">
                              <!-- hidden always sends false -->
                            <input type="hidden" name="is_active" value="0">
                            
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="flexCheckChecked2">
                            <label class="form-check-label" for="flexCheckChecked2">
                                Active
                            </label>
                        </div>
                    </div>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Add</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Items Modal -->
<div class="modal fade" id="editItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Edit Item</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editForm" action="" method="post" class="row g-4" enctype="multipart/form-data">
                    @csrf
                    @method('POST') <!-- Laravel requires method for update -->
                    
                    <div class="col-lg-12">
                        <label class="fieldrequired">Name</label>
                        <input type="text" class="form-control mt-1" name="name" id="editName" placeholder="Enter items name">
                    </div>

                    <div class="col-lg-6">
                        <label class="fieldrequired block form-label">Category</label>
                        <select class="form-select mt-1" name="category_id" id="editCategory">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-6">
                        <label class="fieldrequired block form-label">Sub Category</label>
                        <select class="form-select mt-1" name="sub_category_id" id="editSubCategory">
                            <option value="">Select Sub Category</option>
                        </select>
                    </div>

                    <div class="col-lg-6">
                        <div class="d-flex align-items-center gap-2 justify-content-between">
                            <label class="fieldrequired block form-label">Unit</label>
                            <div class="form-check">
                                <input type="hidden" name="is_unit_applicable" value="0">
                                <input class="form-check-input" type="checkbox" name="is_unit_applicable" value="1" id="editUnitApplicable">
                                <label class="form-check-label" for="editUnitApplicable">Not Applicable</label>
                            </div>
                        </div>
                        <select class="form-select mt-1" name="unit_id" id="editUnit">
                            <option value="">Select Unit</option>
                            @foreach($units as $unit)
                                <option value="{{ $unit->id }}">{{ $unit->unit_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-6">
                        <label class="fieldrequired block">Type</label>
                        <select class="form-select mt-1" name="type" id="editType">
                            <option value="">Select Type</option>
                            <option value="labor">Labor</option>
                            <option value="material">Material</option>
                            <option value="permit">Permit</option>
                        </select>
                    </div>
                    
                    <div class=" col-lg-6">
                        <label for="editUnitPrice" class=" block">Unit Price</label>
                        <input type="text" class="form-control mt-1" id="editUnitPrice" name="unit_price" placeholder="0.0">
                    </div>

                    <div class="col-lg-12">
                        <div class="form-check">
                            <input type="hidden" name="add_margin" value="0">
                            <input class="form-check-input" type="checkbox" name="add_margin" value="1" id="editAddMargin">
                            <label class="form-check-label" for="editAddMargin">Do Not Add Margin</label>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <label class="form-label mb-0">Picture:</label>
                        <label class="custom-upload w-100 mt-1">
                            <input type="file" name="picture" id="editPictureInput" accept="image/png, image/jpeg, image/jpg" />
                        </label>
                        <div class="mt-2">
                            <img id="editPicturePreview" src="#" alt="Preview" style="max-width:150px; display:none;" />
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <label class="block">Vendor Link</label>
                        <input type="url" class="form-control mt-1" name="vendor_link" id="editVendorLink" placeholder="Enter vendor link">
                    </div>

                    <div class="col-lg-12">
                        <label class="block">Description</label>
                        <textarea class="form-control mt-1" name="description" id="editDescription"></textarea>
                    </div>

                    <div class="col-lg-12">
                        <div class="form-check">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editIsActive">
                            <label class="form-check-label" for="editIsActive">Active</label>
                        </div>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
            </form>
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
                <form id="deleteForm"  method="post">
                    @csrf
                        <div class="d-flex justify-content-center align-items-center">
                            <img src="{{asset('resources/images/delete-items.svg')}}" alt="delete-location" class="img-fluid mb-3">
                        </div>
                        <div class="">
                            <h5 class="mb-1 fw-600">Are you sure?</h5>
                            <p class="mb-0"> You want to delete this item.</p>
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
                <span class="fw-600" style="width:200px; white-space: nowrap;">Filter by:</span>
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
<script>
    const subcategoryUrl = @json(route('categories.subcategories', ':id'));

    document.getElementById('categorySelect').addEventListener('change', function () {
        let categoryId = this.value;
        let subcategorySelect = document.getElementById('subcategorySelect');

        // Reset subcategories
        subcategorySelect.innerHTML = '<option value="">Select Sub Category</option>';

        if (categoryId) {
            let url = subcategoryUrl.replace(':id', categoryId);

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    data.forEach(sub => {
                        let option = document.createElement('option');
                        option.value = sub.id;
                        option.textContent = sub.sub_category_name;
                        subcategorySelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error fetching subcategories:', error));
        }
    });
</script>
<script>
document.getElementById('pictureInput').addEventListener('change', function(event) {
    let file = event.target.files[0];
    if (file) {
        let reader = new FileReader();
        reader.onload = function(e) {
            let preview = document.getElementById('picturePreview');
            preview.src = e.target.result;
            preview.style.display = "block";
        }
        reader.readAsDataURL(file);
    }
});
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".delete-btn").forEach(button => {
            button.addEventListener("click", function () {
                let id = this.getAttribute("data-id");
                let form = document.getElementById("deleteForm");
                form.setAttribute("action", `{{ route('delete.item', ':id') }}`.replace(':id', id));
            });
        });
    });
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".editBtn").forEach(button => {
        button.addEventListener("click", function() {
            let id = this.dataset.id;

            fetch(`{{ route('item.edit', ':id') }}`.replace(':id', id))
                .then(response => response.json())
                .then(data => {
                    // Set form action
                    document.querySelector("#editForm").action = `{{ route('item.update', ':id') }}`.replace(':id', id);

                    // Populate fields
                    document.getElementById("editName").value = data.name ?? '';
                    document.getElementById("editCategory").value = data.category_id ?? '';
                    
                    // Subcategory: dynamically populate
                    let subcategorySelect = document.getElementById("editSubCategory");
                    subcategorySelect.innerHTML = '<option value="">Select Sub Category</option>';
                    if (data.category && data.category.subcategories) {
                        data.category.subcategories.forEach(sub => {
                            let option = document.createElement("option");
                            option.value = sub.id;
                            option.text = sub.sub_category_name;
                            if (sub.id == data.sub_category_id) option.selected = true;
                            subcategorySelect.appendChild(option);
                        });
                    }

                    document.getElementById("editUnit").value = data.unit_id ?? '';
                    document.getElementById("editType").value = data.type ?? '';
                    document.getElementById("editUnitPrice").value = data.unit_price ?? '';

                    document.getElementById("editUnitApplicable").checked = (data.is_unit_applicable == 1);
                    document.getElementById("editAddMargin").checked = (data.add_margin == 1);
                    document.getElementById("editIsActive").checked = (data.is_active == 1);

                    document.getElementById("editVendorLink").value = data.vendor_link ?? '';
                    document.getElementById("editDescription").value = data.description ?? '';

                    // Image preview
                    if (data.picture) {
                        let preview = document.getElementById("editPicturePreview");
                        preview.src = "{{asset('/storage/app/public')}}"+'/'+data.picture;
                        preview.style.display = 'block';
                    }
                })
                .catch(error => console.error('Error fetching item:', error));
        });
    });
});
</script>

@endsection