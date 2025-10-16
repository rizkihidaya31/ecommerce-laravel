@extends('layouts.user.main')
@section('content')
<div class="bg-white py-4 border-b">
<div class="container mx-auto px-4">
<div class="breadcrumb flex space-x-2 text-sm text-gray-500">
<a href="{{ route('user.index') }}" class="hover:text-primary transition">Home</a>
<span>/</span>
<a href="{{ route('user.history', 1) }}" class="hover:text-primary transition">History Pembelian</a>
<span>/</span>
<span class="text-gray-800">{{ $data->product->name }}</span>
</div>
</div>
</div>
<section class="py-8 md:py-12">
<div class="container mx-auto px-4">
<div class="flex flex-col md:flex-row gap-8 lg:gap-12">
<!-- Product Images -->
<div class="md:w-1/2">
<div class="sticky top-24">
<div class="bg-white rounded-xl p-4 shadow-md mb-5">
<img id="mainImage"
src="{{ asset('images/' . $data->product->image) }}"
alt="Gambar Produk" class="w-full h-auto rounded-lg">
</div>
</div>
</div>
<!-- Product Info -->
<div class="md:w-1/2">
    <div class="bg-white rounded-xl p-6 shadow-md mb-6">
<div class="flex justify-between items-start mb-4">
<div>
<span
class="bg-secondary/10 text-secondary text-xs font-medium px-2.5 py-0.5 rounded">{{ $data->product->category }}</span>
<h1 class="text-3xl font-bold text-dark mt-2">{{ $data->product->name }}</h1>
</div>
<span class="status-badge bg-green-100 text-green-800">
<i class="fas fa-check-circle mr-1"></i> Dibeli
</span>
</div>
<div class="mb-6">
<span class="text-3xl font-bold text-dark">{{ $data->product->price }} Points</span>
<p class="text-gray-600 mt-1">Dibeli pada {{ \Carbon\Carbon::parse($data->created_at)->format('d-m-Y') }}</p>
</div>
<div class="mb-6">
<h3 class="text-lg font-semibold text-dark mb-2">Deskripsi Produk</h3>
<p class="text-gray-600 leading-relaxed">
{{ $data->product->description }}
</p>
</div>
</div>
<!-- Purchase Information -->
<div class="bg-white rounded-xl p-6 shadow-md purchase-info-card">
<h3 class="text-lg font-semibold text-dark mb-4">Informasi Pembelian</h3>
<div class="space-y-4">
<div class="flex justify-between">
<span class="text-gray-600">Tanggal Pembelian:</span>
<span class="font-medium">{{ \Carbon\Carbon::parse($data->created_at)->format('d-m-Y') }}</span>
</div>
<div class="flex justify-between">
<span class="text-gray-600">Harga:</span>
<span class="font-medium">{{ $data->product->price }} Points</span>
</div>
<div class="flex justify-between pt-4 border-t border-gray-200">
<span class="text-gray-600">Total:</span>
<span class="text-xl font-bold text-primary">{{ $data->total_harga }} Points</span>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
@endsection