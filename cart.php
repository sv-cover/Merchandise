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

			<a class="cart" href="cart.php">Cart (<span class="cart-item-count" data-format-singular="%d item" data-format-plural="%d items"><?=nsprintf('%d item', '%d items', get_cart_item_count())?></span>)</a>
		</header>
		<div class="website-content">
			<div class="cart-contents">
				<form method="post" action="cart-api.php" class="remove-item-form">
					<input type="hidden" name="action" value="remove">
					<table>
						<thead>
							<tr>
								<th>Product</th>
								<th>Price</th>
								<th></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach (get_cart() as $item_id => $item): ?>
							<tr id="item-<?=$item_id?>">
								<td>
									<strong class="title"><?=$item->product->title?></strong>
									<dl class="details"><?=format_options($item)?></dl>
								</td>
								<td class="price">&euro;&nbsp;<?=number_format($item->product->price, 2, ',', '.') ?></td>
								<td class="actions"><button type="submit" name="item" value="<?=$item_id?>" class="remove-button">Remove</button></td>
							</tr>
							<?php endforeach ?>
						</tbody>
						<tfoot>
							<tr>
								<th>Total:</th>
								<th class="price">&euro;&nbsp;<?=number_format(get_cart_price(), 2, ',', '.') ?></th>
								<th></th>
							</tr>
						</tfoot>
					</table>
				</form>
			
				<form method="post" action="cart-api.php" class="vertical-form order-form <? if (get_cart_item_count() == 0): ?>hidden<? endif ?>">
					<h2>Order <span class="cart-item-count" data-format-singular="this item" data-format-plural="these %d items"><?=nsprintf('this item', 'these %d items', get_cart_item_count())?></span></h2>
					
					<input type="hidden" name="action" value="order">

					<label for="order-name">Name:</label>
					<input type="text" name="name" id="order-name" placeholder="Your full name">

					<label for="order-address">Address:</label>
					<input type="text" name="address" id="order-address" placeholder="Address and house number">

					<label for="order-place">Place of residence:</label>
					<input type="text" name="place" id="order-place" placeholder="e.g. Groningen">

					<label for="order-postal-code">Postal code:</label>
					<input type="text" name="postal_code" id="order-postal-code" placeholder="e.g. 9700AB">

					<label for="order-email-address">Email address:</label>
					<input type="text" name="email_address" id="order-email-address" placeholder="Your email address">

					<label for="order-bank-account">IBAN account number:</label>
					<input type="text" name="bank_account" id="order-bank-account" placeholder="Your IBAN number, probably starting with NL">

					<input type="checkbox" name="agree" value="yes" id="order-agree">
					<label for="order-agree">I allow Cover (ID: NL48ZZZ400267070000) to deduct the amount mentioned above from my bank account.</label>

					<label for="order-remarks">Additional remarks:</label>
					<textarea name="remarks" id="order-remarks" placeholder=""></textarea>

					<button type="submit">Order my shit</button>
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