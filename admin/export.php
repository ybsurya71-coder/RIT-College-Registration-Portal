<?php
require dirname(__DIR__).'/config/bootstrap.php'; require_admin();
header('Content-Type: text/csv; charset=utf-8'); header('Content-Disposition: attachment; filename="rit-applications.csv"');
$out=fopen('php://output','w'); fputcsv($out,['Application No','Student','Email','Phone','Category','Programme','Status','Submitted']);
$rows=$pdo->query("SELECT a.application_no,s.full_name,s.email,s.phone,a.admission_category,a.department,a.application_status,a.created_at FROM applications a JOIN students s ON s.id=a.student_id ORDER BY a.created_at DESC");
while($r=$rows->fetch(PDO::FETCH_NUM)) fputcsv($out,$r); fclose($out); exit;
