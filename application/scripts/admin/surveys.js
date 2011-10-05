$(function()
{
  $('select[name="year"],select[name="month"]').change(function(ev)
  {
    $('input[name="all"]').attr('checked','');
  }); 

  $('input[name="export-clients"]').click(function(ev)
	{
		ev.preventDefault();
		if( $('form#excel-clients-form').children().length > 1 )
		{
			$('form#excel-clients-form').children().not(this).remove();
		}
		if( $('input[name="all"]:checked').length == 1 )
		{
			var $all = $('<input type="hidden" name="all" value="1" />');
			$(this).before($all);
		}
		var $month = $('<input type="hidden" name="month" value="'+$('select[name="month"]').val()+'" />');
		$(this).before($month);
		var $year = $('<input type="hidden" name="year" value="'+$('select[name="year"]').val()+'" />');
		$(this).before($year);
		$('form#excel-clients-form').submit();
		
	});
});
