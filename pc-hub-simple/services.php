<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الخدمات | PC Hub</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.html">PC Hub</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.html">الرئيسية</a></li>
                    <li class="nav-item"><a class="nav-link active" href="services.html">الخدمات</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.html">المنتجات</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.html">دخول</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row g-5">
            <!-- Services Info -->
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">خدمات الصيانة الاحترافية</h2>
                <div class="mb-4">
                    <h5 class="text-primary fw-bold"><i class="fas fa-microchip me-2"></i> صيانة الهاردوير (H)</h5>
                    <p class="text-muted">تشمل فحص القطع، استبدال الشاشات، إصلاح اللوحة الأم، وترقية الرامات والأقراص الصلبة.</p>
                </div>
                <div class="mb-4">
                    <h5 class="text-primary fw-bold"><i class="fas fa-compact-disc me-2"></i> صيانة السوفتوير (S)</h5>
                    <p class="text-muted">تشمل تثبيت ويندوز، تعريف القطع، حل مشاكل البطء، وتثبيت البرامج المكتبية والهندسية.</p>
                </div>
                <div class="p-4 bg-white rounded-3 shadow-sm border-start border-primary border-4">
                    <p class="mb-0 italic">"نضمن لك جودة الخدمة وسرعة التنفيذ مع ضمان حقيقي على جميع الإصلاحات."</p>
                </div>
            </div>

            <!-- Request Form -->
            <div class="col-lg-6">
                <div class="form-container">
                    <h4 class="fw-bold mb-4 text-center">طلب خدمة صيانة</h4>
                    <form action="request_service.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">نوع الخدمة</label>
                            <select name="service_type" class="form-select" required>
                                <option value="H">صيانة هاردوير (Hardware)</option>
                                <option value="S">صيانة سوفتوير (Software)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">وصف المشكلة</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="اشرح ما يعاني منه جهازك..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">موديل الجهاز</label>
                            <input type="text" name="device_model" class="form-control" placeholder="مثال: HP Pavilion 15" required>
                        </div>
                        <button type="submit" class="btn btn-main w-100">إرسال الطلب</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center">
        <p>&copy; 2024 PC Services Hub</p>
    </footer>

</body>
</html>
