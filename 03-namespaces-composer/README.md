# الحلقة 3: Namespaces و Autoloading و Composer

مساحات الأسماء (Namespaces) والتحميل التلقائي (Autoloading) مع Composer.

```bash
php 01-clash.php        # كلاسان بنفس الاسم: PHP ترفض
php 02-namespaces.php   # الحل: namespace و use و as
composer install        # أو: composer dump-autoload
php 03-autoload.php     # Composer يحمّل الكلاسات من src/ تلقائيًا
php 04-carbon.php       # حزمة من Packagist (nesbot/carbon)
```
القاعدة في `composer.json`: مساحة الأسماء `App\` تشير إلى مجلد `src/`، واسم الكلاس يطابق اسم الملف.

- 📘 الدرس المكتوب والاختبار: https://laravelworld.com/roadmaps/laravel-13-course
- 📖 التوثيق الرسمي: https://laravel.com/docs/13.x
- 🔖 الكود كما كان في نهاية الحلقة: الوسم `ep-003`

---
*Namespaces, Autoloading & Composer* — Laravel World, دورة Laravel 13 بالعربي (مجانية).
