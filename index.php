<?php
require 'include/init.php';
require 'include/cart.php';
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Shit bestellen &mdash; Cover</title>
		<link rel="stylesheet" href="cover.css">
	</head>
	<body>
		<header class="website-header">
			<a href="https://www.svcover.nl/"><img class="logo" src="https://sd.svcover.nl/Logos/vereniging/white/cover_logo_white_small.png"></a>
			<h1><a href="index.php">Cover Merchandise</a></h1>

			<a class="cart" href="cart.php">Cart (<span class="cart-item-count" data-format-singular="%d item" data-format-plural="%d items"><?=nsprintf('%d item', '%d items', get_cart_item_count())?></span>)</a>
		</header>
		<div class="website-content">
			<!--
			<div class="breadcrumbs">
				<ul>
					<li><a href="index.php">Products</a></li>
				</ul>
			</div>
			-->
			<section class="product-list">
				<?php foreach (get_products() as $id => $product): ?>
				<section class="product">
					<a href="product.php?product=<?=$id?>"><img src="images/<?=$product->image?>" class="product-image"></a>
					<h3 class="title"><?=$product->title?></h3>
					<p class="description"><?=$product->description?></p>
					<a href="product.php?product=<?=$id?>" class="order-now-link">
						More info
					</a>
				</section>
				<?php endforeach ?>
			</section>
		</div>
		<footer class="website-footer">
			<p>Questions or remarks? Please contact <a href="mailto:bestuur@svcover.nl">bestuur@svcover.nl</a>.</p>
		</footer>
		<script src="//code.jquery.com/jquery-1.10.2.js"></script>
		<script src="script.js"></script>
	</body>
</html>