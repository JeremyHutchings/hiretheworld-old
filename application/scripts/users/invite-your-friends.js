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
    if($(this).attr('id') == 'aol' || $(this).attr('id') == 'plaxo')
    {
      $('.share .right-side').load($('#base_url').val()+'users/invite/'+$(this).attr('id'));
    }
    else
    {
      $.getJSON($('#base_url').val()+'users/invite/'+$(this).attr('id'), function(data) {
        var popup = window.open(data.url, "login",'height=500,width=500,location=no,menubar=no,resizable=no,status=no,toolbar=no');
        popup.focus();

        var cancel = false;
        var importer;

        $('.share .right-side').html('Importing Contacts...<br/><img src="'+$('#base_url').val()+'application/images/ajax.gif'+'" alt=""/><br/><a href="#" class="action" id="cancel-import">Cancel</a>');
        $('#cancel-import').click(function(ev){
          ev.preventDefault();
          importer.abort();
          $('.share .right-side').html('Import Canceled');
        });

        importer = $.ajax({
                    url: $('#base_url').val()+'users/getContacts/'+data.import,
                    success: function(data) {
                      $('.share .right-side').html(data);
                    }
                  });
      });
    }
  });

  $('.email-login .find-contacts').live('click', function(ev){
    ev.preventDefault();
    var $form = $('#email-form'),
          email = $form.find( 'input[name="username"]' ).val(),
          password = $form.find( 'input[name="password"]' ).val(),
          url = $form.attr( 'action' );
    $.post( url, { username: email, password: password },
      function( data ) {
        var result = $.parseJSON(data);
        var cancel = false;
        var importer;

        $('.share .right-side').html('Importing Contacts...<br/><img src="'+$('#base_url').val()+'application/images/ajax.gif'+'" alt=""/><br/><a href="#" class="action" id="cancel-import">Cancel</a>');
        $('#cancel-import').click(function(ev){
          ev.preventDefault();
          importer.abort();
          $('.share .right-side').html('Import Canceled');
        });

        importer = $.ajax({
                    url: $('#base_url').val()+'users/getContacts/'+result.import,
                    success: function(data) {
                      $('.share .right-side').html(data);
                    }
                  });
    });
  });
});