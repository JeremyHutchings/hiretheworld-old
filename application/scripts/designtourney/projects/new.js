$(function()
{
  var sliders;
  $.ajax({
    url: $('#base_url').val() + 'designtourney/ajax/sliderQuestions/1',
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
});

