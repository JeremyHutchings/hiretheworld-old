$(function()
{
  $('.freelancer-info').live({
        mouseenter:
           function()
           {
             $(this).children('.remove-button').show();
           },
        mouseleave:
           function()
           {
            $(this).children('.remove-button').hide();
           }
       }
    );
    $('.stars').each(function(){
      $(this).qtip({
        content: {
          text: $(this).siblings('.feedback-summary')
        }
      });
    });

    $('select[name=filter]').change(function() {
      var url = $('#base_url').val()+'users/myFreelancers/'+$(this).val()+'/'+$('#page_num').val()+' #my-freelancers';

      $('#ajax-loader').modal({close:false, maxHeight:70, maxWidth:120});
      $('#my-freelancers').load(url, function(){
        $('.stars').each(function(){
          $(this).qtip({
            content: {
              text: $(this).siblings('.feedback-summary')
            }
          });
        });
        $.modal.close();
      });
   });

});