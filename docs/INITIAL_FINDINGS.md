# نتائج الفحص الأولي

تشغّل المهارات الخمس منفّذًا ثابتًا. تصف الأسطر الملتقطة نطاق المراجعة الأولية، ثم تربط هذه القائمة كل إشارة منتقاة بنتيجة التحقق المستقل. استُخدمت الدرجات بوصفها أولوية مقترحة للمتابعة.

| ID | مصدر الإشارة وموضعها الأصلي | الوصف الأولي | الخطورة المقترحة | التصنيف بعد التحقق |
| --- | --- | --- | --- | --- |
| F01 | A01، `Frontend/Shop/OrderController.php:35` وP02، `CartService.php:67`. [architecture](evidence/initial/architecture-ready.txt) · [performance](evidence/initial/performance-ready.txt) | تتبّع الجزء الحسابي من إنشاء الطلب ومصدر بنود السلة | متوسط | إشارة جزئية، أكد الاختبار اختلاف التقريب |
| F02 | A03، `routes/web.php:78` وP02، `Admin/OrderController.php:31`. [architecture](evidence/initial/architecture-ready.txt) · [performance](evidence/initial/performance-ready.txt) | مراجعة البحث الذي يسبق تحميل صفحة الطلبات | متوسط | إشارة جزئية، أكد الطلب المحلي خلل البحث الحرفي |
| F03 | P02، `app/Services/CartService.php:65–81`. [performance](evidence/initial/performance-ready.txt) | تتبّع مرات تحميل منتجات السلة | منخفض | مؤكد |
| F04 | D02/D03، `Frontend/Shop/CategoryController.php:38–57`. [database](evidence/initial/database-ready.txt) | تتبّع استعلامات facet بعد اختيار علامة | منخفض | مؤكد |
| F05 | A01، `Admin/OrderController.php:67،136`. [architecture](evidence/initial/architecture-ready.txt) | مراجعة الحفظ داخل معاملات الطلبات | منخفض | إشارة جزئية، أثبت العد استعلام تحميل لكل بند |
| S01-FP | S01، `Frontend/SearchController.php:43–44`. [security](evidence/initial/security-ready.txt) | SQL خام في بحث الواجهة | متوسط إن كانت العبارة مبنية من المدخل | إنذار كاذب لحقن SQL في هذا الموضع، المعامل مربوط |
| S04-FP | S04، `SaveCategoryRequest.php:12–14` و`routes/web.php:67`. [security](evidence/initial/security-ready.txt) | `authorize()` ترجع `true` | عالٍ لو كان المسار عامًا | إنذار كاذب لغياب التفويض، المرور عبر `auth` و`admin` |
| S02-U | S02، Blade ومواضع `{!! !!}`. [security](evidence/initial/security-ready.txt) | نقاط إخراج HTML تحتاج تتبع المصدر والسياق | غير محدد | غير محسوم على مستوى جميع المسارات |
| D03-U | D03، `database/migrations/`. [database](evidence/initial/database-ready.txt) | جرد الفهارس والعلاقات | غير محدد | لا توجد توصية بفهرس دون خطة تنفيذ أو عينة ملائمة |

## القيود

هذا سجل إشارات منتقاة. بقيت مطابقة الأنماط خامًا داخل `evidence/initial`. تعذّر تشغيل Artisan في المحاولة الأولى لمهارتي الأمان والاختبارات. تُظهر ملفات `*-ready.txt` إعادة الالتقاط على كود التطبيق الأصلي بعد التثبيت. أرقام الأسطر في الجدول تعود إلى الالتزام الأصلي.
