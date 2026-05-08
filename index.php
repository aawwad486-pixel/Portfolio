<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// يجب أن يكون session_start في البداية
session_start();

// الأنواع المسموحة
$genres = ["Fiction", "Non-Fiction", "Science", "History", "Biography", "Technology"];
$errors = [];
$submittedData = [];

// تهيئة الكتب داخل الجلسة
if (!isset($_SESSION['books'])) {
    $_SESSION['books'] = [
        ['id' => 1, 'title' => 'The Great Gatsby', 'author' => 'F. Scott Fitzgerald', 'genre' => 'Fiction', 'year' => 1925, 'pages' => 180],
        ['id' => 2, 'title' => 'A Brief History of Time', 'author' => 'Stephen Hawking', 'genre' => 'Science', 'year' => 1988, 'pages' => 256],
        ['id' => 3, 'title' => 'Steve Jobs', 'author' => 'Walter Isaacson', 'genre' => 'Biography', 'year' => 2011, 'pages' => 656],
    ];
}

// معالجة POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars(trim($_POST['title'] ?? ''));
    $author = htmlspecialchars(trim($_POST['author'] ?? ''));
    $genre = $_POST['genre'] ?? '';
    $year = $_POST['year'] ?? '';
    $pages = $_POST['pages'] ?? '';

    $submittedData = [
        'title' => $title,
        'author' => $author,
        'genre' => $genre,
        'year' => $year,
        'pages' => $pages
    ];

    if (empty($title) || strlen($title) < 3 || strlen($title) > 120) {
        $errors['title'] = "العنوان مطلوب (3-120 حرف).";
    }

    if (empty($author) || count(explode(' ', trim($author))) < 2) {
        $errors['author'] = "يجب إدخال اسم المؤلف ثنائياً.";
    }

    if (!in_array($genre, $genres)) {
        $errors['genre'] = "النوع المختار غير صالح.";
    }

    if (empty($year) || !filter_var($year, FILTER_VALIDATE_INT) || $year < 1000 || $year > date("Y")) {
        $errors['year'] = "السنة غير صالحة.";
    }

    if (empty($pages) || !filter_var($pages, FILTER_VALIDATE_INT) || $pages <= 0) {
        $errors['pages'] = "عدد الصفحات يجب أن يكون رقماً موجباً.";
    }

    if (empty($errors)) {
        $maxId = 0;

        foreach ($_SESSION['books'] as $b) {
            if ($b['id'] > $maxId) {
                $maxId = $b['id'];
            }
        }

        $newBook = [
            'id' => $maxId + 1,
            'title' => $title,
            'author' => $author,
            'genre' => $genre,
            'year' => (int)$year,
            'pages' => (int)$pages
        ];

        $_SESSION['books'][] = $newBook;
        $_SESSION['success'] = "تمت إضافة الكتاب بنجاح!";

        header("Location: index.php");
        exit();
    }
}

$books = $_SESSION['books'];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مكتبة الكتب الشخصية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <h1 class="text-center mb-5">📚 نظام إدارة الكتب</h1>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">

        <div class="col-md-4 mb-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">إضافة كتاب جديد</div>

                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">العنوان</label>
                            <input type="text" name="title"
                                   class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>"
                                   value="<?= htmlspecialchars($submittedData['title'] ?? '') ?>">
                            <div class="invalid-feedback"><?= $errors['title'] ?? '' ?></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">المؤلف</label>
                            <input type="text" name="author"
                                   class="form-control <?= isset($errors['author']) ? 'is-invalid' : '' ?>"
                                   value="<?= htmlspecialchars($submittedData['author'] ?? '') ?>">
                            <div class="invalid-feedback"><?= $errors['author'] ?? '' ?></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">النوع</label>
                            <select name="genre"
                                    class="form-select <?= isset($errors['genre']) ? 'is-invalid' : '' ?>">
                                <option value="">اختر النوع...</option>

                                <?php foreach ($genres as $g): ?>
                                    <option value="<?= $g ?>"
                                        <?= (($submittedData['genre'] ?? '') === $g) ? 'selected' : '' ?>>
                                        <?= $g ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <div class="invalid-feedback"><?= $errors['genre'] ?? '' ?></div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">السنة</label>
                                <input type="number" name="year"
                                       class="form-control <?= isset($errors['year']) ? 'is-invalid' : '' ?>"
                                       value="<?= htmlspecialchars($submittedData['year'] ?? '') ?>">
                                <div class="invalid-feedback"><?= $errors['year'] ?? '' ?></div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">الصفحات</label>
                                <input type="number" name="pages"
                                       class="form-control <?= isset($errors['pages']) ? 'is-invalid' : '' ?>"
                                       value="<?= htmlspecialchars($submittedData['pages'] ?? '') ?>">
                                <div class="invalid-feedback"><?= $errors['pages'] ?? '' ?></div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">إضافة للمكتبة</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="table-responsive shadow-sm">
                <table class="table table-striped table-hover table-bordered bg-white">
                    <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>العنوان</th>
                        <th>المؤلف</th>
                        <th>النوع</th>
                        <th>السنة</th>
                        <th>الصفحات</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><?= $book['id'] ?></td>
                            <td><?= htmlspecialchars($book['title']) ?></td>
                            <td><?= htmlspecialchars($book['author']) ?></td>
                            <td><?= htmlspecialchars($book['genre']) ?></td>
                            <td><?= $book['year'] ?></td>
                            <td><?= $book['pages'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>

                </table>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>