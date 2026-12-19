<?php $pageTitle = $pageTitle ?? 'Admissions'; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | Rajeev Institute of Technology</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head><body>
<nav class="navbar navbar-expand-lg navbar-light site-nav sticky-top">
<div class="container"><a class="navbar-brand d-flex align-items-center gap-2" href="index.php"><span class="brand-mark" aria-label="RIT emblem">⚙<b>RIT</b></span><span><strong>RAJEEV INSTITUTE</strong><small class="d-block">OF TECHNOLOGY · HASSAN</small></span></a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="mainNav"><ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
<li class="nav-item"><a class="nav-link" href="index.php#about">About</a></li><li class="nav-item"><a class="nav-link" href="courses.php">Departments</a></li><li class="nav-item"><a class="nav-link" href="courses.php">Courses</a></li><li class="nav-item"><a class="nav-link" href="index.php#admissions">Admissions</a></li><li class="nav-item"><a class="nav-link" href="index.php#contact">Contact</a></li>
<li class="nav-item"><a class="nav-link" href="login.php">Student Login</a></li><li class="nav-item"><a class="btn btn-dark-brown btn-sm px-4" href="register.php">Apply Now <span>↗</span></a></li>
</ul></div></div></nav>
<?php if ($f = get_flash()): ?><div class="container mt-3"><div class="alert alert-<?= e($f[0]) ?>"><?= e($f[1]) ?></div></div><?php endif; ?>
