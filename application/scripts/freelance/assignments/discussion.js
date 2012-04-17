function updateMessage(){
  var base_url = $('#base_url').val();
  var job_id = $('input[name="job_id"]').val();
  var application_id = $('input[name="application_id"]').val();
  var ts = new Date().getTime();
  $('div.interview-thread').load(base_url+'freelance/applications/interviewThread/'+job_id+'/'+application_id, {NoCache: ts}, function(ev){
     $('div.interview').scrollTop($(this).height()+30);
  });
}

$(function(){

	$('div.interview').change(function(ev){
    $(this).scrollTop($(this).find('div.interview-thread').height()+30);
  }).change();

});
