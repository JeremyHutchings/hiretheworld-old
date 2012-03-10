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
      $('#ajax-loader').show();
      $('#my-freelancers').load($('#base_url').val()+'users/myFreelancers/'+$(this).val()+'/'+$('#page_num').val()+' #my-freelancers', function(){
        $('.stars').each(function(){
          $(this).qtip({
            content: {
              text: $(this).siblings('.feedback-summary')
            }
          });
        });
        $('#ajax-loader').hide();
      });
   });

});