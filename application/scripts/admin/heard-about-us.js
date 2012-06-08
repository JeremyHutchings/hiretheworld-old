$(function()
{
	$('select[name="role"]').change(function (ev) {
		switch($(this).val())
		{
			case 'freelancer':
				$('tr.freelancer').show();
				$('tr.employer').hide();
				break;
			case 'employer':
				$('tr.freelancer').hide();
				$('tr.employer').show();
				break;
			default:
				$('tr.freelancer').show();
				$('tr.employer').show();
				break;
		}
	});
});