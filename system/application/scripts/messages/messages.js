$(function()
{
	$('#all').click(function(ev)
	{
    $('input.checkbox').attr('checked',$(this).attr('checked'));
	});
  $('a.btn-delete').click(function(ev)
  {
    ev.preventDefault();
    $('form#messages-form').submit();
  });

});
