function update() {
  $('#ajax-loader').modal({
    close: false,
    maxHeight: 70,
    maxWidth: 120
  });
  $('#filter').ajaxSubmit({
    success: function(data){
      console.log(data);
      $.modal.close();
    }
  });
}

$(function(){
  update();
  $('.save').click(function(ev){
    ev.preventDefault();
  });
  $('h1', '.portalContent').click(function(ev){
    $('label, div, span', $(this).closest('.options')).slideToggle('fast');
    $(this).toggleClass('up');
  });
  $( "#budget-range" ).slider({
    range: true,
    min: 150,
    max: 500,
    values: [150, 500],
    slide: function(event, ui) {
      $('#budget-range-values').html('$' + ui.values[0]+' - $' + ui.values[1]);
    }
  });
  $( "#end-date" ).slider({
    range: "min",
    value: 14,
    min: 1,
    max: 30,
    slide: function(event, ui) {
      $( "#end-date-values" ).html('< ' + ui.value + ' Day' + (ui.value > 1 ? 's' : '') +  ' Left');
    }
  });
});