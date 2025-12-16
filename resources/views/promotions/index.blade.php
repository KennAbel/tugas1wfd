@extends('layouts.app')

@section('title', 'Daftar Promosi')

@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6">Daftar Promosi</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 min-h-[55vh]">
            @forelse($promotions as $promotion)
                <div class="bg-gray-50 rounded-lg overflow-hidden shadow-md hover:shadow-lg transition duration-300">
                    @if($promotion->image)
                        <img src="{{ Storage::url($promotion->image) }}" alt="{{ $promotion->title }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-300 flex items-center justify-center">
                            <span class="text-gray-500">Tidak ada gambar</span>
                        </div>
                    @endif
                    
                    <div class="p-4">
                        <h2 class="text-xl font-semibold mb-2">{{ $promotion->title }}</h2>
                        <p class="text-gray-600 mb-4">{{ Str::limit($promotion->description, 100) }}</p>
                        
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500">{{ $promotion->created_at->format('d M Y') }}</span>
                            <a href="{{ route('promotions.show', $promotion) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Detail</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full flex items-center justify-center">
                    <p class="text-gray-500 text-center py-8">Belum ada promosi yang ditambahkan.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $promotions->links() }}
        </div>
    </div>
@endsection