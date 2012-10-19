// return age string
function comment_age(diff)
{
  if (diff < 60)
  {
    return '' + Math.round(diff) + ' seconds';
  }
  if (diff < 60 * 60)
  {
    return '' + Math.round(diff / 60) + ' minutes';
  }
  if (diff < 60 * 60 * 24)
  {
    return '' + Math.round(diff / 60 / 60) + ' hours';
  }
  if (diff < 60 * 60 * 24 * 7)
  {
    return '' + Math.round(diff / 60 / 60 / 24) + ' days';
  }
  if (diff < 60 * 60 * 24 * 7 * 4)
  {
    return '' + Math.round(diff / 60 / 60 / 24 / 7) + ' weeks';
  }

  return '' + Math.round(diff / 60 / 60 / 24 / 30) + ' months';
}

// highlighting styles based on how recent a comment is
function comment_time_highlight()
{
  var now = Math.round(new Date().getTime() / 1000);

  $('.comment-block-header').each(function() {
    var element = $(this);
    var comment_time = parseInt(element.attr('time'));

    var time_diff = now - comment_time;

    var time_class = 'recent-';
    if (time_diff <= 1800)
    {
      time_class = time_class + '1800';
    }
    else if (time_diff <= 3600)
    {
      time_class = time_class + '3600';
    }
    else if (time_diff <= 14400)
    {
      time_class = time_class + '14400';
    }
    else if (time_diff <= 115200)
    {
      time_class = time_class + '115200';
    }

    element.removeClass(function(index, css) {
      return (css.match(/\^recent-/) || []).join(' ');
    });
    element.addClass(time_class);

    $('.comment-age-value', element).text(comment_age(time_diff));
  });
}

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

  // change highlight periodically
  comment_time_highlight();
  setInterval(comment_time_highlight, 15000);
});