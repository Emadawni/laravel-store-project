@extends('layouts.app')
@section('title', 'إتمام الطلب')

@section('content')
<h4 class="mb-4">إتمام الطلب</h4>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="mb-3">بيانات التوصيل</h6>
                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">الاسم الكامل</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">رقم الهاتف</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">العنوان</label>
                        <input type="text" name="address" value="{{ old('address') }}" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">تأكيد الطلب</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header">ملخص الطلب</div>
            <ul class="list-group list-group-flush">
                @foreach($cart as $item)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $item['name'] }} × {{ $item['qty'] }}</span>
                        <span>${{ number_format($item['price'] * $item['qty'], 2) }}</span>
                    </li>
                @endforeach
                <li class="list-group-item d-flex justify-content-between fw-bold">
                    <span>الإجمالي</span>
                    <span>${{ number_format($total, 2) }}</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection