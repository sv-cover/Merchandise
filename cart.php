<?php
require 'include/init.php';
require 'include/cart.php';

function format_options($item)
{
	$options = array();

	foreach ($item->options as $option => $value)
		$options[] = sprintf('<dt>%s</dt><dd>%s</dd>',
			$item->product->options->{$option}->label,
			$item->product->options->{$option}->values->{$value}->label);

	return implode($options);
}

?>
<!DOCTYPE html>
<html>
	<head>
		<title>Cart &mdash; Shit bestellen &mdash; Cover</title>
		<link rel="stylesheet" href="cover.css">
	</head>
	<body>
		<header class="website-header">
			<a href="https://www.svcover.nl/"><img class="logo" src="https://sd.svcover.nl/Logos/vereniging/white/cover_logo_white_small.png"></a>
			<h1><a href="index.php">Cover Merchandise</a></h1>

			<a class="cart" href="cart.php">Cart (<span class="cart-item-count"><?=get_cart_item_count()?> items</span>)</a>
		</header>
		<div class="website-content">
			<div class="cart-contents">
				<table>
					<thead>
						<tr>
							<th>Product</th>
							<th>Price</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach (get_cart() as $item): ?>
						<tr>
							<td>
								<strong class="title"><?=$item->product->title?></strong>
								<dl class="details"><?=format_options($item)?></dl>
							</td>
							<td class="price">&euro;&nbsp;<?=number_format($item->product->price, 2, ',', '.') ?></td>
						</tr>
						<?php endforeach ?>
					</tbody>
					<tfoot>
						<tr>
							<th>Total:</th>
							<th class="price">&euro;&nbsp;<?=number_format(get_cart_price(), 2, ',', '.') ?></th>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
		<footer class="website-footer">
			<p>Questions or remarks? Please contact <a href="mailto:bestuur@svcover.nl">bestuur@svcover.nl</a>.</p>
		</footer>
		<script src="//code.jquery.com/jquery-1.10.2.js"></script>
		<script src="script.js"></script>
	</body>
</html>