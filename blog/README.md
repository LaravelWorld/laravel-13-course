# الحلقة 5: إنشاء أول مشروع Laravel وتشغيله

أول مشروع Laravel في الدورة. يكبر في الحلقات 6 و 7 و 8 (كل حلقة لها وسمها).

أنشأناه بهذا الأمر:
```bash
laravel new blog --database=sqlite --phpunit --npm --no-boost --no-interaction
cd blog
php artisan serve
```
ثم أضفنا أول مسار في `routes/web.php`:
```bash
curl http://127.0.0.1:8000/hello
```

- 📘 الدرس المكتوب والاختبار: https://laravelworld.com/roadmaps/laravel-13-course
- 📖 التوثيق الرسمي: https://laravel.com/docs/13.x/installation
- 🔖 الكود كما كان في نهاية الحلقة: الوسم `ep-005`

---
*Creating & Running Your First App* — Laravel World, دورة Laravel 13 بالعربي (مجانية).
