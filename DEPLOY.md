# نشر الموقع من Visual Studio Code

## الطريقة الأولى: Netlify (أسهل وأسرع)

### الخطوات:
1. ثبت إضافة **Netlify** في VS Code:
   - اضغط `Ctrl+Shift+X`
   - ابحث عن "Netlify"
   - ثبت الإضافة

2. ارفع الموقع:
   - اضغط `F1`
   - اكتب "Netlify: Deploy Site"
   - اختر مجلد المشروع
   - احصل على رابط الموقع فوراً!

---

## الطريقة الثانية: Vercel

### الخطوات:
1. ثبت إضافة **Vercel** في VS Code:
   - `Ctrl+Shift+X`
   - ابحث عن "Vercel"
   - ثبت الإضافة

2. ارفع الموقع:
   - `F1`
   - اكتب "Vercel: Deploy"
   - احصل على رابط HTTPS

---

## الطريقة الثالثة: GitHub Pages

### الخطوات:
1. ثبت إضافة **GitHub** في VS Code:
   - `Ctrl+Shift+X`
   - ابحث عن "GitHub Pull Requests"
   - ثبت الإضافة

2. ارفع على GitHub:
   - اضغط أيقونة Source Control (Ctrl+Shift+G)
   - اكتب رسالة commit
   - اضغط ✓

3. فعّل Pages:
   - اذهب لـ github.com
   - Settings → Pages
   - اختر branch: main
   - احصل على الرابط

---

## للـ PHP + MySQL (يتطلب استضافة مدفوعة):

### استخدم Hostinger:
1. اشتر استضافة (39 ج/شهر)
2. في VS Code، استخدم إضافة **SFTP**:
   - `Ctrl+Shift+X`
   - ابحث عن "SFTP"
   - ثبت

3. اربط الاستضافة:
   - اضغط `F1` → "SFTP: Config"
   - أدخل بيانات الاستضافة
   - ارفع الملفات بالسحب

---

## الروابط المباشرة:

| الموقع | الرابط | السعر |
|--------|--------|-------|
| Netlify | netlify.com | مجاني |
| Vercel | vercel.com | مجاني |
| 000WebHost | 000webhostapp.com | مجاني |
| Hostinger | hostinger.com | 39 ج/شهر |

---

## نصائح:

- **للموقع الحالي (HTML/CSS/JS):** استخدم Netlify
- **لـ PHP + MySQL:** استخدم Hostinger
- **HTTPS:** يأتي مجاني مع Netlify و Vercel
