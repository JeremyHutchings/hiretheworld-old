$link_address = $('a[name=url]');
$input = $('input[name=url]');

$input.change( function() {

	if (($input.val()).match(/^https:\/\/plus.google.com/)) {
		$link_address.text('here');
		$link_address.attr('href',$(this).val() +'?rel=author');
	}
	else
		$link_address.text("");
});