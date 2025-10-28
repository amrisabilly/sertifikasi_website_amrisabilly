{{-- filepath: c:\laragon\www\project-dropshiper\dropshiper\resources\views\dashboard\partials\sidebar.blade.php --}}
<nav id="sidebar"
    class="flex-shrink-0 w-56 flex flex-col items-center bg-white pt-5 pl-10 pr-6 border-r-2 border-[#E6EFF5]">
    {{-- LOGO PERUSAHAAN --}}
    <div class="flex justify-between items-center gap-7">
        <h1 id="logoText" class="text-3xl font-extrabold">
            <span class="bg-[#4F46E5] text-white px-2">Pojok</span>
            <span class="italic text-[#4F46E5]">Coding</span>
        </h1>
        {{-- Hamburger Menu --}}
        <i id="hamburgerMenu"
            class="bx bx-menu text-[28px] text-[#4F46E5] cursor-pointer hover:bg-gray-100 p-1 rounded"></i>
    </div>

    {{-- LIST MENU --}}
    <ul class="mt-10 overflow-y-auto overflow-x-hidden text-gray-700 dark:text-gray-400 space-y-8">
        <!-- Dashboard -->
        <li
            class="{{ Request::is('dashboard') || Request::is('dashboard/') ? 'bg-[#4F46E5] rounded-xl' : '' }} mt-1 rounded-lg px-3 py-2">
            <a href="{{ route('dashboard.index') }}"
                class="group flex flex-row items-center duration-700 {{ Request::is('dashboard') || Request::is('dashboard/') ? 'text-white' : 'text-gray-700 hover:text-[#4F46E5]' }}">
                <i
                    class="bx bx-home-alt {{ Request::is('dashboard') || Request::is('dashboard/') ? 'text-white' : 'text-gray-700 group-hover:text-[#4F46E5]' }} text-xl transition-colors duration-300"></i>
                <span class="ml-2 text-base font-bold leading-5 menu-text">Dashboard</span>
            </a>
        </li>

        <!-- Data Artikel -->
        <li class="{{ Request::is('dashboard/artikel*') ? 'bg-[#4F46E5] rounded-xl' : '' }} mt-1 rounded-lg p-2">
            <a href="{{ route('dashboard.artikel.index') }}"
                class="group flex flex-row items-center duration-700 {{ Request::is('dashboard/artikel*') ? 'text-white' : 'text-gray-700 hover:text-[#4F46E5]' }}">
                <i
                    class="bx bx-file-blank {{ Request::is('dashboard/artikel*') ? 'text-white' : 'text-gray-700 group-hover:text-[#4F46E5]' }} text-xl transition-colors duration-300"></i>
                <span class="ml-2 text-base font-bold leading-5 menu-text">Data Artikel</span>
            </a>
        </li>

        <!-- Data Kategori -->
        <li class="{{ Request::is('dashboard/kategori*') ? 'bg-[#4F46E5] rounded-xl' : '' }} mt-1 rounded-lg p-2">
            <a href="{{ route('dashboard.kategori.index') }}"
                class="group flex flex-row items-center duration-700 {{ Request::is('dashboard/kategori*') ? 'text-white' : 'text-gray-700 hover:text-[#4F46E5]' }}">
                <i
                    class="bx bx-category {{ Request::is('dashboard/kategori*') ? 'text-white' : 'text-gray-700 group-hover:text-[#4F46E5]' }} text-xl transition-colors duration-300"></i>
                <span class="ml-2 text-base font-bold leading-5 menu-text">Data Kategori</span>
            </a>
        </li>

        <!-- Data Penulis -->
        <li class="{{ Request::is('dashboard/penulis*') ? 'bg-[#4F46E5] rounded-xl' : '' }} mt-1 rounded-lg p-2">
            <a href="{{ route('dashboard.penulis.index') }}"
                class="group flex flex-row items-center duration-700 {{ Request::is('dashboard/penulis*') ? 'text-white' : 'text-gray-700 hover:text-[#4F46E5]' }}">
                <i
                    class="bx bx-user-circle {{ Request::is('dashboard/penulis*') ? 'text-white' : 'text-gray-700 group-hover:text-[#4F46E5]' }} text-xl transition-colors duration-300"></i>
                <span class="ml-2 text-base font-bold leading-5 menu-text">Data Penulis</span>
            </a>
        </li>

        <!-- Logout -->
        <li class="dark-hover:text-blue-300 mt-20 rounded-lg p-2">
            <form action="{{ route('auth.logout') }}" method="POST">
                @csrf
                <button type="submit" id="logoutBtn"
                    class="group fixed bottom-5 left-14 flex items-center gap-2 rounded-full bg-slate-100 px-6 py-2 hover:bg-slate-200 focus:outline-none focus:ring-2 focus:ring-[#4F46E5] text-black transition-all duration-300">
                    <i class="bx bx-log-out text-lg group-hover:text-[#4F46E5] transition-colors duration-300"></i>
                    <span
                        class="text-center text-base menu-text group-hover:text-[#4F46E5] transition-colors duration-300">Keluar</span>
                </button>
            </form>
        </li>
    </ul>
</nav>

<style>
    /* Sidebar collapsed state */
    #sidebar.collapsed {
        width: 80px;
        padding-left: 1.5rem;
        padding-right: 1.5rem;
    }

    /* Hide text when collapsed */
    #sidebar.collapsed .menu-text,
    #sidebar.collapsed #logoText {
        display: none;
    }

    /* Center items when collapsed */
    #sidebar.collapsed li {
        display: flex;
        justify-content: center;
    }

    #sidebar.collapsed a {
        justify-content: center;
    }

    /* Adjust logout button when collapsed */
    #sidebar.collapsed #logoutBtn {
        left: 1.5rem;
        width: 48px;
        height: 48px;
        padding: 0;
        justify-content: center;
    }

    /* Adjust hamburger position when collapsed */
    #sidebar.collapsed #hamburgerMenu {
        margin: 0 auto;
    }

    #sidebar.collapsed .flex.justify-between {
        justify-content: center;
    }

    /* Hide text in collapsed logout button */
    #sidebar.collapsed #logoutBtn span {
        display: none;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const hamburgerMenu = document.getElementById('hamburgerMenu');
        const mainContent = document.querySelector('.main-content') || document.querySelector('main') ||
            document.body;

        // Check if sidebar state is saved in localStorage
        const sidebarState = localStorage.getItem('sidebarCollapsed');
        const isCollapsed = sidebarState === 'true';

        // Apply initial state
        if (isCollapsed) {
            sidebar.classList.add('collapsed');
            if (mainContent) {
                mainContent.classList.add('sidebar-collapsed');
            }
        }

        // Toggle functionality
        hamburgerMenu.addEventListener('click', function() {
            const isCurrentlyCollapsed = sidebar.classList.contains('collapsed');

            if (isCurrentlyCollapsed) {
                // Expand sidebar
                sidebar.classList.remove('collapsed');
                if (mainContent) {
                    mainContent.classList.remove('sidebar-collapsed');
                }
                localStorage.setItem('sidebarCollapsed', 'false');
            } else {
                // Collapse sidebar
                sidebar.classList.add('collapsed');
                if (mainContent) {
                    mainContent.classList.add('sidebar-collapsed');
                }
                localStorage.setItem('sidebarCollapsed', 'true');
            }
        });
    });
</script>
