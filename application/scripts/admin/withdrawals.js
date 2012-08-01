$(function() {

  $('.wu-confirm').click(function(){
    var payment_id = $(this).attr('id');
    var mtcn = prompt("Please enter the MTCN for this withdrawal.");
    var link;

    if (mtcn != null)
    {
      link = $('#base_url').val() + "admin/processWithdrawal/"+payment_id+"/"+mtcn+"/";
      window.location.href = link;
    }
  });

});

