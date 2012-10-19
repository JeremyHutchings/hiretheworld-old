$(function() {
  $('#days').keypress(function(ev) {
    if (ev.keyCode == 13)
    {
      var days = $(this).val();

      var baseUrl = $('#base_url').val();
      var url = baseUrl + 'admin/comments/' + days + '/';

      window.location.replace(url);
    }

  });

  $('.delete-button').live('click', function(ev) {
    ev.preventDefault();

    var btn = $(this);
    var comment_id = btn.attr('id').replace(/\D/g, '');

    var comment_block = btn.closest('.comment-block');
    var comment_deleted = comment_block.hasClass('deleted');
    var comment_delete = (comment_deleted) ? 0 : 1;

    var baseUrl = $('#base_url').val();
    var url = baseUrl + 'admin/comments_delete/' + comment_id + '/' + comment_delete + '/'

    $.getJSON(url, function(data) {
      if (data.status)
      {
        if (comment_deleted)
        {
          btn.text('delete');
          comment_block.removeClass('deleted');
        }
        else
        {
          btn.text('undelete');
          comment_block.addClass('deleted');
        }

      }

    });

  });

  $('.show-freelancers-container').live('click', function(ev) {
    ev.preventDefault();

    var btn = $(this);
    var container = btn.closest('.project-container');

    if (btn.text() == 'show private')
    {
      $('.project-freelancers-container', container).show();
      btn.text('hide private');
    }
    else
    {
      $('.project-freelancers-container', container).hide();
      btn.text('show private');
    }

  });

  $('.show-comment').live('click', function(ev) {
    ev.preventDefault();

    var btn = $(this);
    var container = btn.closest('.project-freelancer-comments');

    if (btn.text() == 'show')
    {
      $('.comment-block', container).show();
      btn.text('hide');
    }
    else
    {
      $('.comment-block', container).hide();
      btn.text('show');
    }

  });
});