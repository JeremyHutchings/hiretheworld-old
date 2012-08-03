
function addAddon(el, disable)
{
  var box = el.parents('.addon-box');
  var checkbox =  box.find('input[type="checkbox"]').prop('checked', true);

  if(disable)
  {
    el.addClass('disabled');
    checkbox.prop('disabled', true);
  }

  el.addClass('added')
     .addClass('silver')
     .find('.icon').addClass('check')
                   .removeClass('add')
                   .siblings('.text').html('ADDED');
}

function removeAddon(el)
{
  var box = el.parents('.addon-box');
  box.find('input[type="checkbox"]').prop('checked', false);

  el.removeClass('added')
     .removeClass('silver')
     .removeClass('disabled')
     .find('.icon').removeClass('check')
                   .addClass('add')
                   .siblings('.text').html('ADD');
}

function reCalculate()
{

  var previous_prize = $('input[name="previous_prize"]').val();
  var new_prize = 0;
  $('input[type="text"]','div.prize').each(function(index,element)
  {
    new_prize = parseFloat( $(element).val() )  + parseFloat( new_prize );
  })
  if( $('input[type="checkbox"]:checked','form#addons-form').length > 0  || new_prize > previous_prize )
    $('input[type="hidden"][name="feature_selected"]').val('1');

  $('form#addons-form').ajaxSubmit(
  {
    url: $('#base_url').val() + 'designtourney/projects/calculateAddonsPrice/' + $('input[name="project_id"]').val() + '/',
    type: 'post',
    dataType: 'json',
    success: function(data)
    {
      if( data.success )
      {
        $('#subtotal').html(moneyFormat(data.amount));
        $('#tax').html(moneyFormat(data.tax));
        $('#total').html(moneyFormat(data.total));

        if( parseInt(data.balance_credit) > 0 )
        {
          $('#credits').html('- ' + moneyFormat(data.balance_credit));
          $('#credits-div').show();
        }
        else
        {
          $('#credits-div').hide();
        }
      }
    }
  });
}


$(function()
{
  $('.add-btn').click(function(ev)
  {
    ev.preventDefault();

    if( $(this).hasClass('added') && !$(this).hasClass('disabled') )
    {
      removeAddon($(this));
      if( $(this).parents('.addon-box').attr('id') == 'nda' )
        removeAddon($('#see').find('.add-btn'));
    }
    else if( !$(this).hasClass('disabled') )
    {
      addAddon($(this), false);

      if( $(this).parents('.addon-box').attr('id') == 'nda' )
        addAddon($('#see').find('.add-btn'), true);
    }

    reCalculate();
  });

  $('form#addons-form').validate(
  {
    rules:
    {
      feature_selected: 'required'
    },
    messages:
    {
      feature_selected:
      {
        required: 'You must select at least one feature or add or increase a prize'
      }
    }
  });
  $('a#continue').click(function(ev)
  {
    ev.preventDefault();
    var previous_prize = $('input[name="previous_prize"]').val();
    var new_prize = 0;
    $('input[type="text"]','div.prize').each(function(index,element)
    {
      new_prize = parseFloat( $(element).val() )  + parseFloat( new_prize );
    })
    if( $('input[type="checkbox"]:checked','form#addons-form').length > 0  || new_prize > previous_prize )
      $('input[type="hidden"][name="feature_selected"]').val('1');
    $('form#addons-form').submit();
  });
  $('a#add-prizes').click(function(ev)
  {
    ev.preventDefault();
    var new_prize = $('div.prize:last').clone();
    var number_of_prizes = parseInt( $('div.prize').length + 1 );
    $('input[type="text"]',new_prize).removeClass('required').attr('min','0');
    $('label',new_prize).html('Prize '+ number_of_prizes);
    $('input[type="text"]',new_prize)
      .attr('name','prize['+number_of_prizes+']')
      .attr('id', 'prize_' + number_of_prizes);
    $('div.prize:last').after(new_prize);
    $('div.hidden',new_prize).show();

    addMinPrizeWarning('#prize_' + number_of_prizes);

    reCalculate();
  });

  $('a.remove-prize').live('click',function(ev)
  {
    ev.preventDefault();
    $(this).closest('div.prize').remove();

    reCalculate();
  });

  //Setup Warning messages for prizes
  setupPrizes();
})


/* Setup Prize warnings on any additional prizes on the page */
function setupPrizes()
{
  var prize_count = parseInt( $('div.prize').length + 1 );

  //Loop through all the prize boxes except the first one.
  for(var i=2; i<prize_count;i++)
  {
    //If the input box exists
    if($('#prize_' + i).length)
    {
      addMinPrizeWarning('#prize_' + i);
    }
  }
}

function addMinPrizeWarning(elemName)
{
  $(elemName).keyup(function(ev)
  {
    var my_val = parseFloat($(this).val());
    var prize_amount = parseFloat($('input[name="min_prize_amount"]').val());

    if(my_val < prize_amount && my_val > 0 && my_val != '' )
    {
      if(typeof $(this).data('qtip') == 'undefined')
      {
        var amount = moneyFormat(prize_amount);
        feedbackPlacement($('<span for="prize_' + i + '" ><p><strong>Reminder:</strong> Only prizes of ' + amount + ' and above will confer ownership of secondary designs.</p></span>'),$(this), 'reminder');
      }
    }
    else
    {
      $(this).qtip('destroy');
    }
  });
}