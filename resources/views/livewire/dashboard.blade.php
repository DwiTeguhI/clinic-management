<div>
    @php
        $user = Auth::user();
    @endphp
    <x-breadcrumbs :urls="$breadcrumbs" />
    <div class="space-y-1">
        <h2 class="text-lg font-medium text-gray-900" >Selamat Datang</h2>
        <p class="font-light text-sm text-gray-400" >
            {{ $user->role == 'pasien' ? 'Aplikasi Layanan Kesehatan' : 'Aplikasi Klinik Manajemen' }}
        </p>
    </div>
</div>
