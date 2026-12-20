@extends('layouts.app')
@section('title', 'طلباتي')

@section('content')
<h4 class="mb-4">طلباتي السابقة</h4>

@php
    $statusLabels = [
        'pending' => ['قيد الانتظار', 'warning text-dark'],
        'processing' => ['قيد التجهيز', 'info text-dark'],
        'completed' => ['مكتمل', 'success'],
        'cancelled' => ['ملغي', 'danger'],
    ];
@endphp

@forelse($orders as $order)
    @php
        $badge = $statusLabels[$order->status] ?? [$order->status, 'secondary'];
    @endphp
    <div class="card shadow-sm mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
            <span>
                <strong>طلب <span dir="ltr" class="d-inline-block">#{{ $order->id }}</span></strong>
                — <span dir="ltr" class="d-inline-block">{{ $order->created_at->format('Y-m-d H:i') }}</span>
            </span>
            <span class="badge bg-{{ $badge[1] }}">{{ $badge[0] }}</span>
        </div>
        <div class="card-body">
            <ul class="mb-2">
                @foreach($order->items as $item)
                    <li>
                        {{ $item->product?->name ?? 'منتج محذوف' }}
                        — الكمية: {{ $item->qty }}
                        — السعر: <span dir="ltr" class="d-inline-block">${{ number_format($item->price, 2) }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="fw-bold">
                الإجمالي: <span dir="ltr" class="d-inline-block">${{ number_format($order->total, 2) }}</span>
            </div>
        </div>
    </div>
@empty
    <div class="alert alert-info">لم تقم بأي طلبات حتى الآن.</div>
@endforelse
@endsection