function updateMessage(){
  var base_url = $('#base_url').val();
  var job_id = $('input[name="job_id"]').val();
  var application_id = $('input[name="application_id"]').val();
  var ts = new Date().getTime();
  $('div.interview-thread').load(base_url+'freelance/applications/interviewThread/'+job_id+'/'+application_id, {NoCache: ts}, function(ev){
    $('div.interview-thread').scrollToEnd();
  });
}

$(function(){
  $('div.interview-thread').htwScroll({height: '405px', width: '725px'});
  $('div.interview-thread').scrollToEnd();
});
