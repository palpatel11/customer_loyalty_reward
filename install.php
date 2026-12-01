<?php
require_once __DIR__.'/includes/bootstrap.php';
$message='';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 try {
  $pdo=db();
  $email=strtolower(trim($_POST['email']));$password=$_POST['password'];
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<12)throw new RuntimeException('Use a valid email and an admin password of at least 12 characters.');
  $s=$pdo->prepare("INSERT INTO users(name,email,password_hash,role) VALUES('Factory Administrator',?,?,'admin')");
  $s->execute([$email,password_hash($password,PASSWORD_DEFAULT)]);
  $message='Admin account created. Delete install.php now, then sign in.';
 }catch(Throwable $e){$error='Could not create admin. Check that schema.sql has been imported and the email is not already used.';}
}
layout_header('Initial setup');?><div class="auth-card"><span class="eyebrow">ONE-TIME SETUP</span><h1>Create factory admin</h1><p class="muted">Run this once after importing database/schema.sql. Remove install.php after setup.</p><?php if($message):?><div class="alert success"><?=e($message)?></div><?php endif;?><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post"><?=csrf_field()?><label>Admin email<input type="email" name="email" required></label><label>Strong password (12+ characters)<input type="password" name="password" minlength="12" required></label><button class="btn full">Create admin account</button></form></div><?php layout_footer();?>
