# التسليم والمراجعة

## مطابقة بنود التكليف

| البند | أين تراجعه |
| --- | --- |
| 1. اختيار مشروع Laravel وتشغيله وحفظ خط الأساس | [README](../README.md)، [المصدر والتاريخ](evidence/baseline/git-history.txt)، [الاختبارات الأصلية](evidence/baseline/original-tests.txt) |
| 2. تثبيت خمس مهارات جاهزة للمجالات المطلوبة | [سجل المهارات](SKILLS_MANIFEST.md)، [بصمات التثبيت](evidence/final/upstream-skills-install.txt) |
| 3. تشغيل الفحص على المصدر دون تعديل الكود وتسجيل الجدول | [سجل النتائج](INITIAL_FINDINGS.md)، [المخرجات الأصلية](evidence/initial/)، [إعادة قراءة الالتزام الأصلي بالمهارات الجاهزة](evidence/final/upstream-skills-baseline-replay.txt) |
| 4. التحقق من خمس حالات والتمييز بين النتائج والإنذارات | [النتائج والاختبارات المقارنة](IMPROVEMENTS.md)، [مراجعة الأمان](SECURITY_REPORT.md) |
| 5. الإصلاح وإعادة الفحص والقياس | [تقرير الأداء](PERFORMANCE_REPORT.md)، [تقرير الاختبار](TESTING_REPORT.md)، [أدلة الجولة الأخيرة](evidence/final/) |
| ملفات التسليم وسجل Git | التقارير والمصدر واللقطات في المشروع. الالتزامات في مستودع العمل المحلي. |

## مراجعتي الشخصية

أجب بعد تشغيل المشروع أو مراجعة الأدلة، واترك الإجابة بصياغتك.

1. كيف أثبت أن قياس الاستعلامات قبل الإصلاح وبعده استعمل نفس العينة؟
2. لماذا أعاد البحث الحرفي نتيجة مفقودة دون توسيع نطاق البحث؟
3. ما الفرق بين إصلاح N+1 والتحقق من أن بند الطلب يشير إلى منتج واحد؟
4. ما الذي يثبت تفويض مسارات الإدارة، وما حدود فحص الأمان؟
5. ما الدليل على أن الصور مأخوذة من تطبيق يعمل؟ وأي نتيجة لا يمكن استنتاجها منها؟

## رفع المستودع مع تاريخه

أنشئ Fork من [Lashop الأصلي](https://github.com/igoves/lashop)، ثم انسخ رابط Fork من زر **Code**. نفّذ الأوامر من مستودع العمل المحلي الذي يحوي الالتزامات، `work/lashop-checkout` داخل مساحة العمل.

```powershell
git status --short
git log -6 --oneline
git remote add portfolio https://github.com/YOUR-USER/YOUR-FORK.git
git remote get-url portfolio
git push -u portfolio HEAD:refs/heads/assignment-4
```

استبدل `YOUR-USER/YOUR-FORK` باسم حسابك واسم Fork. اختر الفرع `assignment-4` في GitHub وتحقق من ظهور README واللقطات والتقارير وسجل التعديلات. يمكنك اختيار الفرع الافتراضي من إعدادات مستودعك، أو تسليم رابط الفرع مباشرة. صيغة رابط الفرع هي `https://github.com/YOUR-USER/YOUR-FORK/tree/assignment-4`. [خطوات الرفع الرسمية](https://docs.github.com/en/migrations/importing-source-code/using-the-command-line-to-import-source-code/adding-locally-hosted-code-to-github).

الـZIP يحتوي الشجرة الحالية. سجل الالتزامات يبقى في مستودع العمل. المصدر الأصلي العام يحمل آثار إعدادات وملف SQLite من تاريخه المنشور، بينما الشجرة الحالية تعتمد على إعداد محلي جديد.
