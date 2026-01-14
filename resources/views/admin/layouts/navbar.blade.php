<!-- start navbar-->
<nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container-fluid px-4">
        <button class="btn p-0" id="sidebarToggle">
            <svg fill="none" height="40" viewBox="0 0 24 24" width="40" xmlns="http://www.w3.org/2000/svg" id="fi_9091429">
                <path clip-rule="evenodd" d="m3 6c0-.55228.44772-1 1-1h16c.5523 0 1 .44772 1 1s-.4477 1-1 1h-16c-.55228 0-1-.44772-1-1zm0 6c0-.5523.44772-1 
                  1-1h10c.5523 0 1 .4477 1 1s-.4477 1-1 1h-10c-.55228 0-1-.4477-1-1zm0 6c0-.5523.44772-1 1-1h5c.55228 0 1 .4477 1 1s-.44772 1-1 1h-5c-.55228 0-1-.4477-1-1z" fill="rgb(0,0,0)" fill-rule="evenodd"></path>
            </svg>
        </button>
        <h5 class="mb-0 pb-0 ps-2"><img src="{{asset('resources/images/logo-blackstone.png')}}" alt="Serv Logo" class="logo" style="width:130px" /></h5>
        <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle user-profile d-flex align-items-center" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <div class="d-flex align-items-center">
                        <div class="" style="margin-top: 12px;">
                            <img src="{{asset('resources/images/settings-dark.svg')}}" alt="" width="24px" height="24px">
                        </div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end custom-dropdown" aria-labelledby="navbarDropdown">
                    <a class="dropdown-item" href="{{route('users')}}">
                        <img src="{{asset('resources/images/User.svg')}}" alt="" width="24px" height="24px"> Users
                    </a>
                    <a class="dropdown-item" href="{{route('roles')}}">
                        <img src="{{asset('resources/images/User.svg')}}" alt="" width="24px" height="24px"> Roles
                    </a>
                    <a class="dropdown-item" href="{{route('terms.conditions')}}">
                        <img src="{{asset('resources/images/files.svg')}}" alt="" width="24px" height="24px"> Terms and Conditions
                    </a>
                    <a class="dropdown-item" href="{{route('company.settings')}}">
                        <img src="{{asset('resources/images/buildings.svg')}}" alt="" width="24px" height="24px"> Company Settings
                    </a>
                    <a class="dropdown-item" href="{{route('global.settings')}}">
                        <img src="{{asset('resources/images/globe.svg')}}" alt="Global Settings" width="24px" height="24px"> Global Settings
                    </a>
                    <a class="dropdown-item" href="{{route('estimate.template')}}">
                        <img src="{{asset('resources/images/CurrencyCircleDollar.svg')}}" alt="Estimate Template" width="24px" height="24px"> Estimate Template
                    </a>
                </div>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle user-profile d-flex align-items-center" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <div class="d-flex align-items-center me-3">
                       <div class="avtar_01 me-2">
                            <img src="{{ Auth::guard('admin')->user()->photo ? asset('/public/images/admin/'.Auth::guard('admin')->user()->photo): asset('/public/images/admin/user.png') }}" alt="Admin Photo" class="fir-img" style="width: 100%;height: 100%;object-fit: cover;"/>
                        </div>
                        <div class="admin-view">
                            <p>{{ Auth::guard('admin')->user()->firstName. ' ' .Auth::guard('admin')->user()->lastName ?? 'Admin' }}</p>
                        </div>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end custom-dropdown" aria-labelledby="navbarDropdown">
                     <a class="dropdown-item" href="{{route('edit.profile')}}">
                        <img src="{{ asset('resources/images/edit-user.png') }}" alt="" width="24px" height="24px">
                        Edit Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <span class="menu-icons">
                                <img src="{{ asset('resources/images/logout.svg') }}" alt=""/>
                            </span>
                            Logout
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </div>
</nav>
<!-- end navbar-->