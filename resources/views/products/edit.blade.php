@extends('layout')

@section('content')
<div class="card border-0 rounded-3 shadow col-md-8 mx-auto">
    <div class="card-header bg-white pt-4 px-4">
        <h5 class="fw-bold text-primary">Edit Product</h5>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="fw-bold">SKU</label>
                <input type="text" name="sku" value="{{ $product->sku }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="fw-bold">Name</label>
                <input type="text" name="name" value="{{ $product->name }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="fw-bold">Stock</label>
                <input type="number" name="stock" value="{{ $product->stock }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="fw-bold">Description</label>
                <textarea name="description" class="form-control">{{ $product->description }}</textarea>
            </div>
            <button type="submit" class="btn btn-success w-100 fw-bold">Update</button>
        </form>
    </div>
</div>
@endsection