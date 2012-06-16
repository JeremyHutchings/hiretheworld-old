$(function()
{
	$('input, textarea').placeholder();

	$('input[name="payment_method_id"]').click(function(ev) 
	{
    	unsetRequired();
    	if( $(this).attr('id') === 'payment_method_id_new' ) 
    	{
      		$('#new-card').show();
    	}
    	else 
    	{
      		$('#new-card').hide();
    	}
  });
});