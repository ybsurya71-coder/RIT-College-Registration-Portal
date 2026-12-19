<?php
require __DIR__.'/config/bootstrap.php';
$pageTitle='Student Registration';
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $required=['full_name','dob','gender','email','phone','address','country','city','state','pincode','password','password_confirm','qualification','institution','board','percentage','passing_year','admission_category','department'];
 foreach($required as $field) if(trim($_POST[$field]??'')==='') $errors[]='Please complete all required fields.';
 $email=filter_var($_POST['email']??'', FILTER_VALIDATE_EMAIL);
 if(!$email) $errors[]='Enter a valid email address.';
 if(!preg_match('/^[0-9]{10}$/', preg_replace('/\D/','',$_POST['phone']??''))) $errors[]='Enter a valid 10-digit mobile number.';
 if(strlen($_POST['password']??'') < 10) $errors[]='Password must be at least 10 characters.';
 if(($_POST['password']??'') !== ($_POST['password_confirm']??'')) $errors[]='Passwords do not match.';
 if(!isset($_POST['terms'])) $errors[]='Please accept the declaration.';
 $category=$_POST['admission_category']??'';
 if(!in_array($category,['UG','PG','Lateral Entry'],true)) $errors[]='Select a valid admission category.';
 $allowed=['application/pdf','image/jpeg','image/png'];
 $uploads=[];
 foreach(['photo'=>'Passport photo','marks_card'=>'Marks card','transfer_certificate'=>'Transfer certificate'] as $key=>$label){
   if(isset($_FILES[$key]) && $_FILES[$key]['error']!==UPLOAD_ERR_NO_FILE){
     $f=$_FILES[$key];
     if($f['error']!==UPLOAD_ERR_OK || $f['size']>app_config()['app']['max_upload_bytes']) {$errors[]="$label must be under 5 MB."; continue;}
     $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
     if(!in_array($mime,$allowed,true)) {$errors[]="$label must be PDF, JPG or PNG."; continue;}
     $uploads[$key]=[$f['tmp_name'],$mime];
   } elseif($key!=='transfer_certificate') $errors[]="$label is required.";
 }
 if(!$errors){
   $pdo->beginTransaction();
   try{
     $stmt=$pdo->prepare("INSERT INTO students(full_name,dob,gender,email,phone,address,city,state,pincode,password_hash,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,NOW())");
     $stmt->execute([trim($_POST['full_name']),$_POST['dob'],$_POST['gender'],$email,preg_replace('/\D/','',$_POST['phone']),trim($_POST['address']).', '.trim($_POST['country']),trim($_POST['city']),trim($_POST['state']),trim($_POST['pincode']),password_hash($_POST['password'], PASSWORD_DEFAULT)]);
     $studentId=(int)$pdo->lastInsertId();
     $appNo='RIT'.date('Y').'-'.str_pad((string)$studentId,6,'0',STR_PAD_LEFT);
     $stmt=$pdo->prepare("INSERT INTO applications(student_id,application_no,qualification,institution,board,percentage,passing_year,admission_category,department,course_status,application_status,created_at) VALUES(?,?,?,?,?,?,?,?,?,'Pending','Submitted',NOW())");
     $stmt->execute([$studentId,$appNo,$_POST['qualification'],$_POST['institution'],$_POST['board'],$_POST['percentage'],(int)$_POST['passing_year'],$category,$_POST['department']]);
     $appId=(int)$pdo->lastInsertId();
     $uploadDir=app_config()['app']['upload_dir'].'/'.$appNo;
     if(!is_dir($uploadDir) && !mkdir($uploadDir,0750,true)) throw new RuntimeException('Could not create upload directory.');
     foreach($uploads as $key=>$data){
       [$tmp,$mime]=$data; $ext=match($mime){'application/pdf'=>'pdf','image/jpeg'=>'jpg','image/png'=>'png'};
       $name=$key.'.'.$ext; if(!move_uploaded_file($tmp,$uploadDir.'/'.$name)) throw new RuntimeException('Could not save uploaded document.');
       $stmt=$pdo->prepare("INSERT INTO documents(application_id,document_type,stored_name,mime_type) VALUES(?,?,?,?)");
       $stmt->execute([$appId,$key,$name,$mime]);
     }
     $stmt=$pdo->prepare("INSERT INTO notifications(student_id,message,created_at) VALUES(?,?,NOW())");
     $stmt->execute([$studentId,"Your application $appNo has been submitted successfully."]);
     $pdo->commit();
     $_SESSION['last_application']=$appNo;
     header('Location: submitted.php'); exit;
   }catch(Throwable $e){$pdo->rollBack(); $errors[]='Unable to save the application. Please check the database and upload permissions.';}
 }
}
?>
<?php require __DIR__.'/includes/header.php'; ?>
<main class="page-hero"><div class="container py-5"><div class="eyebrow">ONLINE ADMISSIONS</div><h1 class="page-title">Your journey <em>begins here.</em></h1><p class="lead-copy max-copy">Complete the application carefully. Fields marked * are required. This academic portal demo does not confirm admission or seat availability.</p>
<?php if($errors): ?><div class="alert alert-danger mt-4"><ul class="mb-0"><?php foreach(array_unique($errors) as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="application-form mt-4" id="applicationForm"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div class="form-progress"><div class="progress-track"><span id="progressBar"></span></div><div class="d-flex justify-content-between small text-secondary mt-2"><span id="stepLabel">Step 1 of 4 · Personal details</span><span id="progressPct">25%</span></div></div>
<section class="form-step active"><h3>01 · Personal details</h3><div class="row g-3">
<?php foreach(['full_name'=>'Full name *','dob'=>'Date of birth *','email'=>'Email address *','phone'=>'Mobile number *','address'=>'Address *'] as $name=>$label): ?><div class="col-md-6"><label class="form-label"><?= e($label) ?></label><input class="form-control" name="<?= e($name) ?>" <?= $name==='dob'?'type="date"':($name==='email'?'type="email"':'type="text') ?> required value="<?= e($_POST[$name]??'') ?>"></div><?php endforeach; ?>
<div class="col-md-6"><label class="form-label">Country *</label><select class="form-select" name="country" id="countryField" required><option value="">Select country</option><?php foreach(['India','United States','United Kingdom','Canada','Australia','United Arab Emirates','Singapore','Other'] as $v): ?><option <?= (($_POST['country']??'India')===$v?'selected':'') ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label">State / Province *</label><input class="form-control" name="state" id="stateField" list="stateSuggestions" autocomplete="off" required value="<?= e($_POST['state']??'') ?>"><datalist id="stateSuggestions"></datalist></div>
<div class="col-md-6"><label class="form-label">City *</label><input class="form-control" name="city" id="cityField" list="citySuggestions" autocomplete="off" required value="<?= e($_POST['city']??'') ?>"><datalist id="citySuggestions"></datalist></div>
<div class="col-md-6"><label class="form-label">PIN / Postal code *</label><input class="form-control" name="pincode" required value="<?= e($_POST['pincode']??'') ?>"></div>
<div class="col-md-6"><label class="form-label">Create password *</label><input class="form-control" type="password" name="password" minlength="10" required autocomplete="new-password"></div><div class="col-md-6"><label class="form-label">Confirm password *</label><input class="form-control" type="password" name="password_confirm" minlength="10" required autocomplete="new-password"></div><div class="col-md-6"><label class="form-label">Gender *</label><select class="form-select" name="gender" required><option value="">Select</option><?php foreach(['Female','Male','Non-binary','Prefer not to say'] as $v): ?><option <?= (($_POST['gender']??'')===$v?'selected':'') ?>><?= e($v) ?></option><?php endforeach; ?></select></div></div></section>
<section class="form-step"><h3>02 · Academic details</h3><div class="row g-3">
<div class="col-md-6"><label class="form-label">Previous qualification *</label><select class="form-select" name="qualification" required><option value="">Choose</option><?php foreach(['10+2 / PUC','Diploma','Bachelor’s Degree','Other'] as $v): ?><option><?= e($v) ?></option><?php endforeach; ?></select></div>
<datalist id="collegeSuggestions"></datalist><?php foreach(['institution'=>'Previous institution / college *','board'=>'Board / University *','percentage'=>'Percentage / CGPA *','passing_year'=>'Passing year *'] as $name=>$label): ?><div class="col-md-6"><label class="form-label"><?= e($label) ?></label><input class="form-control" name="<?= e($name) ?>" <?= $name==='institution'?'id="institutionField" list="collegeSuggestions" autocomplete="off"': '' ?> <?= $name==='passing_year'?'type="number" min="1980" max="'.date('Y').'"':'type="text"' ?> required></div><?php endforeach; ?></div></section>
<section class="form-step"><h3>03 · Course selection</h3><div class="row g-3"><div class="col-md-6"><label class="form-label">Admission category *</label><select class="form-select" name="admission_category" id="category" required><option value="">Select category</option><option value="UG">Undergraduate (UG)</option><option value="PG">Postgraduate (PG)</option><option value="Lateral Entry">Lateral Entry</option></select></div><div class="col-md-6"><label class="form-label">Department / programme *</label><select class="form-select" name="department" required><option value="">Select programme</option><?php foreach(['Computer Science and Engineering','Computer Science and Engineering (AI & ML)','Artificial Intelligence and Data Science','Information Science and Engineering','Electronics and Communication Engineering','Electronics and Communication Engineering (VLSI)','Civil Engineering','Electrical and Electronics Engineering','Mechanical Engineering','Computer Science and Engineering (Cybersecurity)','Master of Business Administration (MBA)','M.Tech in Computer Science and Engineering'] as $v): ?><option><?= e($v) ?></option><?php endforeach; ?></select></div><div class="col-md-6 d-none" id="usnWrap"><label class="form-label">Existing USN (if applicable)</label><input class="form-control" name="usn" id="usn"></div><div class="col-12"><p class="form-hint">USN is not requested for UG or Lateral Entry applicants. Confirm programme availability and eligibility with RIT.</p></div></div></section>
<section class="form-step"><h3>04 · Documents & declaration</h3><div class="row g-3"><?php foreach(['photo'=>'Passport-size photograph *','marks_card'=>'Previous marks card *','transfer_certificate'=>'Transfer certificate (if available)'] as $name=>$label): ?><div class="col-md-6"><label class="form-label"><?= e($label) ?></label><input class="form-control" type="file" name="<?= e($name) ?>" accept=".pdf,.jpg,.jpeg,.png" <?= $name!=='transfer_certificate'?'required':'' ?>></div><?php endforeach; ?><div class="col-12"><label class="form-check mt-3"><input class="form-check-input" type="checkbox" name="terms" required><span class="form-check-label">I confirm that the information provided is accurate and agree to the application declaration.</span></label></div></div></section>
<div class="d-flex justify-content-between mt-4"><button type="button" class="btn btn-outline-secondary" id="prevStep" disabled>← Back</button><button type="button" class="btn btn-dark-brown" id="nextStep">Continue →</button><button type="submit" class="btn btn-dark-brown d-none" id="submitForm">Submit application ↗</button></div>
</form></div></main><?php require __DIR__.'/includes/footer.php'; ?>
