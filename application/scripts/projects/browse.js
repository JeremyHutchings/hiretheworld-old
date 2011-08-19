$(function(){
  $('.save').click(function(ev){
    ev.preventDefault();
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
  });
  $('h1', '.portalContent').click(function(ev){
    $('label', $(this).closest('.options')).slideToggle();
  });
  $( "#budget-range" ).slider({
    range: true,
    min: 0,
    max: 500,
    values: [0, 500],
    slide: function(event, ui){
      console.log(ui.values);
    }
  });
  $( "#budget-range2" ).slider({
  });
});