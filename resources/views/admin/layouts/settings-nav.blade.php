<div class="d-flex flex-wrap gap-2 p-2">
    <a href="{{ route('global.settings') }}" class="global-btn {{ request()->routeIs('global.settings') ? 'active' : '' }}">Items</a>
    <a href="{{ route('global.unit') }}" class="global-btn {{ request()->routeIs('global.unit') ? 'active' : '' }}">Unit</a>
    <a href="{{ route('project.type') }}" class="global-btn {{ request()->routeIs('project.type') ? 'active' : '' }}">Project Type</a>
    <a href="{{ route('lead.source') }}" class="global-btn {{ request()->routeIs('lead.source') ? 'active' : '' }}">Lead Source</a>
    <a href="{{ route('customer.status') }}" class="global-btn {{ request()->routeIs('customer.status') ? 'active' : '' }}">Customer Status</a>
    <a href="{{ route('estimate.status') }}" class="global-btn {{ request()->routeIs('estimate.status') ? 'active' : '' }}">Estimate Status</a>
    <a href="{{ route('change.order.status') }}" class="global-btn {{ request()->routeIs('change.order.status') ? 'active' : '' }}">Change order Status</a>
    <a href="{{ route('category.dropdown') }}" class="global-btn {{ request()->routeIs('category.dropdown') ? 'active' : '' }}">Category</a>
    <a href="{{ route('sub.category.dropdown') }}" class="global-btn {{ request()->routeIs('sub.category.dropdown') ? 'active' : '' }}">Sub Category</a>
    <a href="{{ route('assembly') }}" class="global-btn {{ request()->routeIs('assembly') ? 'active' : '' }}">Assembly</a>
    <a href="{{ route('duration') }}" class="global-btn {{ request()->routeIs('duration') ? 'active' : '' }}">Duration</a>
    <a href="{{ route('todo.status') }}" class="global-btn {{ request()->routeIs('todo.status') ? 'active' : '' }}">Todo Status</a>
    <a href="{{ route('todo.type') }}" class="global-btn {{ request()->routeIs('todo.type') ? 'active' : '' }}">Todo Type</a>
    <a href="{{ route('finance.company') }}" class="global-btn {{ request()->routeIs('finance.company') ? 'active' : '' }}">Finance Company</a>
    <a href="{{ route('questionnaire') }}" class="global-btn {{ request()->routeIs('questionnaire') ? 'active' : '' }}">Questionnaire</a>
    <a href="{{ route('department') }}" class="global-btn {{ request()->routeIs('department') ? 'active' : '' }}">Department</a>
</div>
