$(function()
{
  $('.help').each(function(){ $(this).qtip({ content: { text: $(this).next('div.tooltip').html() }, position: { my: 'left center', at: 'right center', adjust: { method: "flip flip" }, viewport: $(window) }, style: { classes: 'ui-tooltip-light ui-tooltip-rounded' } }); });
  $('input.date').datepicker({dateFormat: 'yy-mm-dd', minDate: new Date()});
  $('form#edit-form').validate({
    rules:
    {
      campaign_code:
      {
        remote: $('#base_url').val()+'admin/uniqueCode/campaign'
      },
      redirect:
      {
        notEqual: $('#uri')
      }
    },
    messages:
    {
      code:
      {
        remote: 'This code has already been used'
      },
      redirect:
      {
        notEqual: "The public and internal URLs must be different."
      }
    }
  });
  $('a.action').click(function(ev){
    ev.preventDefault();
    $(this).closest('form').submit();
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

  // For handling refunds in the ledger form
  $('#refund, #refund-prize').click(function(ev) {
    $('#refund-data').toggle();
  });
});
