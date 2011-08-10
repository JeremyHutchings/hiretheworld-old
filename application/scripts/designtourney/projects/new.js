function initBrief( project_type_id ) {
  $.ajax({
    url: $('#base_url').val() + 'designtourney/ajax/createBrief/' + project_type_id,
    success: function (data){
      $('#create-brief').html(data);
      $('input, textarea').change(function(ev){
        $('form#create-brief').ajaxSubmit({
          success: function(data) {
            console.log(data);
          }, dataType: 'json'
        }); 
      });
     
     $('input[name="project_type_id"]').val( project_type_id );
      $('.value-slider').each( function(){
        var id = $(this).attr('id');
          $(this).slider({
          min: 0,
          max: 100,
          step: 1,
          value: 50,
          slide: function(event, ui) {
            $('input[name="'+id+'"]').val(ui.value);
          }
        });
      });
    }
  });
}

$(function()
{
  $('.design-item').live('click', function(ev){
    ev.preventDefault();
    initBrief( $(this).attr('id') );
    showTab('create-brief');
  });
  $('input#pref').live('click', function(ev) {
    $('#all-styles').removeClass('hidden');
  });

  $('input#no-pref').live ('click', function(ev) {
    $('#all-styles').addClass('hidden');
  });

  $('a#show-more').live('click', function(ev) {
    ev.preventDefault();
    $('#optional-questions').toggle();
  });
  
  $('#go-back').live('click', function(ev) {
    ev.preventDefault();
    showTab('project-type');
    });
  
  
});

