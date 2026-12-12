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

## Personal review notes · مراجعتي الشخصية

### 1. How do the query measurements use the same data before and after the fix?

The F04 test builds the same seven-product fixture on both revisions, selects the same brand, and starts the query log after seeding. Both runs return two matching products and the same brand counts of three and two. The total query count drops from 12 to 10. Checking both the result and the count matters because dropping part of the page could also make the query count go down. [Test fixture](../tests/Feature/AssignmentAuditTest.php#L75) · [Before](evidence/verify/before-1.txt) · [After](evidence/verify/after-1.txt)

### 2. Why did the literal underscore search miss an order?

The code prefixed the underscore with a backslash, but SQLite needed an explicit `ESCAPE` clause to give the backslash that meaning. The fix declares the escape character and keeps the search pattern parameter-bound. The regression test checks both cases. `Alpha_Beta` finds only the order with the underscore, and `Alpha` still finds both sample orders. [Order search](../app/Http/Controllers/Admin/OrderController.php#L18) · [Regression test](../tests/Feature/AssignmentAuditTest.php#L43)

### 3. How is fixing N+1 different from validating each order line?

The N+1 fix moves product loading out of the order-line loop. With six lines and five distinct products, product lookups fall from six to one on both create and update, and all six lines are still saved. Validation addresses a separate risk. Each line must identify one existing product. The added test checks that an array of IDs is rejected and that a rejected update leaves the original order intact. Numeric strings from the HTML form still work. [Query results](PERFORMANCE_REPORT.md) · [Validation test](../tests/Feature/AssignmentAuditTest.php#L133)

### 4. What establishes that admin order routes are protected?

The admin route group applies `auth` and `admin`. The order tests exercise both checks. Guests are redirected to login, and signed-in users without the admin role receive HTTP 403. That evidence supports the access-control finding for the tested routes. Public server configuration and exhaustive XSS coverage are outside the scope of this check. [Route group](../routes/web.php#L67) · [Access tests](../tests/Feature/Admin/OrdersTest.php#L10) · [Audit scope](SECURITY_REPORT.md)

### 5. What do the screenshots prove about the running application?

The preview log records Laravel running on `127.0.0.1:8195` with production settings and debug mode off. The HTTP log shows successful responses for the storefront, filtered catalog, and cart. The cart screenshot shows a product added through the UI. Together they document a working local preview. Public deployment and performance under load would need separate evidence. [Preview setup](evidence/final/preview-environment.txt) · [HTTP results](evidence/final/preview-http.txt) · [Cart screenshot](screenshots/cart.jpg)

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
