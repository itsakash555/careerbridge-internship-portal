<?php $me=user(); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>CareerBridge</title><link rel="stylesheet" href="/a/assets/css/style.css"></head><body>
<header class="top"><a class="brand" href="/a/index.php"><span class="brand-mark">C</span>CareerBridge</a><nav><a href="/a/index.php">Explore internships</a><?php if($me):?><a href="/a/<?=e($me['role'])?>/index.php">Dashboard</a><a href="/a/logout.php">Logout</a><?php else:?><a href="/a/login.php">Login</a><a class="nav-cta" href="/a/register.php">Get started</a><?php endif;?></nav></header>
<main class="container"><?php if($m=flash()):?><div class="notice"><?=e($m)?></div><?php endif;?>
