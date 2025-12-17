<x-layouts.app title="Manage User Roles">
    <div class="p-6 max-w-6xl mx-auto">

        <h1 class="text-3xl font-bold mb-6 text-pink-600">Manage User Roles</h1>

        {{-- Alert sukses --}}
        @if(session('success'))
            <div class="mb-4 rounded-lg bg-pink-100 border border-pink-300 p-4 text-pink-800">
                {{ session('success') }}
            </div>
        @endif

        @if($users->isEmpty())
            <p class="text-gray-500 text-center">Tidak ada user tersedia.</p>
        @else
            <div class="overflow-hidden rounded-xl shadow-lg border border-pink-200">
                <table class="w-full border-collapse">
                    <thead class="bg-pink-50 border-b border-pink-200">
                        <tr>
                            <th class="p-4 text-left font-semibold text-pink-700">Nama</th>
                            <th class="p-4 text-left font-semibold text-pink-700">Email</th>
                            <th class="p-4 text-left font-semibold text-pink-700">Role Saat Ini</th>
                            <th class="p-4 text-left font-semibold text-pink-700">Ubah Role</th>
                        </tr>
                    </thead>
                    
                    <tbody class="divide-y divide-pink-100">
                        @foreach($users as $user)
                            <tr class="hover:bg-pink-50 transition">
                                <td class="p-4">{{ $user->name }}</td>
                                <td class="p-4">{{ $user->email }}</td>
                                <td class="p-4">
                                    <span class="inline-block rounded bg-pink-100 text-pink-700 px-3 py-1 text-sm">
                                        {{ implode(', ', $user->getRoleNames()->toArray()) }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    <form method="POST" 
                                        action="{{ route('superadmin.update-role', ['user' => $user->id]) }}" 
                                        class="flex items-center gap-2"
                                    >
                                        @csrf
                                        <select 
                                            name="role" 
                                            class="rounded-lg border-pink-300 focus:border-pink-500 focus:ring-pink-400 px-3 py-2 text-sm"
                                        >
                                            @foreach($roles as $role)
                                                <option 
                                                    value="{{ $role->name }}" 
                                                    {{ $user->hasRole($role->name) ? 'selected' : '' }}
                                                >
                                                    {{ ucfirst($role->name) }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <button 
                                            type="submit"
                                            class="rounded-lg bg-pink-500 px-4 py-2 text-white text-sm font-semibold hover:bg-pink-600 transition"
                                        >
                                            Update
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        @endif

    </div>
</x-layouts.app>
