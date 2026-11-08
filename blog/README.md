# الحلقة 8: الواجهة الأمامية: Blade أم Livewire أم React/Vue؟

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

### الحلقة 7: الإعدادات وملف .env
غيّرنا اسم التطبيق في ملف `.env` (الملف نفسه لا يُرفع مع الكود لأنه يحمل الأسرار، فلا يظهر تغيير في هذا الوسم):
```dotenv
APP_NAME="Laravel World Blog"
```
```bash
php artisan tinker --execute="echo config('app.name');"
php artisan about --only=environment
php artisan config:cache     # على الخادم
php artisan config:clear
```
في الكود نقرأ الإعدادات دائمًا بـ `config('app.name')`، و `env()` تُستخدم داخل ملفات `config/` فقط.

### الحلقة 8: الواجهة الأمامية مع Blade و Vite
```bash
curl http://127.0.0.1:8000/posts
npm run build
```
أضفنا صفحة `posts` بقالب Blade، و `{{ }}` يحمي الصفحة من الوسوم تلقائيًا.

- 📘 الدرس المكتوب والاختبار: https://laravelworld.com/roadmaps/laravel-13-course
- 📖 التوثيق الرسمي: https://laravel.com/docs/13.x/frontend
- 🔖 الكود كما كان في نهاية الحلقة: الوسم `ep-008`

---
*Frontend: Blade, Livewire or React/Vue?* — Laravel World, دورة Laravel 13 بالعربي (مجانية).
