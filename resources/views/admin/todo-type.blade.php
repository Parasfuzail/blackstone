@extends('admin/layouts.master') @section('content')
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
                        <h5 class="mb-0 fw-600">Todo Type</h5>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-primary px-3 py-2 fw-bold border-0" id="addLocationBtn" data-bs-toggle="modal" data-bs-target="#addItemsModal">Add Todo Type</button>
                        <input type="search" class="form-control" placeholder="Search todo type..." id="customSearchBox" style="width: 200px;">
                    </div>
                </div>
                <table class="isplay w-100" id="company-settings-table">
                    <thead>
                        <tr>
                            <th scope="col" class="w-100">Todo Type</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach( $todotypes as $todotype )
                        <tr>
                            <td>{{$todotype->todo_type}}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <button class="btn btn-success btn_32" data-bs-toggle="modal" data-bs-target="#editItemsModal{{ $todotype->id }}">
                                        <img src="{{asset('resources/images/pencil-white.svg')}}" alt="">
                                    </button>
                                    <button class="btn btn-danger btn_32" data-bs-toggle="modal" data-bs-target="#deleteItemsModal{{ $todotype->id }}">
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
<div class="modal fade" id="addItemsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Add Todo Type</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('add.type')}}" method="post">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="companyName">Todo type</label>
                        <input type="text" class="form-control mt-1" id="companyName" name="todo_type" placeholder="Enter todo type" required>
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
@foreach( $todotypes as $todotype )
<div class="modal fade" id="editItemsModal{{ $todotype->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Todo Type</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('edit.type', $todotype->id ) }}" method="post">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="companyName">Todo type</label>
                        <input type="text" class="form-control mt-1" id="companyName" name="todo_type"  placeholder="Enter todo type" value="{{$todotype->todo_type}}">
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
@endforeach

<!-- Delete Items Modal -->
@foreach( $todotypes as $todotype )
<div class="modal fade" id="deleteItemsModal{{ $todotype->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Todo Type</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <form action ="{{ route( 'delete.type', $todotype->id ) }}" method="post">
                    @csrf
                    <div class="d-flex justify-content-center align-items-center">
                        <img src="{{asset('resources/images/delete-items.svg')}}" alt="delete-location" class="img-fluid mb-3">
                    </div>
                    <div class="">
                        <h5 class="mb-1 fw-600">Are you sure</h5>
                        <p class="mb-0"> You want to delete this todo type? This action cannot be undone.</p>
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
@endforeach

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
@endsection