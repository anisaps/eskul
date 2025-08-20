<header class="bg-white shadow-md rounded-md w-full text-sm py-4 px-6">
    <nav class="w-full flex items-center justify-between" aria-label="Global">
        <ul class="icon-nav flex items-center gap-4">
            <li class="relative xl:hidden">
                <a class="text-xl icon-hover cursor-pointer text-heading" 
                   id="headerCollapse" 
                   data-hs-overlay="#application-sidebar-brand">
                    <i class="ti ti-menu-2 relative z-1"></i>
                </a>
            </li>
            
            <li class="relative">
                <div class="hs-dropdown relative inline-flex [--placement:bottom-left]">
                    <a class="relative hs-dropdown-toggle inline-flex hover:text-gray-500 text-gray-300" href="#">
                        <i class="ti ti-bell-ringing text-xl relative z-[1]"></i>
                        <div class="absolute inline-flex items-center justify-center text-white text-[11px] font-medium bg-blue-600 w-2 h-2 rounded-full -top-[1px] -right-[6px]"></div>
                    </a>
                    <!-- Notification dropdown content -->
                </div>
            </li>
        </ul>
        
        <div class="flex items-center gap-4">
            <div class="hs-dropdown relative inline-flex [--placement:bottom-right]">
                <a class="relative hs-dropdown-toggle cursor-pointer align-middle rounded-full">
                    <img class="object-cover w-9 h-9 rounded-full" 
                         src="{{ Auth::user()->profile_photo ?? asset('assets/images/profile/user-1.jpg') }}" 
                         alt="{{ Auth::user()->name }}">
                </a>
                
                <div class="card hs-dropdown-menu transition-[opacity,margin] rounded-md duration hs-dropdown-open:opacity-100 opacity-0 mt-2 min-w-max w-[200px] hidden z-[12]">
                    <div class="card-body p-0 py-2">
                        <a href="{{ route('profile.edit') }}" class="flex gap-2 items-center font-medium px-4 py-1.5 hover:bg-gray-200 text-gray-400">
                            <i class="ti ti-user text-xl"></i>
                            <p class="text-sm">My Profile</p>
                        </a>
                        
                        <div class="px-4 mt-[7px] grid">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn-outline-primary font-medium text-[15px] w-full hover:bg-blue-600 hover:text-white">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>