$(function()
{
  $('.help').each(function(){ $(this).qtip({ content: { text: $(this).next('div.tooltip').html() }, position: { my: 'left center', at: 'right center', adjust: { method: "flip flip" }, viewport: $(window) }, style: { classes: 'ui-tooltip-light ui-tooltip-rounded' } }); });
  $('input.date').datepicker({dateFormat: 'yy-mm-dd', minDate: new Date()});
  $('form#promo-form').validate(
  {
    rules:
    {
      code:
      {
        remote: $('#base_url').val()+'validate/unique/promo_code'
      },
      domain:
      {
        remote: $('#base_url').val()+'validate/active_promo_domain_exists'
      }
    },
    messages:
    {
      code:
      {
        remote: 'This code has already been used'
      },
      domain:
      {
        remote: 'This domain is already active'
      }
    }
  });
  $('a.action').click(function(ev)
  {
    ev.preventDefault();
    $(this).closest('form').submit();
  });

  $('a.toggle_expired').click(function(ev)
  {
    ev.preventDefault();
    if ( $(this).html() == 'Show Expired Promo Codes' )
    {
      $(this).html( 'Hide Expired Promo Codes' );
      $('table#expired_codes').removeAttr('class','hidden');
    }
    else if ( $(this).html() == 'Hide Expired Promo Codes' )
    {
      $(this).html( 'Show Expired Promo Codes' );
      $('table#expired_codes').attr('class','hidden');
    }
  });

  $('select#promo_type').change(function()
  {
    if ( $('select$promo_type option:selected').val() == 1 ) // percentage
    {
      $('label#amount_label').html( 'Discount Percentage' );
      $('input#amount_input').attr('max','100');
      $('input#amount_input').val('');
    }
    if ( $('select$promo_type option:selected').val() == 2 ) // credit
    {
      $('label#amount_label').html( 'Fixed Credit Amount' );
      $('input#amount_input').removeAttr('max');
      $('input#amount_input').val('');
    }
  });
});
