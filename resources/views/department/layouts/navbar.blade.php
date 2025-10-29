<nav class="bg-white px-6 py-[10px] flex items-center justify-between"
    style="position: sticky; top: 0; z-index: 1000; box-shadow:   
        2px 2px 8px -3px rgb(68, 67, 67),  
        -2px 2px 8px -3px rgb(68, 67, 67);">
    <a id="nav-toggle" href="#" class="text-gray-800">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
    </a>
    <div class="ml-3 hidden md:hidden lg:block">
        <span id="current-date-time" class="text-gray-800 font-medium"></span>
    </div>
    <!-- navbar nav -->
    <ul class="flex ml-auto items-center">
        <li class="dropdown ml-2">
            <a class="rounded-full" href="#" role="button" id="dropdownUser" data-bs-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <div class="flex items-center py-2">
                    <i class="fa-solid fa-user mr-2 text-gray-600"></i>
                    <span class="mr-2 font-bold">{{ Auth::guard('department')->user()->name }}</span>
                    <i class="fa-solid fa-chevron-down text-gray-500 text-sm"></i>
                </div>
            </a>
            <div class="dropdown-menu dropdown-menu-end p-2" aria-labelledby="dropdownUser">
                <div class="px-4 pb-0 pt-2">
                    <div class="leading-4">
                        <h5 class="mb-1">{{ Auth::guard('department')->user()->name }}</h5>
                    </div>
                    <div class="border-b mt-3"></div>
                </div>

                <ul class="list-unstyled">
                    <li>
                        <a class="dropdown-item" href="{{ route('department.profile.edit') }}">
                            <i class="w-4 h-4" data-feather="user"></i>
                            Edit Profile
                        </a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('department.logout') }}" class="w-full">
                            @csrf
                            <button type="submit"
                                class="flex items-center justify-center font-medium w-full text-white px-2 py-2 rounded-lg transition duration-300"
                                style="background-color: rgb(51 65 85)">
                                <i class="fa-solid fa-right-from-bracket mr-2"></i>
                                {{ __('Sign Out') }}
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </li>
    </ul>
</nav>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const dateTimeElement = document.getElementById("current-date-time");

        function updateDateTime() {
            const now = new Date();
            const optionsDate = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            const optionsTime = {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };

            const formattedDate = now.toLocaleDateString('id-ID', optionsDate);
            const formattedTime = now.toLocaleTimeString('id-ID', optionsTime);

            dateTimeElement.textContent = `${formattedDate}, ${formattedTime}`;
        }

        updateDateTime();
        setInterval(updateDateTime, 1000); // Perbarui setiap detik
    });
</script>
