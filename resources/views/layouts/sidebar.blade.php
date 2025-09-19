@php
    $menus = [
    1 => [
     (object) [
     'title' => 'Dashboard',
     'path' => 'dashboard',
     'icon' => 'fas fa-fw fa-tachameter-alt',
        ],
        (object) [
     'title' => 'Anak',
     'path' => 'resident',
     'icon' => 'fas fa-fw fa-table',
        ],
    ],

    2 => [
     (object) [
     'title' => 'Dashboard',
     'path' => 'dashboard',
     'icon' => 'fas fa-fw fa-tachameter-alt',
        ],
    ],
];
@endphp



<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                
                </div>
                <div class="sidebar-brand-text mx-3">SITPA</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            

<!-- Nav Item - Dashboard -->
<li class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
    <a class="nav-link d-flex align-items-center" href="/dashboard" style="text-decoration: none;">
        <i class="fas fa-fw fa-tachometer-alt me-2"></i>
        <span>Dashboard</span>
    </a>
</li>



           <!-- Divider -->
           {{--<hr class="sidebar-divider">--}}

           <!-- Heading -->
        {{-- <div class="sidebar-heading">
         //       Manajemen Pendaftaran Anak 
         //   </div> --}}

     <!-- Nav Item -->
@foreach ($menus[auth()->user()->role_id] as $menu)
    @if(strtolower($menu->title) !== 'dashboard')
        <li>
            <a href="{{ url($menu->path) }}" 
               class="flex items-center gap-2 px-4 py-2 text-white hover:text-gray-200 no-underline 
               {{ request()->is($menu->path.'*') ? 'bg-blue-700 font-bold rounded-md' : '' }}">
                
                {{-- Icon --}}
                @if($menu->icon)
                    <i class="{{ $menu->icon }}"></i>
                @endif

                {{-- Judul menu --}}
                <span>{{ $menu->title }}</span>
            </a>
        </li>
    @endif
@endforeach






            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
           
        </ul>