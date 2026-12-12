# Lashop — Assignment 4

الرقم الجامعي **120221924**. Lashop متجر Laravel مفتوح المصدر لـ Igor Veselov، يضم كتالوجًا مبنيًا على SQLite، وسلة وطلبات، ولوحة تحكم لإدارة المنتجات والأقسام والعلامات والطلبات. تحمي مجموعة `/admin` وسائط `auth` و`admin`، ويرتبط المنتج بالقسم والعلامة ويحتوي الطلب على عناصره. اخترته لوجود هذه المسارات، وSQLite دون خدمة منفصلة، واختبارات Pest، وتعليمات تشغيل محلية. [المصدر الأصلي](https://github.com/igoves/lashop/tree/3e0c1ea81fb2b2cd7945dc10bc3f146dca282464) · [الترخيص MIT](LICENSE).

بدأ التدقيق من `v2.0`، الالتزام `3e0c1ea81fb2b2cd7945dc10bc3f146dca282464` بتاريخ 13 يونيو 2026. يحفظ مستودع العمل تاريخ المصدر. يسجل [دليل Git](docs/evidence/baseline/git-history.txt) عدد الالتزامات الأصلية، وتسجل [بيانات GitHub](docs/evidence/baseline/github-metadata.txt) آخر دفع إلى المستودع وقت الفحص.

## المتطلبات

- PHP ‏8.4.1 على الأقل مع `pdo_sqlite` و`sqlite3` و`mbstring` و`openssl` و`fileinfo` و`gd` وامتدادات Composer/PHPUnit الأساسية. استُخدم PHP ‏8.4.28. يتحقق `composer check-platform-reqs` من متطلبات الاعتماديات الفعلية.
- Composer 2. استُخدم Composer ‏2.8.12.
- Node.js ‏22.12 أو أحدث وnpm. استُخدم Node ‏24.22.3 وnpm ‏11.7.0. راجع قيود Vite و`concurrently` في [package-lock.json](package-lock.json).
- اتصال للتثبيت وبناء الخطوط من Bunny Fonts. تشغيل التطبيق بعد البناء يحتاج PHP وملف SQLite المحلي. لإعادة الفحص النصي ثبّت ripgrep.

## Windows PowerShell

نفّذ من المجلد الذي يحتوي `artisan` بعد فك ZIP.

```powershell
Copy-Item .env.example .env
if (-not (Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite | Out-Null }
composer install
composer check-platform-reqs
php artisan key:generate
php artisan migrate
php artisan db:seed --class=SettingsSeeder
npm ci --ignore-scripts --no-audit --no-fund
npm run build
php artisan test
php artisan serve --host=127.0.0.1 --port=8000
```

افتح [المتجر المحلي](http://127.0.0.1:8000/) أو [صفحة الدخول](http://127.0.0.1:8000/login). بعد الدخول بحساب مدير محلي، افتح [لوحة الإدارة](http://127.0.0.1:8000/admin).

## Linux وmacOS

```bash
cp .env.example .env
touch database/database.sqlite
composer install
composer check-platform-reqs
php artisan key:generate
php artisan migrate
php artisan db:seed --class=SettingsSeeder
npm ci --ignore-scripts --no-audit --no-fund
npm run build
php artisan test
php artisan serve --host=127.0.0.1 --port=8000
```

الأوامر متوافقة مع بنية المشروع، وسُجل تنفيذها على Windows. ينشئ `key:generate` مفتاحًا محليًا. يستخدم البريد المحلي `MAIL_MAILER=log`. إعداد SMTP الحقيقي يحتاج القيم الخاصة بك.

### حساب مدير اختياري

بعد migrations، شغّل `php artisan tinker` وأدخل الأسطر التالية داخل Tinker. يولّد الأمر كلمة مرور خاصة بتشغيلك ويطبعها في طرفيتك. استخدم الحساب محليًا.

```php
$password = Illuminate\Support\Str::password(24);
$user = new App\Models\User(['name' => 'Local Admin', 'email' => 'local-admin@example.test', 'password' => $password]);
$user->is_admin = true;
$user->save();
echo $password.PHP_EOL;
```

`SettingsSeeder` يزرع إعدادات المتجر فقط. استُخدم `php artisan migrate --seed` في قاعدة الخط الأساسي المنفصلة للتحقق من سلسلة seeders الأصلية، التي تنشئ أيضًا حسابات العرض. استخدم مسار زرع الإعدادات أعلاه عند إعداد نسختك المحلية.

## التدقيق والإصلاحات

| ID | التغيير |
| --- | --- |
| F01 | يحفظ Checkout المبلغ نفسه الذي تعرضه السلة بعد تقريب كل بند. |
| F02 | يعامل بحث الطلبات رموز `LIKE` المدخلة كنص مع إبقاء القيم في SQL bindings. |
| F03 | تعرض السلة البنود والمجموع من نتيجة تحميل واحدة. |
| F04 | تستخدم تصفية العلامات تجميعًا واحدًا لأعداد العلامات. |
| F05 | يحمل مسارا إنشاء الطلب الإداري وتعديله المنتجات المطلوبة دفعة واحدة. |

في Codex افتح جذر المشروع واستدع المهارة باسمها من [سجل المهارات](docs/SKILLS_MANIFEST.md). يمكنك تشغيل المنفّذ المكافئ مباشرة.

```powershell
php .agents/audit/collect.php security
php .agents/audit/collect.php performance
php .agents/audit/collect.php database
php .agents/audit/collect.php architecture
php .agents/audit/collect.php testing
$env:LASHOP_AUDIT_METRICS = '1'
php artisan test tests/Feature/AssignmentAuditTest.php --no-ansi
Remove-Item Env:LASHOP_AUDIT_METRICS
```

في Linux وmacOS شغّل أوامر PHP نفسها، وأضف بادئة `LASHOP_AUDIT_METRICS=1` لأمر الاختبار إذا أردت خرج القياسات.

| التقرير | المحتوى |
| --- | --- |
| [IMPROVEMENTS](docs/IMPROVEMENTS.md) | ترتيب المشكلات، الأدلة قبل التغيير وبعده، وأسئلة المراجعة |
| [SECURITY_REPORT](docs/SECURITY_REPORT.md) | التفويض وCSRF وحدود فحص مدخلات SQL وBlade واعتماديات Composer |
| [PERFORMANCE_REPORT](docs/PERFORMANCE_REPORT.md) | العينة ومقارنة الاستعلامات |
| [DATABASE_REPORT](docs/DATABASE_REPORT.md) | علاقات Eloquent وأثر الاستعلامات |
| [CODE_REVIEW_REPORT](docs/CODE_REVIEW_REPORT.md) | تتبّع قواعد المجموع والبحث وتحديث البيانات |
| [TESTING_REPORT](docs/TESTING_REPORT.md) | خط الأساس واختبارات الرجوع وإعادة الفحص |
| [INITIAL_FINDINGS](docs/INITIAL_FINDINGS.md) | إشارات الأدوات ونتيجة التحقق لكل منها |

تعطل التثبيت أولًا بسبب حد PHP في القفل. استُخدمت نسخة PHP الرسمية المتحقق من بصمتها. أدت مهلات GitHub إلى إعادة تنزيل الأرشيفات من المراجع المثبتة، واستخدمت إعادة محاولة لبناء Vite بسبب مهلة Bunny Fonts. احتاج المضيف المقيّد إلى توجيه caches الخاصة بالإقلاع إلى مجلد مؤقت قابل للكتابة. توجد المخرجات الأصلية في [evidence/baseline](docs/evidence/baseline/). يحتوي المشروع على تنبيهات اعتماديات موثقة في تقرير الأمان، وإعداد التشغيل هنا محلي.

هذا الأرشيف مصدر التطبيق للتشغيل المحلي والرفع اليدوي. راجع متطلب رابط المستودع في منصة الجامعة.
