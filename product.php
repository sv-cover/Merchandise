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
		<title><?=$product->title ?> &mdash; Coversale</title>
	</head>
	<body>
		<a href="cart.php">Cart (<span class="cart-item-count">0</span>)</a>

		<div class="product-details">
			<img src="images/<?=$product->image?>">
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

	</body>
</html>