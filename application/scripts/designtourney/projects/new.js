$(function()
{
  var sliders;
  $.ajax({
    url: $('#base_url').val() + 'designtourney/ajax/sliderQuestions/1',
    success: function ( data ){
      console.log( data );
    }
  });
  
  $('#value-slider').slider({
  
  });
});

