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
                        <h5 class="mb-0 fw-600">Estimate Status</h5>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-primary px-3 py-2 fw-bold border-0" id="addLocationBtn" data-bs-toggle="modal" data-bs-target="#addItemsModal">Add Estimate Status</button>
                        <input type="search" class="form-control" placeholder="Search estimate status..." id="customSearchBox" style="width: 200px;">
                    </div>
                </div>
                <table class="isplay w-100" id="company-settings-table">
                    <thead>
                        <tr>
                            <th scope="col" class="w-50">Estimate Status</th>
                            <th scope="col" class="w-25">Value</th>
                            <th scope="col" class="w-25">Color</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                         @foreach($estimateStatuses as $estimateStatus )
                        <tr>
                            <td>{{ $estimateStatus->estimate_status }}</td>
                            <td>{{ $estimateStatus->estimate_value }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="color-box" style="background-color: {{ $estimateStatus->estimate_color }};"></div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <button class="btn btn-success btn_32 editBtn" data-bs-toggle="modal" data-id="{{ $estimateStatus->id }}"  data-estimate_status="{{ $estimateStatus->estimate_status }}"  data-estimate_value="{{ $estimateStatus->estimate_value }}"  data-estimate_color="{{ $estimateStatus->estimate_color }}" data-is_default="{{ $estimateStatus->is_default }}"  data-bs-target="#editItemsModal">
                                        <img src="{{asset('resources/images/pencil-white.svg')}}" alt="">
                                    </button>
                                    <button class="btn btn-danger btn_32 delete-btn" data-bs-toggle="modal" data-bs-target="#deleteItemsModal" data-id="{{ $estimateStatus->id }}">
                                        <img src="{{asset('resources/images/trash-white.svg')}}" alt="">
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        <!--<tr>-->
                        <!--    <td>Pending</td>-->
                        <!--    <td>Pending Client Review</td>-->
                        <!--    <td>-->
                        <!--        <div class="d-flex align-items-center gap-2">-->
                        <!--            <div class="color-box" style="background-color: #bb911f;"></div>-->
                        <!--        </div>-->
                        <!--    </td>-->
                        <!--    <td>-->
                        <!--        <div class="d-flex align-items-center gap-2">-->
                        <!--            <button class="btn btn-success btn_32" data-bs-toggle="modal" data-bs-target="#editItemsModal">-->
                        <!--                <img src="{{asset('resources/images/pencil-white.svg')}}" alt="">-->
                        <!--            </button>-->
                        <!--            <button class="btn btn-danger btn_32" data-bs-toggle="modal" data-bs-target="#deleteItemsModal">-->
                        <!--                <img src="{{asset('resources/images/trash-white.svg')}}" alt="">-->
                        <!--            </button>-->
                        <!--        </div>-->
                        <!--    </td>-->
                        <!--</tr>-->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Items Modal -->
<div class="modal fade" id="addItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Add Estimate Status</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('estimate-status.store') }}" method="post">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="companyName">Estimate Status</label>
                        <input type="text" class="form-control mt-1" id="companyName" name="estimate_status" placeholder="Enter estimate status">
                    </div>
                    <div class="form-group mb-3">
                        <label for="companyName">Value</label>
                        <input type="text" class="form-control mt-1" id="companyName" name="estimate_value" placeholder="Enter value">
                    </div>
                    <div class="d-flex align-items-center gap-4">
                        <div class="form-group d-flex align-items-center gap-2">
                            <label for="companyName">Color</label>
                            <input type="color" class=" form-control-color p-0 " id="companyName" name="estimate_color" placeholder="Enter color">
                        </div>
                        <div class="form-check m-0">
                            <!-- hidden always sends false -->
                             <input type="hidden" name="is_default" value="0">
                            <!-- checkbox sends true when checked -->
                            <input class="form-check-input" type="checkbox" name="is_default" id="flexCheckDefault" value="1">
                            <label class="form-check-label" for="flexCheckDefault">
                                Default
                            </label>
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
</div>

<!-- Edit Items Modal -->
<div class="modal fade" id="editItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Estimate Status</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editForm" action="" method="post">
                    @csrf
                    <input type="hidden" id="edit-id" name="id">
                    <div class="form-group mb-3">
                        <label for="companyName">Estimate Status</label>
                        <input type="text" class="form-control mt-1" name="estimate_status" id="edit-status">
                    </div>
                    <div class="form-group mb-3">
                        <label for="companyName">Value</label>
                        <input type="text" class="form-control mt-1" name="estimate_value" id="edit-value" >
                    </div>
                    <div class="d-flex align-items-center gap-4">
                        <div class="form-group d-flex align-items-center gap-2">
                            <label for="companyName">Color</label>
                            <input type="color" class=" form-control-color p-0 " name="estimate_color" id="edit-color">
                        </div>
                        <div class="form-check m-0">
                            <input class="form-check-input" type="checkbox" name="is_default" id="flexCheckDefault1" checked>
                            <label class="form-check-label" for="flexCheckDefault1">
                                Default
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Items Modal -->
<div class="modal fade" id="deleteItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Estimate Status</h1>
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
                        <p class="mb-0"> You want to delete this estimate status? This action cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                </form>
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
      
        $('#customSearchBox').on('keyup', function () {
            table.search(this.value).draw();
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".delete-btn").forEach(button => {
            button.addEventListener("click", function () {
                let id = this.getAttribute("data-id");
                let form = document.getElementById("deleteForm");
                form.setAttribute("action", `{{ route('delete.estimate-status', ':id') }}`.replace(':id', id));
            });
        });
    });
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".editBtn").forEach(button => {
        button.addEventListener("click", function() {
            let form = document.getElementById("editForm");
            let id = this.dataset.id;
            let status = this.dataset.estimate_status;
            let value = this.dataset.estimate_value;
            let color = this.dataset.estimate_color;
            let isDefault = this.dataset.is_default;
            console.log(id,status,value, color, isDefault);

            // Set values in modal inputs
            document.getElementById("edit-id").value = id;
            document.getElementById("edit-status").value = status;
            document.getElementById("edit-value").value = value;
            document.getElementById("edit-color").value = color;

            // Set checkbox
            document.getElementById("flexCheckDefault1").checked = (isDefault == 1 || isDefault === "true");

            // If you want to update form action dynamically
              form.setAttribute("action", `{{ route('update.estimate-status', ':id') }}`.replace(':id', id));
        });
    });
});
</script>
@endsection