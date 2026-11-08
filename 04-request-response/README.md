# الحلقة 4: كيف يعمل الويب: الطلب والاستجابة

خادم PHP صغير لنرى الطلب والاستجابة بأعيننا:

```bash
php -S 127.0.0.1:8000
# في طرفية ثانية:
curl -v http://127.0.0.1:8000/posts    # الطلب كاملًا: الطريقة والمسار والهيدرز
curl -i http://127.0.0.1:8000/posts    # الاستجابة: 200
curl -i http://127.0.0.1:8000/about    # مسار غير موجود: 404
```
في Laravel كل طلب يدخل بنفس الطريقة من `public/index.php`.

- 📘 الدرس المكتوب والاختبار: https://laravelworld.com/roadmaps/laravel-13-course
- 📖 التوثيق الرسمي: https://laravel.com/docs/13.x
- 🔖 الكود كما كان في نهاية الحلقة: الوسم `ep-004`

---
*How the Web Works: Request & Response* — Laravel World, دورة Laravel 13 بالعربي (مجانية).
