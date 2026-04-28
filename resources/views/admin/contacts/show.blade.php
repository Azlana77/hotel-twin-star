@extends('layouts.admin')
@section('title', 'Detail Pesan - Admin')
@section('page-title', 'Detail Pesan')

@section('content')
<a href="{{ route('admin.contacts.index') }}" class="text-amber-600 hover:text-amber-700 mb-6 inline-block">&larr; Kembali</a>

<div class="bg-white rounded-xl shadow-sm p-6 max-w-3xl">
    <div class="border-b pb-4 mb-4">
        <h2 class="text-xl font-bold text-gray-800 mb-2">{{ $contact->subject }}</h2>
        <div class="flex items-center space-x-4 text-sm text-gray-500">
            <span>Dari: <strong class="text-gray-800">{{ $contact->name }}</strong></span>
            <span>{{ $contact->email }}</span>
            @if($contact->phone)
            <span>{{ $contact->phone }}</span>
            @endif
        </div>
        <p class="text-xs text-gray-400 mt-1">{{ $contact->created_at->format('d M Y, H:i') }}</p>
    </div>

    <div class="prose max-w-none text-gray-700">
        <p>{{ $contact->message }}</p>
    </div>

    <div class="mt-6 pt-4 border-t">
        <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">Hapus Pesan</button>
        </form>
    </div>
</div>
@endsection
