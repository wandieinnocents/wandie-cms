<!-- Vertical menu side bar  -->
<div class="vertical-menu bg-dark ">
    <div data-simplebar class="h-100">
        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Stargit ddt -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <!-- <li class="menu-title" data-key="t-menu">Menu</li> -->
                {{-- home dashboard --}}
                @can('dashboard-list')
                <li style="color:#ffffff; !important">
                    <a href="/admin/dashboard" class="has-arow" style="color:#ffffff; !important">
                        <i class="fas fa-home" style="color:#ffffff; !important"></i>
                        <span data-key="t-apps" style="color:#ffffff;">Dashboard</span>
                    </a>
                </li>
                @endcan



                @php $websiteModules = app(\App\Services\Modules\WebsiteModules::class); @endphp
                @foreach ($websiteModules->sidebarGroups(Auth::user()) as $groupKey => $group)
                    @if (count($group['items']) === 1)
                        @php $module = reset($group['items']); @endphp
                        <li>
                            <a href="{{ $module['url'] }}" style="color:#ffffff;">
                                <i data-feather="{{ $group['icon'] }}" style="color:#ffffff;"></i>
                                <span style="color:#ffffff;">{{ $group['label'] }}</span>
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="javascript: void(0);" class="has-arrow" style="color:#ffffff;">
                                <i data-feather="{{ $group['icon'] }}" style="color:#ffffff;"></i>
                                <span style="color:#ffffff;">{{ $group['label'] }}</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                                @foreach ($group['items'] as $module)
                                    <li>
                                        <a href="{{ $module['url'] }}">
                                            <span style="color:#ffffff;">{{ $module['label'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endif
                @endforeach

                {{-- accomodation category --}}
                @can('apartment-category-list')
                <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i class="fas fa-location-arrow" style="color:#ffffff; !important"></i>
                        <span data-key="t-apps" style="color:#ffffff;"> Category</span>
                    </a>

                    <ul class="sub-menu" aria-expanded="false">
                        @can('apartment-category-create')
                        <li>
                            <a href="/apartment_categories/create">
                                <span data-key="t-calendar" style="color:#ffffff;">Add Category</span>
                            </a>
                        </li>
                        @endcan 

                        @can('apartment-category-list')
                        <li>
                            <a href="/apartment_categories">
                                <span data-key="t-calendar" style="color:#ffffff;">View Categories</span>
                            </a>

                        </li>
                        @endcan
                    </ul>
                </li>
                @endcan

             
                @can('amenity-list')
                  {{-- ammenities --}}
                  <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i class="fas fa-book-open" style="color:#ffffff; !important"></i>
                        <span data-key="t-apps" style="color:#ffffff;"> Ammenties</span>
                    </a>

                    <ul class="sub-menu" aria-expanded="false">
                        @can('amenity-create')
                        <li>
                            <a href="/amenities/create">
                                <span data-key="t-calendar" style="color:#ffffff;">Add Ammenity</span>
                            </a>
                        </li>
                        @endcan

                        @can('amenity-list')
                        <li>
                            <a href="/amenities">
                                <span data-key="t-calendar" style="color:#ffffff;">View Ammenities</span>
                            </a>

                        </li>
                        @endcan

                        
                    </ul>
                </li>
                @endcan

                
                @can('apartment-list')
                 {{-- apartment --}}
                 <li>
                    <a href="javascript: void(0);" class="has-arrow">
                        <i class="fas fa-laptop-house" style="color:#ffffff; !important"></i>
                        <span data-key="t-apps" style="color:#ffffff;"> Apartments</span>
                    </a>

                    <ul class="sub-menu" aria-expanded="false">
                        @can('apartment-create')
                        <li>
                            <a href="/apartments/create">
                                <span data-key="t-calendar" style="color:#ffffff;">Add Apartment</span>
                            </a>
                        </li>
                        @endcan 

                        @can('apartment-list')
                        <li>
                            <a href="/apartments">
                                <span data-key="t-calendar" style="color:#ffffff;">View Apartments</span>
                            </a>

                        </li>
                        @endcan 
                    </ul>
                </li>

                @endcan

             

               {{-- BOOKINGS --}}

               <li>
                <a href="javascript: void(0);" class="has-arrow">
                    <i class="fas fa-laptop-house" style="color:#ffffff; !important"></i>
                    <span data-key="t-apps" style="color:#ffffff;"> Bookings</span>
                </a>

                <ul class="sub-menu" aria-expanded="false">
                    {{-- @can('apartment-create') --}}
                    <li>
                        <a href="/bookings">
                            <span data-key="t-calendar" style="color:#ffffff;">Apartment Bookings</span>
                        </a>
                    </li>
                    {{-- @endcan  --}}

                    {{-- @can('apartment-list') --}}
                    <li>
                        <a href="/all_tour_bookings">
                            <span data-key="t-calendar" style="color:#ffffff;">Tour Bookings</span>
                        </a>

                    </li>
                    {{-- @endcan  --}}
                </ul>
            </li>

               {{-- @endcan --}}





               {{-- TOUR CATEGORIES --}}
               @can('tour-category-list')
               <li>
                   <a href="javascript: void(0);" class="has-arrow">
                       <i class="fas fa-location-arrow" style="color:#ffffff; !important"></i>
                       <span data-key="t-apps" style="color:#ffffff;"> Tour Category</span>
                   </a>

                   <ul class="sub-menu" aria-expanded="false">
                       @can('tour-category-create')
                       <li>
                           <a href="/tour_categories/create">
                               <span data-key="t-calendar" style="color:#ffffff;">Add Category</span>
                           </a>
                       </li>
                       @endcan 

                       @can('tour-category-list')
                       <li>
                           <a href="/tour_categories">
                               <span data-key="t-calendar" style="color:#ffffff;">View Categories</span>
                           </a>

                       </li>
                       @endcan
                   </ul>
               </li>
               @endcan

               {{-- tours --}}
               @can('tour-list')
               <li>
                   <a href="javascript: void(0);" class="has-arrow">
                       <i class="fas fa-location-arrow" style="color:#ffffff; !important"></i>
                       <span data-key="t-apps" style="color:#ffffff;"> Tours</span>
                   </a>

                   <ul class="sub-menu" aria-expanded="false">
                       @can('tour-create')
                       <li>
                           <a href="/tours/create">
                               <span data-key="t-calendar" style="color:#ffffff;">Add Tour</span>
                           </a>
                       </li>
                       @endcan 

                       @can('tour-list')
                       <li>
                           <a href="/tours">
                               <span data-key="t-calendar" style="color:#ffffff;">View Tours</span>
                           </a>

                       </li>
                       @endcan
                   </ul>
               </li>
               @endcan


                {{-- ROLES AND PERMISSIONS --}}

                {{-- roles --}}
                @can('role-list')
                    <li>
                        <a href="javascript: void(0);" class="has-arrow">
                            <i class="fas fa-hospital-user" style="color:#ffffff; !important"></i>
                            <span data-key="t-apps" style="color:#ffffff; !important">Roles</span>
                        </a>
                        <ul class="sub-menu" aria-expanded="false">
                            @can('role-create')
                            <li>
                                <a href="/admin/roles/create">
                                    <span data-key="t-calendar" style="color:#ffffff; !important">Add Role</span>
                                </a>
                            </li>
                            @endcan 

                            @can('role-list')
                            <li>
                                <a href="/admin/roles">
                                    <span data-key="t-calendar" style="color:#ffffff; !important">View Roles</span>
                                </a>
                            </li>
                            @endcan 
                        </ul>
                    </li>
                @endcan

                {{-- permissions --}}

                @can('permission-list')
                    <li>
                        <a href="javascript: void(0);" class="has-arrow">
                            <i class="fas fa-lock" style="color:#ffffff; !important"></i>
                            <span data-key="t-apps" style="color:#ffffff; !important">Permissions</span>
                        </a>
                        <ul class="sub-menu" aria-expanded="false">
                            @can('permission-create')
                            <li>
                                <a href="/permissions/create">
                                    <span data-key="t-calendar" style="color:#ffffff; !important">Add Permission</span>
                                </a>
                            </li>
                            @endcan

                            @can('permission-list')
                            <li>
                                <a href="/permissions">
                                    <span data-key="t-calendar" style="color:#ffffff; !important">View Permissions</span>
                                </a>
                            </li>
                            @endcan
                        </ul>
                    </li>
                @endcan


                @can('user-list')
                    {{-- users --}}
                    <li>
                        <a href="javascript: void(0);" class="has-arrow">
                            <i class=" fas fa-user-friends" style="color:#ffffff; !important"></i>
                            <span data-key="t-apps" style="color:#ffffff; !important">Users</span>
                        </a>
                        <ul class="sub-menu" aria-expanded="false">
                            @can('user-create')
                                <li>
                                    <a href="{{ route('users.create') }}">
                                        <span data-key="t-calendar" style="color:#ffffff; !important">Add User</span>
                                    </a>
                                </li>
                            @endcan

                            @can('user-list')
                            <li>
                                <a href="{{ route('users.index') }}">
                                    <span data-key="t-calendar" style="color:#ffffff; !important">View Users</span>
                                </a>
                            </li>
                            @endcan
                        </ul>
                    </li>
                @endcan

                {{-- Activity Logs --}}
                @can('activity_log-list')
                    <li>
                        <a href="javascript: void(0);" class="has-arrow">
                            <i class="fas fa-bahai" style="color:#ffffff; !important"></i>
                            <span data-key="t-apps" style="color:#ffffff; !important">Activity Logs</span>
                        </a>
                        <ul class="sub-menu" aria-expanded="false">
                       
                            <li>
                                <a href="/admin/user-activity">
                                    <span data-key="t-calendar">All User activities </span>

                                </a>
                            </li>
                            <li>
                                <a href="/admin/log-viewer">
                                    <span data-key="t-calendar">All Error logs </span>

                                </a>
                            </li>

                        </ul>
                    </li>
                @endcan

                <hr>


            </ul>

        </div>
        <!-- Sidebar -->
    </div>
</div>
