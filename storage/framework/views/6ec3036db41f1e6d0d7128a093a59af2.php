<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MyBlog</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #fff5f8;
            font-family: 'Quicksand', sans-serif;
            color: #444;
        }

        .navbar {
            background-color: white;
            border-bottom: 1px solid #f3dce5;
        }

        .navbar-brand {
            color: #d96b94;
            font-weight: 700;
        }

        .navbar-brand:hover {
            color: #c65380;
        }

        .nav-link {
            color: #777;
            font-weight: 600;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #d96b94;
        }

        .page-container {
            background-color: white;
            padding: 30px;
            margin-top: 35px;
            margin-bottom: 35px;
            border: 1px solid #f5e3ea;
            border-radius: 10px;
        }

        h2 {
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 25px;
            color: #444;
        }

        .form-label {
            font-weight: 600;
        }

        .form-control,
        .form-select {
            border-color: #eadde2;
            border-radius: 6px;
            padding: 10px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #e49ab6;
            box-shadow: 0 0 0 0.2rem rgba(217, 107, 148, 0.15);
        }

        .btn-pink {
            background-color: #d96b94;
            border-color: #d96b94;
            color: white;
            font-weight: 600;
            padding: 9px 18px;
        }

        .btn-pink:hover {
            background-color: #c65380;
            border-color: #c65380;
            color: white;
        }

        .table thead th {
            background-color: #fce8f0;
            color: #bd5c82;
            font-weight: 700;
            border-bottom: none;
        }

        .table td {
            padding: 13px;
            vertical-align: middle;
        }

        .pink-badge {
            background-color: #fce8f0;
            color: #bd5c82;
            padding: 6px 10px;
            border-radius: 20px;
            font-weight: 600;
        }

        .alert-success {
            background-color: #d1e7dd;
            color: #0f5132;
            border-color: #badbcc;
        }
    </style>
</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <a class="navbar-brand" href="/users">MyBlog</a>

            <div class="navbar-nav ms-auto">

                <a class="nav-link <?php echo e(request()->is('users') ? 'active' : ''); ?>" href="/users">
                    Users
                </a>

                <a class="nav-link <?php echo e(request()->is('blogs') ? 'active' : ''); ?>" href="/blogs">
                    Blogs
                </a>

                <a class="nav-link <?php echo e(request()->is('blogs/create') ? 'active' : ''); ?>" href="/blogs/create">
                    New blog
                </a>

            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="container">
        <div class="page-container">

            <?php echo $__env->yieldContent('content'); ?>

        </div>
    </div>

</body>
</html>
<?php /**PATH C:\webdev\MyBlog\resources\views/layouts/pink-layout.blade.php ENDPATH**/ ?>