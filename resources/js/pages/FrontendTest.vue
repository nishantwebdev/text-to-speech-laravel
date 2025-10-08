<template>
    <div class="min-h-screen flex" style="background-color: #181921;">
        <!-- Mobile Menu Button -->
        <button @click="toggleSidebar"
            class="lg:hidden fixed top-4 left-4 z-50 bg-gray-800 text-white p-2 rounded-md hover:bg-gray-700">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                </path>
            </svg>
        </button>

        <!-- Mobile Overlay -->
        <div v-if="isMobileMenuOpen" @click="closeSidebar" class="lg:hidden fixed inset-0 bg-black bg-opacity-50 z-40">
        </div>

        <!-- Sidebar -->
        <div :class="[
            'w-56 flex flex-col transition-transform duration-300 ease-in-out',
            isMobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
        ]" class="fixed lg:relative z-50 lg:z-auto h-full" style="background-color: #191A23; border-right: 1px solid #2C2D3C;">
            <!-- Top Section -->
            <div class="p-3 space-y-4">
                <!-- Workspace and Avatar -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <!-- Workspace Button -->
                        <div class="flex items-center space-x-2 px-2 py-1 rounded text-white text-xs">
                            <div
                                class="w-5 h-5 bg-purple-600 rounded flex items-center justify-center text-white text-xs font-medium">
                                MW
                            </div>
                            <span class="text-xs font-medium">My Workspace</span>
                        </div>
                        <!-- Avatar -->
                        <div class="w-6 h-6 bg-gray-600 rounded-full"></div>
                    </div>
                </div>

                <!-- Search Button -->
                <div class="w-full rounded px-2 py-1 flex items-center space-x-2" style="background-color: #292A35; border: 1px solid #393A4B;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #858699;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <span class="text-sm" style="color: #858699;">Search</span>
                </div>
            </div>

            <!-- Navigation Menu -->
            <div class="flex-1 px-3 py-4 space-y-5">
                <!-- Dashboard (Active) -->
                <div
                    class="rounded px-2 py-1 flex items-center space-x-2 cursor-pointer transition-colors duration-200" style="background-color: rgba(133, 134, 152, 0.2);">
                    <svg class="w-4 h-4" fill="#575BC7" viewBox="0 0 24 24">
                        <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />
                    </svg>
                    <span class="text-sm font-medium" style="color: #D2D3E0;">Dashboard</span>
                </div>

                <!-- Analysis Section -->
                <div class="space-y-1" style="color: #D2D3E0;">
                    <div @click="toggleSection('analysis')"
                        class="flex items-center justify-between px-2 py-1 rounded hover:bg-gray-700 cursor-pointer transition-colors duration-200">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z" />
                            </svg>
                            <span class="text-sm font-medium">Analysis</span>
                        </div>
                        <svg :class="[
                            'w-3 h-3 transition-transform duration-200',
                            expandedSections.analysis ? 'rotate-180' : ''
                        ]" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M7 10l5 5 5-5z" />
                        </svg>
                    </div>

                    <!-- Analysis Submenu -->
                    <div v-show="expandedSections.analysis" class="ml-6 space-y-1 transition-all duration-300">
                        <div class="flex items-center space-x-2 px-2 py-1 rounded cursor-pointer">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                            </svg>
                            <span class="text-sm" >User Analysis</span>
                        </div>
                        <div class="flex items-center space-x-2 px-2 py-1 rounded cursor-pointer">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z" />
                            </svg>
                            <span class="text-sm" >Content Analysis</span>
                        </div>
                        <div class="flex items-center space-x-2 px-2 py-1 rounded cursor-pointer">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z" />
                            </svg>
                            <span class="text-sm" >Survey Report</span>
                        </div>
                    </div>
                </div>

                <!-- Management Section -->
                <div class="space-y-1">
                    <div @click="toggleSection('management')"
                        class="flex items-center justify-between px-2 py-1 rounded hover:bg-gray-700 cursor-pointer transition-colors duration-200">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                            <span class="text-gray-300 text-sm font-medium">Management</span>
                        </div>
                        <svg :class="[
                            'w-3 h-3 text-gray-300 transition-transform duration-200',
                            expandedSections.management ? 'rotate-180' : ''
                        ]" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M7 10l5 5 5-5z" />
                        </svg>
                    </div>

                    <!-- Management Submenu -->
                    <div v-show="expandedSections.management" class="ml-6 space-y-1 transition-all duration-300">
                        <div class="flex items-center space-x-2 px-2 py-1 rounded hover:bg-gray-700 cursor-pointer">
                            <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z" />
                            </svg>
                            <span class="text-gray-300 text-sm">Content Upload</span>
                        </div>
                        <div class="flex items-center space-x-2 px-2 py-1 rounded hover:bg-gray-700 cursor-pointer">
                            <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z" />
                            </svg>
                            <span class="text-gray-300 text-sm">Content Management</span>
                        </div>
                        <div class="flex items-center space-x-2 px-2 py-1 rounded hover:bg-gray-700 cursor-pointer">
                            <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4M12,6A6,6 0 0,0 6,12A6,6 0 0,0 12,18A6,6 0 0,0 18,12A6,6 0 0,0 12,6M12,8A4,4 0 0,1 16,12A4,4 0 0,1 12,16A4,4 0 0,1 8,12A4,4 0 0,1 12,8Z" />
                            </svg>
                            <span class="text-gray-300 text-sm">Category & Tags</span>
                        </div>
                    </div>
                </div>

                <!-- Affiliate Section -->
                <div class="space-y-1">
                    <div @click="toggleSection('affiliate')"
                        class="flex items-center justify-between px-2 py-1 rounded hover:bg-gray-700 cursor-pointer transition-colors duration-200">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                            <span class="text-gray-300 text-sm font-medium">Affiliate</span>
                        </div>
                        <svg :class="[
                            'w-3 h-3 text-gray-300 transition-transform duration-200',
                            expandedSections.affiliate ? 'rotate-180' : ''
                        ]" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M7 10l5 5 5-5z" />
                        </svg>
                    </div>

                    <!-- Affiliate Submenu -->
                    <div v-show="expandedSections.affiliate" class="ml-6 space-y-1 transition-all duration-300">
                        <div class="flex items-center space-x-2 px-2 py-1 rounded hover:bg-gray-700 cursor-pointer">
                            <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z" />
                            </svg>
                            <span class="text-gray-300 text-sm">Analytics</span>
                        </div>
                        <div class="flex items-center space-x-2 px-2 py-1 rounded hover:bg-gray-700 cursor-pointer">
                            <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                            </svg>
                            <span class="text-gray-300 text-sm">Campaign</span>
                        </div>
                        <div class="flex items-center space-x-2 px-2 py-1 rounded hover:bg-gray-700 cursor-pointer">
                            <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                            <span class="text-gray-300 text-sm">Affiliate</span>
                        </div>
                        <div class="flex items-center space-x-2 px-2 py-1 rounded hover:bg-gray-700 cursor-pointer">
                            <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M7 4V2C7 1.45 7.45 1 8 1H16C16.55 1 17 1.45 17 2V4H20C20.55 4 21 4.45 21 5S20.55 6 20 6H19V19C19 20.1 18.1 21 17 21H7C5.9 21 5 20.1 5 19V6H4C3.45 6 3 5.55 3 5S3.45 4 4 4H7ZM9 3V4H15V3H9ZM7 6V19H17V6H7Z" />
                            </svg>
                            <span class="text-gray-300 text-sm">Sales & Commissions</span>
                        </div>
                        <div class="flex items-center space-x-2 px-2 py-1 rounded hover:bg-gray-700 cursor-pointer">
                            <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12,15.5A3.5,3.5 0 0,1 8.5,12A3.5,3.5 0 0,1 12,8.5A3.5,3.5 0 0,1 15.5,12A3.5,3.5 0 0,1 12,15.5M19.43,12.97C19.47,12.65 19.5,12.33 19.5,12C19.5,11.67 19.47,11.34 19.43,11L21.54,9.37C21.73,9.22 21.78,8.95 21.66,8.73L19.66,5.27C19.54,5.05 19.27,4.96 19.05,5.05L16.56,6.05C16.04,5.66 15.5,5.32 14.87,5.07L14.5,2.42C14.46,2.18 14.25,2 14,2H10C9.75,2 9.54,2.18 9.5,2.42L9.13,5.07C8.5,5.32 7.96,5.66 7.44,6.05L4.95,5.05C4.73,4.96 4.46,5.05 4.34,5.27L2.34,8.73C2.22,8.95 2.27,9.22 2.46,9.37L4.57,11C4.53,11.34 4.5,11.67 4.5,12C4.5,12.33 4.53,12.65 4.57,12.97L2.46,14.63C2.27,14.78 2.22,15.05 2.34,15.27L4.34,18.73C4.46,18.95 4.73,19.03 4.95,18.95L7.44,17.94C7.96,18.34 8.5,18.68 9.13,18.93L9.5,21.58C9.54,21.82 9.75,22 10,22H14C14.25,22 14.46,21.82 14.5,21.58L14.87,18.93C15.5,18.68 16.04,18.34 16.56,17.94L19.05,18.95C19.27,19.03 19.54,18.95 19.66,18.73L21.66,15.27C21.78,15.05 21.73,14.78 21.54,14.63L19.43,12.97Z" />
                            </svg>
                            <span class="text-gray-300 text-sm">Setting</span>
                        </div>
                    </div>
                </div>

                <!-- API Management -->
                <div class="flex items-center space-x-2 px-2 py-1 rounded hover:bg-gray-700 cursor-pointer">
                    <svg class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4M12,6A6,6 0 0,0 6,12A6,6 0 0,0 12,18A6,6 0 0,0 18,12A6,6 0 0,0 12,6M12,8A4,4 0 0,1 16,12A4,4 0 0,1 12,16A4,4 0 0,1 8,12A4,4 0 0,1 12,8Z" />
                    </svg>
                    <span class="text-gray-300 text-sm font-medium">API Management</span>
                </div>
            </div>

            <!-- Bottom Section -->
            <div class="p-3 space-y-3">
                <!-- Invite People & Help & Support -->
                <div class="space-y-2">
                    <div class="flex items-center space-x-2 px-2 py-1 rounded hover:bg-gray-700 cursor-pointer">
                        <svg class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z" />
                        </svg>
                        <span class="text-gray-400 text-xs">Invite people</span>
                    </div>
                    <div class="flex items-center space-x-2 px-2 py-1 rounded hover:bg-gray-700 cursor-pointer">
                        <svg class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z" />
                        </svg>
                        <span class="text-gray-400 text-xs">Help & Support</span>
                    </div>
                </div>

                <!-- Banner Notifications -->
                <div class="space-y-2">
                    <!-- App Version Banner -->
                    <div class="rounded p-2" style="background-color: #1D1E2B; border: 1px solid #292B41;">
                        <div class="text-xs font-medium" style="color: #EEEFFC;">App version 3.1</div>
                    </div>

                    <!-- Import Issues Banner -->
                    <div class="rounded p-3 relative" style="background-color: #1D1E2B; border: 1px solid #292B41;">
                        <button class="absolute top-2 right-2" style="color: #858699;">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
                            </svg>
                        </button>
                        <div class="flex items-start space-x-2">
                            <svg class="w-4 h-4 mt-0.5" fill="#575BC7" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                            </svg>
                            <div class="flex-1">
                                <div class="text-xs font-medium mb-1" style="color: #EEEFFC;">Import Issues</div>
                                <div class="text-xs mb-2" style="color: #858699;">
                                    Use our Migration Assistant to copy issues from another service.
                                </div>
                                <button class="text-xs px-2 py-1 rounded" style="background-color: transparent; color: #575BC7;">
                                    Try Now →
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 overflow-auto" style="background-color: #181921;">
            <!-- Back Button -->
            <div class="flex items-center gap-2 p-4 lg:p-8">
                <button class="flex items-center gap-2 text-white hover:text-gray-300 transition-colors">
                    <svg class="w-6 h-6" fill="#575BC7" viewBox="0 0 24 24">
                        <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z" />
                    </svg>
                    <span class="text-sm font-semibold">Back</span>
                </button>
            </div>

            <!-- Main Dashboard Content - Single Card Wrapper -->
            <div class="px-4 lg:px-8 pb-8">
                <!-- Single Card Container for all main content -->
                <div class="border-0 rounded-lg p-6" style="background-color: rgba(29, 30, 43, 0.5); border: 1px solid rgba(82, 82, 111, 0.20);">
                    <!-- Header Section -->
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
                        <!-- Title and Filters -->
                        <h1 class="text-l font-normal" style="color: #E0E1EC;">Revenue</h1>
                        <div class="flex flex-col lg:flex-row lg:items-center gap-4">

                            <!-- Filter Buttons -->
                            <div class="flex">
                                <button class="px-3 py-1.5 rounded-l text-xs font-medium" style="background-color: #575BC7; color: #EEEFFC;">
                                    MRR
                                </button>
                                <button
                                    class="px-3 py-1.5 rounded-r text-xs font-medium" style="background-color: rgba(82, 82, 111, 0.25); color: #EEEFFC;">
                                    ARPU
                                </button>
                            </div>
                        </div>

                        <!-- Date Filter -->
                        <div class="flex items-center gap-8">
                            <div class="flex items-center gap-1">   
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" style="color: #858699;">
                                    <path
                                        d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z" />
                                </svg>
                                <span class="text-sm" style="color: #E0E1EC;">Jan 2, 2024</span>
                            </div>
                            <div class="flex items-center gap-1 text-sm" style="color: #D2D3E0;">
                                <span>Last 30 Days</span>
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M7 10l5 5 5-5z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Metrics Cards Grid -->
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <!-- Row 1 -->
                        <div class="rounded-lg px-5 py-4 flex items-center justify-between" style="background-color: rgba(67, 69, 99, 0.17); border: 1px solid rgba(82, 82, 111, 0.25);">
                            <div class="">
                                <span class="text-sm font-medium whitespace-nowrap" style="color: #E0E1EC;">Total MRR</span>
                            </div>
                            <div class="text-xl font-bold whitespace-nowrap" style="color: #FFFFFF;">$14,775</div>
                        </div>

                        <div class="rounded-lg px-5 py-4 flex items-center justify-between" style="background-color: rgba(67, 69, 99, 0.17); border: 1px solid rgba(82, 82, 111, 0.25);">
                            <div class="">
                                <span class="text-sm font-medium whitespace-nowrap" style="color: #E0E1EC;">New MRR</span>
                            </div>
                            <div class="text-xl font-bold whitespace-nowrap" style="color: #FFFFFF;">$14,775</div>
                        </div>

                        <div class="rounded-lg px-5 py-4 flex items-center justify-between" style="background-color: rgba(67, 69, 99, 0.17); border: 1px solid rgba(82, 82, 111, 0.25);">
                            <div class="">
                                <span class="text-sm font-medium whitespace-nowrap" style="color: #E0E1EC;">Upgrades</span>
                            </div>
                            <div class="text-xl font-bold whitespace-nowrap" style="color: #FFFFFF;">$13,000</div>
                        </div>

                        <div class="rounded-lg px-5 py-4 flex items-center justify-between" style="background-color: rgba(67, 69, 99, 0.17); border: 1px solid rgba(82, 82, 111, 0.25);">
                            <div class="">
                                <span class="text-sm font-medium whitespace-nowrap" style="color: #E0E1EC;">Downgrades</span>
                            </div>
                            <div class="text-xl font-bold whitespace-nowrap" style="color: #FFFFFF;">$755</div>
                        </div>

                        <!-- Row 2 -->
                        <div class="rounded-lg px-5 py-4 flex items-center justify-between" style="background-color: rgba(67, 69, 99, 0.17); border: 1px solid rgba(82, 82, 111, 0.25);">
                            <div class="">
                                <span class="text-sm font-medium whitespace-nowrap" style="color: #E0E1EC;">ARPU</span>
                            </div>
                            <div class="text-xl font-bold whitespace-nowrap" style="color: #FFFFFF;">$10,000</div>
                        </div>

                        <div class="rounded-lg px-5 py-4 flex items-center justify-between" style="background-color: rgba(67, 69, 99, 0.17); border: 1px solid rgba(82, 82, 111, 0.25);">
                            <div class="">
                                <span class="text-sm font-medium whitespace-nowrap" style="color: #E0E1EC;">Reactivations</span>
                            </div>
                            <div class="text-xl font-bold whitespace-nowrap" style="color: #FFFFFF;">$10,000</div>
                        </div>

                        <div class="rounded-lg px-5 py-4 flex items-center justify-between" style="background-color: rgba(67, 69, 99, 0.17); border: 1px solid rgba(82, 82, 111, 0.25);">
                            <div class="">
                                <span class="text-sm font-medium whitespace-nowrap" style="color: #E0E1EC;">Existing</span>
                            </div>
                            <div class="text-xl font-bold whitespace-nowrap" style="color: #FFFFFF;">$10,000</div>
                        </div>

                        <div class="rounded-lg px-5 py-4 flex items-center justify-between" style="background-color: rgba(67, 69, 99, 0.17); border: 1px solid rgba(82, 82, 111, 0.25);">
                            <div class="">
                                <span class="text-sm font-medium whitespace-nowrap" style="color: #E0E1EC;">Churn</span>
                            </div>
                            <div class="text-xl font-bold whitespace-nowrap" style="color: #FFFFFF;">$100</div>
                        </div>
                    </div>

                    <!-- Chart Section -->
                    <div class="mb-8">
                        <!-- Chart Component -->
                        <div class="rounded-lg p-4 h-96" style="background-color: rgba(24, 25, 33, 0.5);">
                            <Chart />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import Chart from '../components/chart.vue';

// Reactive state
const isMobileMenuOpen = ref(false)
const isCollapsed = ref(false)
const expandedSections = ref({
    analysis: false,
    management: false,
    affiliate: false
})

// Methods
const toggleSidebar = () => {
    isMobileMenuOpen.value = !isMobileMenuOpen.value
}

const closeSidebar = () => {
    isMobileMenuOpen.value = false
}

const toggleSection = (section) => {
    expandedSections.value[section] = !expandedSections.value[section]
}

// Handle window resize
const handleResize = () => {
    if (window.innerWidth >= 1024) { // lg breakpoint
        isMobileMenuOpen.value = false
    }
}

// Lifecycle hooks
onMounted(() => {
    window.addEventListener('resize', handleResize)
})

onUnmounted(() => {
    window.removeEventListener('resize', handleResize)
})
</script>

<style scoped>
/* Custom styles if needed */
</style>