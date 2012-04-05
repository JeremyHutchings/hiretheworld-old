$(function()
{

  function autofill_url() {
    $('#uri').val($('#code').val());
    $('#uri').change();
  }

  function generate_final_url() {
    if ($('#redirect').val() !== '') {
      url = 'http://hiretheworld.com/';
      url += $('#redirect').val();
      url += '?c='            + $('#code').val();
      url += '&utm_source='   + $('#utm_source').val();
      url += '&utm_medium='   + $('#utm_medium').val();
      url += '&utm_campaign=' + $('#utm_campaign').val();

      $('#preview_final_uri').val(url);
    }
  }

  function generate_redirect_url () {
    if ($('#redirect').val() !== '') {
      $('#redirect').val(normalize_uri($('#redirect').val()));
      redirect_url = 'https://www.hiretheworld.com/' + $('#redirect').val();

      $('#preview_redirect').val(redirect_url);
      $('#redirect_test').attr('href', redirect_url);
    }
  }

  function generate_public_url() {
    if ($('#uri').val() !== '') {
      $('#uri').val(normalize_uri($('#uri').val()));
      public_uri = 'https://www.hiretheworld.com/' + $('#uri').val() + '/';

      $('#preview_public_uri').val(public_uri);
      $('#preview_public_uri_test').attr('href', public_uri);

      if ($('#redirect').val() === '') {
        $('#redirect').val(public_uri);
        $('#redirect').change();
      }
    }
  }

  function normalize_code(code_str) {
    code_str = code_str.replace(/[^0-9a-zA-Z\-_\.]/gi, '');
    return code_str.toLowerCase();
  }

  function normalize_uri(uri_str) {
    uri_str = uri_str.replace(/(https?:\/\/)?(www\.)?hiretheworld\.com\//, '');
    uri_str = uri_str.replace(/^\/|\/$/g, '');
    uri_str = uri_str.replace(/[^0-9a-zA-Z\-_+\.\/]/gi, '');
    return uri_str.toLowerCase();
  }

  // This function gets run when the #code input box is updated
  function update_code() {
    $('#code').val(normalize_code($('#code').val()));
    $('#utm_campaign').val($('#code').val()).change();
    if ($('#utm_source').val() === '') {
      $('#utm_source').val($('#code').val());
    }

    if ($('#uri').val() === '') {
      autofill_url();
    }
  }
  // This function gets run when the #uri input box is updated
  function update_uri() {
    generate_public_url();
  }



  // Focus the first input box.
  $('#code').focus();
  // Populate the preview boxes
  generate_final_url();
  generate_redirect_url();
  generate_public_url();

  $(".has_counter").each( function() {
      $(this).charCount({
        allowed: $(this).attr('maxlength'),
        warning: $(this).attr('maxlength') * 0.2,
        counterText: ''
      });
    }
  );

  $('form fieldset li.fieldrow input').focus(function() { $(this).parent().children('p').addClass('active'); });
  $('form fieldset li.fieldrow input').blur(function()  { $(this).parent().children('p').removeClass('active'); });


  $('#code').change(  function(ev) { update_code(); });
  // $('#code').keypress(function(ev) { update_code(); });

  $('button#uri_autofill').click(function(ev)
  {
    autofill_url();
    $('#redirect').val($('#code').val()).change();
    $('#utm_source').val($('#code').val()).change();
    generate_final_url();
  });


  $('#uri').change(  function(ev) { update_uri(); });
  // $('#uri').keypress(function(ev) { update_uri(); });

  $('#redirect').change(function(ev)
  {
    generate_redirect_url();
    generate_final_url();
  });

  $('#utm_source, #utm_medium, #utm_campaign').change(function(ev)
  {
    $(this).val(normalize_code($(this).val()));
    generate_final_url($(this).val());
  });


  $('a#remove_ga_integration').click(function(ev)
  {
    $('#uri').val('').change();
    $('#redirect').val('').change();
    $('#utm_source').val('').change();
    $('#utm_medium').val('').change();
    $('#utm_campaign').val('').change();

    $('#preview_public_uri').val('');
    $('#preview_public_uri_test').attr('href', '');
    $('#preview_redirect').val('');
    $('#redirect_test').attr('href', '');
    $('#preview_final_uri').val('');
  });

});