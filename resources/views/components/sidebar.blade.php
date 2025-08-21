@php
    $currentRoute = Route::currentRouteName();
    $dropdownReg = [
        'management-staff' => 'management-data',
        'department' => 'management-data',
        'inventory-medicine' => 'management-data',
        'register-patient' => 'services',
        'request-service' => 'services',
        'vital-signs' => 'services',
        'consultation' => 'services',
        'care-plan' => 'services',
        'payment' => 'services',
        'report-patient-visit' => 'reports',
        'report-medicine' => 'reports',
        'report-medical-history' => 'reports',
        'report-transaction' => 'reports',
        'report-schedule' => 'reports',
        'setting-document' => 'settings',
    ];

    $dropdownActive = array_key_exists($currentRoute, $dropdownReg)
        ? $dropdownReg[$currentRoute] : '';

    $user = Auth::user();
@endphp
<aside 
    x-data="{
        isSidebarOpen: false,
        activeLink: '{{ Route::currentRouteName() }}',
        openDropdown: ('{{ $dropdownActive }}' === '' ? null : '{{ $dropdownActive }}'),
    }"
    id="sidebar"
    class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform md:translate-x-0" 
    :class="{'-translate-x-full': !isSidebarOpen}"
    aria-label="Sidebar" 
>
    <div class="h-full px-3 py-4 overflow-y-auto bg-white dark:bg-blue-900 sidebar-scroll">
        <a href="{{ route('dashboard') }}" class="flex items-center ps-2.5 mb-5" >
            <svg class="h-6 w-6 mr-2 text-blue-700 dark:text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
            <span class="self-center text-xl font-semibold whitespace-nowrap text-blue-700 dark:text-blue-200" >Clinic Inc.</span>
        </a>
        <ul class="space-y-2 font-medium" id="menu">
            <li>
                <a 
                    href="{{ route('dashboard') }}" 
                    class="flex items-center p-2 rounded-lg group"
                    :class="{
                        'bg-blue-700 text-blue-50' : activeLink === 'dashboard',
                        'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'dashboard',
                    }"    
                >
                    <x-icon name="chart-pie" class="size-5 transition duration-75 group:hover:text-white" />
                    <span class="ms-3">Dashboard</span>
                </a>
            </li>
            @if (in_array($user->role, ['superadmin','owner', 'admin', 'dokter', 'perawat']))
                {{-- Manage Clinic --}}
                <li>
                    <button type="button" 
                        class="flex items-center w-full p-2 text-base rounded-lg group transition duration-75"
                        :class="{ 
                            'bg-blue-700 text-blue-50': ['management-staff', 'department', 'inventory-medicine'].includes(activeLink),
                            'text-blue-950 hover:bg-blue-700 hover:text-blue-50': !['management-staff', 'department', 'inventory-medicine'].includes(activeLink) 
                        }"
                        @click="openDropdown = (openDropdown === 'management-data' ? null : 'management-data')"
                    >
                        <x-icon name="archive-box" class="size-5 flex-shrink-0 duration-75" 
                            x-bind:class="{'text-blue-50' : ['management-staff', 'department', 'inventory-medicine'].includes(activeLink), 'text-blue-950 group-hover:text-blue-50' : !['management-staff', 'department', 'inventory-medicine'].includes(activeLink)}" />
                        <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap" >
                            Kelola Data Klinik
                        </span>
                        <svg class="w-3 h-3 transition-transform duration-300" 
                            :class="{ 'rotate-180': openDropdown === 'management-data' }"
                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <ul
                        x-show="openDropdown === 'management-data'"
                        x-transition
                        class="py-2 space-y-2"
                    >
                        @if (in_array($user->role, ['superadmin', 'owner', 'admin']))
                            <li>
                                <a href="{{ route('management-staff') }}"
                                    class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group"
                                    :class="{ 'bg-blue-700 text-blue-50' : activeLink === 'management-staff', 'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'management-staff' }"
                                >
                                    Data Staff
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('department') }}"
                                    class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group"
                                    :class="{ 'bg-blue-700 text-blue-50' : activeLink === 'department', 'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'department' }"
                                >
                                    Data Departemen
                                </a>
                            </li>
                        @elseif (in_array($user->role, ['superadmin', 'perawat']))
                            <li>
                                <a href="{{ route('inventory-medicine') }}"
                                    class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group"
                                    :class="{ 'bg-blue-700 text-blue-50' : activeLink === 'inventory-medicine', 'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'inventory-medicine' }"
                                >
                                    Data Obat
                                </a>
                            </li>
                        @endif
                    </ul>
                </li>
                {{-- Service Clinic --}}
                @if (in_array($user->role, ['superadmin','admin', 'dokter', 'perawat']))
                    <li>
                        <button type="button" 
                            class="flex items-center w-full p-2 text-base rounded-lg group transition duration-75"
                            :class="{ 
                                'bg-blue-700 text-blue-50': ['register-patient', 'request-service', 'vital-signs', 'consultation', 'care-plan', 'payment'].includes(activeLink),
                                'text-blue-950 hover:bg-blue-700 hover:text-blue-50': !['register-patient', 'request-service', 'vital-signs', 'consultation', 'care-plan', 'payment'].includes(activeLink) 
                            }"
                            @click="openDropdown = (openDropdown === 'services' ? null : 'services')"
                        >
                            <x-icon name="briefcase" class="size-5 flex-shrink-0 duration-75" 
                                x-bind:class="{'text-blue-50' : ['register-patient', 'request-service',
                                'vital-signs', 'consultation', 'care-plan', 'payment'].includes(activeLink), 'text-blue-950 group-hover:text-blue-50' : !['register-patient', 'request-service', 'vital-signs', 'consultation', 'care-plan', 'payment'].includes(activeLink)}" />
                            <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap" >
                                Layanan Klinik
                            </span>
                            <svg class="w-3 h-3 transition-transform duration-300" 
                                :class="{ 'rotate-180': openDropdown === 'services' }"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                            </svg>
                        </button>
                        <ul
                            x-show="openDropdown === 'services'"
                            x-transition
                            class="py-2 space-y-2"
                        >
                            @if (in_array($user->role, ['superadmin', 'admin', 'dokter', 'perawat']))
                                @if (in_array($user->role, ['superadmin', 'admin']))
                                    <li>
                                        <a href="{{ route('register-patient') }}"
                                            class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group"
                                            :class="{ 'bg-blue-700 text-blue-50' : activeLink === 'register-patient', 'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'register-patient' }"
                                        >
                                            Registrasi Reguler
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('request-service') }}"
                                            class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group"
                                            :class="{ 'bg-blue-700 text-blue-50' : activeLink === 'request-service', 'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'request-service' }"
                                        >
                                            Pengajuan Kunjungan
                                        </a>
                                    </li>
                                @endif
                                @if (in_array($user->role, ['superadmin', 'dokter', 'perawat']))
                                    <li>
                                        <a href="{{ route('vital-signs') }}"
                                            class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group"
                                            :class="{ 'bg-blue-700 text-blue-50' : activeLink === 'vital-signs', 'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'vital-signs' }"
                                        >
                                            Cek Tanda Vital
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('consultation') }}"
                                            class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group"
                                            :class="{ 'bg-blue-700 text-blue-50' : activeLink === 'consultation', 'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'consultation' }"
                                        >
                                            Konsultasi
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('care-plan') }}"
                                            class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group"
                                            :class="{ 'bg-blue-700 text-blue-50' : activeLink === 'care-plan', 'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'care-plan' }"
                                        >
                                            Perawatan
                                        </a>
                                    </li>
                                @endif
                            @endif
                            <li>
                                <a href="{{ route('payment') }}"
                                    class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group"
                                    :class="{ 'bg-blue-700 text-blue-50' : activeLink === 'payment', 'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'payment' }"
                                >
                                    Pembayaran
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif
                {{-- Data Patient --}}
                <li>
                    <a 
                        href="{{ route('patient') }}" 
                        class="flex items-center p-2 rounded-lg group"
                        :class="{
                            'bg-blue-700 text-blue-50' : activeLink === 'patient',
                            'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'patient',
                        }"    
                    >
                        <x-icon name="user-group" class="size-5 transition duration-75 group:hover:text-blue-50" />
                        <span class="ms-3">Data Pasien</span>
                    </a>
                </li>
                {{-- Schedule --}}
                <li>
                    <a 
                        href="{{ route('schedule-staff') }}" 
                        class="flex items-center p-2 rounded-lg group"
                        :class="{
                            'bg-blue-700 text-blue-50' : activeLink === 'schedule-staff',
                            'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'schedule-staff',
                        }"    
                    >
                        <x-icon name="calendar-days" class="size-5 transition duration-75 group:hover:text-blue-50" />
                        <span class="ms-3">Jadwal Staff</span>
                    </a>
                </li>
                {{-- Report --}}
                <li>
                    <button type="button" 
                        class="flex items-center w-full p-2 text-base rounded-lg group transition duration-75"
                        :class="{ 
                            'bg-blue-700 text-blue-50': ['report-patient-visit', 'report-medicine', 'report-medical-history', 'report-transaction', 'report-schedule'].includes(activeLink),
                            'text-blue-950 hover:bg-blue-700 hover:text-blue-50': !['report-patient-visit', 'report-medicine', 'report-medical-history', 'report-transaction', 'report-schedule'].includes(activeLink) 
                        }"
                        @click="openDropdown = (openDropdown === 'reports' ? null : 'reports')"
                    >
                        <x-icon name="presentation-chart" class="size-5 flex-shrink-0 duration-75" 
                            x-bind:class="{'text-blue-50' : ['report-patient-visit', 'report-medicine', 'report-medical-history', 'report-transaction', 'report-schedule'].includes(activeLink), 'text-blue-950 group-hover:text-blue-50' : !['report-patient-visit', 'report-medicine', 'report-medical-history', 'report-transaction', 'report-schedule'].includes(activeLink)}" />
                        <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap" >
                            Laporan
                        </span>
                        <svg class="w-3 h-3 transition-transform duration-300" 
                            :class="{ 'rotate-180': openDropdown === 'reports' }"
                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <ul
                        x-show="openDropdown === 'reports'"
                        x-transition
                        class="py-2 space-y-2"
                    >
                        @if (in_array($user->role, ['superadmin', 'owner', 'admin', 'dokter', 'perawat']))
                            @if (in_array($user->role, ['superadmin', 'owner', 'admin', 'dokter']))
                                <li>
                                    <a href="{{ route('report-patient-visit') }}"
                                        class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group"
                                        :class="{ 'bg-blue-700 text-blue-50' : activeLink === 'report-patient-visit', 'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'report-patient-visit' }"
                                    >
                                        Kunjungan Pasien
                                    </a>
                                </li>
                            @endif
                            @if (in_array($user->role, ['superadmin', 'owner', 'admin']))
                                <li>
                                    <a href="{{ route('report-transaction') }}"
                                        class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group"
                                        :class="{ 'bg-blue-700 text-blue-50' : activeLink === 'report-transaction', 'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'report-transaction' }"
                                    >
                                        Transaksi
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('report-schedule') }}"
                                        class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group"
                                        :class="{ 'bg-blue-700 text-blue-50' : activeLink === 'report-schedule', 'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'report-schedule' }"
                                    >
                                        Laporan Jadwal
                                    </a>
                                </li>
                            @endif
                            @if (in_array($user->role, ['superadmin', 'owner', 'dokter']))
                                <li>
                                    <a href="{{ route('report-medical-history') }}"
                                        class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group"
                                        :class="{ 'bg-blue-700 text-blue-50' : activeLink === 'report-medical-history', 'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'report-medical-history' }"
                                    >
                                        Laporan Rekam Medis
                                    </a>
                                </li>
                            @endif
                            @if (in_array($user->role, ['superadmin', 'owner', 'perawat']))
                                <li>
                                    <a href="{{ route('report-medicine') }}"
                                        class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group"
                                        :class="{ 'bg-blue-700 text-blue-50' : activeLink === 'report-medicine', 'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'report-medicine' }"
                                    >
                                        Laporan Obat
                                    </a>
                                </li>
                            @endif
                        @endif
                    </ul>
                </li>
            @endif
            @if (in_array($user->role, ['pasien']))
                <li>
                    <a 
                        href="{{ route('orders') }}" 
                        class="flex items-center p-2 rounded-lg group"
                        :class="{
                            'bg-blue-700 text-blue-50' : activeLink === 'orders',
                            'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'orders',
                        }"    
                    >
                        <x-icon name="briefcase" class="size-5 transition duration-75 group:hover:text-blue-50" />
                        <span class="ms-3">Pesan Layanan</span>
                    </a>
                </li>
                <li>
                    <a 
                        href="{{ route('history') }}" 
                        class="flex items-center p-2 rounded-lg group"
                        :class="{
                            'bg-blue-700 text-blue-50' : activeLink === 'history',
                            'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'history',
                        }"    
                    >
                        <x-icon name="book-open" class="size-5 transition duration-75 group:hover:text-blue-50" />
                        <span class="ms-3">Riwayat</span>
                    </a>
                </li>
            @endif
            <li>
                <a 
                    href="{{ route('profile') }}" 
                    class="flex items-center p-2 rounded-lg group"
                    :class="{
                        'bg-blue-700 text-blue-50' : activeLink === 'profile',
                        'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'profile',
                    }"    
                >
                    <x-icon name="user" class="size-5 transition duration-75 group:hover:text-blue-50" />
                    <span class="ms-3">Profil</span>
                </a>
            </li>
            @if (in_array($user->role, ['superadmin', 'owner']))
                <li>
                    <button type="button" 
                        class="flex items-center w-full p-2 text-base rounded-lg group transition duration-75"
                        :class="{ 
                            'bg-blue-700 text-blue-50': ['setting-document'].includes(activeLink),
                            'text-blue-950 hover:bg-blue-700 hover:text-blue-50': !['setting-document'].includes(activeLink) 
                        }"
                        @click="openDropdown = (openDropdown === 'settings' ? null : 'settings')"
                    >
                        <x-icon name="cog-6-tooth" class="size-5 flex-shrink-0 duration-75" 
                            x-bind:class="{'text-blue-50' : ['setting-document'].includes(activeLink), 'text-blue-950 group-hover:text-blue-50' : !['setting-document'].includes(activeLink)}" />
                        <span class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap" >
                            Pengaturan
                        </span>
                        <svg class="w-3 h-3 transition-transform duration-300" 
                            :class="{ 'rotate-180': openDropdown === 'settings' }"
                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <ul
                        x-show="openDropdown === 'settings'"
                        x-transition
                        class="py-2 space-y-2"
                    >
                        <li>
                            <a href="{{ route('setting-document') }}"
                                class="flex items-center w-full p-2 transition duration-75 rounded-lg pl-11 group"
                                :class="{ 'bg-blue-700 text-blue-50' : activeLink === 'setting-document', 'text-blue-950 hover:bg-blue-700 hover:text-blue-50' : activeLink !== 'setting-document' }"
                            >
                                Dokumen Rekam Medis
                            </a>
                        </li>
                    </ul>
                </li>
            @endif
            <li>
                <livewire:auth.logout />
            </li>
        </ul>
    </div>
</aside>