<?php require 'include/init.php' ?>
<!DOCTYPE html>
<html>
	<head>
		<title>Shit bestellen &mdash; Cover</title>
		<link rel="stylesheet" href="cover.css">
	</head>
	<body>
		<header class="website-header">
			<a href="index.php"><img class="logo" src="images/cover_logo_white.png"></a>
			<h1>Cover Merchandise</h1>

			<a class="cart" href="cart.php">Cart (<span class="cart-item-count">0 items</span>)</a>
		</header>
		<div class="website-content">
			<ul class="product-list">
				<?php foreach (get_products() as $id => $product): ?>
				<li>
					<a href="product.php?product=<?=$id?>">
						<img src="images/<?=$product->image?>">
						<span class="title"><?=$product->title?></span>
					</a>
				</li>
				<?php endforeach ?>
			</ul>
		</div>
		<footer class="website-footer">
			<p>Questions or remarks? Please contact <a href="mailto:bestuur@svcover.nl">bestuur@svcover.nl</a>.</p>
		</footer>
	</body>
</html>