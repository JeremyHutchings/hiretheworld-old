$link_address = $('a[name=url]');
$input = $('input[name=url]');

$input.change( function() {

	if (($input.val()).match(/^https:\/\/plus.google.com\/[0-9]/)) {
		$input.removeClass('notok');
		$input.addClass('ok');
		$link_address.text('here');
		$link_address.attr('href',$(this).val() +'?rel=author');
	}
	else if ($input.val() === "") {
		$input.removeClass('ok');
		$input.removeClass('notok');
		$link_address.text("");
	}
	else {
		$input.removeClass('ok');
		$input.addClass('notok');
		$link_address.text("");
	}
});