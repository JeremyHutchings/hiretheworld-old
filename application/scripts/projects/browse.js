function update() {
  $('#ajax-loader').modal({
    close: false,
    maxHeight: 70,
    maxWidth: 120
  });
  $('#filter').ajaxSubmit({
    success: function(data){
      $('#list').append(data + "<br>");
      $.modal.close();
    }
  });
}

$(function(){
  update();
  $('.save').click(function(ev){
    ev.preventDefault();
    update();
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
      $('input[name="budget-range"]').val(ui.values[0] + ',' + ui.values[1]);
      $('#budget-range-values').html('$' + ui.values[0]+' - $' + ui.values[1]);
    }
  });
  $( "#end-date" ).slider({
    range: "min",
    value: 14,
    min: 1,
    max: 30,
    slide: function(event, ui) {
      $('input[name="end-date"]').val(ui.value);
      $( "#end-date-values" ).html('< ' + ui.value + ' Day' + (ui.value > 1 ? 's' : '') +  ' Left');
    }
  });
  $( "#workload" ).slider({
    range: "min",
    value: 20,
    min: 10,
    max: 30,
    slide: function(event, ui) {
      $('input[name="workload"]').val(ui.value);
      if ( ui.value === 10) {
        $( "#workload-values" ).html('< ' + ui.value + ' hrs / week');
      } else if ( ui.value === 30) {
        $( "#workload-values" ).html(ui.value + '+ hrs / week');
      } else {
        $( "#workload-values" ).html(ui.value + ' hrs / week');
      }
    }
  });
  $( "#duration" ).slider({
    range: "min",
    value: 12,
    min: 1,
    max: 24,
    step: 0.1,
    slide: function(event, ui) {
      $('input[name="duration"]').val(ui.value);
      if ( ui.value <= 1 ) {
        $( "#duration-values" ).html('< 1 week');
      } else if ( ui.value > 1 && ui.value <= 4 ) {
        $( "#duration-values" ).html('< 1 month');
      } else if ( ui.value > 4 && ui.value <= 12 ) {
        $( "#duration-values" ).html('1 to 3 month');
      } else if ( ui.value > 12 && ui.value < 24 ) {
        $( "#duration-values" ).html('3 to 6 month');
      } else if ( ui.value >= 24 ) {
        $( "#duration-values" ).html('6+ months');
      }
    }
  });
  $( "#posted-since" ).slider({
    range: "min",
    value: 14,
    min: 1,
    max: 30,
    slide: function(event, ui) {
      $('input[name="posted-since"]').val(ui.value);
      if ( ui.value > 1 ) {
        $( "#posted-since-values" ).html('Last ' + ui.value + ' Days');
      } else {
        $( "#posted-since-values" ).html('Last Day');
      }
    }
  });
  $('#contest-category-3').click(function(ev){
    $('label[for^="dt-category"]').toggleClass('hidden');
  });
  $('input[name="dt-category[]"]').click(function(ev){
    $('label[for^="dt-project-type"]', 'span.' + $(this).attr('id')).toggleClass('hidden');
  });
  $('#contest-category-8').click(function(ev){
    $('label[for^="it-category"]').toggleClass('hidden');
  });
  $('input[name="it-category[]"]').click(function(ev){
    $('label[for^="it-project-type"]', 'span.' + $(this).attr('id')).toggleClass('hidden');
  });
});