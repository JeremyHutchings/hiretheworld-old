$(function()
{
  $('td').mouseover(function(ev){
    ev.preventDefault();
    $('.period-description').fadeIn();
  });
  $('td').mouseout(function(ev){
    ev.preventDefault();
    $('.period-description').fadeOut();
  });
  $('#join-contest').click(function(ev) // used to be #join-link, but #join-link has an empty jqDialog already bound to it, hence new name
  {
		ev.preventDefault();
    location.href = $('#base_url').val()+'viral-contests/contests/join/'+$('#contest-id').val();
    /*
		var content = $('div#legal-content').text();
    $.jqDialog.confirm(
      content,
      function()
      {
        location.href = $('#base_url').val()+'contests/join/'+$('#contest-id').val();
      }
    ); */
  });

  $('div.social-links span.nl').click(function(ev)
  {
    ev.preventDefault();
    var target  = $(this).attr('class').replace(' nl',''); 
    var content = $('div#not-logged-in').html();
    var labels = {
			yes: 'Register or Log in',
			no: 'Let\'s just share'
		};
    if( !$.jqDialog.init_done )
		{
      $.jqDialog.setLabels(labels);
		}
    $.jqDialog.confirm(
      content,
      function()
      {
        var redirect = escape(location.href+'#share='+target);
        location.href = $('#htw_url').val()+'users/login/?redirect='+redirect;
      },
      function()
      {
        $('div.social-links span.st_'+target+'_custom').click();
      }
    );
  });

  function autoShare()
  {
    var target = location.href.split('#share=');
    if( target.length > 1 )
    {
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      setTimeout(
        function()
        {
          $('div.social-links span.st_'+target[1]+'_custom').click(); 
          $.modal.close();
        },
        2000
      );
    }
  }
  
  autoShare();
});
