# سجل مهارات التدقيق

استُخدم Codex مع خمس مهارات محلية بالإصدار `1.0.0`. كل مجلد يحتوي `SKILL.md` حقيقيًا بترويسة اكتشاف وإجراء تنفيذي. المسار `.agents/skills/` هو مسار Codex على مستوى المستودع، و`.agents/audit/collect.php` هو منفّذ المراحل المشتركة. تُقرأ الإرشادات أولًا ثم يُنفّذ الأمر المبيّن في الجدول من جذر المشروع. [مسار المهارات في توثيق Codex](https://developers.openai.com/api/reference/cli).

بحثت عن مهارات جاهزة وراجعت مصادرها. نصوص Laravel Boost تطلب مراجعة تطبيقية، ومهارات me-shaon للأداء والفهارس تتضمن تحليلًا وتوصيات مباشرة. استُخدمت قواعدها مرجعًا، وكتبت نسخًا تنفيذية محلية محدودة لأن الفحص الأولي في التكليف يقتصر على نواتج الأدوات. مهارة الأداء الخارجية تركز على المتصفح، بينما القياس في هذا التكليف على الاستعلامات في التطبيق. المهارات الخمس المحلية هي التي نفّذت الفحص.

| مهارة Codex | الأمر | المصدر المرجعي وما طُبّق |
| --- | --- | --- |
| [laravel-security-audit](../.agents/skills/laravel-security-audit/SKILL.md) | `php .agents/audit/collect.php security` | Laravel Boost، قواعد أمان Laravel. حصر middleware، SQL، Blade، CSRF، التفويض والتعبئة الجماعية. [النص المثبّت](https://github.com/laravel/boost/blob/1caa4f209ed16a0d0cee120813db9f9af078c522/.ai/laravel/skill/laravel-best-practices/rules/security.blade.php) |
| [laravel-performance-audit](../.agents/skills/laravel-performance-audit/SKILL.md) | `php .agents/audit/collect.php performance` | Laravel Boost، قواعد الكاش، و`frontend-performance-review` من me-shaon بالإصدار `0.1.0`. حصر الكاش والتحميل والأصول. [قواعد الكاش](https://github.com/laravel/boost/blob/1caa4f209ed16a0d0cee120813db9f9af078c522/.ai/laravel/skill/laravel-best-practices/rules/caching.md) · [المهارة الخارجية](https://github.com/me-shaon/agent-skills/blob/1050eba66de1eb9fc136d3ba19323d163e3a4ffc/skills/frontend-performance-review/SKILL.md) |
| [laravel-database-audit](../.agents/skills/laravel-database-audit/SKILL.md) | `php .agents/audit/collect.php database` | Laravel Boost، أداء قاعدة البيانات، و`migration-index-reviewer` من me-shaon بالإصدار `0.1.1`. حصر التحميل والعلاقات ومواقع الفهارس. [قواعد الاستعلامات](https://github.com/laravel/boost/blob/1caa4f209ed16a0d0cee120813db9f9af078c522/.ai/laravel/skill/laravel-best-practices/rules/db-performance.md) · [المهارة الخارجية](https://github.com/me-shaon/agent-skills/blob/1050eba66de1eb9fc136d3ba19323d163e3a4ffc/skills/migration-index-reviewer/SKILL.md) |
| [laravel-architecture-audit](../.agents/skills/laravel-architecture-audit/SKILL.md) | `php .agents/audit/collect.php architecture` | Laravel Boost، `laravel-best-practices`. قواعد المسارات والمعاملات والتعامل مع الأخطاء. [النص المثبّت](https://github.com/laravel/boost/blob/1caa4f209ed16a0d0cee120813db9f9af078c522/.ai/laravel/skill/laravel-best-practices/SKILL.md) |
| [laravel-testing-audit](../.agents/skills/laravel-testing-audit/SKILL.md) | `php .agents/audit/collect.php testing` | Laravel Boost، `testing-best-practices`. تشغيل Pest ومسح assertions وإعدادات SQLite. [النص المثبّت](https://github.com/laravel/boost/blob/1caa4f209ed16a0d0cee120813db9f9af078c522/.ai/laravel/skill/testing-best-practices/SKILL.blade.php) |

## مراجعة المحتوى والأذونات

- قُرئت ملفات `SKILL.md` المحلية الخمسة كاملة وملف [collect.php](../.agents/audit/collect.php) قبل التنفيذ، وشُغّل فحص صياغته `php -l`. روجع أيضًا النص الكامل لمهارات Laravel Boost المشار إليها، وقواعد الأمن والكاش وأداء قواعد البيانات والبنية والمسارات والأخطاء والاختبارات المعنية. روجعت المهارتان الخارجيتان في الجدول، إضافة إلى `api-hardening-patterns` الذي يركز على API.
- تم تثبيت الإشارات إلى مصادر التعلم عند Git SHA محدد. أوامر التثبيت وsmoke tests الخاصة بالمجموعات الخارجية بقيت خارج إجراء الفحص. المنفّذ المحلي يستدعي `rg` و`git` و`php artisan` بقوائم وسائط ثابتة.
- كل المهارات تحتاج قراءة ملفات المشروع وصلاحية تشغيل PHP وripgrep، وتستفيد من Git عند وجود `.git`. تتطلب مهارتا الأمن والاختبارات اعتماديات Composer. Artisan قد ينشئ ذاكرة مؤقتة محلية متجاهلة من Git، وتستخدم مجموعة Pest قاعدة SQLite مؤقتة في الذاكرة. يحفظ المشغّل المخرجات في `docs/evidence/`. الإجراء يعمل محليًا بلا بيانات اعتماد أو اتصال خارجي. فحص تنبيهات Composer خطوة يدوية منفصلة.
- سجّل المُجمّع أمر الأداة ونسختها والوقت والنطاق وأرقام الأسطر. يُعاد الملف إلى سياق المراجعة فقط بعد اكتمال التقاط الإشارات الخام. [مخرجات الفحص الأولي](evidence/initial/).

## القيود

المطابقة النصية ترصد الأنماط وتحتاج تتبع السياق. تغطية الأنماط تشمل مسارات PHP وBlade المحددة، وإعدادات XML في مجموعة الاختبارات. لا يوفر هذا المُجمّع تحليلًا كاملًا لتدفق البيانات أو نتائج Lighthouse أو نسبة تغطية أسطر.
