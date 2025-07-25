<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!--=============== FAVICON ===============-->
    <link rel="shortcut icon" href="{{ asset('frontend/img/lms-logo1.png') }}" type="image/x-icon">

    <!--=============== BOXICONS ===============-->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!--=============== CSS ===============-->
    <link rel="stylesheet" href="{{ asset('frontend/css/styles.css') }}">
    @vite('resources/css/app.css')

    <!-- AOS CSS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    @vite('resources/js/app.js')

    {{-- Swiper --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

     <!-- Flowbite JS -->
     <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>

    <title>LMS</title>
</head>

<body class="">
    <!--==================== HEADER ====================-->
    <header class="header" id="header">
        <div class="relative">
               <nav class="fixed top-0 z-50 w-full bg-black border-b-4 border-cyan-600">
                  <div class="px-3 py-3 lg:px-5 lg:pl-3">
                     <div class="flex items-center justify-between">
                        <!-- Logo and sidebar toggle -->
                        <div class="flex items-center justify-start rtl:justify-end">
                           <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar"
                              aria-controls="logo-sidebar" type="button"
                              class="inline-flex items-center p-2 text-sm text-gray-300 rounded-lg sm:hidden hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600">
                              <span class="sr-only">Open sidebar</span>
                              <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                                 xmlns="http://www.w3.org/2000/svg">
                                 <path clip-rule="evenodd" fill-rule="evenodd"
                                    d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
                                 </path>
                              </svg>
                           </button>
                           @auth
                              <div class="flex items-center justify-start flex-grow h-full ml-2">
                                 <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}" class="flex items-center group">
                                    <div
                                       class="flex items-center justify-center bg-black p-2 rounded-md shadow-lg transform transition-all duration-500 ease-out hover:scale-110 hover:shadow-[0_0_10px_rgba(255,255,255,0.6),0_0_30px_rgba(255,255,255,0.4),0_0_50px_rgba(255,255,255,0.2)] hover:brightness-110">
                                       <img src="{{ asset('frontend/img/lms-logo.png') }}"
                                          alt="REPBOND REAL ESTATE PARTNER BOND"
                                          class="object-contain w-auto h-20"
                                          style="image-rendering: optimizeQuality;">
                                    </div>
                                 </a>
                              </div>
                           @endauth
                        </div>
               
                        <!-- User dropdown -->
                        @auth
                        <div class="flex items-center">
                           <div class="relative ml-3" id="user-dropdown-container">
                              <button type="button"
                                 class="group flex flex-wrap items-center justify-start gap-3 w-full max-w-xs sm:max-w-sm px-4 py-2.5 rounded-lg bg-black hover:bg-gray-800/70 border border-white backdrop-blur-sm shadow-sm hover:shadow-md transition duration-300 relative overflow-hidden"
                                 id="user-menu-button" aria-expanded="false" aria-haspopup="true">
               
                                 <!-- White outline hover effect -->
                                 <div class="absolute inset-0 transition-all duration-300 border-2 rounded-lg pointer-events-none border-white/10 group-hover:border-white/20">
                                 </div>
               
                                 <!-- Avatar with initial -->
                                 <div class="relative z-10">
                                    <div
                                       class="flex items-center justify-center overflow-hidden border rounded-full shadow-inner w-9 h-9 border-gray-600/50 bg-gradient-to-br from-gray-800 to-gray-900">
                                       <span class="z-10 text-sm font-medium text-gray-300">
                                          {{ strtoupper(collect(explode(' ', Auth::user()->name))->map(fn($word) => substr($word, 0, 1))->join('')) }}
                                       </span>
                                       <div class="absolute inset-0 bg-gradient-to-br from-white/10 to-transparent opacity-30">
                                       </div>
                                    </div>
                                    <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-400 border-2 border-gray-900 rounded-full">
                                    </div>
                                 </div>
               
                                 <!-- User name and role -->
                                 <div class="z-10 flex-1 min-w-0 text-left">
                                    <p class="text-sm font-medium text-gray-100 truncate transition duration-300 group-hover:text-white">
                                       {{ Auth::user()->name }}
                                    </p>
                                    <p class="text-xs text-gray-400 truncate">
                                       {{ Auth::user()->role == 'user' ? 'Realtor' : ucfirst(Auth::user()->role) }} Dashboard
                                   </p>
                                 </div>
               
                                 <!-- Chevron icon -->
                                 <svg class="z-10 w-4 h-4 text-gray-400 transition duration-300 group-hover:text-white group-aria-expanded:rotate-180"
                                    aria-hidden="true" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                       d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                       clip-rule="evenodd"></path>
                                 </svg>
                              </button>
               
                              <!-- Dropdown Menu -->
                              <div class="absolute right-0 z-50 hidden w-64 mt-2 text-black transition-all duration-200 origin-top-right bg-white border-b-8 shadow-xl rounded-xl ring-1 ring-black/10 border-cyan-500"
                                 id="user-dropdown-menu">
               
                                 <!-- User Info -->
                                 <div class="px-5 py-4 rounded-t-xl bg-gradient-to-r from-white to-gray-100">
                                    <p class="text-lg font-bold tracking-tight">{{ Auth::user()->name }}</p>
                                    <p class="text-sm font-medium text-gray-500 truncate">{{ Auth::user()->email }}</p>
                                 </div>
               
                                 <!-- Menu Items -->
                                 <ul class="px-2 py-2 space-y-1 rounded-b-xl">
                                    <li>
                                       <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}"
                                          class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all duration-200 rounded-lg hover:bg-black hover:text-white">
                                          <svg class="w-5 h-5 text-cyan-500" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                                             </path>
                                          </svg>
                                          Dashboard
                                       </a>
                                    </li>
                                    <li>
                                       {{-- href="{{ route('profile.edit') }}" --}}
                                       <a href="#"
                                          class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all duration-200 rounded-lg hover:bg-black hover:text-white">
                                          <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                             <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                          </svg>
                                          Settings
                                       </a>
                                    </li>
                                    <li>
                                       <form method="POST" action="{{ route('logout') }}">
                                          @csrf
                                          <button type="submit"
                                             class="flex items-center w-full gap-3 px-4 py-3 text-sm font-medium text-left transition-all duration-200 rounded-lg hover:bg-black hover:text-white">
                                             <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                   d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                                </path>
                                             </svg>
                                             Sign out
                                          </button>
                                       </form>
                                    </li>
                                 </ul>
                              </div>
                           </div>
                        </div>
                        @endauth
                     </div>
                  </div>
               </nav>
               
               @auth
               <aside id="logo-sidebar" class="fixed left-0 z-40 w-48 h-screen pt-20 transition-transform -translate-x-full border-r-2 border-cyan-500 bg-blue-50 top-20 sm:translate-x-0" aria-label="Sidebar">
                  <div class="h-full px-3 pb-4 overflow-y-auto">
                     <ul class="space-y-2 font-medium">
                        <li>
                           <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-blue-100 group">
                              <svg class="w-5 h-5 text-blue-600 transition duration-75 group-hover:text-cyan-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 21">
                                 <path d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z"/>
                                 <path d="M12.5 0c-.157 0-.311.01-.565.027A1 1 0 0 0 11 1.02V10h8.975a1 1 0 0 0 1-.935c.013-.188.028-.374.028-.565A8.51 8.51 0 0 0 12.5 0Z"/>
                              </svg>
                              <span class="ms-3">Dashboard</span>
                           </a>
                        </li>
                        <!-- ADMIN-ONLY MENU ITEMS -->
                        @if(Auth::user()->role === 'admin')
                           <li>
                              <a href="{{ route('admin.register') }}" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-blue-100 group">
                                 <svg class="w-5 h-5 text-blue-600 transition duration-75 shrink-0 group-hover:text-cyan-600" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15 14c2.67 0 8 1.34 8 4v2a1 1 0 01-1 1H2a1 1 0 01-1-1v-2c0-2.66 5.33-4 8-4h6zm-6-2a4 4 0 100-8 4 4 0 000 8zm11-5h-2V5a1 1 0 10-2 0v2h-2a1 1 0 100 2h2v2a1 1 0 102 0V9h2a1 1 0 100-2z"/>
                                 </svg>
                                 <span class="flex-1 ms-3 whitespace-nowrap">Add Realtor</span>
                              </a>
                           </li>  
                           <li>
                              <a href="{{ route('admin.realtors.index') }}" 
                                 class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-blue-100 group">
                                 <svg class="w-5 h-5 text-blue-600 transition duration-75 shrink-0 group-hover:text-cyan-600" 
                                       aria-hidden="true" 
                                       xmlns="http://www.w3.org/2000/svg" 
                                       fill="currentColor" 
                                       viewBox="0 0 20 18">
                                       <path d="M14 2a3.963 3.963 0 0 0-1.4.267 6.439 6.439 0 0 1-1.331 6.638A4 4 0 1 0 14 2Zm1 9h-1.264A6.957 6.957 0 0 1 15 15v2a2.97 2.97 0 0 1-.184 1H19a1 1 0 0 0 1-1v-1a5.006 5.006 0 0 0-5-5ZM6.5 9a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9ZM8 10H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5Z"/>
                                 </svg>
                                 <span class="flex-1 ms-3 whitespace-nowrap">View Realtors</span>
                              </a>
                           </li>                      
                           <li>
                              <a href="{{ route('admin.leads.create') }}" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-blue-100 group">
                                 <svg class="w-5 h-5 text-blue-600 transition duration-75 shrink-0 group-hover:text-cyan-600" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 2H8a2 2 0 0 0-2 2v1H5a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V4a2 2 0 0 0-2-2zm-2 11h-2v2a1 1 0 1 1-2 0v-2H8a1 1 0 1 1 0-2h2V9a1 1 0 1 1 2 0v2h2a1 1 0 1 1 0 2z"/>
                                 </svg>
                                 <span class="flex-1 ms-3 whitespace-nowrap">Create Lead</span>
                              </a>
                           </li>
                        
                           <li>
                              <a href="{{ route('admin.leads.index') }}" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-blue-100 group">
                                 <svg class="w-5 h-5 text-blue-600 transition duration-75 shrink-0 group-hover:text-cyan-600" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 11a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm-8 0a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm0 2c-2.67 0-8 1.34-8 4v3h6v-3c0-.34.04-.67.09-1H0v-1c0-2.21 4.42-4 10-4s10 1.79 10 4v1h-2.09c.05.33.09.66.09 1v3h6v-3c0-2.66-5.33-4-8-4z"/>
                                 </svg>
                                 <span class="flex-1 ms-3 whitespace-nowrap">View Leads</span>
                              </a>
                           </li>
                        @endif
                                                                  
                        {{-- <li>
                           <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-blue-100 group">
                              <svg class="w-5 h-5 text-blue-600 transition duration-75 shrink-0 group-hover:text-cyan-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 18">
                                 <path d="M14 2a3.963 3.963 0 0 0-1.4.267 6.439 6.439 0 0 1-1.331 6.638A4 4 0 1 0 14 2Zm1 9h-1.264A6.957 6.957 0 0 1 15 15v2a2.97 2.97 0 0 1-.184 1H19a1 1 0 0 0 1-1v-1a5.006 5.006 0 0 0-5-5ZM6.5 9a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9ZM8 10H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5Z"/>
                              </svg>
                              <span class="flex-1 ms-3 whitespace-nowrap">Customers</span>
                           </a>
                        </li>
                        <li>
                           <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-blue-100 group">
                              <svg class="w-5 h-5 text-blue-600 transition duration-75 shrink-0 group-hover:text-cyan-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                                 <path d="M16 0H4a2 2 0 0 0-2 2v1H1a1 1 0 0 0 0 2h1v2H1a1 1 0 0 0 0 2h1v2H1a1 1 0 0 0 0 2h1v2H1a1 1 0 0 0 0 2h1v1a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2Zm-5.5 4.5a3 3 0 1 1 0 6 3 3 0 0 1 0-6ZM13.929 17H7.071a.5.5 0 0 1-.5-.5 3.935 3.935 0 1 1 7.858 0 .5.5 0 0 1-.5.5Z"/>
                              </svg>
                              <span class="flex-1 ms-3 whitespace-nowrap">Team</span>
                           </a>
                        </li>
                        <li>
                           <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-blue-100 group">
                              <svg class="w-5 h-5 text-blue-600 transition duration-75 shrink-0 group-hover:text-cyan-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 18">
                                 <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                              </svg>
                              <span class="flex-1 ms-3 whitespace-nowrap">Agents</span>
                           </a>
                        </li>
                        <li>
                           <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-blue-100 group">
                              <svg class="w-5 h-5 text-blue-600 transition duration-75 shrink-0 group-hover:text-cyan-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                 <path d="M5 5V.13a2.96 2.96 0 0 0-1.293.749L.879 3.707A2.96 2.96 0 0 0 .13 5H5Z"/>
                                 <path d="M6.737 11.061a2.961 2.961 0 0 1 .81-1.515l6.117-6.116A4.839 4.839 0 0 1 16 2.141V2a1.97 1.97 0 0 0-1.933-2H7v5a2 2 0 0 1-2 2H0v11a1.969 1.969 0 0 0 1.933 2h12.134A1.97 1.97 0 0 0 16 18v-3.093l-1.546 1.546c-.413.413-.94.695-1.513.81l-3.4.679a2.947 2.947 0 0 1-1.85-.227 2.96 2.96 0 0 1-1.635-3.257l.681-3.397Z"/>
                                 <path d="M8.961 16a.93.93 0 0 0 .189-.019l3.4-.679a.961.961 0 0 0 .49-.263l6.118-6.117a2.884 2.884 0 0 0-4.079-4.078l-6.117 6.117a.96.96 0 0 0-.263.491l-.679 3.4A.961.961 0 0 0 8.961 16Zm7.477-9.8a.958.958 0 0 1 .68-.281.961.961 0 0 1 .682 1.644l-.315.315-1.36-1.36.313-.318Zm-5.911 5.911 4.236-4.236 1.359 1.359-4.236 4.237-1.7.339.341-1.699Z"/>
                              </svg>
                              <span class="flex-1 ms-3 whitespace-nowrap">Reports</span>
                           </a>
                        </li> --}}
                        <!-- USER-ONLY MENU ITEMS -->
                        @if(Auth::user()->role === 'user')
                           <li>
                              <a href="{{ route('leads.index') }}" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-blue-100 group">
                                 <svg class="w-5 h-5 text-blue-600 transition duration-75 shrink-0 group-hover:text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm-8 0a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm0 2c-2.67 0-8 1.34-8 4v3h6v-3c0-.34.04-.67.09-1H0v-1c0-2.21 4.42-4 10-4s10 1.79 10 4v1h-2.09c.05.33.09.66.09 1v3h6v-3c0-2.66-5.33-4-8-4z"/>
                                 </svg>
                                 <span class="flex-1 ms-3 whitespace-nowrap">My Leads</span>
                              </a>
                           </li>
                        @endif
                        <li>
                           <a href="#" class="flex items-center p-2 text-gray-900 rounded-lg hover:bg-blue-100 group">
                              <svg class="w-5 h-5 text-blue-600 transition duration-75 shrink-0 group-hover:text-cyan-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                 <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM10 15a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm1-4a1 1 0 0 1-2 0V6a1 1 0 0 1 2 0v5Z"/>
                              </svg>
                              <span class="flex-1 ms-3 whitespace-nowrap">Help</span>
                           </a>
                        </li>
                        <li>
                           <form method="POST" action="{{ route('logout') }}">
                               @csrf
                               <button type="submit" class="flex items-center w-full p-2 text-left text-gray-900 rounded-lg hover:bg-blue-100 group">
                                   <svg class="w-5 h-5 text-blue-600 transition duration-75 shrink-0 group-hover:text-cyan-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 16">
                                       <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 8h11m0 0L8 4m4 4-4 4m4-11h3a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-3"/>
                                   </svg>
                                   <span class="flex-1 ms-3 whitespace-nowrap">Sign Out</span>
                               </button>
                           </form>
                       </li>                       
                     </ul>
                  </div>
               </aside>
              @endauth  
        </div>
    </header>

