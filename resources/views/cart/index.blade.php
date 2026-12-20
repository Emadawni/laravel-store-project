@extends('layouts.app')
@section('title', 'سلة المشتريات')

@section('content')
<h4 class="mb-4">سلة المشتريات</h4>

@if(empty($cart))
    <div class="alert alert-info">
        السلة فارغة حالياً. <a href="{{ route('home') }}">تصفّح المنتجات</a>
    </div>
@else
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>المنتج</th>
                        <th>السعر</th>
                        <th style="width: 170px;">الكمية</th>
                        <th>الإجمالي الفرعي</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td>${{ number_format($item['price'], 2) }}</td>
                            <td>
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" class="form-control form-control-sm">
                                    <button type="submit" class="btn btn-outline-primary btn-sm">تحديث</button>
                                </form>
                            </td>
                            <td>${{ number_format($item['price'] * $item['qty'], 2) }}</td>
                            <td>
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0">الإجمالي الكلي: ${{ number_format($total, 2) }}</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary">متابعة التسوق</a>
                <a href="{{ route('checkout.show') }}" class="btn btn-success">إتمام الطلب</a>
            </div>
        </div>
    </div>
@endif
@endsection