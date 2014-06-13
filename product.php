<?php
require 'include/init.php';
require 'include/cart.php';


if (!($product = get_product($_GET['product'])))
{
	header('Status: 404 Not Found');
	die('Product not found');
}

?>
<!DOCTYPE html>
<html>
	<head>
		<title><?=$product->title ?> &mdash; Shit bestellen &mdash; Cover</title>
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
					<li><a href="product.php?product=<?=urlencode($product->id)?>"><?=htmlspecialchars($product->title)?></a></li>
				</ul>
			</div>
			-->
			<div class="product-details">
				<img class="picture" src="images/<?=$product->image?>">
				<h2 class="title"><?=$product->title ?></h2>
				<p class="description"><?=$product->description?></p>
				<p class="price">Price: &euro;&nbsp;<?=number_format($product->price, 2, ',', '.') ?></p>
				<dl class="details">
					<?php foreach ($product->details as $key => $value): ?>
					<dt><?= htmlspecialchars($key) ?></dt>
					<dd><?= htmlspecialchars($value) ?></dd>
					<?php endforeach ?>
				</dl>
				<form method="post" action="cart.php" class="add-to-cart-form">
					<input type="hidden" name="action" value="add">
					<input type="hidden" name="product" value="<?=$product->id?>">
					<?php if (!empty($product->options)): ?>
						<?php foreach ($product->options as $name => $config): ?>
							<fieldset>
								<legend><?=$config->label?></legend>
								<?php foreach ($config->values as $value => $option): ?>
									<span>
										<input type="radio" id="<?=$name?>-<?=$value?>" name="options[<?=$name?>]" value="<?=$value?>"<?=isset($option->restrictions)? sprintf(' data-restrictions="%s"', htmlspecialchars(json_encode($option->restrictions), ENT_QUOTES)) : ''?>>
										<label for="<?=$name?>-<?=$value?>"><?=$option->label?></label>
									</span>
								<?php endforeach ?>
							</fieldset>
						<?php endforeach ?>
					<?php endif ?>
					<button type="submit">Add to cart</button>
				</form>
			</div>
		</div>
		<footer class="website-footer">
			<p>Questions or remarks? Please contact <a href="mailto:bestuur@svcover.nl">bestuur@svcover.nl</a>.</p>
		</footer>
		<script src="//code.jquery.com/jquery-1.10.2.js"></script>
		<script src="script.js"></script>
	</body>
</html>
