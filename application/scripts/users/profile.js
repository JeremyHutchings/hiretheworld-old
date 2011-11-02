$(function(){
  $(".help").tooltip({position:"center right", offset: [0,10]});

  $("a.invitation").live('click',function(ev)
  {
    ev.preventDefault();
    var parent = $(this).parent().hide();
    parent.next().show();
    parent.parents('.invite-box-class').css({ 'background-color':'#FEF99C', 'border':'1px solid #FCDF3A' });
  });

  $('a.cancel-invitation').live('click',function(ev)
  {
    ev.preventDefault();
    $(this).parents('.invitation-details').hide().siblings('.invite-button').show().parents('.invite-box-class').css({ 'background-color':'', 'border':'' }).siblings('.invited-message-box').hide();
  });

  $('a.send-invitation').live('click',function(ev)
  {
    ev.preventDefault();
    if($(this).hasClass('disabled'))
      return;
    var data_div = $(this).parents('.invite-box-class');
    var invite_msg_div = data_div.siblings('.invited-message-box');
    $('form',data_div).validate();
    if( $('select[name="job_id"]',data_div).valid() )
    {
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      var candidate_id = $('input[name="candidate_id"]',data_div).val();
      var job_id = $('select[name="job_id"]',data_div).val();
      var invMsg = $('textarea[name="invite_msg"]', $('form.invMsgForm', data_div)).val();
      var url = $('#base_url').val() + 'freelance/jobs/invite/' + candidate_id + '/' + job_id;
      var job_name = data_div.find('select option:selected').text();
      $.getJSON(url,
        {msg: invMsg},
        function(data){
        if( data === true )
        {
          invite_msg = 'Invited to \"<a href="'+$('#base_url').val()+'freelance/jobs/view/'+job_id+'/invited/#applicants">'+job_name+'</a>\"<br />';
          invite_msg_div.append(invite_msg).show();
          // remove option from dropdown menu to prevent employer from re-inviting freelancer without refreshing
          data_div.find('select option:selected').remove();
          // clear message text
          $('textarea[name="invite_msg"]', $('#invite-box')).val("");
          // hides invite buttons (except for invited message) if no more jobs ("Select One ..." option always there)
          if ( $('option').size() == 1 )
          {
            $('#invite-box').slideUp();
          }
        }
        $.modal.close();
      })
    }
  });
  
  $('.invited-x').live('click',function(ev)
  {
    ev.preventDefault();
    $(this).parent().hide();
  });
  
  $('textarea[name="invite_msg"]').keyup(function(ev)
  {
    ev.preventDefault();
    var limit = parseInt($(this).attr('maxlength'),10),
        text = $(this).val(),
        chars = text.length;
    $(".count", $(this).closest('.invitation-details')).text(parseInt(limit-chars,10));
    if( chars >= limit )
    {
      $(".count", $(this).closest('.invitation-details')).text('0').css('color','#8A1F11');
      //var new_text = text.substr(0, limit);
      //$(this).val(new_text);
    }
    else
    {
      $(".count", $(this).closest('.invitation-details')).css('color','#484848');
    }
  });

  $('select[name="job_id"]').change(function(ev)
  {
    var job_id = $(this).val();
    if (job_id){
      var url = $('#base_url').val()+'users/inviteContractor/' + job_id;
      $.get(url, function(data)
      {
        if(data == 3){
          $('a.send-invitation').addClass('disabled');
          $('a.send-invitation').parent().removeClass('append-bottom');
          $('div#disabled-tooltip').show();
        }else {
          $('a.send-invitation').removeClass('disabled');
          $('a.send-invitation').parent().addClass('append-bottom');
          $('div#disabled-tooltip').hide();
        }
      });
    }
  });
});
