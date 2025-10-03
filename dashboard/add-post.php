<?php
include '../include/config.php';

checkLogin();

$categories_result = $conn->query("SELECT * FROM tblcategory ORDER BY CategoryName");
$categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $categories[] = $row;
}

$subcategories = [];
if (isset($_GET['category_id']) && !empty($_GET['category_id'])) {
    $categoryId = (int)$_GET['category_id'];
    $stmt = $conn->prepare("SELECT * FROM tblsubcategory WHERE CategoryId = ? ORDER BY SubcategoryName");
    $stmt->bind_param("i", $categoryId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $subcategories[] = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $postTitle = $_POST['post_title'];
    $categoryId = $_POST['category'];
    $subCategoryId = $_POST['sub_category'];
    $postDetails = $_POST['post_details'];

    $postImage = 'default.jpg';
    if (isset($_FILES['post_image']) && $_FILES['post_image']['error'] == 0) {
        $uploadDir = UPLOAD_DIR;

        $fileName = time() . '_' . basename($_FILES['post_image']['name']);
        $targetPath = $uploadDir . $fileName;

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $fileType = mime_content_type($_FILES['post_image']['tmp_name']);

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES['post_image']['tmp_name'], $targetPath)) {
                $postImage = $fileName;
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO tblposts (PostTitle, CategoryId, SubCategoryId, PostDetails, PostImage) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("siiss", $postTitle, $categoryId, $subCategoryId, $postDetails, $postImage);
    
    if ($stmt->execute()) {
        $success = "تم إضافة الخبر بنجاح";
        header("Location: manage-posts.php?success=" . urlencode($success));
        exit();
    } else {
        $error = "حدث خطأ أثناء إضافة الخبر";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة خبر جديد - نظام إدارة الأخبار</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                <h2>إضافة خبر جديد</h2>
                <div class="user-info">
                    <span>مرحباً, <?php echo $_SESSION['username']; ?></span>
                </div>
            </div>

            <div class="content">
                <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="post_title" class="form-label">عنوان الخبر</label>
                                <input type="text" class="form-control" id="post_title" name="post_title" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="category" class="form-label">التصنيف الرئيسي</label>
                                        <select class="form-select" id="category" name="category" required>
                                            <option value="">اختر التصنيف</option>
                                            <?php foreach ($categories as $category): ?>
                                                <option value="<?php echo $category['id']; ?>"
                                                    <?php echo (isset($_GET['category_id']) && $_GET['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($category['CategoryName']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="sub_category" class="form-label">التصنيف الفرعي</label>
                                        <select class="form-select" id="sub_category" name="sub_category" required>
                                            <option value="">اختر التصنيف الفرعي</option>
                                            <?php foreach ($subcategories as $subcategory): ?>
                                                <option value="<?php echo $subcategory['SubCategoryId']; ?>">
                                                    <?php echo htmlspecialchars($subcategory['SubcategoryName']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <div id="subcategory_loading" class="mt-2" style="display: none;">
                                            <div class="spinner-border spinner-border-sm" role="status">
                                                <span class="visually-hidden">جاري التحميل...</span>
                                            </div>
                                            <span class="ms-2">جاري تحميل التصنيفات الفرعية...</span>
                                        </div>
                                        <div id="subcategory_error" class="text-danger mt-2" style="display: none;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="post_details" class="form-label">تفاصيل الخبر</label>
                                <textarea class="form-control" id="post_details" name="post_details" rows="5" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="post_image" class="form-label">صورة الخبر</label>
                                <input type="file" class="form-control" id="post_image" name="post_image" accept="image/*">
                                <div class="form-text">الصيغ المسموحة: JPG, PNG, GIF. الحد الأقصى: 5MB</div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">حفظ الخبر</button>
                                <a href="dashboard.php" class="btn btn-secondary">تراجع</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#category').change(function() {
                var categoryId = $(this).val();
                var subCategorySelect = $('#sub_category');
                var loadingIndicator = $('#subcategory_loading');
                var errorDisplay = $('#subcategory_error');

                subCategorySelect.empty().append('<option value="">اختر التصنيف الفرعي</option>');

                if (categoryId) {
                    loadingIndicator.show();
                    subCategorySelect.prop('disabled', true);
                    errorDisplay.hide();

                    $.ajax({
                        url: 'get_subcategories.php?category_id=' + categoryId,
                        type: 'GET',
                        success: function(data) {
                            if (data.error) {
                                errorDisplay.text(data.error + ': ' + data.message).show();
                                subCategorySelect.append('<option value="">خطأ في التحميل</option>');
                            } else {
                                if (data.length > 0) {
                                    $.each(data, function(index, subcategory) {
                                        subCategorySelect.append(
                                            '<option value="' + subcategory.SubCategoryId + '">' +
                                            subcategory.SubcategoryName +
                                            '</option>'
                                        );
                                    });
                                } else {
                                    subCategorySelect.append('<option value="">لا توجد تصنيفات فرعية</option>');
                                }
                            }
                        },
                        error: function(xhr, status, error) {
                            errorDisplay.text('حدث خطأ في تحميل التصنيفات الفرعية: ' + error).show();
                            subCategorySelect.append('<option value="">خطأ في التحميل</option>');
                        },
                        complete: function() {
                            loadingIndicator.hide();
                            subCategorySelect.prop('disabled', false);
                        },
                        dataType: 'json'
                    });
                } else {
                    subCategorySelect.append('<option value="">اختر التصنيف الفرعي</option>');
                }
            });

            <?php if (isset($_GET['category_id']) && !empty($_GET['category_id'])): ?>
                $('#category').val(<?php echo $_GET['category_id']; ?>).trigger('change');
            <?php endif; ?>

            $('form').submit(function(e) {
                var categoryId = $('#category').val();
                var subCategoryId = $('#sub_category').val();

                if (!categoryId) {
                    e.preventDefault();
                    alert('يرجى اختيار التصنيف الرئيسي');
                    $('#category').focus();
                    return false;
                }

                if (!subCategoryId) {
                    e.preventDefault();
                    alert('يرجى اختيار التصنيف الفرعي');
                    $('#sub_category').focus();
                    return false;
                }

                if (subCategoryId && $('#sub_category option:selected').text() === 'لا توجد تصنيفات فرعية') {
                    e.preventDefault();
                    alert('لا توجد تصنيفات فرعية متاحة لهذا التصنيف. يرجى اختيار تصنيف رئيسي آخر.');
                    return false;
                }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>