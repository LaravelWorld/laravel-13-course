# الحلقة 9: Starter Kits: بداية جاهزة لتسجيل الدخول

مشروع منفصل لنرى حزمة البداية (Starter Kit) بعيدًا عن مشروع `blog`. فيه تسجيل الدخول وإنشاء الحساب واستعادة كلمة المرور ولوحة تحكم، ومعها اختباراتها.

```bash
laravel new shop --livewire --database=sqlite --phpunit --npm --no-boost --no-interaction
cd shop
php artisan route:list
php artisan serve        # جرّب /register و /login
php artisan test         # اختبارات الحزمة الجاهزة
```
نفس الأمر يختار حزمة أخرى بخيار واحد: `--react` أو `--vue` أو `--svelte`.

في الدورة سنبني تسجيل الدخول بأيدينا في قسم الحماية لنفهم كل خطوة، ثم نستخدم الحزم ونحن نعرف ما بداخلها.

- 📘 الدرس المكتوب والاختبار: https://laravelworld.com/roadmaps/laravel-13-course
- 📖 التوثيق الرسمي: https://laravel.com/docs/13.x/starter-kits
- 🔖 الكود كما كان في نهاية الحلقة: الوسم `ep-009`

---
*Starter Kits: Auth Out of the Box* — Laravel World, دورة Laravel 13 بالعربي (مجانية).
