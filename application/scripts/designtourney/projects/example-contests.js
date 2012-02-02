$('document').ready(function() {
  var url = $('#base_url').val()+'designtourney/projects/exampleContests/';
  var page = $('#page_num').val();

  $('#thumbnail .image_preview').tooltip({
      position: 'center',
      offset: [200,-260]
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
        position: 'center',
        offset: [200,-260]
      }).dynamic();
      $('#projects').show();
      $('#ajax-loader').hide();
    });
  });

})