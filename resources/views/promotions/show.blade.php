@extends('layouts.app')

@section('title', $promotion->title)

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="mb-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold">{{ $promotion->title }}</h1>
            <div class="space-x-2">
                <a href="{{ route('promotions.edit', $promotion) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Edit</a>
                <form action="{{ route('promotions.destroy', $promotion) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600" onclick="return confirm('Yakin ingin menghapus promosi ini?')">Hapus</button>
                </form>
            </div>
        </div>

        <div class="mb-6">
            @if($promotion->image)
                <img src="{{ Storage::url($promotion->image) }}" alt="{{ $promotion->title }}" class="w-full max-h-96 object-contain rounded-lg">
            @else
                <div class="w-full h-64 bg-gray-300 flex items-center justify-center rounded-lg">
                    <span class="text-gray-500">Tidak ada gambar</span>
                </div>
            @endif
        </div>

        <div class="mb-6">
            <h2 class="text-xl font-semibold mb-2">Deskripsi</h2>
            <p class="text-gray-700 whitespace-pre-line">{{ $promotion->description }}</p>
        </div>

        <div class="mb-6">
            <h2 class="text-xl font-semibold mb-2">Tipe</h2>
            <p class="text-gray-700">{{ $promotion->type ?? 'Tidak ada tipe' }}</p>
        </div>

        <div class="mb-6">
            <h2 class="text-xl font-semibold mb-2">Informasi Tambahan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-500">Dibuat pada:</p>
                    <p>{{ $promotion->created_at->format('d M Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Terakhir diperbarui:</p>
                    <p>{{ $promotion->updated_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div>
            <a href="{{ route('promotions.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Kembali ke Daftar</a>
        </div>
    </div>
@endsection