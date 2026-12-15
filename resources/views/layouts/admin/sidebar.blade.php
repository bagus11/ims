<aside class="main-sidebar sidebar-light-primary ims-sidebar">
    <a href="{{ url('home') }}" class="brand-link">
        <div id="60_container" hidden>
            <img src="{{asset('60.png')}}" alt="IMS">
        </div>
        <div id="logo_container">
            <img src="{{asset('icon.png')}}" alt="IMS">
        </div>
    </a>
    <div class="sidebar">
        @php
            $sidebarWords = preg_split('/\s+/', trim(auth()->user()->name));
            $sidebarInitials = strtoupper(mb_substr($sidebarWords[0] ?? '', 0, 1) . mb_substr($sidebarWords[1] ?? '', 0, 1));
            $sidebarRole = auth()->user()->roles->pluck('name')->first();
        @endphp
        <div class="user-panel">
            <div class="image">
                <span class="ims-avatar">{{ $sidebarInitials }}</span>
            </div>
            <div class="info">
                <div class="ims-user-name">{{auth()->user()->name}}</div>
                @if($sidebarRole)
                    <div class="ims-user-role">{{ $sidebarRole }}</div>
                @endif
            </div>
        </div>

        <nav>
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                @php
                    $menus = DB::table('menus')
                        ->join('permissions', 'permissions.name','=','menus.permission_name')
                        ->join('role_has_permissions', 'role_has_permissions.permission_id', '=', 'permissions.id')
                        ->join('roles', 'roles.id','role_has_permissions.role_id')
                        ->join('model_has_roles', 'model_has_roles.role_id', 'roles.id')
                        ->select('menus.*')
                        ->where('status',1)
                        ->where('model_has_roles.model_id', auth()->user()->id)
                        ->orderBy('order','asc')
                        ->get();
                @endphp
                @foreach ($menus as $item)
                    @if($item->type == 1)
                        <li class="nav-item">
                            <a href="{{$item->link}}" class="nav-link">
                                <ion-icon name="{{$item->icon}}"></ion-icon>
                                <p class="ml-2">{{$item->name}}</p>
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            @php
                                $submenus = DB::table('submenus')->select('submenus.*')
                                        ->join('permissions','permissions.name','=','submenus.permission_name')
                                        ->join('role_has_permissions', 'role_has_permissions.permission_id', '=', 'permissions.id')
                                        ->join('roles', 'roles.id','role_has_permissions.role_id')
                                        ->join('model_has_roles', 'model_has_roles.role_id', 'roles.id')
                                        ->where('submenus.id_menus', $item->id)
                                        ->where('submenus.status', 1)
                                        ->where('model_has_roles.model_id', auth()->user()->id)
                                        ->orderBy('order','asc')
                                        ->get();
                            @endphp
                             <a href="#" class="nav-link">
                                <ion-icon name="{{$item->icon}}"></ion-icon>
                                <p class="ml-2">{{$item->name}}<i class="right fas fa-angle-left"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                @foreach ($submenus as $row)
                                    <li class="nav-item">
                                        <a href="{{$row->link}}" class="nav-link">
                                            <p>{{$row->name}}</p>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>   
                    @endif
                @endforeach
            </ul>
        </nav>
    </div>
</aside>