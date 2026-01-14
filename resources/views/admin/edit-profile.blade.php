@extends('admin.layouts.master') @section('content')
<div class="content-wrapper">
    <div class="mb-3 bg-white rounded15 p-4 position-relative col-lg-6 mx-auto border_1">

        <div class="card w-100 pt-3">
            <form action="{{ route('update.profile') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="avatar-upload">
                    <div class="avatar-edit">
                        <input type="file" name="photo" id="imageUpload" accept=".png, .jpg, .jpeg" />
                        <label for="imageUpload">
                            <svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13.2 6.666L11.55 5.014v7.277a1.042 1.042 0 1 1-2.084 0V5.014L7.814 6.666a1 1 0 0 1-1.414-1.414l3.43-3.43a1 1 0 0 1 1.414 0l3.43 3.43a1 1 0 0 1-1.414 1.414zM17.174 11.666a1.042 1.042 0 0 0-1.042 1.042v2.917H4.882v-2.917a1.042 1.042 0 0 0-2.083 0v3.125a2.084 2.084 0 0 0 2.083 2.083h11.667a2.084 2.084 0 0 0 2.083-2.083v-3.125a1.042 1.042 0 0 0-1.042-1.042z"
                                fill="#0F172A" />
                            </svg>
                        </label>
                    </div>
                    <div class="avatar-preview">
                        <div id="imagePreview" style="background-image: url('{{ Auth::guard('admin')->user()->photo ? asset('/public/images/admin/'.Auth::guard('admin')->user()->photo): asset('/public/images/admin/user.png') }}');">
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label text_black fw-500 font-14">First name</label>
                    <input type="text" name="firstName" class="form-control" placeholder="Enter first name" value="{{Auth::guard('admin')->user()->firstName}}">
                </div>
                <div class="mb-3">
                    <label class="form-label text_black fw-500 font-14">Last name</label>
                    <input type="text" name="lastName" class="form-control" placeholder="Enter last name" value="{{Auth::guard('admin')->user()->lastName}}">
                </div>
                <div class="mb-3">
                    <label class="form-label text_black fw-500 font-14">Email address</label>
                    <input type="text" class="form-control" value="{{Auth::guard('admin')->user()->email}}" disabled>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary theme-btn">Update Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Image Preview Script -->
<script>
    document.getElementById("imageUpload").addEventListener("change", function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById("imagePreview").style.backgroundImage = `url(${e.target.result})`;
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection