@extends('layouts.app')
@section('title', 'الصفحة الرئيسية')

@section('content')
<form action="{{ route('home') }}" method="GET" class="row g-2 mb-4">
    <div class="col-md-5">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="ابحث عن منتج...">
    </div>
    <div class="col-md-4">
        <select name="category" class="form-select">
            <option value="">كل الأقسام</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-dark flex-grow-1">بحث</button>
        @if(request()->filled('search') || request()->filled('category'))
            <a href="{{ route('home') }}" class="btn btn-outline-secondary">إلغاء</a>
        @endif
    </div>
</form>

<div class="row g-4">
    @forelse($products as $product)
        <div class="col-sm-6 col-lg-3">
            <div class="card h-100 shadow-sm">
                @if($product->image)
                    <img src="{{ asset('uploads/products/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 180px; object-fit: cover;">
                @else
                    <div class="bg-secondary-subtle text-muted d-flex align-items-center justify-content-center" style="height: 180px;">
                        لا توجد صورة
                    </div>
                @endif

                <div class="card-body d-flex flex-column">
                    <span class="badge bg-secondary mb-2 align-self-start">{{ $product->category->name }}</span>
                    <h6 class="card-title">
                        <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark">
                            {{ $product->name }}
                        </a>
                    </h6>
                    <p class="fw-bold text-primary mb-2">${{ number_format($product->price, 2) }}</p>
                    <small class="text-muted mb-3">
                        @if($product->quantity > 0)
                            المتوفر: {{ $product->quantity }}
                        @else
                            <span class="text-danger">غير متوفر حالياً</span>
                        @endif
                    </small>

                    <div class="mt-auto d-grid gap-2">
                        <a href="{{ route('products.show', $product) }}" class="btn btn-outline-dark btn-sm">التفاصيل</a>
                        @if($product->quantity > 0)
                            <form action="{{ route('cart.add', $product) }}" method="POST">
                                @csrf
                                <input type="hidden" name="qty" value="1">
                                <button type="submit" class="btn btn-primary btn-sm w-100">أضف للسلة</button>
                            </form>
                        @else
                            <button class="btn btn-secondary btn-sm" disabled>نفدت الكمية</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">لا توجد منتجات مطابقة حالياً.</div>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $products->links() }}
</div>
@endsection