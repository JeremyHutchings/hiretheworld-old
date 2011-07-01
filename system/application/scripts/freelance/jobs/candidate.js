$(function()
{
  var hire_link = $('a#hire');
  var reject_link = $('a#reject');
  var interview_link = $('a#interview');
  $('a#interview').click(function(ev)
  {
    ev.preventDefault();
    $('input[name="interview"]').val(true).clone().appendTo('form[name="message"]');
    $('input[name="subject"]').val('Invitation to Interview');
    $('#message-box').dialog('option','title','Interview '+receiver.val());
    $('#message-box').dialog('open');
  });
  $('a#hire').click(function(ev)
  {
    ev.preventDefault();
    $('#hire-box').dialog('option','title','Hire '+receiver.val());
    $('#hire-box').dialog('open');
  });
  $('a#reject').click(function(ev)
  {
    ev.preventDefault();
    if( confirm('Are you sure you want to reject this application?') )
    {
      var job_id = $('input[name="job_id"]').val();
      var candidate_id = $('input[name="receiver_id"]').val();
      var receiver = $('input[name="candidate_name"][type="hidden"]').val();
      var url = $('#base_url').val()+'freelance/jobs/rejectCandidate/'+job_id+'/'+candidate_id+'/';
      $.get(url,function(data)
      {
        if( data == true )
        {
          $('#dialog-message').text(receiver+'\'s application was rejected');
          $('#dialog-message').dialog('open');
          reject_link.remove();
          app_status_div.html('<strong>Rejected</strong>');
        }
        else
          alert('An error has occured. If this problem continues to happen please contact us via email ( support@hiretheworld.com ) or phone ( 1-888-771-9675 )');
      }) 
    }
  })
});
