$(function()
{
  var sliders;
  $.ajax({
    url: $('#base_url').val() + 'designtourney/projects/sliderQuestions/1',
    success: function ( data ){
      console.log( data );
    }
  });
  
  $('#value-slider').slider({
  
  });
});

