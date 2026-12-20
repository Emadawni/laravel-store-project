@extends('layouts.app')
@section('title', 'إدارة الطلبات')

@section('content')
<h4 class="mb-3">إدارة الطلبات</h4>

@php
    $statusLabels = [
        'pending' => ['قيد الانتظار', 'warning text-dark'],
        'processing' => ['قيد التجهيز', 'info text-dark'],
        'completed' => ['مكتمل', 'success'],
        'cancelled' => ['ملغي', 'danger'],
    ];
@endphp

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>رقم الطلب</th>
                    <th>العميل</th>
                    <th>الهاتف</th>
                    <th>الإجمالي</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    @php
                        $badge = $statusLabels[$order->status] ?? [$order->status, 'secondary'];
                    @endphp
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->phone }}</td>
                        <td>${{ number_format($order->total, 2) }}</td>
                        <td><span class="badge bg-{{ $badge[1] }}">{{ $badge[0] }}</span></td>
                        <td>{{ $order->created_at->format('Y-m-d') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-primary btn-sm">عرض</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-3">لا توجد طلبات حتى الآن.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $orders->links() }}
</div>
@endsection