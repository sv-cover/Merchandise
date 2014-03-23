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
	$('.cart-item-count').text(itemCount + ' ' + (itemCount === 1 ? 'item' : 'items'));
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
	e.preventDefault();
	$.post('cart-api.php', $(this).serialize(), function(response) {
		if (response.error)
			alert(response.message);
		else {
			console.log(response);
			hidePopup();
			updateCartItemCount(response.cart_item_count);
		}
	});
});