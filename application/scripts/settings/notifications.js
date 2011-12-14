$(function()
{
  $("input.disabled").click(function(ev){ev.preventDefault();});

	$('a#btn-setting-save').click(function(ev){
    ev.preventDefault();
    if($('input[name="email_addr"]').length == 1 && $('input[name="email_addr"]').val().replace(/ /g, '') != '')
      $('input[name="passw"]').addClass('required');
    else
      $('input[name="passw"]').removeClass('required');
    $('form#setting-form').submit();
  });

  $('a#btn-pref-save').click(function(ev){
    ev.preventDefault();
    $('form#preferences-form').submit();
  });

  $('select[name="country_id"]').change(function(ev) {
    var state_div = $('#state-div'),
    url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
    label = '<div class = "prepend-third span-5 align-right bold prepend-top1" >State / Province</div>';
    $.getJSON(url, function(data) {
      var options = '<option value="">Select One ...</option>';
      if ( data.length > 0 ) {
        for ( i = 0; i < data.length; i++ ) {
          options += '<option value="'+data[i].code+'">'+data[i].name+'</option>';
        }
        var select = $('<select name="state" class="required span-5"></select>');
        select.append(options);
      } 
      else {
        var select = $('<input type="text" name="state" class="span-5" maxlength = "50" />');
      }
      state_div.html('');
      state_div.append(label);
      state_div.append(select);
    });
  });

  $('input[name="country_code"],input[name="area_code"],input[name="number"]').change(function(ev) {
    var phone = $('input[name="country_code"]').val()+'-'+$('input[name="area_code"]').val()+'-'+$('input[name="number"]').val();
    $('input[name="phone_number"]').val(phone);
  });

  $('#preferences-form .selectAll').each(function() {
    $(this).tristate({
      children: $(this).parent().parent().next().find('input[type="checkbox"]'),
      classes: { checkbox: 'customcheck', checked: 'customcheckfull', partial: 'customcheckpartial', unchecked: 'customchecknone' }
    });
  });

  $('#preferences-form #everyday-select').each(function() {
    $(this).tristate({
      children: $(this).parent().next().next().find('input[type="checkbox"]'),
      classes: { checkbox: 'customcheck', checked: 'customcheckfull', partial: 'customchecknone', unchecked: 'customchecknone' }
    });
  });

  $('#preferences-form .selectAll').prev('span.customcheck').click(function() {
    $(this).parent().next().show();
    $(this).parent().find('span.expandToggle').text('-');
  });

  $('.settings-category').children('span.expandToggle').text('+');

  $('.settings-category').click(function() {
    $(this).parent().next().toggle();
    if( $(this).parent().find('span.expandToggle').text() == '+' )
      $(this).parent().find('span.expandToggle').text('-');
    else
      $(this).parent().find('span.expandToggle').text('+');
  });

  $('select[name="country_id"]').change(function(ev) {
    fillCountryCode($(this).val());
  });

  $('a#change-email').click(newEmail);
});
