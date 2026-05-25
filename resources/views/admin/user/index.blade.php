@extends('layouts.admin')

@section('title', 'Manajemen User & Seller')

@section('content')
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Manajemen User & Seller</h1>
            <a href="{{ route('admin.semua-data') }}" class="text-[#00A651] hover:underline flex items-center gap-1">
                ← Kembali ke Semua Data
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase text-gray-500">Nama</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase text-gray-500">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase text-gray-500">Role</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase text-gray-500">Bergabung</th>
                        <th class="px-6 py-4 text-center text-xs font-bold uppercase text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                            <td class="px-6 py-4">
                                @if ($user->role == 'admin')
                                    <span
                                        class="px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full">Admin</span>
                                @elseif($user->role == 'seller')
                                    <span
                                        class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-full">Seller</span>
                                @else
                                    <span
                                        class="px-3 py-1 bg-gray-100 text-gray-700 text-xs font-bold rounded-full">Buyer</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-sm">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-center">
                                <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus user ini secara permanen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 font-medium">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 text-gray-400">Belum ada user</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
