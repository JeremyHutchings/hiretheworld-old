$(document).ready( function() {

    $(window).scroll( function() {
        if ($(window).scrollTop() > $('.navbar').offset().top)
            $('#controls').addClass('floating');
        else
            $('#controls').removeClass('floating');
    } );

    $('#save-button').click(function (ev) {
      ev.preventDefault();
      var href = $(this).attr('href');
      $.post($('#base_url').val() + 'admin/new_landing_pages/' + $('#page_id').val() + '/save/', $("#edit-form").serialize(), function (data) {
        window.location = href + data;
      });
    });

    $('#page_id').change(function (ev) {
      window.location = $('#base_url').val() + 'admin/new_landing_pages/' + $('#page_id').val();
    });

} );