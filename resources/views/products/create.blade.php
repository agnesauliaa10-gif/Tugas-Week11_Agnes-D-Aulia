@extends('layout')

@section('content')
<div class="card border-0 rounded-3 shadow col-md-8 mx-auto">
    <div class="card-header bg-white pt-4 px-4">
        <h5 class="fw-bold text-primary">Add New Product</h5>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="fw-bold">SKU (Unique)</label>
                <input type="text" name="sku" class="form-control" placeholder="e.g., A001" required>
            </div>
            <div class="mb-3">
                <label class="fw-bold">Product Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="fw-bold">Stock</label>
                <input type="number" name="stock" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="fw-bold">Description</label>
                <textarea name="description" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-bold">Save</button>
        </form>
    </div>
</div>
@endsection