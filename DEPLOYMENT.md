# تعليمات رفع المشروع على GitHub

## الخطوات التفصيلية لنشر المشروع

### 1. إنشاء مستودع جديد على GitHub

1. قم بتسجيل الدخول إلى حسابك على [GitHub](https://github.com)
2. اضغط على زر "New repository" (+)
3. اكتب اسم المستودع: `notaries-management-system`
4. اكتب وصفاً للمشروع: "نظام إدارة الأمناء الشرعيين - محافظة إب"
5. اجعل المستودع عام (Public) أو خاص (Private) حسب رغبتك
6. لا تقم بتحديد أي من الخيارات الإضافية (README, .gitignore, license)
7. اضغط على "Create repository"

### 2. ربط المستودع المحلي بـ GitHub

بعد إنشاء المستودع، سيعرض GitHub صفحة بها الأوامر التالية. قم بنسخ الأوامر الخاصة بك:

```bash
# إضافة المستودع البعيد
git remote add origin https://github.com/USERNAME/notaries-management-system.git

# تغيير اسم الفرع الرئيسي إلى main (إذا لزم الأمر)
git branch -M main

# رفع المشروع إلى GitHub
git push -u origin main
```

**ملاحظة**: استبدل `USERNAME` باسم مستخدم GitHub الخاص بك.

### 3. التحقق من الرفع

بعد تنفيذ الأوامر السابقة، يمكنك التحقق من:
- فتح المستودع على GitHub
- التأكد من ظهور جميع الملفات
- التحقق من وجود README.md

### 4. إعدادات إضافية (اختياري)

#### تعديل اسم المستودع
إذا أردت تغيير اسم المستودع:
1. اذهب إلى Settings في مستودع GitHub
2. اضغط على "Repository name"
3. اكتب الاسم الجديد واحفظ

#### إضافة وصف للمستودع
1. اذهب إلى Settings
2. اضغط على "Description"
3. اكتب وصفاً موجزاً للمشروع

#### إضافة تاغ (Tags)
لإنشاء نسخة أولية:
```bash
git tag -a v1.0.0 -m "النسخة الأولى من نظام الأمناء الشرعيين"
git push origin v1.0.0
```

### 5. إعدادات GitHub Pages (للنشر)

إذا أردت نشر الموقع عبر GitHub Pages:

1. اذهب إلى Settings
2. اضغط على "Pages" من القائمة الجانبية
3. اختر "Deploy from a branch"
4. اختر فرع `main` ومجلد `/root`
5. اضغط على "Save"

**ملاحظة**: هذا يعمل فقط للمواقع الثابتة. لمشروع Laravel، تحتاج إلى استضافة تدعم PHP.

### 6. إضافة شعار للمشروع (اختياري)

1. جهز صورة بحجم 128x128 بكسل
2. اذهب إلى Settings
3. اضغط على "Avatar" لرفع الصورة

### 7. إضافة Issues Templates (اختياري)

لتنظيم تقارير الأخطاء والمقترحات:

1. أنشئ مجلد `.github/ISSUE_TEMPLATE/`
2. أضف ملفات قوالب مثل:
   - `bug_report.md`
   - `feature_request.md`

### 8. إضافة Contributing Guidelines (اختياري)

أنشئ ملف `CONTRIBUTING.md` لشرح كيفية المساهمة في المشروع.

### 9. إضافة License (اختياري)

اختر رخصة مناسبة للمشروع:
1. اذهب إلى Settings
2. اضغط على "License"
3. اختر الرخصة المناسبة (مثلاً MIT License)

### 10. إضافة Actions (اختياري)

لأتمتة العمليات:
1. اذهب إلى Actions
2. اختر قالب مناسب (مثل CI/CD)

---

## الأوامر السريعة

```bash
# إضافة المستودع البعيد
git remote add origin https://github.com/USERNAME/notaries-management-system.git

# تغيير اسم الفرع
git branch -M main

# الرفع الأولي
git push -u origin main

# رفع التغييرات المستقبلية
git add .
git commit -m "Your commit message"
git push origin main

# سحب التغييرات من GitHub
git pull origin main

# إنشاء نسخة جديدة
git tag -a v1.0.0 -m "Version 1.0.0"
git push origin v1.0.0
```

---

## ملاحظات هامة

- تأكد من عدم وجود معلومات حساسة في الملفات قبل الرفع
- تحقق من ملف `.gitignore` لاستبعاد الملفات غير الضرورية
- احتفظ بنسخة احتياطية من المشروع محلياً
- استخدم رسائل commit واضحة ومفهومة

---

## استضافة Laravel

لنشر مشروع Laravel فعلياً، تحتاج إلى:
- استضافة تدعم PHP 8.2+
- قاعدة بيانات MySQL
- الوصول إلى SSH أو cPanel
- إعداد متغيرات البيئة (.env)

خيارات الاستضافة المقترحة:
- DigitalOcean
- Vultr
- AWS
- Laravel Forge
- Hostinger
- Bluehost

---

**تم إعداد هذه التعليمات بواسطة فريق التطوير - محافظة إب**
