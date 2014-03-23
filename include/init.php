<?php

function get_products()
{
	$json = file_get_contents('products.json');

	if (!$json)
		throw new Exception('Could not load products');

	$products = json_decode($json);

	if (!$products)
		throw new Exception('Could not parse product file');

	foreach ($products as $id => $product)
		$product->id = $id;

	return $products;
}

function get_product($id)
{
	$products = get_products();

	return isset($products->$id) ? $products->$id : null;
}

function nsprintf($singular, $plural, $n)
{
	return sprintf($n === 1 ? $singular : $plural, $n);
}