<x-layouts.app :title="__('Dashboard Admin')">
    <div class="flex h-full w-full flex-1 flex-col gap-6">

        {{-- HEADER --}}
        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-bold text-pink-600">Dashboard Admin</h1>

            <button class="px-4 py-2 rounded-lg bg-pink-500 text-white font-medium shadow hover:bg-pink-600 transition">
                Buat Laporan
            </button>
        </div>

        {{-- BOX INFORMASI --}}
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">

            <div class="rounded-xl border border-pink-200 bg-pink-50 p-4 shadow-sm">
                <h2 class="text-lg font-semibold text-pink-700">Pesanan Masuk</h2>
                <p class="mt-2 text-3xl font-bold text-pink-600">53</p>
                <p class="text-sm text-pink-500 mt-1">Hari ini</p>
            </div>

            <div class="rounded-xl border border-pink-200 bg-pink-50 p-4 shadow-sm">
                <h2 class="text-lg font-semibold text-pink-700">Pesanan Diproses</h2>
                <p class="mt-2 text-3xl font-bold text-pink-600">21</p>
                <p class="text-sm text-pink-500 mt-1">Sedang berlangsung</p>
            </div>

            <div class="rounded-xl border border-pink-200 bg-pink-50 p-4 shadow-sm">
                <h2 class="text-lg font-semibold text-pink-700">Pesanan Selesai</h2>
                <p class="mt-2 text-3xl font-bold text-pink-600">144</p>
                <p class="text-sm text-pink-500 mt-1">Total bulan ini</p>
            </div>

        </div>

        {{-- TABEL PESANAN TERBARU --}}
        <div class="rounded-xl border border-pink-200 bg-white shadow-sm p-6">
            <h2 class="text-2xl font-semibold text-pink-600 mb-4">Pesanan Terbaru</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-pink-100 text-pink-700">
                            <th class="p-3 border border-pink-200">Nama</th>
                            <th class="p-3 border border-pink-200">Menu</th>
                            <th class="p-3 border border-pink-200">Status</th>
                            <th class="p-3 border border-pink-200">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="bg-pink-50">
                            <td class="p-3 border border-pink-200">Fitra</td>
                            <td class="p-3 border border-pink-200">Nasi Ayam Geprek</td>
                            <td class="p-3 border border-pink-200 text-pink-600">Diproses</td>
                            <td class="p-3 border border-pink-200">2025-12-03</td>
                        </tr>

                        <tr>
                            <td class="p-3 border border-pink-200">Ayu</td>
                            <td class="p-3 border border-pink-200">Es Teh Manis</td>
                            <td class="p-3 border border-pink-200 text-green-600">Selesai</td>
                            <td class="p-3 border border-pink-200">2025-12-03</td>
                        </tr>

                        <tr class="bg-pink-50">
                            <td class="p-3 border border-pink-200">Budi</td>
                            <td class="p-3 border border-pink-200">Mie Goreng</td>
                            <td class="p-3 border border-pink-200 text-yellow-600">Menunggu</td>
                            <td class="p-3 border border-pink-200">2025-12-02</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-layouts.app>
