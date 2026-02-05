<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الرئيسية - نظام الأمن السيبراني</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="home-container">
        <h1>أهلاً وسهلاً بك، <?php echo htmlspecialchars($username); ?>! 👋</h1>
        <p class="welcome-message">تم تسجيل دخولك بنجاح إلى نظام أمن الويب</p>
        <p class="sub-message">نحن سعداء بانضمامك إلى منصتنا التعليمية للأمن السيبراني</p>
        
        <div class="features-box">
            <h3 class="features-title">📊 مميزات النظام المتقدمة:</h3>
            <ul class="features-list">
                <li>🔐 نظام مصادقة آمن مع تشفير متقدم لكلمات المرور</li>
                <li>🗄️ اتصال آمن مع قاعدة بيانات MySQL مع حماية من هجمات SQL Injection</li>
                <li>🎨 واجهة مستخدم متجاوبة مع جميع الأجهزة</li>
                <li>⚡ إدارة فعالة للجلسات مع حماية من هجمات Session Hijacking</li>
                <li>📈 لوحة تحكم مخصصة لكل مستخدم</li>
                <li>🔒 توثيق ثنائي العوامل (جاهز للإضافة)</li>
            </ul>
        </div>

        <div class="quick-actions">
            <h3 class="actions-title">🚀 إجراءات سريعة:</h3>
            <div class="actions-buttons">
                <a href="profile.php" class="action-btn profile-btn">الملف الشخصي</a>
                <a href="dashboard.php" class="action-btn dashboard-btn">لوحة التحكم</a>
                <a href="settings.php" class="action-btn settings-btn">الإعدادات</a>
            </div>
        </div>

        <div class="stats-box">
            <h3 class="stats-title">📈 إحصائيات النظام:</h3>
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number">١,٢٣٤</span>
                    <span class="stat-label">مستخدم نشط</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">٩٨٪</span>
                    <span class="stat-label">نسبة الأمان</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">٢٤/٧</span>
                    <span class="stat-label">مراقبة مستمرة</span>
                </div>
            </div>
        </div>

        <div class="security-tips">
            <h3 class="tips-title">🛡️ نصائح أمنية:</h3>
            <ul class="tips-list">
                <li>استخدم كلمات مرور قوية ومختلفة لكل حساب</li>
                <li>قم بتحديث معلوماتك بانتظام</li>
                <li>تأكد من تسجيل الخروج بعد كل جلسة</li>
                <li>لا تشارك بيانات الدخول مع أي شخص</li>
            </ul>
        </div>

        <a href="logout.php" class="logout-btn">🚪 تسجيل الخروج</a>
        
        <div class="footer-info">
            <p class="copyright">© ٢٠٢٤ نظام أمن الويب - ماجد موفق | جميع الحقوق محفوظة</p>
            <p class="version">الإصدار: ٢.١ | آخر تحديث: <?php echo date('Y-m-d'); ?></p>
        </div>
    </div>
</body>
</html>
