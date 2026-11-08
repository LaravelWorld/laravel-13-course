# دورة Laravel 13 بالعربي: كود الحلقات

كود دورة **Laravel 13 الشاملة بالعربي** من [Laravel World](https://laravelworld.com)، مجانية بالكامل.
كل حلقة لها وسم (tag) باسم `ep-NNN` يعرض الكود كما كان في نهاية الحلقة بالضبط.

| الحلقة | العنوان | المجلد | الوسم |
|---|---|---|---|
| 0 | مقدمة الدورة: ابدأ من هنا | [`hello-world/`](hello-world/) | [`ep-000`](../../tree/ep-000/hello-world) |
| 1 | تجهيز بيئة العمل: PHP و Composer و Laravel Installer | [`01-setup/`](01-setup/) | [`ep-001`](../../tree/ep-001/01-setup) |
| 2 | أساسيات PHP الحديثة التي تحتاجها | [`02-modern-php/`](02-modern-php/) | [`ep-002`](../../tree/ep-002/02-modern-php) |
| 3 | Namespaces و Autoloading و Composer | [`03-namespaces-composer/`](03-namespaces-composer/) | [`ep-003`](../../tree/ep-003/03-namespaces-composer) |
| 4 | كيف يعمل الويب: الطلب والاستجابة | [`04-request-response/`](04-request-response/) | [`ep-004`](../../tree/ep-004/04-request-response) |
| 5 | إنشاء أول مشروع Laravel وتشغيله | [`blog/`](blog/) | [`ep-005`](../../tree/ep-005/blog) |
| 6 | جولة في هيكل المجلدات | [`blog/`](blog/) | [`ep-006`](../../tree/ep-006/blog) |
| 7 | الإعدادات وملف ‎.env | [`blog/`](blog/) | [`ep-007`](../../tree/ep-007/blog) |
| 8 | الواجهة الأمامية: Blade أم Livewire أم React/Vue؟ | [`blog/`](blog/) | [`ep-008`](../../tree/ep-008/blog) |
| 9 | Starter Kits: بداية جاهزة لتسجيل الدخول | [`shop/`](shop/) | [`ep-009`](../../tree/ep-009/shop) |

## طريقة الاستخدام
```bash
git clone https://github.com/LaravelWorld/laravel-13-course.git
cd laravel-13-course
git checkout ep-005   # الكود في نهاية الحلقة 5
```
مشاريع Laravel هنا بدون `vendor` و`node_modules` و`.env`. داخل مجلد المشروع:
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
php artisan serve
```

- مشروع `blog/` يكبر من حلقة لأخرى (من الحلقة 5)، فقارن بين وسمين لترى ما تغيّر: `git diff ep-005 ep-006 -- blog`.
- الدروس المكتوبة والاختبارات: https://laravelworld.com/roadmaps/laravel-13-course
- القناة: https://www.youtube.com/@LaravelWorldDev

---
دورة تعليمية غير رسمية، غير تابعة لـ Laravel LLC.
