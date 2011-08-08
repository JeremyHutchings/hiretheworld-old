function initSliders( project_type_id ) {
  $.ajax({
    url: $('#base_url').val() + 'designtourney/ajax/sliderQuestions/' + project_type_id,
    success: function ( data ){
      $('#value-slider').html( (data) );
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

function initProjectType( project_type_id ) {
  var project_type;
  $.ajax({
    url: $('#base_url').val() + 'designtourney/ajax/projectTypeInfo/' + project_type_id,
    success: function ( data ){
        $('.title h2', '#create-brief').text('You are creating a: ' +data.name+ ' Design Contest');
        }, dataType: "json",
    });
}

function initBrief() {
    var pt_id = $('input[name="project_type_id"]').val();      
    $.ajax({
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
  });

  $('input#pref').click( function(ev) {
    $('#all-styles').removeClass('hidden');
  });

  $('input#no-pref').click( function(ev) {
    $('#all-styles').addClass('hidden');
  });

});

