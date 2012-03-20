$(function()
{
  $('.freelancer-info').live({
        mouseenter:
           function()
           {
             $(this).children('.add-remove-button').show();
           },
        mouseleave:
           function()
           {
            $(this).children('.add-remove-button').hide();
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
      var deleted = '';
      if($('#deleted').val())
      {
        deleted = 'deleted-';
      }
      var url = $('#base_url').val()+'users/myFreelancers/'+deleted+$(this).val()+'/'+$('#page_num').val()+' #my-freelancers';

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