# الحلقة 6: جولة في هيكل المجلدات

مشروع الدورة الأول. يكبر من حلقة لأخرى، ولكل حلقة وسمها.

### الحلقة 5: إنشاء المشروع وتشغيله
```bash
laravel new blog --database=sqlite --phpunit --npm --no-boost --no-interaction
cd blog
php artisan serve
curl http://127.0.0.1:8000/hello
```
أول مسار في `routes/web.php`: `/hello`.

### الحلقة 6: جولة في المجلدات وصفحة جديدة
```bash
php artisan make:view about      # resources/views/about.blade.php
php artisan route:list
curl http://127.0.0.1:8000/about
```
أضفنا مسار `/about` في `routes/web.php` يعرض واجهة `about`.

- 📘 الدرس المكتوب والاختبار: https://laravelworld.com/roadmaps/laravel-13-course
- 📖 التوثيق الرسمي: https://laravel.com/docs/13.x/structure
- 🔖 الكود كما كان في نهاية الحلقة: الوسم `ep-006`

---
*A Tour of the Directory Structure* — Laravel World, دورة Laravel 13 بالعربي (مجانية).
