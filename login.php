<?php
require_once __DIR__.'/includes/bootstrap.php';
if(current_user()) redirect('/dashboard.php');
verify_csrf(); $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=strtolower(trim($_POST['email']??'')); $pass=$_POST['password']??'';
  $s=db()->prepare('SELECT id,name,email,password_hash,role,is_active FROM users WHERE email=? LIMIT 1'); $s->execute([$email]); $u=$s->fetch();
  if($u && (int)$u['is_active']===1 && password_verify($pass,$u['password_hash'])){
    session_regenerate_id(true); $_SESSION['user']=['id'=>(int)$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];
    redirect('/dashboard.php');
  } $error='Invalid login details or inactive account.';
}
layout_header('Sign in'); ?>
<div class="auth-card"><span class="eyebrow">WELCOME BACK</span><h1>Sign in</h1><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<form method="post"><?=csrf_field()?><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button class="btn full">Sign in</button></form><p class="muted center">New customer? <a href="<?=BASE_URL?>/register.php">Create an account</a></p></div>
<?php layout_footer(); ?>
