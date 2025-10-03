<?php
include '../include/config.php';

checkLogin();

$result = $conn->query("SELECT * FROM tblusers ORDER BY id DESC");
$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = $_POST['email'];
    $fullname = $_POST['fullname'];
    $role = $_POST['role'];
    
    $stmt = $conn->prepare("INSERT INTO tblusers (username, password, email, fullname, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $username, $password, $email, $fullname, $role);
    
    if ($stmt->execute()) {
        $success = "تم إضافة المستخدم بنجاح";
        header("Location: sub-admins.php?success=" . urlencode($success));
        exit();
    } else {
        $error = "حدث خطأ أثناء إضافة المستخدم";
    }
}

if (isset($_GET['delete_id'])) {
    $deleteId = $_GET['delete_id'];
    
    if ($deleteId != 1) {
        $stmt = $conn->prepare("DELETE FROM tblusers WHERE id = ?");
        $stmt->bind_param("i", $deleteId);
        if ($stmt->execute()) {
            $success = "تم حذف المستخدم بنجاح";
            header("Location: sub-admins.php?success=" . urlencode($success));
            exit();
        } else {
            $error = "حدث خطأ أثناء حذف المستخدم";
        }
    } else {
        $error = "لا يمكن حذف المستخدم المسؤول الرئيسي";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المساعدين - نظام إدارة الأخبار</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-container">
         <div class="sidebar">
      <div class="sidebar-header">
        <h3>BREAKING NEWS</h3>
      </div>
      <ul class="sidebar-nav">
        <li class="nav-title">NAVIGATION</li>
        <li class="nav-item active"><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li class="nav-item"><a href="sub-admins.php"><i class="fas fa-users"></i> Sub-admins</a></li>
        <li class="nav-item"><a href="category.php"><i class="fas fa-tags"></i> Category</a></li>
        <li class="nav-item"><a href="sub-category.php"><i class="fas fa-tag"></i> Sub Category</a></li>
        <li class="nav-title">Posts (News)</li>
        <li class="nav-item"><a href="add-post.php"><i class="fas fa-plus-circle"></i> Add Posts</a></li>
        <li class="nav-item"><a href="manage-posts.php"><i class="fas fa-tasks"></i> Manage Posts</a></li>
        <li class="nav-item"><a href="trash-posts.php"><i class="fas fa-trash"></i> Trash Posts</a></li>
        <li class="nav-item"><a href="../front/news_websites.php"><i class="fas fa-globe"></i> Web Site</a></li>
        <li class="nav-item mt-5"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
      </ul>
    </div>
        

        <div class="main-content">
            <div class="header">
                <h2>إدارة المساعدين</h2>
                <div class="user-info">
                    <span>مرحباً, <?php echo $_SESSION['username']; ?></span>
                </div>
            </div>

            <div class="content">
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success"><?php echo $_GET['success']; ?></div>
                <?php endif; ?>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title">إضافة مستخدم جديد</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="add_user" value="1">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="username" class="form-label">اسم المستخدم</label>
                                        <input type="text" class="form-control" id="username" name="username" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password" class="form-label">كلمة المرور</label>
                                        <input type="password" class="form-control" id="password" name="password" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">البريد الإلكتروني</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="fullname" class="form-label">الاسم الكامل</label>
                                        <input type="text" class="form-control" id="fullname" name="fullname" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="role" class="form-label">الدور</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="editor">محرر</option>
                                    <option value="admin">مدير</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">إضافة مستخدم</button>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">قائمة المستخدمين</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>اسم المستخدم</th>
                                        <th>الاسم الكامل</th>
                                        <th>البريد الإلكتروني</th>
                                        <th>الدور</th>
                                        <th>تاريخ التسجيل</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($users) > 0): ?>
                                        <?php foreach ($users as $user): ?>
                                            <tr>
                                                <td><?php echo $user['id']; ?></td>
                                                <td><?php echo $user['username']; ?></td>
                                                <td><?php echo $user['fullname']; ?></td>
                                                <td><?php echo $user['email']; ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $user['role'] == 'admin' ? 'primary' : 'secondary'; ?>">
                                                        <?php echo $user['role'] == 'admin' ? 'مدير' : 'محرر'; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo $user['CreatedAt']; ?></td>
                                                <td>
                                                    <?php if ($user['id'] != 1): ?>
                                                        <a href="sub-admins.php?delete_id=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">حذف</a>
                                                    <?php else: ?>
                                                        <span class="text-muted">لا يمكن حذفه</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">لا يوجد مستخدمين</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>