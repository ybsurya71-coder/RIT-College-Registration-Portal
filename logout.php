<?php require __DIR__.'/config/bootstrap.php'; unset($_SESSION['student_id'],$_SESSION['admin_id']); session_regenerate_id(true); header('Location: index.php'); exit; ?>
