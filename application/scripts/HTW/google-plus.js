$ ('input[name=url]') .change ( function() {
	$('a[name=url]').text('Your Google+ Profile has been added');
	$('a[name=url]').attr('href',$(this).val() +'?rel=author');
});