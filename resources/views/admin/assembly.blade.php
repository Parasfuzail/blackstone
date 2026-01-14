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
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="row">
    <div class="d-flex gap-4 items-start col-12">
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
        <div class="w-100">
            <div class="card global-shadow p-4 w-100">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="mb-0 fw-600">Assembly</h5>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-primary px-3 py-2 fw-bold border-0" id="addLocationBtn" data-bs-toggle="modal" data-bs-target="#AddAssemblyModal">Add Assembly</button>
                        <input type="search" class="form-control" placeholder="Search by assembly name" id="customSearchBox" style="width: 200px;" />
                    </div>
                </div>
                <table class="isplay w-100" id="company-settings-table">
                    <thead>
                        <tr>
                            <th scope="col" class="w-100">Assambly Name</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assemblies as $assembly)
                        <tr>
                            <td>{{ $assembly->name }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <button class="btn btn-success btn_32 editBtn" data-bs-toggle="modal" data-assembly-id="{{ $assembly->id }}" data-assembly-name="{{ $assembly->name }}" data-bs-target="#editAssemblyModal">
                                        <img src="{{asset('resources/images/pencil-white.svg')}}" alt="">
                                    </button>
                                    
                                    
                                    <button class="btn btn-danger btn_32 delete-btn" data-bs-toggle="modal"  data-assembly-id="{{ $assembly->id }}"  data-bs-target="#deleteAssemblyModal">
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

<!-- Add Items Modal -->
<div class="modal fade" id="AddAssemblyModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Add Assembly</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="" id="addAssemblyForm">
                    <div class="form-group mb-3">
                        <label for="assemblyName">Assembly</label>
                        <input type="text" class="form-control mt-1" id="assemblyName" placeholder="Enter assembly">
                    </div>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" data-bs-toggle="modal">Add</button>
            </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editAssemblyModal" tabindex="-1" aria-labelledby="editAssemblyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                   <!--<h1 class="modal-title fs-5 fw-600" id="exampleModalLabel" contenteditable="true">Add Assembly-->
                   <!--     </h1>-->
                <div class="d-flex align-items-center ">
                  <input type="text" id="titleInput" name="assembly_name" class="form-control form-control-sm me-2 edit-input">
              <button class="btn btn-sm btn-dark me-1" onClick="updateAssembly()">
                <i class="bi bi-save"></i>
              </button>
              <div id="messageArea" class="alert d-none" role="alert" style="font-size:10px;white-space: nowrap;"></div>
              </div>
              
                
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              
               
             
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="datatable-custom-filters d-flex align-items-center"></div>
                        <input type="search" class="form-control" placeholder="Search items..." id="customSearchBox" style="width: 200px;">

                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <input type="hidden" id="assemblyId" value=""> 
                        <button class="btn btn-primary px-3 py-2 fw-bold border-0" id="addLocationBtn" data-bs-toggle="modal" data-bs-target="#addItemsModal">Add Items</button>
                    </div>
                </div>

                <table class="isplay w-100" id="AssemblyItemsList">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope=" col">Category</th>
                            <th scope="col">Sub Category</th>
                            <th scope=" col">Unit</th>
                            <th scope="col">Unit Price</th>
                            <th scope=" col">Picture</th>
                            <th scope="col">Note</th>
                            <th scope=" col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- add item  -->
<div class="modal fade" id="addItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel" contenteditable="true">Add to
                            Assembly</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="datatable-custom-filters d-flex align-items-center"></div>
                        <input type="search" class="form-control" placeholder="Search items..." id="customSearchBox" style="width: 200px;">
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-primary px-3 py-2 fw-bold border-0" onClick="addItems()">Add Items</button>
                    </div>
                </div>
                <div id="AssemblyItemsList_wrapper" class="dataTables_wrapper no-footer">
                    <form id="addItemsForm">
                    <table id="add_itm" class="isplay w-100 dataTable" style="width:100%">
                        <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" id="select-all">
                                </th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Sub Category</th>
                                <th>Unit</th>
                                <th>Unit Price</th>
                            </tr>
                        </thead>
                        <tbody id="allItemsList">
                        </tbody>
                    </table>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Delete Assembly Modal -->
<div class="modal fade" id="deleteAssemblyModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Assembly</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body text-center">
                 <form id="deleteAssemblyForm"  method="post">
                    @csrf
                <div class="d-flex justify-content-center align-items-center">
                    <img src="{{asset('resources/images/delete-items.svg')}}" alt="delete-location" class="img-fluid mb-3">
                </div>
                <div class="">
                    <h5 class="mb-1 fw-600">Are you sure</h5>
                    <p class="mb-0"> You want to delete this assembly? This action cannot be undone.
                    </p>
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



<!-- Delete Items Modal -->
<div class="modal fade" id="deleteItemModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Assembly Item</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body text-center">
                 <form id="deleteItemForm"  method="post">
                    @csrf
                <div class="d-flex justify-content-center align-items-center">
                    <img src="{{asset('resources/images/delete-items.svg')}}" alt="delete-location" class="img-fluid mb-3">
                </div>
                <div class="">
                    <h5 class="mb-1 fw-600">Are you sure</h5>
                    <p class="mb-0"> You want to delete this assembly item? This action cannot be undone.
                    </p>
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
                $('#customSearchBox').on('keyup', function () {
                    table.search(this.value).draw();
                });
            });
