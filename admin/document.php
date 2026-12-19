<?php
require dirname(__DIR__).'/config/bootstrap.php'; require_admin();
$id=(int)($_GET['id']??0);
$st=$pdo->prepare("SELECT d.*,a.application_no FROM documents d JOIN applications a ON a.id=d.application_id WHERE d.id=?"); $st->execute([$id]); $d=$st->fetch();
if(!$d) { http_response_code(404); exit('Document not found'); }
$path=app_config()['app']['upload_dir'].'/'.$d['application_no'].'/'.$d['stored_name'];
if(!is_file($path)) { http_response_code(404); exit('File not found'); }
header('X-Content-Type-Options: nosniff'); header('Content-Type: '.$d['mime_type']); header('Content-Disposition: attachment; filename="'.basename($d['stored_name']).'"'); readfile($path);
