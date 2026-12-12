# تقرير الأمان

فُحصت نقاط الاستخدام المرصودة في المهارة `laravel-security-audit` بتاريخ 12 ديسمبر 2026. تعرض المخرجات المسارات ووسائطها الفعلية، ومطابقات SQL وBlade وCSRF والتعبئة الجماعية. [الفحص الأولي](evidence/initial/security-ready.txt) · [إعادة الفحص](evidence/after/security.txt).

| الفحص | الدليل والاستنتاج |
| --- | --- |
| التفويض | `routes/web.php:67` يفرض `auth` و`admin` على مجموعة الإدارة. `bootstrap/app.php:16` يربط `admin` بـ `IsAdmin`، و`app/Http/Middleware/IsAdmin.php:13–20` يرفض المستخدم بلا دور المدير. حالات الضيف والمستخدم العادي في `tests/Feature/Admin/OrdersTest.php:10–37` ضمن مجموعة الاختبارات الناجحة. لذلك كانت إشارة `authorize() = true` في طلب القسم إنذارًا كاذبًا لغياب الصلاحية على تلك المسارات. |
| SQL | يستخدم `Frontend/SearchController.php:43–44` عبارة ثابتة وقيمة مربوطة. هذه إشارة كاذبة لحقن SQL في الموضع المفحوص. الخلل F02 في بحث الطلبات الإداري كان مطابقة حرفية، وأضيف `ESCAPE` مع الربط في `Admin/OrderController.php:21–23`. [اختبار السلوك](evidence/verify/after-1.txt) |
| CSRF | يظهر middleware في المسارات الموسعة ويحتوي نموذج الطلب على `@csrf` في `resources/views/frontend/shop/cart.blade.php:23`. |
| التعبئة الجماعية | `app/Models/User.php:15` يحصر التعبئة في الاسم والبريد وكلمة المرور. `is_admin` خارج قائمة التعبئة ويُقرأ في فحص التفويض. |
| XSS | يحدد البحث مواضع Blade الخام. يمر وصف المنتج مثلًا عبر `Str::markdown` مع `html_input=strip` في `app/Models/Shop/Product.php:75–79`. هذه الملاحظة تخص إدخال HTML في هذا المصدر، وتظل بقية السياقات غير محسومة. |

## الاعتماديات وملفات التشغيل

رصد فحص القفل الأصلي 85 تنبيه Composer عبر 12 حزمة و6 حزم متأثرة في تقرير npm. بعد مقارنة الاستعلامات على الاعتماديات الأصلية، حدّثت الجولة الأخيرة حزم PHP والواجهة المقفلة. أظهر التدقيق بتاريخ 12 ديسمبر 2026 صفر تنبيهات Composer وصفر نتائج npm لقفلَي التسليم. [Composer قبل](evidence/verify/dependency-audit.txt) · [Composer بعد](evidence/final/composer-audit-after.json) · [npm قبل](evidence/final/npm-audit-before.json) · [npm بعد](evidence/final/npm-audit-after.json).

يُظهر `git ls-files` في سجل المصدر أن نسخة upstream تتبع `.env` وقاعدة SQLite مسبقة. أزيل الملفان من شجرة التسليم، ويُنشئ المستخدم نسخة محلية من `.env.example` وقاعدة جديدة. محفوظات Git الأصلية باقية في مستودع العمل، والـZIP يتضمن الشجرة الحالية فقط. [سجل المصدر](evidence/baseline/source.txt).

## القيود والنتائج غير المؤكدة

- جرد middleware و`@csrf` يثبت التهيئة. مرّ إرسال نموذج إضافة منتج إلى السلة في المتصفح المحلي وظهر المنتج في السلة. [لقطة السلة](screenshots/cart.jpg).
- تغطي نتيجة أدوات الاعتماديات كتالوج التنبيهات وتاريخ تشغيلها. لم تشمل المراجعة كل مسارات XSS أو تهيئة خادم عام.
