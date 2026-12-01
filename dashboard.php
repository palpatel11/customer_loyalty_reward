<?php
require_once __DIR__.'/includes/bootstrap.php'; require_login(); $u=current_user();
if($u['role']==='admin') redirect('/admin/index.php');
$balance=points_balance((int)$u['id']);
$s=db()->prepare('SELECT * FROM point_transactions WHERE user_id=? ORDER BY created_at DESC LIMIT 8'); $s->execute([$u['id']]); $tx=$s->fetchAll();
layout_header('Your dashboard'); ?>
<div class="page-head"><div><span class="eyebrow">CUSTOMER WALLET</span><h1>Hello, <?=e($u['name'])?> 👋</h1><p class="muted">Your purchases, points and rewards in one place.</p></div><a class="btn" href="<?=BASE_URL?>/redeem-code.php">＋ Add product code</a></div>
<div class="stats"><div class="stat"><span>Available points</span><strong><?=number_format($balance)?></strong><small>Current wallet balance</small></div><div class="stat"><span>Account</span><strong class="small-value">Active</strong><small><?=e($u['email'])?></small></div><div class="stat"><span>Next step</span><strong class="small-value">Redeem</strong><small>Explore available rewards</small></div></div>
<div class="panel"><div class="panel-title"><h2>Recent activity</h2><a href="<?=BASE_URL?>/history.php">View all</a></div><?php if(!$tx):?><p class="empty">No activity yet. Enter a product code to earn your first points.</p><?php else:?><div class="table-wrap"><table><tr><th>Activity</th><th>Details</th><th>Points</th><th>Date</th></tr><?php foreach($tx as $t):?><tr><td><?=e(ucwords(str_replace('_',' ',$t['type'])))?></td><td><?=e($t['description'])?></td><td class="<?=$t['points']>=0?'positive':'negative'?>"><?=$t['points']>0?'+':''?><?=number_format((int)$t['points'])?></td><td><?=e($t['created_at'])?></td></tr><?php endforeach;?></table></div><?php endif;?></div>
<?php layout_footer(); ?>
