@php
    $logo = setting('site_logo', '');
    $brand = setting('site_brand', '');
    $title = isset($title) ? $title : setting('site_homepage_title', '');
@endphp

<nav id="navbar" style="transform: initial;">
    <div class="max-w-screen-2xl mx-auto px-3">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="-ml-2 mr-2 flex items-center md:hidden">
                    <button type="button" class="navbar__mobile-button" aria-controls="mobile-menu" aria-expanded="false" x-on:click="mobileMenuShow = !mobileMenuShow">
                        <span class="sr-only">Open main menu</span>
                        <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
                <div class="flex-shrink-0 flex items-center">
                    <a href="/" class="text-2xl font-bold dark:text-gray-300">
                        {{env('APP_NAME')}}
                    </a>
                </div>
                <div class="hidden md:ml-6 md:flex md:items-center md:space-x-4">
                    @foreach ($menu as $item)
                        <a class="navbar__link" href="{{ $item['link'] }}">{{ $item['name'] }}</a>
                    @endforeach
                </div>
            </div>
            <div class="flex items-center">
                <div class="md:ml-4 md:flex-shrink-0 md:flex md:items-center">

                    <a href="/search" class="navbar__link-search">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </a>

                    <button onclick="toggleDarkMode()" class="navbar__toggle-dark-mode-button">
                        <!-- Moon -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="dark:hidden w-5 h-5 transform -rotate-90"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>

                        <!-- Sun -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="dark:block hidden w-5 h-5"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                    </button>

                </div>
            </div>
        </div>
    </div>

    <div x-show="mobileMenuShow" x-transition.duration.700ms="" id="mobile-menu" style="display: none">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            @foreach ($menu as $item)
                <a class="navbar__mobile-link" href="{{ $item['link'] }}">{{ $item['name'] }}</a>
            @endforeach
        </div>
    </div>
</nav>
<script>
    window.addEventListener('DOMContentLoaded', (event) => {
        showDarkMode();
    });
    function toggleDarkMode() {
        setDarkMode(window.localStorage.getItem('isDarkMode') === 'yes' ? 'no' : 'yes');
        showDarkMode();
    }
    function setDarkMode(is) {
        window.localStorage.setItem('isDarkMode', is);
    }
    function showDarkMode() {
        let isDarkMode = window.localStorage.getItem('isDarkMode');
        if (!isDarkMode) {
            setDarkMode('yes');
            isDarkMode = 'yes';
        }

        if (isDarkMode === 'yes') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    }
    const buttonMenu = document.querySelector('.navbar__mobile-button');
    const mobileMenu = document.querySelector('#mobile-menu');
    buttonMenu.addEventListener('click', () => {
        if (mobileMenu.style.display === 'none') {
            mobileMenu.style.display = 'block';
        } else {
            mobileMenu.style.display = 'none';
        }
    });
</script>
