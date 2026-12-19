<?php
require dirname(__DIR__).'/config/bootstrap.php';
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only'); }
echo "Create initial RIT portal admin\nUsername: "; $username=trim(fgets(STDIN));
echo "Password (minimum 12 characters): "; $password=trim(fgets(STDIN));
if(strlen($password)<12){exit("Password too short.\n");}
$stmt=$pdo->prepare("INSERT INTO admins(username,password_hash,created_at) VALUES(?,?,NOW())");
$stmt->execute([$username,password_hash($password,PASSWORD_DEFAULT)]);
echo "Admin created. Keep credentials secure.\n";
