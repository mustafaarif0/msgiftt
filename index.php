<?php
require_once __DIR__.'/app.php';
$products = db()->query("SELECT * FROM products WHERE active=1 ORDER BY created_at DESC")->fetchAll();
$cartCount = array_sum($_SESSION['cart'] ?? []);
?><!doctype html><html lang="en"><head><?php include 'partials/head.php'; ?></head><body>
<?php include 'partials/header.php'; ?>
<main>
<section class="hero"><div class="hero-copy"><span class="eyebrow">MAKE EVERY MOMENT MEMORABLE</span><h1>Gifts that say<br><em>you matter.</em></h1><p>Thoughtful surprises for birthdays, celebrations and all the little moments in between.</p><a class="btn" href="#shop">Explore gifts <span>→</span></a></div><div class="hero-art"><div class="gift-box"><span>MS</span></div><div class="spark s1">✦</div><div class="spark s2">✧</div><div class="hero-note">A little joy,<br>beautifully wrapped.</div></div></section>
<section class="section" id="shop"><div class="section-top"><div><span class="eyebrow">THE COLLECTION</span><h2>Find their happy.</h2></div><p>Handpicked gifts for the people<br>who make life special.</p></div>
<div class="products"><?php foreach($products as $p): ?><article class="product"><a class="product-img" href="product.php?id=<?=$p['id']?>"><?php if($p['image']): ?><img src="<?=h($p['image'])?>" alt="<?=h($p['name'])?>"><?php else: ?><div class="placeholder">MS <small>GIFTS</small></div><?php endif; ?></a><div class="product-meta"><div><h3><?=h($p['name'])?></h3><p><?=h($p['description'])?></p></div><strong>Rs <?=number_format((float)$p['price'])?></strong></div><form method="post" action="cart.php"><input type="hidden" name="csrf" value="<?=csrf()?>"><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?=$p['id']?>"><button class="add-btn">Add to bag +</button></form></article><?php endforeach; if(!$products): ?><p class="empty">Our collection is being prepared. Please check back soon.</p><?php endif; ?></div></section>
<section class="promise"><span>✦</span><h2>Good things come in thoughtful packages.</h2><p>Choose a gift. Leave the smiling to us.</p></section>
</main><?php include 'partials/footer.php'; ?></body></html>