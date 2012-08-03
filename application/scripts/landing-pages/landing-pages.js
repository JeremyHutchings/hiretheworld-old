function loadContestSelection() {
  $.get($('#base_url').val() + 'landing_pages/contest_selection/' + $('#niche_list').val() + '/' + $('#niche_type').val(), function (data) {
    $('#contest-list').html(data.view);
    $('.contest_selection_checkbox').each(function (ev){
      var re = new RegExp("\\b(" + $(this).val() + ")\\b", 'g');
      if($('#contest_ids').val().match(re, "") != null) {
        $(this).siblings('img').css('border-color', '#0978be');
        $(this).prop("checked", true);
      }
    });
    $('.contest_selection_checkbox').change(function (ev) {
      if($(this).is(':checked')) {
        $(this).siblings('img').css('border-color', '#0978be');
        if($('#contest_ids').val() == '') {
          $('#contest_ids').val($(this).val());
        } else {
          $('#contest_ids').val( $('#contest_ids').val() + ',' + $(this).val());
        }
      } else {
        $(this).siblings('img').css('border-color','transparent');
        var re = new RegExp("(^|,)(" + $(this).val() + ")\\b", 'g');
        $('#contest_ids').val($('#contest_ids').val().replace(re, ""));
        $('#contest_ids').val($('#contest_ids').val().replace(/^,/, ""));
      }
    });
    $('#contest-list img').click( function (ev) {
      $(this).siblings('.contest_selection_checkbox').trigger('click');
    });
  }, 'json');
}

$(document).ready( function() {

    $(window).scroll( function() {
        if ($(window).scrollTop() > $('.navbar').offset().top)
            $('#menu').addClass('floating');
        else
            $('#menu').removeClass('floating');
    } );

    $('#save-button').click(function (ev) {
      ev.preventDefault();
      var href = $(this).attr('href');
      $.post($('#base_url').val() + 'landing_pages/editor/' + $('#page_id').val() + '/save/', $("#edit-form").serialize(), function (data) {
        if(/^\d+$/.test(data)) {
          window.location = href + data;
        }
      });
    });

    $('#seo-button').click(function (ev) {
      ev.preventDefault();
      $.get($(this).attr('href'), function (data) {
        data = $.parseJSON(data);
        var errors;
        var width = 200;
        if(data.length == 0) {
          errors = '<div style="color:green">No errors found!</div>';
        } else {
          errors = '<div style="color:red;max-height:500px;overflow:auto">';
          $.each(data, function (key, value) {
            errors += '<span style="color:#555;font-weight:bold">Errors with: ' + key + '</span></br>';
            $.each(value, function (i, error) {
              errors += error + '<br/>';
            });
            errors += '<br/>';
          });
          errors += '</div>';
          width = 500;
        }
        $.fallr('show', {
              content     : errors,
              width       : width + 100, // 100 = padding width
              position: 'center',
              icon        : 'chat',
            });
      });
    });

    $('#page_id').change(function (ev) {
      window.location = $('#base_url').val() + 'landing_pages/editor/' + $('#page_id').val();
    });

    $('#niche_list').live('change', function (ev) {
      loadContestSelection();
    });

    $('#niche_type').live('change', function (ev) {
      loadContestSelection();
    });

    $('#add-contests').live('click', function (ev) {
      ev.preventDefault();
      $('#contest-selection').slideToggle();
      loadContestSelection();
    });

} );