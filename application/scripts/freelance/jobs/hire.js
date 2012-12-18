Number.prototype.formatMoney = function(decPlaces, thouSeparator, decSeparator)
{
  var n = this,
  decPlaces = isNaN(decPlaces = Math.abs(decPlaces)) ? 2 : decPlaces,
  decSeparator = decSeparator == undefined ? "." : decSeparator,
  thouSeparator = thouSeparator == undefined ? "" : thouSeparator,
  sign = n < 0 ? "-" : "",
  i = parseInt(n = Math.abs(+n || 0).toFixed(decPlaces)) + "",
  j = (j = i.length) > 3 ? j % 3 : 0;
  return sign + (j ? i.substr(0, j) + thouSeparator : "") + i.substr(j).replace(/(\d{3})(?=\d)/g, "$1" + thouSeparator) + (decPlaces ? decSeparator + Math.abs(n - i).toFixed(decPlaces).slice(2) : "");
};

function updateBudgetSlider(amount)
{
  var is_flexible = false;
  if (amount != 'NULL')
  {
    if ($('#choose_job_type').val() === 'h')
    {
      $('#job-amount').html('up to <span>$</span>' + amount.formatMoney(0, ',', '.') + ' /hr');
    }
    else
    {
      $('#job-amount').html('up to <span>$</span>' + amount.formatMoney(0, ',', '.'));
    }

  }
  else
  {
    $('#job-amount').html('I\'m flexible');
    is_flexible = true;
  };

  if (is_flexible)
  {
    $('input[name="flexible"]').val('y');
  }
  else
  {
    $('input[name="flexible"]').val('n');
  }

  $('input[name=budget]').val(amount);
}

$(function() {
  // submit button needs to add jscheck
  $('#hire-link').click(function(ev) {
    $('#hire-form').validate();
    if (!$('#hire-form').valid())
    {
      ev.preventDefault();
    }

    $('#hire-form').append($('<input type="hidden" name="jscheck" />').val('something'));
  });

  // Set up chosen for skills
  $('#skills').chosen({add_new_options: true, required: true, default_text: ''});

  // Adjust the chosen's width, based on the size of the textarea above it
  $('#skills_chzn').css( 'width', $('textarea:first').outerWidth() - 4);
  $(window).resize( function(ev) {
    $('#skills_chzn').css( 'width', $('textarea:first').outerWidth() - 4);
  });

  // initial values for each slider
  var valMapFixed  = [10,20,50,100,200,300,400,500,750,1000,2000,3000,4000,5000,6000,7000,8000,9000,10000,'NULL'];
  var valMapHourly = [5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,25,30,35,40,45,50,55,60,65,70,75,80,85,90,95,100,'NULL'];
  var valMap = valMapFixed;

  var hourlySliderVal = ($('input[name="budget"]').val().length > 0 ? valMap.indexOf($('input[name="budget"]').val()) : valMapHourly.length -1);
  var fixedSliderVal = ($('input[name="budget"]').val().length > 0 ? valMap.indexOf($('input[name="budget"]').val()) : valMapFixed.length -1);

  $("#slider").slider({
    max: valMap.length - 1,
    value: ($('input[name="budget"]').val().length > 0 ? valMap.indexOf(Number($('input[name="budget"]').val())) : valMap.length),
    min: 0,
    range: 'min',
    slide: function(event, ui) {
      updateBudgetSlider(valMap[ui.value]);
    }
  });

  $('#choose_job_type').change(function(ev) {
    switch ($('#choose_job_type').val()) {
      case 'f': // Change to Fixed
        hourlySliderVal = $('#slider').slider('value');

        valMap = valMapFixed;
        $('#slider').slider('option', 'min', 0);
        $('#slider').slider('option', 'max', valMap.length - 1);
        $('#slider').slider('option', 'value', fixedSliderVal);

        $('#fixed_budget_hint').show();
        $('#hourly_budget_hint').hide();
        break;
      case 'h': // Change to Hourly
      default:
        fixedSliderVal = $('#slider').slider('value');

        valMap = valMapHourly;
        $('#slider').slider('option', 'min', 0);
        $('#slider').slider('option', 'max', valMap.length - 1);
        $('#slider').slider('option', 'value', hourlySliderVal);

        $('#fixed_budget_hint').hide();
        $('#hourly_budget_hint').show();
        break;
    }

    updateBudgetSlider(valMap[$('#slider').slider('value')]);
  });

  // initialize slider
  $('select[id="choose_job_type"]').change();
});
