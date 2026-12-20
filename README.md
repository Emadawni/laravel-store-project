# متجر إلكتروني (Laravel E-Commerce Store)

مشروع متجر إلكتروني متكامل مبني بإطار عمل **Laravel** وقاعدة بيانات **MySQL** مع واجهة عربية متجاوبة (**Bootstrap 5 RTL**).

## المميزات الرئيسية

- **واجهة المتجر للعملاء:** تصفح المنتجات مع عرض الصفحات (Pagination)، البحث بالاسم، الفلترة حسب القسم، وصفحة تفاصيل المنتج.
- **سلة المشتريات والطلبات:** إضافة المنتجات للسلة، تعديل الكميات أو الحذف مع التحقق من المخزون، إتمام الطلب وخصم الكمية تلقائياً، ومتابعة الطلبات السابقة للمستخدم المسجّل.
- **المصادقة والصلاحيات:** تسجيل حساب جديد، تسجيل الدخول/الخروج، وحماية لوحة التحكم عبر `AdminMiddleware` (صلاحية `role = admin`، مع إرجاع `403` لغير الأدمن).
- **لوحة تحكم الأدمن:** إدارة كاملة للأقسام والمنتجات (مع رفع الصور إلى `public/uploads/products/`) واستعراض الطلبات وتحديث حالتها (`pending` / `processing` / `completed` / `cancelled`).

## التقنيات المستخدمة

- **Backend:** Laravel, PHP 8.3
- **Database:** MySQL (`InnoDB` engine عبر Wampserver)
- **Frontend:** Blade Templates, Bootstrap 5.3 RTL

## جداول قاعدة البيانات

- `users` (يتضمن عمود `role`)
- `categories`
- `products` (مرتبط بـ `categories`)
- `orders` (مرتبط بـ `users` اختيارياً)
- `order_items` (مرتبط بـ `orders` و`products`)

## خطوات التشغيل محلياً

1. استنساخ المشروع وتثبيت الحزم:
   ```bash
   git clone [https://github.com/Emadawni/laravel-store-project.git](https://github.com/Emadawni/laravel-store-project.git)
   cd laravel-store-project
   composer install
   ```

2. إعداد ملف البيئة:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. تعديل إعدادات قاعدة البيانات في `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=store_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. إنشاء الجداول في قاعدة البيانات:
   ```bash
   php artisan migrate
   ```

5. إنشاء حساب الأدمن عبر `tinker`:
   ```bash
   php artisan tinker
   ```
   ```php
   \App\Models\User::create([
       'name' => 'Admin',
       'email' => 'admin@store.com',
       'password' => \Illuminate\Support\Facades\Hash::make('123456'),
       'role' => 'admin',
   ]);
   ```

6. تشغيل السيرفر المحلي:
   ```bash
   php artisan serve
   ```
   ثم افتح المتصفح على: `http://127.0.0.1:8000`

## بيانات حساب الأدمن الافتراضية

- **البريد الإلكتروني:** `admin@store.com`
- **كلمة المرور:** `123456`