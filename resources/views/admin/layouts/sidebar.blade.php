<!-- start sidebar-->
<div class="sidebgleft" id="sidebar-wrapper">
    <div class="sidebar-heading text-center pb-3">
        <img src="{{asset('resources/images/logo-blackstone.png')}}" alt="Serv Logo" class="logo" />
        <button class="btn p-0" id="closeSidebar">
            <svg width="13" height="13" viewBox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M0.707107 11.7071C0.316582 11.3166 0.316582 10.6834 0.707107 10.2929L10.6066 0.393398C10.9971 0.00287454 11.6303 0.00287416 12.0208 0.393398C12.4113 0.783923 12.4113 1.41709 12.0208 1.80761L2.12132 11.7071C1.7308 12.0976 1.09763 12.0976 0.707107 11.7071Z"
                fill="#0D0000" />
                <path fill-rule="evenodd" clip-rule="evenodd" d="M0.706956 0.707107C1.09748 0.316582 1.73064 0.316582 2.12117 0.707107L12.0207 10.6066C12.4112 10.9971 12.4112 11.6303 12.0207 12.0208C11.6301 12.4113 10.997 12.4113 10.6065 12.0208L0.706956 2.12132C0.316431 1.7308 0.316431 1.09763 0.706956 0.707107Z"
                fill="#0D0000" />
            </svg>
        </button>
    </div>
    <div class="list-group list-group-flush bg-transparent">
        <a class="list-group-item list-group-item-action list-group-item-light p-3 {{ ( request()->is('admin/dashboard') ) ? 'active' : '' }}" href="{{route('dashboard')}}">
            <span class="menu-icons"><img src="{{asset('resources/images/dashborad.svg')}}" alt=""/></span> Dashboard
        </a>
        <a class="list-group-item list-group-item-action list-group-item-light p-3 {{ ( request()->is('admin/customer') ) ? 'active' : '' }}" href="{{route('customer')}}">
            <span class="menu-icons"><img src="{{asset('resources/images/customer.svg')}}" alt=""/></span> Customers
        </a>
        <a class="list-group-item list-group-item-action list-group-item-light p-3 {{ ( request()->is('admin/estimate') ) ? 'active' : '' }}" href="{{route('estimate')}}">
            <span class="menu-icons"><img src="{{asset('resources/images/CurrencyCircleDollar.svg')}}" alt=""/></span> Estimates
        </a>
        <a class="list-group-item list-group-item-action list-group-item-light p-3" href="project.html">
            <span class="menu-icons"><img src="{{asset('resources/images/project.svg')}}" alt=""/></span> Projects
        </a>
    </div>
</div>
<!-- end sidebar-->