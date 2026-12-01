<?php
require_once __DIR__.'/includes/bootstrap.php';
if(current_user()) redirect('/dashboard.php');
verify_csrf();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $phone=trim($_POST['phone']??''); $pass=$_POST['password']??'';
  if($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<8) $error='Enter a name, valid email and password with at least 8 characters.';
  else {
    try {
      $s=db()->prepare("INSERT INTO users(name,email,phone,password_hash,role) VALUES(?,?,?,?, 'customer')");
      $s->execute([$name,$email,$phone,password_hash($pass,PASSWORD_DEFAULT)]);
      flash('success','Account created. Please sign in.'); redirect('/login.php');
    } catch(PDOException $ex) { $error='That email address may already be registered.'; }
  }
}
layout_header('Create account'); ?>
<div class="auth-card"><span class="eyebrow">GET STARTED</span><h1>Create your account</h1><p class="muted">Join and start collecting points on eligible purchases.</p><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<form method="post"><?=csrf_field()?><label>Full name<input name="name" required maxlength="100" value="<?=e($_POST['name']??'')?>"></label><label>Email address<input type="email" name="email" required value="<?=e($_POST['email']??'')?>"></label><label>Phone (optional)<input name="phone" maxlength="25"></label><label>Password<input type="password" name="password" minlength="8" required></label><button class="btn full">Create account</button></form><p class="muted center">Already registered? <a href="<?=BASE_URL?>/login.php">Sign in</a></p></div>
<?php layout_footer(); ?>
