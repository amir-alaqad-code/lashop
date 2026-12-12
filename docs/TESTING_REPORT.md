# تقرير الاختبارات

التنفيذ بتاريخ 12 ديسمبر 2026 بواسطة Pest ‏4.7.3 على PHP ‏8.4.28 وSQLite ‏3.54.1. أعدت مهارة `laravel-testing-audit` تشغيل مجموعة الاختبارات والتقاط مواضع assertions واختيار قاعدة الاختبار. [الفحص الأولي](evidence/initial/testing-ready.txt) · [إعادة الفحص](evidence/after/testing.txt).

| المرحلة | ناجحة | فاشلة | Assertions |
| --- | ---: | ---: | ---: |
| مجموعة المشروع الأصلية قبل التعديلات | 176 | 0 | 452 |
| اختبارات F01–F05 على المصدر الأصلي | 0 | 5 | 29 |
| اختبارات F01–F05 بعد الإصلاح | 5 | 0 | 29 |
| المجموعة العامة قبل معالجة حالة F05 الإضافية | 181 | 0 | 481 |
| المجموعة بعد معالجة F05 وعلى القفل الأصلي | 182 | 0 | 493 |
| المجموعة النهائية بعد تثبيت القفل الجديد في مجلد مستقل | 182 | 0 | 493 |

[خط الأساس](evidence/baseline/original-tests.txt) · [قبل الإصلاح](evidence/verify/before-1.txt) · [بعد الإصلاح](evidence/verify/after-1.txt) · [اختبارات الرجوع](../tests/Feature/AssignmentAuditTest.php) · [المجموعة النهائية](evidence/final/qa-final.txt) · [فحص Pint](evidence/final/pint-final.txt).

`php artisan test tests/Feature/AssignmentAuditTest.php --no-ansi` هو مدخل الاختبارات الجديدة. على مضيف Codex، كانت استدعاءات `is_readable()` و`is_writable()` تعطي نتيجة سالبة في بعض مسارات مساحة العمل، رغم إمكان قراءة وكتابة الملفات فعليًا. استخدم التنفيذ متغيرات Laravel لمسارات caches المؤقتة و`--bootstrap` لملف مؤقت يستدعي `vendor/autoload.php` الأصلي. استُخدمت الإعدادات نفسها قبل التغيير وبعده. يظهر الأمر في الدليل مع اسم المجلد المؤقت مختصرًا. [محاولة PHPUnit الأولى](evidence/baseline/phpunit-sandbox-attempt.txt).

شغّلت قاعدة SQLite ملفية جديدة الأمر `migrate --seed` ضمن خط الأساس. تستخدم اختبارات Pest قاعدة مستقلة في الذاكرة. [migrations وseeders](evidence/baseline/migrate-seed.txt).

## القيود

لم تُقَس نسبة تغطية الأسطر، ويقتصر تحقق المتصفح على سيناريو المعاينة المحلي الموثق. بقي تشغيل Linux/macOS وSMTP خارجي خارج الجولة. [المعاينة واللقطات](PREVIEW.md).

تعذّر وصول عميل HTTP في المحاولة الأولى. أمكن التحقق لاحقًا من المسارات المحلية بالمتصفح وعميل HTTP. [محاولة الخط الأساس](evidence/baseline/http-client-sandbox-attempt.txt) · [نتائج المعاينة](evidence/final/preview-http.txt).

استُبدلت المسارات المحلية المطلقة في بعض المخرجات بعلامات مثل `<workspace>` دون تغيير نتائج الاختبارات.
