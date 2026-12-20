@extends('layouts.app')
@section('title', $product->name)

@section('content')
<a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm mb-3">العودة للمنتجات</a>

<div class="card shadow-sm">
    <div class="row g-0">
        <div class="col-md-5">
            @if($product->image)
                <img src="{{ asset('uploads/products/' . $product->image) }}" class="img-fluid rounded-start w-100 h-100" alt="{{ $product->name }}" style="max-height: 400px; object-fit: cover;">
            @else
                <div class="bg-secondary-subtle text-muted d-flex align-items-center justify-content-center h-100" style="min-height: 300px;">
                    لا توجد صورة
                </div>
            @endif
        </div>
        <div class="col-md-7">
            <div class="card-body p-4">
                <span class="badge bg-secondary mb-2">{{ $product->category->name }}</span>
                <h3>{{ $product->name }}</h3>
                <h4 class="text-primary my-3">${{ number_format($product->price, 2) }}</h4>
                <p class="text-muted">{{ $product->description ?: 'لا يوجد وصف مضاف لهذا المنتج.' }}</p>
                <p>
                    الحالة:
                    @if($product->quantity > 0)
                        <span class="text-success fw-bold">متوفر ({{ $product->quantity }})</span>
                    @else
                        <span class="text-danger fw-bold">نفدت الكمية</span>
                    @endif
                </p>

                @if($product->quantity > 0)
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="d-flex gap-2 align-items-end mt-4" style="max-width: 280px;">
                        @csrf
                        <div>
                            <label class="form-label mb-1">الكمية</label>
                            <input type="number" name="qty" value="1" min="1" max="{{ $product->quantity }}" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary flex-grow-1">أضف للسلة</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection