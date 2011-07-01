$(function()
{
	var previousPrizeCost = 0;
	var previousPrizeAdminFee = 0;
	var minimumPrize = $('input[name="minimum_prize"]').val();
	var total;
  var tax_percent = $('input[name="tax-percent"]').val();
  var tourney_charge_percent = $('input[name="tourney-charge-percent"]').val();
  var tax = 0;
  var previousPrizeAmounts = 0;
	
	$('form#increaseForm-form').validate({
		submitHandler: function(form) {
			if(total > 0)
			{
				$('#new-card').children('input[name="prizes[]"]').remove();
				$('input[type="text"]','form#increaseForm-form').each(function(index, value)
				{
					$('#new-card').append('<input type="hidden" name="prizes[]" value="'+Number($(this).val())+'">');
				});
				$('div#increasePrizesContainer').dialog('close');
				openPaymentBox();
			}
			else
			{
				alert("You have to increase the prize amounts to pay.");
			}
		}
	});
	
	$('#add_prize').click(function(ev)
	{
		ev.preventDefault();
		var new_prize = $('form#increaseForm-form>div:last').clone();
		var number_of_prizes = parseInt( $('input[type="text"]','form#increaseForm-form').length + 1 );
		$('label',new_prize).text('Prize '+number_of_prizes);
		$('input',new_prize).attr('name','prize_'+number_of_prizes);
		$('input',new_prize).attr('min',minimumPrize);
		$('input',new_prize).parent().find('.delete_prize').remove();
		$('input',new_prize).parent().append('<a href="#" class="delete_prize"><img src="'+$('#base_url').val()+'system/application/images/delete.png" /></a>');
		$('input',new_prize).parent().children('.delete_prize').click(function(ev)
		{
      ev.preventDefault();
			$(this).parent().parent().nextAll().each(function()
			{
				$('label', this).text('Prize '+Number($(this).index()-1))
			});
			$(this).parent().parent().slideUp("normal", function() {
				$(this).remove(); 
				$('input[type="text"]:first','form#increaseForm-form').keyup();
			} );

		});
		$('form#increaseForm-form').append(new_prize);
		$('input',new_prize).keyup(function(ev)
		{
			$('input[type="text"]:first','form#increaseForm-form').keyup();
			
		});
		$('input[type="text"]:first','form#increaseForm-form').keyup();
	});
	
	$('#pay-button').click(function(ev)
	{
		ev.preventDefault();
		$('form#payment-form').attr('action',$(this).attr('href'));
		$('form#increaseForm-form').submit();
	});
	$('#paypal-button').click(function(ev)
	{
		ev.preventDefault();
		if(total > 0)
		{
			$('input[name="amount"]', '#increasePrizesContainer').val(total);
      var custom = '';
      $('input[type="text"]','form#increaseForm-form').each(function(index,element)
      {
        custom = custom + $(element).val()+'|';
      });
      $('input[name="custom"]','form#increaseForm-form').remove();
      $('form#paypal_form-form').append('<input type="hidden" name="custom" value="'+custom+'" />');
      alert('Please note that PayPal payments could take up to 5 minutes to process. If you are told by PayPal that your payment was successfully posted, Your prizes may not incrase right away. Please allow up to 5 minutes for our systems to communicate with PayPal.')
			$('form#paypal_form-form', '#increasePrizesContainer').submit();
		}
		else
		{
			alert("You have to increase the prize amounts to pay.");
		}
	});
	$('input[type="text"]','form#increaseForm-form').keyup(function(ev)
	{
		var prize = 0;
		$('input[type="text"]','form#increaseForm-form').each(function(index,element)
		{
			prize += parseFloat($(element).val());
		});
		var admin_fee = $('input[name="admin-fee"]').val();
		var admin_percent = $('input[name="admin-percent"]').val();
		if( prize * admin_percent > admin_fee )
		{
			admin_fee = (prize * admin_percent);
		}
		else
		{
			admin_fee = 35.00;
		}
		total = admin_fee + prize;
		if(previousPrizeCost == 0)
		{
      previousPrizeAmounts = prize;
			previousPrizeCost = total;
			previousPrizeAdminFee = admin_fee;
		}
		total = total - previousPrizeCost;
		admin_fee = admin_fee-previousPrizeAdminFee;
    tax = parseFloat(tax_percent * admin_fee + tax_percent * tourney_charge_percent * (prize - previousPrizeAmounts));
    total = parseFloat( total + tax );
		if(total > 0)
		{
			$('#admin_fee').text('$'+admin_fee.toFixed(2));
			$('#total').text('$'+total.toFixed(2));
      $('#tax').text('$'+tax.toFixed(2));
		}
		else
		{
			$('#total').text('$0.00');
			$('#admin_fee').text('$0.00');
      $('#tax').text('$0.00');
		}
	});
	$('input[type="text"]','form#increaseForm-form').keyup();
});




