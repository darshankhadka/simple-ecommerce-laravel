@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($products as $product)
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
        <div class="p-4">
            <h2 class="font-bold text-lg">{{ $product->name }}</h2>
            <p class="text-gray-600 text-sm mt-2 line-clamp-2">{{ $product->description }}</p>
            <div class="mt-4 flex justify-between items-center">
                <span class="text-xl font-bold">${{ $product->price }}</span>
                <a href="/products/{{ $product->id }}" class="bg-blue-600 text-white px-4 py-2 rounded">View Details</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
