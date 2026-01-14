@extends('admin/layouts.master') @section('content')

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
                        <h5 class="mb-0 fw-600">Sub Category</h5>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-primary px-3 py-2 fw-bold border-0" id="addLocationBtn" data-bs-toggle="modal" data-bs-target="#addItemsModal">Add Sub Category</button>
                        <input type="search" class="form-control" placeholder="Search sub category..." id="customSearchBox" style="width: 200px;">
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="isplay w-100" id="sub-category-table">
                        <thead>
                            <tr>
                                <th scope="col">Category</th>
                                <th scope="col" class="text-nowrap">Sub Category</th>
                                <th scope="col">Questionnaire</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ( $subCategories as $subCategory )
                                <tr>
                                    <td>{{ $subCategory->category->category_name }}</td>
                                    <td>{{ $subCategory->sub_category_name }}</td>
                                    <td>
                                        {{ $subCategory->questionnaire ? $subCategory->questionnaire->questionnaire_name : '' }}
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <button class="btn btn-success btn_32" data-bs-toggle="modal" data-bs-target="#editItemsModal{{ $subCategory->id }}">
                                                <img src="{{asset('resources/images/pencil-white.svg')}}" alt="">
                                            </button>
                                            <button class="btn btn-danger btn_32" data-bs-toggle="modal" data-bs-target="#deleteItemsModal{{ $subCategory->id }}">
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
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 fw-600" id="exampleModalLabel">Add Sub Category</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('add.sub.category') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="companyName">Category</label>
                        <select class="form-select mt-1" name="category_id" aria-label="Default select example">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="companyName">Sub Category</label>
                        <input type="text" class="form-control mt-1" name ="sub_category_name" id="companyName" placeholder="Enter sub category">
                    </div>
                    <div class="mb-3">
                        <label for="companyName">Questionnaire</label>
                        <select class="form-select mt-1" aria-label="Default select example" name="questionnaire_id">
                            <option value="">Select Questionnaire</option>
                            @foreach($questionnaires as $questionnaire)
                                <option value="{{ $questionnaire->id }}">
                                    {{ $questionnaire->questionnaire_name }}
                                </option>
                            @endforeach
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
</div>

<!-- Edit Items Modal -->
@foreach ( $subCategories as $subCategory )
<div class="modal fade" id="editItemsModal{{ $subCategory->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Sub Category</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('edit.sub.category', $subCategory->id ) }}" method="post">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="companyName">Category</label>
                         <select class="form-select mt-1" name="category_id" aria-label="Select Category">
                            @foreach ( $categories as $category )
                                <option value="{{ $category->id }}" {{ $subCategory->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="companyName">Sub Category</label>
                        <input type="text" class="form-control mt-1" id="companyName" name="sub_category_name" value="{{ $subCategory->sub_category_name }}">
                    </div>
                   <div class="form-group mb-3">
                        <label for="companyName">Questionnaire</label>
                        <select class="form-select mt-1" aria-label="Default select example" name="questionnaire_id">
                            <option value="">Select Questionnaire</option>
                            @foreach($questionnaires as $questionnaire)
                                <option value="{{ $questionnaire->id }}"
                                    {{ old('questionnaire_id', $subCategory->questionnaire_id ?? '') == $questionnaire->id ? 'selected' : '' }}>
                                    {{ $questionnaire->questionnaire_name }}
                                </option>
                            @endforeach
                        </select>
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
@foreach ( $subCategories as $subCategory )
<div class="modal fade" id="deleteItemsModal{{ $subCategory->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Category</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <form action="{{ route('delete.sub.category', $subCategory->id ) }}" method="post">
                    @csrf
                    <div class="d-flex justify-content-center align-items-center">
                        <img src="{{asset('resources/images/delete-items.svg')}}" alt="delete-location" class="img-fluid mb-3">
                    </div>
                    <div class="">
                        <h5 class="mb-1 fw-600">Are you sure</h5>
                        <p class="mb-0"> You want to delete this category? This action cannot be undone.
                        </p>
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
                const table = $('#sub-category-table').DataTable({
                    dom: 't<"bottom"ip><"clear">',
                    language: {
                        search: "",
                        searchPlaceholder: "Search items..."
                    },
                    autoWidth: false,
                    columnDefs: [
                        // { targets: '_all', className: 'text-inherit' }
                    ]
                });

                $('#customSearchBox').on('keyup', function () {
                    table.search(this.value).draw();
                });
            });
</script>
@endsection