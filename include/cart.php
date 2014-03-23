<?php

session_start();

function add_to_cart($product_id, array $options)
{
	$product = get_product($product_id);

	if (!$product)
		throw new Exception('Could not find product');

	if (empty($_SESSION['cart']))
		$_SESSION['cart'] = array();

	$errors = array();

	if (isset($product->options))
	{
		foreach ($product->options as $option => $config)
		{
			if (!isset($options[$option]))
				$errors[] = $option;

			if (!in_array($options[$option], array_keys((array) $config->values)))
				$errors[] = $option;

			// Todo: check inter-option restrictions
		}
	}

	if (!empty($errors))
		throw new FormException('Not all options where provided correctly', $errors);

	$_SESSION['cart'][uniqid()] = array(
		'product_id' => $product_id,
		'options' => $options
	);
}

function remove_from_cart($item_id)
{
	unset($_SESSION['cart'][$item_id]);
}

function get_cart()
{
	$cart = array();

	if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart']))
		$_SESSION['cart'] = array();

	foreach ($_SESSION['cart'] as $item_id => $product_config)
	{
		$cart[$item_id] = new stdClass;
		$cart[$item_id]->product = get_product($product_config['product_id']);
		$cart[$item_id]->options = $product_config['options'];
	}

	return $cart;
}

function get_cart_item_count()
{
	return isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
}

function get_cart_price()
{
	$sum = 0;

	foreach (get_cart() as $item)
		$sum += $item->product->price;

	return $sum;
}

function order_cart($personal_details)
{
	$_SESSION['cart'] = array();
}