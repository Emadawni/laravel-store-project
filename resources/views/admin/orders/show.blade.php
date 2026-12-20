@extends('layouts.app')
@section('title', 'تفاصيل الطلب #' . $order->id)

@section('content')
<a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm mb-3">رجوع للطلبات</a>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card shadow-sm mb-3">
            <div class="card-header">بيانات العميل — طلب #{{ $order->id }}</div>
            <div class="card-body">
                <p><strong>الاسم:</strong> {{ $order->customer_name }}</p>
                <p><strong>الهاتف:</strong> {{ $order->phone }}</p>
                <p><strong>العنوان:</strong> {{ $order->address }}</p>
                <p class="mb-0"><strong>التاريخ:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">تحديث حالة الطلب</div>
            <div class="card-body">
                <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="form-select mb-3">
                        <option value="pending" @selected($order->status === 'pending')>قيد الانتظار</option>
                        <option value="processing" @selected($order->status === 'processing')>قيد التجهيز</option>
                        <option value="completed" @selected($order->status === 'completed')>مكتمل</option>
                        <option value="cancelled" @selected($order->status === 'cancelled')>ملغي</option>
                    </select>
                    <button type="submit" class="btn btn-primary w-100">تحديث الحالة</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header">المنتجات المطلوبة</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>المنتج</th>
                            <th>السعر</th>
                            <th>الكمية</th>
                            <th>المجموع</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product?->name ?? 'منتج محذوف' }}</td>
                                <td>${{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>${{ number_format($item->price * $item->qty, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="3">الإجمالي الكلي</th>
                            <th>${{ number_format($order->total, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection