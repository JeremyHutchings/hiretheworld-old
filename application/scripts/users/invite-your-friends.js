$(function()
{
  $('.share .btn-back a').click(function(ev){
    ev.preventDefault();
    if(!$(this).parent().hasClass('current'))
    {
      var current = $(this).parent().siblings('.current');
      $(this).parent().addClass('current');
      current.removeClass('current');
      if($(this).hasClass('mail'))
      {
        $('.share .side-table').hide();
        $('.share .side-table.email').show();
        $('.share .right-side').html($('.share .right-side-content.email').html());
      }
      else if($(this).hasClass('facebook'))
      {
        $('.share .side-table').hide();
        $('.share .side-table.empty').show();
        $('.share .right-side').html($('.share .right-side-content.facebook').html());
      }
      else if($(this).hasClass('tweet'))
      {
        $('.share .side-table').hide();
        $('.share .side-table.empty').show();
        $('.share .right-side').html($('.share .right-side-content.tweet').html());
      }
    }
  });

  $('.email-provider').click(function(ev){
    ev.preventDefault();
    $(".share .right-side").load($('#base_url').val()+'users/invite/'+$(this).attr('id'));
  });

  $('.email-login .find-contacts').live('click', function(ev){
    ev.preventDefault();
    var $form = $('#email-form'),
          email = $form.find( 'input[name="username"]' ).val(),
          password = $form.find( 'input[name="password"]' ).val(),
          url = $form.attr( 'action' );
    $.post( url, { username: email, password: password },
      function( data ) {
          $(".share .right-side").html(data);
    });
  });
});