</script>
<script>
    $(document).ready(function () {
                var table = $('#add_itm').DataTable({
                    searching: false,
                    columnDefs: [{
                        orderable: false,
                        className: 'select-checkbox',
                        targets: 0
                    }],
                    order: [[1, 'asc']]
                });
                $('#select-all').on('click', function () {
                    var rows = table.rows({ 'search': 'applied' }).nodes();
                    $('input.row-checkbox', rows).prop('checked', this.checked);
                });
                $('#example tbody').on('change', 'input.row-checkbox', function () {
                    if (!this.checked) {
                        $('#select-all').prop('checked', false);
                    } else {
                        var allChecked = $('.row-checkbox:checked').length === $('.row-checkbox').length;
                        $('#select-all').prop('checked', allChecked);
                    }
                });
                $('#customSearchBox').on('keyup', function () {
                    table.search(this.value).draw();
                });
            });
</script>
<script>
    $(document).ready(function () {
                const table = $('#AssemblyItemsList').DataTable({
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
                    <option value="New sub cate">New sub cate</option>
                    <option value="Sub category 3june">Sub category 3june</option>
                    <option value="Water Pipe">Water Pipe</option>
                    </select>
                `);

                // Initialize Select2 AFTER adding the selects
                $('#categoryDropdown, #subCategoryDropdown, #statusDropdown').select2({
                    minimumResultsForSearch: Infinity,
                    width: 'style'
                });

                // Filtering logic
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
            
            
    // Step 1: Add Assembly
$('#addAssemblyForm').on('submit', function(e) {
    e.preventDefault();
    let name = $('#assemblyName').val();

    // Use Blade route() helper for named route
    $.post("{{ route('assembly.store') }}", 
        { 
            name, 
            _token: $('meta[name="csrf-token"]').attr('content') 
        }, 
        function(res) {
            let assemblyId = res.id;
            $('#assemblyId').val(assemblyId);
            $('#titleInput').val(res.name);
            // Step 2: Open Edit Assembly Modal using named route
            openEditAssemblyModal(assemblyId);
        }
    );
});

$(document).on('click', '.editBtn', function () {
    let assemblyId = $(this).data('assembly-id');
    let assemblyName = $(this).data('assembly-name');
    
    $('#assemblyId').val(assemblyId);
    $('#titleInput').val(assemblyName);
    
    openEditAssemblyModal(assemblyId);
});


// $(document).on('click', '#addLocationBtn', function () {
//     console.log("add items button clicked");
    
//     let assemblyId = $("#assemblyId").val();
//     console.log(assemblyId);
    
//     let url = "{{ route('items') }}";

//     $.get(url, function(res) {
//         console.log("response:", res);

//         let tbody = '';
//         if (res.length > 0) {
//             res.forEach(function(item) {
//                 tbody += `
//                     <tr>
//                         <td><input type="checkbox" class="row-checkbox" value="${item.id}"></td>
//                         <td>${item.name}</td>
//                         <td>${item.category ? item.category.category_name : '-'}</td>
//                         <td>${item.sub_category ? item.sub_category.name : '-'}</td>
//                         <td>${item.unit ? item.unit.unit_name : '-'}</td>
//                         <td>$${item.unit_price ?? 0}</td>
//                     </tr>`;
//             });
//         } else {
//             tbody = `<tr>
//                         <td colspan="6" class="text-center text-muted">
//                             No items available.
//                         </td>
//                     </tr>`;
//         }

//         $('#allItemsList').html(tbody);
//     });
// });


$(document).on('click', '#addLocationBtn', function () {

    let assemblyId = $("#assemblyId").val();

    // Step 1: Get all items
    let urlAllItems = "{{ route('items') }}";
    $.get(urlAllItems, function(allItems) {

        // Step 2: Get already added items for this assembly
        let urlAssemblyItems = "{{ route('assembly.items', ':id') }}";
        urlAssemblyItems = urlAssemblyItems.replace(':id', assemblyId);

        $.get(urlAssemblyItems, function(assemblyItems) {

            // Step 3: Get the IDs of already added items
            let addedIds = assemblyItems.map(item => item.id);

            // Step 4: Build table excluding already added items
            let tbody = '';
            if (allItems.length > 0) {
                allItems.forEach(function(item) {
                    if (!addedIds.includes(item.id)) {
                        tbody += `
                            <tr>
                                <td><input type="checkbox" class="row-checkbox" value="${item.id}"></td>
                                <td>${item.name}</td>
                                <td>${item.category ? item.category.category_name : '-'}</td>
                                <td>${item.subCategory ? item.subCategory.sub_category_name : '-'}</td>
                                <td>${item.unit ? item.unit.unit_name : '-'}</td>
                                <td>$${item.unit_price ?? 0}</td>
                            </tr>`;
                    }
                });
            }

            if (!tbody) {
                tbody = `<tr>
                            <td colspan="6" class="text-center text-muted">
                                No items available.
                            </td>
                        </tr>`;
            }

            $('#allItemsList').html(tbody);
        });
    });
});





// Step 2: Load Edit Assembly
// function openEditAssemblyModal(assemblyId) {
//     $('#editAssemblyModal').modal('show');
//     $.get(`/admin/assemblies/${assemblyId}/items`, function(res) {
//         $('#AssemblyItemsList tbody').html(renderItems(res));
//     });
// }


function openEditAssemblyModal(assemblyId) {
    $('#editAssemblyModal').data('assembly-id', assemblyId).modal('show');

    let url = "{{ route('assembly.items', ':id') }}";
    url = url.replace(':id', assemblyId);

    $.get(url, function(res) {
        let tbody = '';

        if (res.length > 0) {
            res.forEach(function(item) {
                 tbody += `
                        <tr>
                            <td>${item.name}</td>
                            <td>${item.category ? item.category.category_name : '-'}</td>
                            <td>${item.sub_category ? item.sub_category.sub_category_name : '-'}</td>
                            <td>${item.unit ? item.unit.unit_name : '-'}</td>
                            <td>$${item.unit_price ?? ''}</td>
                            <td>
                                ${item.picture 
                                    ? `<a href="../storage/app/public/${item.picture}" 
                                            data-lightbox="item-gallery" 
                                            data-title="Item Image">
                                            <img src="../storage/app/public/${item.picture}" 
                                                 alt="Preview" 
                                                 class="img-thumbnail" 
                                                 style="width: 40px; height: 40px; object-fit: cover;" />
                                       </a>` 
                                    : ''}
                            </td>
                            <td>${item.note ?? ''}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <button class="btn btn-danger btn_32 deleteItemBtn" 
                                            data-assembly-id="${assemblyId}" data-item-id="${item.id}">
                                        <img src="{{ asset('resources/images/trash-white.svg') }}" alt="">
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
            });
        } else {
            tbody = `<tr>
                        <td colspan="8" class="text-center text-muted">
                            No items in this assembly. <strong>Add items to assembly.</strong>
                        </td>
                     </tr>`;
        }

        $('#AssemblyItemsList tbody').html(tbody);
    });
}

function updateAssembly() {
    
    let assemblyId = $("#assemblyId").val();
    let assemblyName = $("#titleInput").val();

    const url = "{{ route('update.assembly', ':id') }}".replace(':id', assemblyId);

    $.ajax({
        url: url,
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            name: assemblyName
        },
        success: function (response) {
            // update the visible title
            // const titleText = document.getElementById("titleText");
            // if (titleText) titleText.textContent = questionnaireTitle;

            // cancelEdit();

            // show success message
            const messageArea = document.getElementById("messageArea");
            messageArea.className = "alert alert-success";
            messageArea.textContent = response.message || "Updated!";
            messageArea.classList.remove("d-none");

            // auto-hide after 3s
            setTimeout(() => messageArea.classList.add("d-none"), 3000);
        },
        error: function (xhr) {
            console.error("Error updating title:", xhr.responseText);

            const messageArea = document.getElementById("messageArea");
            messageArea.className = "alert alert-danger";
            messageArea.textContent = "Failed to update assembly title.";
            messageArea.classList.remove("d-none");

            // auto-hide after 5s
            setTimeout(() => messageArea.classList.add("d-none"), 5000);
        }
    });
}

function addItems() {
    let assemblyId = $("#assemblyId").val(); // from hidden field
    let selectedItems = [];

    $(".row-checkbox:checked").each(function () {
        selectedItems.push($(this).val());
    });

    if (selectedItems.length === 0) {
        alert("Please select at least one item.");
        return;
    }

    $.ajax({
        url: "{{ route('assembly.addItems', ':id') }}".replace(':id', assemblyId),
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            items: selectedItems
        },
        success: function (res) {
            console.log("Items added:", res);

            // Close "Add Items" modal
            $("#addItemsModal").modal("hide");

            // Refresh edit modal with updated items
            openEditAssemblyModal(assemblyId);
        },
        error: function (xhr) {
            console.error("Error adding items:", xhr.responseText);
            alert("Failed to add items. Try again.");
        }
    });
}


</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".delete-btn").forEach(button => {
            button.addEventListener("click", function () {
                let id = this.getAttribute("data-assembly-id");
                let form = document.getElementById("deleteAssemblyForm");
                form.setAttribute("action", `{{ route('assembly.delete', ':id') }}`.replace(':id', id));
            });
        });
    });
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    // event delegation since rows are added dynamically
    $(document).on("click", ".deleteItemBtn", function () {
        let assemblyId = $(this).data("assembly-id");
        let itemId = $(this).data("item-id");

        // set the delete form action dynamically
        let url = "{{ route('assembly.items.delete', [':assemblyId', ':itemId']) }}";
        url = url.replace(':assemblyId', assemblyId).replace(':itemId', itemId);

        $("#deleteItemForm").attr("action", url);

        // open the delete modal
        $("#deleteItemModal").modal("show");
    });

    // handle form submit with AJAX
    $("#deleteItemForm").on("submit", function (e) {
        e.preventDefault();

        let url = $(this).attr("action");

        $.ajax({
            url: url,
            type: "DELETE",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function (res) {
                if (res.success) {
                    $("#deleteItemModal").modal("hide");

                    // reload the assembly items list
                    let assemblyId = $('#editAssemblyModal').data('assembly-id');
                    openEditAssemblyModal(assemblyId);
                }
            }
        });
    });
});
</script>


@endsection