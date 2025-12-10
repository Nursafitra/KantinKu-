<x-layouts.app :title="__('Dashboard User')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">

        {{-- HEADER --}}
        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-bold text-pink-600">Dashboard Kamu</h1>

            <button class="px-4 py-2 rounded-lg bg-pink-500 text-white font-medium shadow hover:bg-pink-600 transition">
                Pesan Sekarang
            </button>
        </div>

        {{-- STATISTIK USER --}}
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">

            <div class="rounded-xl border border-pink-200 bg-pink-50 p-4 shadow-sm">
                <h2 class="text-lg font-semibold text-pink-700">Total Pesanan</h2>
                <p class="mt-2 text-3xl font-bold text-pink-600">12</p>
                <p class="text-sm text-pink-500 mt-1">Semua waktu</p>
            </div>

            <div class="rounded-xl border border-pink-200 bg-pink-50 p-4 shadow-sm">
                <h2 class="text-lg font-semibold text-pink-700">Pesanan Aktif</h2>
                <p class="mt-2 text-3xl font-bold text-pink-600">1</p>
                <p class="text-sm text-pink-500 mt-1">Sedang dikerjakan</p>
            </div>

            <div class="rounded-xl border border-pink-200 bg-pink-50 p-4 shadow-sm">
                <h2 class="text-lg font-semibold text-pink-700">Saldo / Poin</h2>
                <p class="mt-2 text-3xl font-bold text-pink-600">250</p>
                <p class="text-sm text-pink-500 mt-1">Poin reward</p>
            </div>

        </div>

        {{-- REKOMENDASI MENU / PRODUK --}}
        <div class="rounded-xl border border-pink-200 bg-white shadow-sm p-6">
            <h2 class="text-2xl font-semibold text-pink-600 mb-4">Rekomendasi Untuk Kamu</h2>

            <div class="grid md:grid-cols-3 gap-4">
                <div class="border border-pink-200 bg-pink-50 p-4 rounded-xl shadow-sm">
                    <h3 class="font-semibold text-pink-700">Ayam Geprek</h3>
                    <p class="text-sm text-pink-600 mt-1">Mulai dari Rp 12.000</p>
                    <button class="mt-3 px-3 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition text-sm">
                        Pesan
                    </button>
                </div>

                <div class="border border-pink-200 bg-pink-50 p-4 rounded-xl shadow-sm">
                    <h3 class="font-semibold text-pink-700">Es Teh Manis</h3>
                    <p class="text-sm text-pink-600 mt-1">Rp 5.000</p>
                    <button class="mt-3 px-3 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition text-sm">
                        Pesan
                    </button>
                </div>

                <div class="border border-pink-200 bg-pink-50 p-4 rounded-xl shadow-sm">
                    <h3 class="font-semibold text-pink-700">Mie Goreng</h3>
                    <p class="text-sm text-pink-600 mt-1">Rp 10.000</p>
                    <button class="mt-3 px-3 py-2 bg-pink-500 text-white rounded-lg hover:bg-pink-600 transition text-sm">
                        Pesan
                    </button>
                </div>
            </div>
        </div>

        {{-- PESANAN USER --}}
        <div class="rounded-xl border border-pink-200 bg-white shadow-sm p-6">
            <h2 class="text-2xl font-semibold text-pink-600 mb-4">Pesanan Kamu</h2>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr class="bg-pink-100 text-pink-700">
                            <th class="p-3 border border-pink-200">Menu</th>
                            <th class="p-3 border border-pink-200">Status</th>
                            <th class="p-3 border border-pink-200">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="bg-pink-50">
                            <td class="p-3 border border-pink-200">Ayam Geprek</td>
                            <td class="p-3 border border-pink-200 text-yellow-600">Diproses</td>
                            <td class="p-3 border border-pink-200">2025-12-03</td>
                        </tr>

                        <tr>
                            <td class="p-3 border border-pink-200">Es Teh Manis</td>
                            <td class="p-3 border border-pink-200 text-green-600">Selesai</td>
                            <td class="p-3 border border-pink-200">2025-12-01</td>
                        </tr>

                        <tr class="bg-pink-50">
                            <td class="p-3 border border-pink-200">Mie Goreng</td>
                            <td class="p-3 border border-pink-200 text-red-600">Dibatalkan</td>
                            <td class="p-3 border border-pink-200">2025-11-29</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-layouts.app>
