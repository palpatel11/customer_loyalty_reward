<?php
require_once __DIR__.'/includes/bootstrap.php'; require_login(); if(current_user()['role']!=='customer') redirect('/admin/index.php');
verify_csrf(); $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $code=strtoupper(trim($_POST['code']??''));
  if(!preg_match('/^[A-Z0-9-]{8,40}$/',$code)) $error='Enter a valid product code.';
  else {
    try {
      $pdo=db(); $pdo->beginTransaction();
      $hash=hash('sha256',$code);
      $s=$pdo->prepare('SELECT id,points,status FROM product_codes WHERE code_hash=? FOR UPDATE'); $s->execute([$hash]); $row=$s->fetch();
      if(!$row || $row['status']!=='unused'){
        $pdo->prepare('INSERT INTO fraud_logs(user_id,code_hint,reason) VALUES(?,?,?)')->execute([current_user()['id'],substr($code,-4),'Invalid, unknown or already used code']);
        $pdo->commit(); $error='This code is invalid or has already been redeemed. No points were added.';
      } else {
        $pdo->prepare("UPDATE product_codes SET status='redeemed', redeemed_by=?, redeemed_at=NOW() WHERE id=? AND status='unused'")->execute([current_user()['id'],$row['id']]);
        if($pdo->lastInsertId()==='-1') throw new RuntimeException('Could not redeem code.');
        $pdo->prepare("INSERT INTO point_transactions(user_id,points,type,description,reference_id) VALUES(?,?,'earn','Product code verified',?)")->execute([current_user()['id'],$row['points'],$row['id']]);
        $pdo->commit(); flash('success','Code verified! '.(int)$row['points'].' points have been added.'); redirect('/dashboard.php');
      }
    } catch(Throwable $ex) { if(db()->inTransaction()) db()->rollBack(); $error='Could not process this code. Please try again or contact support.'; }
  }
}
layout_header('Verify product code'); ?>
<div class="auth-card"><span class="eyebrow">PURCHASE VERIFICATION</span><h1>Enter your product code</h1><p class="muted">Find the unique reward code inside your product box. Each code can be used once only.</p><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<div id="qr-reader" class="qr-reader"></div><button class="btn btn-light" type="button" id="startScanner">Scan QR with camera</button><form method="post" id="codeForm"><?=csrf_field()?><label>Product reward code<input name="code" placeholder="E.G. ABCD-1234-EFGH" required minlength="8" maxlength="40" autocomplete="off"></label><button class="btn full">Verify code & earn points</button></form><p class="muted small-note">Camera scanning requires HTTPS or localhost permission. You can always type the code manually.</p><p class="muted small-note">Never share your unused code publicly. If the code has already been used, contact the factory support team.</p></div>
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script><script>const scanBtn=document.getElementById("startScanner");if(scanBtn){scanBtn.addEventListener("click",()=>{if(!window.Html5Qrcode){alert("QR scanner library could not load. Please enter the code manually.");return;}const scanner=new Html5Qrcode("qr-reader");scanner.start({facingMode:"environment"},{fps:10,qrbox:{width:220,height:220}},text=>{document.querySelector("input[name=code]").value=text.trim();scanner.stop();document.getElementById("codeForm").requestSubmit();},()=>{}).catch(()=>alert("Camera unavailable. Check browser camera permission or enter the code manually."));});}</script><?php layout_footer(); ?>
