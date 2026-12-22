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
## لوحة التحكم (Filament Admin Panel)

تم دمج لوحة تحكم باستخدام **Filament v3 (v3.3.62)** على المسار **`/admin`** باللغة العربية الكاملة واتجاه **RTL**.

### المميزات المُنفّذة
- **حماية الصلاحيات (RBAC):** تقييد الدخول إلى `/admin` للمستخدمين الذين يملكون الدور `role = 'admin'` فقط عبر `FilamentUser::canAccessPanel()` (يرجع `403` لباقي المستخدمين).
- **إدارة الأقسام (`CategoryResource`):** إضافة وتعديل وحذف الأقسام مع عرض عدد المنتجات في كل قسم.
- **إدارة المنتجات (`ProductResource`):**
  - إدارة الاسم، القسم، السعر، الكمية (`quantity`)، الوصف، وصورة المنتج.
  - تصفية حسب القسم، المتوفر في المخزون، والمنتجات التي نفدت كميتها.
  - عرض الصور ورفعها عبر قرص ملفات مخصّص `products` في `config/filesystems.php` يشير إلى `public/uploads/products/` باستخدام رابط نسبي `'/uploads/products'`.
- **إدارة الطلبات (`OrderResource`):**
  - عرض الطلبات مع شارة جانبية بعدد الطلبات قيد الانتظار (`pending`).
  - تحديث حالة الطلب (`pending`, `processing`, `completed`, `cancelled`).
  - عرض عناصر كل طلب داخل صفحة الطلب عبر `ItemsRelationManager` (المنتج، الكمية `qty`، سعر الوحدة، والمجموع الفرعي).
- **الإحصائيات (`StatsOverview`):** بطاقات تلخّص إجمالي الأقسام، إجمالي المنتجات والمنخفضة المخزون (`<= 5`)، عدد الطلبات وقيد الانتظار، وإجمالي المبيعات (باستثناء الطلبات الملغاة).
- **التخصيص والتنقل (`AdminPanelProvider`):** عنوان اللوحة **`لوحة تحكم المتجر`** مع رابط **`العودة للمتجر`** في القائمة الجانبية، وإضافة رابط **`لوحة التحكم`** في الشريط العلوي للمتجر للمدير.

### إعدادات التشغيل المحلي (`.env`)
بما أن ملف `.env` لا يُرفع إلى GitHub، يُضبط التالي محلياً بعد التثبيت:

```env
APP_URL=[http://127.0.0.1:8000](http://127.0.0.1:8000)
APP_LOCALE=ar