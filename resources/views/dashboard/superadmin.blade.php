<x-layouts.app :title="__('Dashboard Superadmin')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">

        {{-- HEADER DASHBOARD --}}
        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-bold text-pink-600">Dashboard Superadmin</h1>

            <div class="flex items-center gap-3">
                <button class="px-4 py-2 rounded-lg bg-pink-500 text-white font-medium shadow hover:bg-pink-600 transition">
                    Tambah Data
                </button>
            </div>
        </div>

        {{-- KOTAK STATISTIK --}}
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div class="relative overflow-hidden rounded-xl border border-pink-200 bg-pink-50 p-4 shadow-sm">
                <h2 class="text-lg font-semibold text-pink-700">Total Pengguna</h2>
                <p class="mt-2 text-3xl font-bold text-pink-600">1.204</p>
            </div>

            <div class="relative overflow-hidden rounded-xl border border-pink-200 bg-pink-50 p-4 shadow-sm">
                <h2 class="text-lg font-semibold text-pink-700">Pesanan Hari Ini</h2>
                <p class="mt-2 text-3xl font-bold text-pink-600">89</p>
            </div>

            <div class="relative overflow-hidden rounded-xl border border-pink-200 bg-pink-50 p-4 shadow-sm">
                <h2 class="text-lg font-semibold text-pink-700">Menu Aktif</h2>
                <p class="mt-2 text-3xl font-bold text-pink-600">34</p>
            </div>
        </div>

        {{-- KONTEN UTAMA --}}
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-pink-200 bg-white shadow-sm">
            <div class="p-6">
                <h2 class="text-2xl font-semibold text-pink-600 mb-4">Aktivitas Terbaru</h2>

                <ul class="space-y-3">
                    <li class="p-3 border border-pink-100 rounded-lg bg-pink-50">
                        <p class="text-pink-700">• Admin menambahkan menu baru: *Ayam Geprek Level 5*</p>
                    </li>
                    <li class="p-3 border border-pink-100 rounded-lg bg-pink-50">
                        <p class="text-pink-700">• Pesanan baru dari pengguna “fitra”.</p>
                    </li>
                    <li class="p-3 border border-pink-100 rounded-lg bg-pink-50">
                        <p class="text-pink-700">• Sistem memperbarui laporan penjualan harian.</p>
                    </li>
                </ul>
            </div>
        </div>

    </div>
</x-layouts.app>
