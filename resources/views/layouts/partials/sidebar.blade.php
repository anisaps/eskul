<aside id="application-sidebar-brand" 
       class="hs-overlay hs-overlay-open:translate-x-0 -translate-x-full transform hidden xl:block xl:translate-x-0 xl:end-auto xl:bottom-0 fixed xl:top-[90px] xl:left-auto top-0 left-0 with-vertical h-screen z-[999] shrink-0 w-[270px] shadow-md xl:rounded-md rounded-none bg-white left-sidebar transition-all duration-300">
    
    <div class="p-4">
        <a href="{{ route('dashboard') }}" class="text-nowrap">
            <img src="{{ asset('assets/images/logos/logo-light.svg') }}" alt="Logo">
        </a>
    </div>
    
    <div class="scroll-sidebar" data-simplebar="">
        <nav class="w-full flex flex-col sidebar-nav px-4 mt-5">
            <ul id="sidebarnav" class="text-gray-600 text-sm">
                <!-- HOME Section -->
                <li class="text-xs font-bold pb-[5px]">
                    <span class="text-xs text-gray-400 font-semibold">HOME</span>
                </li>
                
                <li class="sidebar-item">
                    <a class="sidebar-link gap-3 py-2.5 my-1 text-base flex items-center relative rounded-md {{ request()->routeIs('dashboard') ? 'text-blue-600 bg-blue-50' : 'text-gray-500' }} w-full" 
                       href="{{ route('dashboard') }}">
                        <i class="ti ti-layout-dashboard ps-2 text-2xl"></i> 
                        <span>Dashboard</span>
                    </a>
                </li>
                
                <!-- UI COMPONENTS Section -->
                <li class="text-xs font-bold mb-4 mt-6">
                    <span class="text-xs text-gray-400 font-semibold">UI COMPONENTS</span>
                </li>
                
                <li class="sidebar-item">
                    <a class="sidebar-link gap-3 py-2.5 my-1 text-base flex items-center relative rounded-md {{ request()->routeIs('components.*') ? 'text-blue-600 bg-blue-50' : 'text-gray-500' }} w-full" 
                       href="">
                        <i class="ti ti-article ps-2 text-2xl"></i> 
                        <span>Buttons</span>
                    </a>
                </li>
                
                <!-- Add more menu items as needed -->
            </ul>
        </nav>
    </div>
</aside>