/* Product page */
var popup = $('<div class="popup">').appendTo('body');

var popupBackdrop = $('<div class="popup-backdrop">').appendTo(popup);

var popupWindow = $('<div class="popup-window">').appendTo(popup);

var popupLoading = $('<div class="popup-loading-message">Loading product details</div>').appendTo(popupWindow);

var popupContent = $('<div class="popup-content">').appendTo(popupWindow);

var popupCloseButton = $('<a href="#" class="close">&times;</a>').appendTo(popupWindow);

popup.find('.popup-backdrop, .close').click(function(e) {
	popup.removeClass('visible');
	e.preventDefault();
});

function showPopup(href, contentName)
{
	popupLoading.text('Loading ' + contentName + '…');

	popup.removeClass('loading loaded').addClass('visible');

	var showLoadingTimer = setTimeout(function() {
		popup.addClass('loading');
	}, 200);

	popupContent.html('').load(href, function() {
		clearTimeout(showLoadingTimer);
		popup.removeClass('loading').addClass('loaded');
	});
}

function hidePopup()
{
	popup.removeClass('visible');
}

function updateCartItemCount(itemCount)
{
	$('.cart-item-count').each(function() {
		$(this).text($(this).data(itemCount == 1 ? 'format-singular' : 'format-plural').replace('%d', itemCount));
	});
}

function formatMoney(price)
{
	return Math.floor(price) + ',' + ('00' + Math.floor((price - Math.floor(price)) * 100)).substr(-2);
}

$(document).on('click', "a[href^='product.php']", function(e) {
	var productName = $(this).closest('.product').find('.title').text();
	showPopup(this.href + ' .product-details', productName);
	e.preventDefault();
});

$(document).on('click', "a[href^='cart.php']", function(e) {
	showPopup(this.href + ' .cart-contents', 'cart');
	e.preventDefault();
})

$(document).keyup(function(e) {
	if (e.keyCode == 27 && popup.hasClass('visible')) {
		e.preventDefault();
		hidePopup();
	}
});

/* Order page and popup */

$(document).on('submit', 'form.add-to-cart-form', function(e) {
	var form = $(this);
	e.preventDefault();
	$.post('cart-api.php', form.serialize(), function(response) {
		if (response.error)
			alert(response.message);
		else {
			updateCartItemCount(response.cart_item_count);
			$('<span class="added-to-cart-message">Added! <a href="index.php">Continue shopping</a> or <a href="cart.php">check out</a>.</span>')
				.find("a[href='index.php']").click(function(e) {
					e.preventDefault();
					hidePopup();
				}).end()
				.insertAfter(form.find('button[type=submit]'));
		}
	});
});

$(document).on('click', 'form.remove-item-form button.remove-button', function(e) {
	e.preventDefault();

	var itemId = $(this).val();

	$.post('cart-api.php',
		{
			'action': 'remove',
			'item': itemId
		},
		function(response) {
			if (response.error)
				alert(response.error);
			else {
				// Update items in cart counts on all pages
				updateCartItemCount(response.cart_item_count);

				// Update the total sum in the footer of the table with the order
				$('.cart-contents table > tfoot > tr > th.price').html('&euro;&nbsp;' + formatMoney(response.cart_price));

				// Show or hide the order form if there are any items in the order left
				$('.cart-contents .order-form').toggleClass('hidden', response.cart_item_count == 0);

				// Remove the removed item from the order list
				$('#item-' + itemId).remove();
			}
		});
});