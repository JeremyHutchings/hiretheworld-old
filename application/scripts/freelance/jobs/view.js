$(function(){

  $('a.withdraw').click(function(ev){
    if( !confirm('Are you sure you want to withdraw your application?') )
      ev.preventDefault();
  });

  $('a.reject').click(function(ev){
    if( !confirm('Are you sure you want to reject this invitation?') )
      ev.preventDefault();
  });

  $('a.rejectApplication').click(function(ev){
    if( !confirm('Are you sure you want to reject this application?') )
      ev.preventDefault();
  });

  $('a.close').click(function(ev){
    if( !confirm('Are you sure you want to close this job?') )
      ev.preventDefault();
  });

  $('a.delete').click(function(ev){
    if( !confirm('Are you sure you want to delete this job?') )
      ev.preventDefault();
  });

  $('form#bid-change').validate();

  $('a.btn-submit').click(function(ev)
  {
    ev.preventDefault();
    $('input[name="bid"]').val($('input[name="bid"]').val().replace(/,/g, ''));
    $('form#bid-change').submit();
  });

  $('input[name="bid"]').keyup(function(ev)
  {
    
    var bid = $(this).val().replace(/,/g, '');
    var fee_rate = $('input[name="htw-fee-percent"]').val() * 1;
    var paid = bid * ( 1 - fee_rate );
    var htw_fee = bid *  fee_rate;
    $('div#htw-fee').html('$'+htw_fee.toFixed(2));
    $('div#paid-to-contractor').html('$'+paid.toFixed(2));
    $('input[name="upfront_percent"]').keyup();
    
  });

  

// allows the freelancer to close the box on the freelance/jobs/view page if the employer included an invite message 
$('.notification-message-x').live('click',function(ev)
{
  ev.preventDefault();
  $(this).parent().hide();
});

});
