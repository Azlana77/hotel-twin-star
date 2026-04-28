@extends('layouts.admin')
@section('title', 'Edit Kamar - Admin')
@section('page-title', 'Edit Kamar: ' . $room->name)

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.rooms.index') }}" class="text-amber-600 hover:text-amber-700 mb-6 inline-block">&larr; Kembali</a>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('admin.rooms.update', $room) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kamar</label>
                    <input type="text" name="name" value="{{ old('name', $room->name) }}" required class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
                    <input type="text" name="type" value="{{ old('type', $room->type) }}" required class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga per Malam (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', $room->price) }}" required min="0" class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kapasitas</label>
                    <input type="number" name="capacity" value="{{ old('capacity', $room->capacity) }}" required min="1" class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ukuran (m&sup2;)</label>
                    <input type="number" name="size" value="{{ old('size', $room->size) }}" min="1" class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" required class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
                        <option value="available" {{ $room->status == 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="maintenance" {{ $room->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" rows="4" required class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">{{ old('description', $room->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Fasilitas (pisahkan dengan koma)</label>
                <input type="text" name="facilities" value="{{ old('facilities', is_array($room->facilities) ? implode(', ', $room->facilities) : $room->facilities) }}" class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Gambar (kosongkan jika tidak ingin mengubah)</label>
                <input type="file" name="image" accept="image/*" class="w-full rounded-lg border-gray-300 focus:border-amber-500 focus:ring-amber-500">
            </div>
            <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white px-6 py-2 rounded-lg font-medium transition">Update Kamar</button>
        </form>
    </div>
</div>
@endsection
