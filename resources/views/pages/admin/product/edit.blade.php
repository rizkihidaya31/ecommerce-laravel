@extends('layouts.admin.main')
@section('title', 'Admin Edit Product')
@section('content')
<div class="main-content">
<section class="section">
<div class="section-header">
<h1>Edit Produk</h1>
<div class="section-header-breadcrumb">
<div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}"> Dashboard</a></div>
<div class="breadcrumb-item active"><a href="{{ route('admin.product.index') }}">Produk</a></div>
<div class="breadcrumb-item">Edit Produk</div>
</div>
</div>
<a href="{{ route('admin.product.index') }}" class="btn btn-icon icon-left btn-warning"> Kembali</a>
<div class="card mt-4">
<form action="{{ route('admin.product.update', $product->id) }}"
class="needs-validation" enctype="multipart/form-data" method="POST">
@csrf
@method('PUT')
<div class="card-body">
<div class="row">
<div class="col-6">
<div class="form-group">
<label for="name">Nama Produk</label>
<input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" required=""
value="{{ $product->name }}">
@error('name')
<div class="invalid-feedback">
{{ $message }}
</div>
@enderror
</div>
</div>
<div class="col-6">
<div class="form-group">
<label for="price">Harga Produk (Point)</label>
<input id="price" type="number" class="form-control @error('price') is-invalid @enderror" name="price" required=""
value="{{ $product->price }}">
@error('price')
<div class="invalid-feedback">
{{ $message }}
</div>
@enderror
</div>
</div>
<div class="col-6">
<div class="form-group">
<label for="category">Kategori Produk</label>
<input id="category" type="text" class="form-control @error('category') is-invalid @enderror" name="category" required=""
value="{{ $product->category }}">
@error('category')
<div class="invalid-feedback">
{{ $message }}
</div>
@enderror
</div>
</div>
<div class="col-12">
<div class="form-group">
<label for="description">Deskripsi Produk</label>
<textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description" cols="30" rows="40" required="">{{ $product->description }}</textarea>
@error('description')
<div class="invalid-feedback">
{{ $message }}
</div>
@enderror
</div>
</div>
<div class="col-12">
<div class="form-group">
<div class="custom-file">
<input class="custom-file-input" name="image" id="customFile" type="file">
<label class="custom-file-label" for="customFile">Pilih Gambar</label>
</div>
</div>
</div>
</div>
<button type="submit" class="btn btn-icon icon-left btn-primary">
<i class="fas fa-save"></i> Simpan
</button>
</div>
</form>
</div>
</section>
</div>
@endsection