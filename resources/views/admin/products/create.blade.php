@extends('layouts.app')
@section('title', 'إضافة منتج')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header">إضافة منتج جديد</div>
            <div class="card-body">
                @if($categories->isEmpty())
                    <div class="alert alert-warning">
                        يجب إضافة قسم واحد على الأقل قبل إضافة منتج.
                        <a href="{{ route('admin.categories.index') }}">الذهاب لإدارة الأقسام</a>
                    </div>
                @else
                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">القسم</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">اختر القسم</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">اسم المنتج</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الوصف</label>
                            <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">السعر</label>
                                <input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الكمية</label>
                                <input type="number" min="0" name="quantity" value="{{ old('quantity', 0) }}" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">صورة المنتج (اختياري)</label>
                            <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">حفظ</button>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">رجوع</a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection