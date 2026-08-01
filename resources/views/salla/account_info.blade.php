<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Salla Integration</title>
    <script>
        window.process = { env: { NODE_ENV: 'production' } };
    </script>
    <script src="https://unpkg.com/@salla.sa/embedded-sdk/dist/umd/index.js"></script>
</head>
<body>

    <div id="app" style="padding: 20px; font-family: sans-serif; text-align: center;">
        <h2 id="status-text">جاري الاتصال بـ سلة...</h2>
    </div>

    <script>
        window.onload = function() {
            if (window === window.parent) {
                document.getElementById('status-text').innerHTML = "عذراً، يجب فتح هذا التطبيق من داخل لوحة تحكم سلة.";
                return;
            }

            try {
                const embedded = Salla.embedded;

                embedded.init({ debug: true }).then((result) => {
                    console.log("تم الاتصال بنجاح!");
                    const token = embedded.auth.getToken();
                    
                    if (token) {
                        embedded.ready();
                        document.getElementById('status-text').innerHTML = "تم التحقق! جاري تجهيز لوحة التحكم الخاصة بك...";
                        
                        // التوجيه إلى المسار الوسيط في لارافل لتحديد الـ Subdomain وتوليد فورم الأمان
                        window.location.href = "{{ url('/salla/iframe-auth') }}?token=" + encodeURIComponent(token);
                    } else {
                        throw new Error("لم يتم العثور على توكن.");
                    }
                }).catch((err) => {
                    console.error("فشل تهيئة الـ SDK:", err);
                    document.getElementById('status-text').innerHTML = "حدث خطأ أثناء الاتصال بسلة.";
                });
            } catch (error) {
                console.error("خطأ في المكتبة:", error);
            }
        };
    </script>
</body>
</html>