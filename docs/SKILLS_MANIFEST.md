# مهارات التدقيق

يحتوي المشروع على خمس مهارات جاهزة مثبّتة ضمن `.agents/skills/`. نُقلت ملفاتها من نسخ Git المثبّتة أدناه، مع ترخيص المصدر وقواعده التابعة. تمت مراجعة ملفات `SKILL.md` قبل تطبيقها. نسخ الملفات هو التثبيت على مستوى المشروع. لم يحتج ذلك إلى تشغيل أداة تثبيت أو سكربت من هذه المستودعات.

| المجال | اسم المهارة ومصدرها | تطبيقها على Lashop |
| --- | --- | --- |
| الأمان | [laravel-owasp-security](https://github.com/AsyrafHussin/agent-skills/tree/6c9bfb8899adc4c00dd9fc37fcd7952079a944ee/skills/laravel-owasp-security) | تتبع حدود الإدارة ووسائط المصادقة وCSRF، ثم مراجعة ربط SQL والتعبئة الجماعية وفحص الاعتماديات. قواعد React وInertia خارج نطاق تطبيق Blade. |
| الأداء | [frontend-performance-review](https://github.com/me-shaon/agent-skills/tree/1050eba66de1eb9fc136d3ba19323d163e3a4ffc/skills/frontend-performance-review) | مراجعة مسار Blade وVite والصور، والتحقق من بناء الأصول وعرض المتجر والسلة والفلتر في المتصفح. |
| قاعدة البيانات | [laravel-database-optimization](https://github.com/AsyrafHussin/agent-skills/tree/6c9bfb8899adc4c00dd9fc37fcd7952079a944ee/skills/laravel-database-optimization) | مقارنة مواضع جلب النماذج داخل الحلقة واستعلامات العد وفق عدادات اختبارات SQLite. |
| مراجعة الكود | [laravel-best-practices](https://github.com/laravel/boost/tree/1caa4f209ed16a0d0cee120813db9f9af078c522/.ai/laravel/skill/laravel-best-practices) | مراجعة المسارات والتحقق والمعاملات، وإبقاء التغييرات في حدود Controllers وCartService الموجودين. |
| الاختبار | [laravel-testing](https://github.com/AsyrafHussin/agent-skills/tree/6c9bfb8899adc4c00dd9fc37fcd7952079a944ee/skills/laravel-testing) | تطبيق قواعد Pest واختبار redirect والتحقق من حالة SQLite قبل وبعد رفض بند الطلب. |

تعرض [بصمات التثبيت](evidence/final/upstream-skills-install.txt) الأسماء والالتزامات وبصمة كل `SKILL.md`. تعرض [إعادة قراءة خط الأساس](evidence/final/upstream-skills-baseline-replay.txt) مخرجات قواعد المهارات الجاهزة على الالتزام الأصلي، دون تعديل شجرته. ولا تستبدل تلك الجولة [المخرجات الأصلية](evidence/initial/) التي سجلت قبل الإصلاحات.

## تشغيل الفحص من جديد

افتح جذر المشروع في Codex لاستدعاء المهارات المدرجة بالاسم. يحوي المشروع أيضًا المهارات الإجرائية المحلية التي استخدمت في الجولة الأولى، مع جامع ثابت يُشغّل من جذر التطبيق. شغّل `php .agents/audit/collect.php <area>` بدل `<area>` بأحد الأسماء `security` أو `performance` أو `database` أو `architecture` أو `testing`. يحتاج الجامع إلى PHP وripgrep، ويشغّل أوامر Laravel المحلية حين تكون الاعتماديات مثبّتة. تحفظ [إشارات الفحص الأولي](INITIAL_FINDINGS.md) الربط بين المقاطع الملتقطة والتحقق المستقل.

## نطاق الفحص

استُخدمت قواعد أمنية دفاعية وفحوص اعتماديات ومسارات واختبارات محلية ببيانات تجريبية. بقيت إعدادات استضافة عامة وسياسات التشغيل خارج مستودع التطبيق. جرى استخدام القواعد التابعة بوصفها إرشادات، واقتصر التنفيذ على الأدوات المحلية المذكورة في الأدلة.
