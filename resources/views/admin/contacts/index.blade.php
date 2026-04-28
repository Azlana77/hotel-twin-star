@extends('layouts.admin')
@section('title', 'Pesan Masuk - Admin')
@section('page-title', 'Pesan Masuk')

@section('content')
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pengirim</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subjek</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($contacts as $contact)
                <tr class="hover:bg-gray-50 {{ !$contact->is_read ? 'bg-amber-50' : '' }}">
                    <td class="px-6 py-4">
                        <p class="text-sm font-medium text-gray-800">{{ $contact->name }}</p>
                        <p class="text-xs text-gray-500">{{ $contact->email }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $contact->subject }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $contact->created_at->format('d M Y H:i') }}</td>
                    <td class="px-6 py-4">
                        <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $contact->is_read ? 'bg-gray-100 text-gray-600' : 'bg-amber-100 text-amber-800' }}">
                            {{ $contact->is_read ? 'Sudah dibaca' : 'Belum dibaca' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.contacts.show', $contact) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Baca</a>
                            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">Tidak ada pesan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-6">{{ $contacts->links() }}</div>
@endsection
