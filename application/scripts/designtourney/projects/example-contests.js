$('document').ready(function() {
  var url = $('#base_url').val()+'graphic-design/examples/';
  var page = $('#page_num').val();

  $('.thumb').each(function() {
       $(this).qtip({
          content: $(this).children('.image-tip'),
          position: {
            my: 'top center',
            at: 'bottom center',
            adjust: {
              method: "flip flip"
            },
            viewport: $(window)
          },
         style: {
            classes: 'ui-tooltip-light'
         }
      });
    });

  $('input:checkbox').change(function() {
    var values ='';
    // Reset the page if we're changing categories
    page = 1;
    if($(this).attr('name')=='all'){
      if($(this).is(':checked')){
        values='all/';
        $.each($("input[name='designs[]']:checked"), function() {
            $(this).prop("checked", false);
        });
      } else {
        values='logo-webpage-stationery-other/';
        $.each($("input[name='designs[]']"), function() {
            $(this).prop("checked", true);
        });
      }
    } else {
      $("input[name='all']:checked").prop("checked", false);
      $.each($("input[name='designs[]']:checked"), function() {
          values+=$(this).val()+'-';
      });
      if(values!=''){
        values=values.substring(0,values.length -1);
        values+='/';
      }
    }


    // If IE, load page completely, else, load by ajax.
    if($.browser.msie)  //Check for IE
    {
      document.location.href = url+values+page;
    }

    else
    {
      $('#ajax-loader').show();
      $('#projects').hide();
      $('#projects').load(url+values+page+' #projects', function(){
          $('.thumb').each(function() {
           $(this).qtip({
              content: $(this).children('.image-tip'),
              position: {
                my: 'top center',
                at: 'bottom center',
                adjust: {
                  method: "flip flip"
                },
                viewport: $(window)
              },
             style: {
                classes: 'ui-tooltip-light'
             }
          });
        });
        $('#projects').show();
        $('#ajax-loader').hide();
      });
    }
  });

});