<?php
include 'include/config.php';



if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // بيانات المستخدمين (يمكن استبدالها بالاتصال بقاعدة البيانات)
    $users = [
        'admin' => [
            'password' => 'admin123', // في الواقع يجب تخزين كلمات المرور مشفرة
            'role' => 'admin',
            'name' => 'مدير النظام'
        ],
        'user' => [
            'password' => 'user123',
            'role' => 'user',
            'name' => 'مستخدم عادي'
        ]
    ];
    
    // التحقق من بيانات الدخول
    if (isset($users[$username]) && $users[$username]['password'] === $password) {
        $_SESSION['user_id'] = $username;
        $_SESSION['username'] = $users[$username]['name'];
        $_SESSION['role'] = $users[$username]['role'];
        
        // توجيه المستخدم حسب صلاحيته
        if ($_SESSION['role'] === 'admin') {
            header("Location: dashboard/dashboard.php");
        } else {
            header("Location: front/news_websites.php");
        }
        exit();
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة";
    }
}

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - نظام إدارة الأخبار</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-form">
            <h2 class="text-center mb-4">تسجيل الدخول</h2>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">اسم المستخدم</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">كلمة المرور</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">تسجيل الدخول</button>
            </form>
            <p class="mt-3 text-center">بيانات الدخول: admin / admin123</p>
            <p class="mt-3 text-center">بيانات الدخول: user / user123</p>
        </div>
    </div>
</body>
</html>