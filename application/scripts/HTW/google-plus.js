$ ('input[name=url]').change( function() {
		$('a[name=url]').text('here');
		$('a[name=url]').attr('href',$(this).val() +'?rel=author');
});