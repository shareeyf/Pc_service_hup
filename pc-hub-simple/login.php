<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | PC Hub</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-5">
                <div class="form-container">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-primary">تسجيل الدخول</h3>
                        <p class="text-muted">مرحباً بك مجدداً في PC Hub</p>
                    </div>
                    <!-- هذا النموذج سيتم ربطه بملف login.php لاحقاً -->
                    <form action="login.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">كلمة المرور</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-main w-100 mb-3">دخول</button>
                        <div class="text-center">
                            <span>ليس لديك حساب؟ <a href="register.html">أنشئ حساباً الآن</a></span>
                        </div>
                    </form>
                </div>
                <div class="text-center mt-3">
                    <a href="index.html" class="text-decoration-none text-muted"><i class="fas fa-arrow-right me-1"></i> العودة للرئيسية</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
