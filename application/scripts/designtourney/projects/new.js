function initBrief() {
    var pt_id = $('input[name="project_type_id"]').val();      
    $.ajax({
      type: 'POST',
      data: 'draft_id='+$('input[name="draft_id"]').val(),
      url: $('#base_url').val() + 'designtourney/ajax/createBrief/' + pt_id,
      success: function (data){
        $('#create-brief').html(data);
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
      },
    });
}

$(function()
{
  $('.design-item').live('click', function(ev){
    ev.preventDefault();
    $('input[name="project_type_id"]').val( $(this).attr('id') );
     initBrief();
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
  $('.draft_field', '#create-brief').live('change', function(ev) {
    $.ajax({
      type: 'POST',
      data: 'draft_id='+$('input[name="draft_id"]').val(),
      url: $('#base_url').val() + 'designtourney/ajax/saveField/' + $(this).attr('name') + '/' + $(this).val(),
    });
  });
});

