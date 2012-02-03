$('document').ready(function() {
  var url = $('#base_url').val()+'designtourney/projects/example-design-contests/';
  var page = $('#page_num').val();
  var position = 'center';
  var xOff= -260;
  var yOff= 200;

  if ($.browser.msie){
    position = 'top';
    yOff= 250;
  }

  $('#thumbnail .image_preview').tooltip({
      position: position,
        offset: [yOff,xOff]
    }).dynamic();

  $('input:checkbox').change(function() {

    if($(this).attr('name')=='all'){
      if($(this).is(':checked')){
        values='all/';
        $.each($("input[name='designs[]']:checked"), function() {
            $(this).prop("checked", false);
        });
      }else{
        values='logo-webpage-stationery-other/'
        $.each($("input[name='designs[]']"), function() {
            $(this).prop("checked", true);
        });
      }
    }else{
      $("input[name='all']:checked").prop("checked", false);
      var values ='';
      $.each($("input[name='designs[]']:checked"), function() {
          values+=$(this).val()+'-';
      });
      if(values!=''){
        values=values.substring(0,values.length -1);
        values+='/';
      }
    }

    $('#ajax-loader').show();
    $('#projects').hide();
    $('#projects').load(url+values+page+' #projects', function(){
      $('#thumbnail .image_preview').tooltip({
        position: position,
          offset: [yOff,xOff]
      }).dynamic();
      $('#projects').show();
      $('#ajax-loader').hide();
    });
  });

})