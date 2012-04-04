$(function()
{

  // Focus the first input box.
  $('#code').focus();

  $(".has_counter").each( function() {
      $(this).charCount({
        allowed: $(this).attr('maxlength'),
        warning: $(this).attr('maxlength') * 0.2,
        counterText: ''
      })
    }
  );

  $('form fieldset li.fieldrow input').focus(function() { $(this).parent().children('p').addClass('active'); });
  $('form fieldset li.fieldrow input').blur(function() { $(this).parent().children('p').removeClass('active'); });

  function autofill_url() {
    $('#uri').val($('#code').val());
    $('#uri').change();
  }

  function generate_final_url() {
    $('#preview_final_uri').val(
      'http://hiretheworld.com/'
      + $('#uri').val()
      + '?c=' + $('#code').val()
      + '&utm_source=' + $('#utm_source').val()
      + '&utm_medium=' + $('#utm_medium').val()
      + '&utm_campaign=' + $('#utm_campaign').val()
    )
  }

  function normalize_code(code_str) {
    code_str = code_str.replace(/[^0-9a-zA-Z\-_\.]/gi, '');
    return code_str.toLowerCase();
  }

  function normalize_uri(uri_str) {
    uri_str = uri_str.replace(/(https?:\/\/)?(www\.)?hiretheworld\.com\//, '')
    uri_str = uri_str.replace(/^\/|\/$/g, '');
    uri_str = uri_str.replace(/[^0-9a-zA-Z\-_+\.\/]/gi, '');
    return uri_str.toLowerCase();
  }

  $('#code').change(function(ev)
  {
    $('#code').val(normalize_code($('#code').val()));
    $('#utm_campaign').val($('#code').val()).change();
    if ($('#utm_source').val() == '') {
      $('#utm_source').val($('#code').val());
    };

    if ($('#uri').val() == '') {
      autofill_url();
    };
  });

  $('button#uri_autofill').click(function(ev)
  {
    autofill_url();
    $('#redirect').val($('#code').val()).change();
    $('#utm_source').val($('#code').val()).change();
    generate_final_url();
  });

  $('#uri').change(function(ev)
  {
    $('#uri').val(normalize_uri($('#uri').val()));
    public_uri = 'https://www.hiretheworld.com/' + $('#uri').val() + '/';

    $('#preview_public_uri').val(public_uri);
    $('#preview_public_uri_test').attr('href', public_uri);

    if ($('#redirect').val() == '') {
      $('#redirect').val(public_uri);
      $('#redirect').change();
    };
  });

  $('#redirect').change(function(ev)
  {
    $('#redirect').val(normalize_uri($('#redirect').val()));
    redirect_url = 'https://www.hiretheworld.com/' + $('#redirect').val() + '/';

    $('#preview_redirect').val(redirect_url);
    $('#redirect_test').attr('href', redirect_url);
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