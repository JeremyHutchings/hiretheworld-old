$(function()
{

  
  $('.design-item').live('click', function(ev){
    $('input[name="project_type_id"]').val( $(this).attr('id') );
     initSliders();
  });
  
});

function initSliders() {
  var sliders;
  $.ajax({
    url: $('#base_url').val() + 'designtourney/ajax/sliderQuestions/' + $('input[name="project_type_id"]').val(),
    success: function ( data ){
      $('#value-slider').html( (data) );
        $('.value-slider').each( function(){
            $(this).slider({
            min: 0,
            max: 100,
            step: 1,
            slide: function(event, ui) {
              $('input[name="video_length"]').val(ui.value);
              $(".digital").html(custom_convert(ui.value));
            }
            });
        });
    }
  });
}