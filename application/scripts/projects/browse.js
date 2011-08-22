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
    min: 0,
    max: 500,
    values: [0, 500],
    slide: function(event, ui){
      $('#budget-range-values').html(ui.values[0]+' - '+ui.values[1]);
    }
  });
});