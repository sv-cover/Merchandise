<?php
require 'include/init.php';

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
			<a href="index.php"><img class="logo" src="images/cover_logo_white.png"></a>
			<h1>Cover Merchandise</h1>

			<a class="cart" href="cart.php">Cart (<span class="cart-item-count">0 items</span>)</a>
		</header>
		<div class="website-content">
			<div class="product-details">
				<img class="picture" src="images/<?=$product->image?>">
				<h2 class="title"><?=$product->title ?></h2>
				<p class="description"><?=$product->description?></p>
				<p class="price">Price: &euro; <?=number_format($product->price, 2, ',', '.') ?></p>
				<dl class="details">
					<?php foreach ($product->details as $key => $value): ?>
					<dt><?= htmlspecialchars($key) ?></dt>
					<dd><?= htmlspecialchars($value) ?></dd>
					<?php endforeach ?>
				</dl>
				<form method="post" action="cart.php">
					<input type="hidden" name="action" value="add">
					<input type="hidden" name="product" value="<?=$product->id?>">
					<?php if (!empty($product->options)): ?>
						<?php foreach ($product->options as $name => $config): ?>
							<fieldset>
								<legend><?=$config->label?></legend>
								<?php foreach ($config->values as $value => $option): ?>
									<label for="<?=$name?>-<?=$value?>"><?=$option->label?></label>
									<input type="radio" id="<?=$name?>-<?=$value?>" name="options[<?=$name?>]" value="<?=$value?>">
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
	</body>
</html>