@extends('layouts.app')

@section('title', 'Products | Donut Delight')

@section('content')
<div class="container">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1">Our Donuts</h1>
            <p class="text-muted mb-0">Search, filter, and add your favorite donuts to cart.</p>
        </div>
        <form class="row g-2" method="GET">
            <div class="col-sm-5">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search donuts">
            </div>
            <div class="col-sm-4">
                <select name="category" class="form-select">
                    <option value="">All categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->name }}" @selected(request('category') === $category->name)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-3 d-grid">
                <button class="btn btn-dark">Filter</button>
            </div>
        </form>
    </div>

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-md-6 col-lg-4">
                @include('partials.product-card', ['product' => $product])
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">No donuts found for your search.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
