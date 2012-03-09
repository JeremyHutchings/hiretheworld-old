function updateMessage(){
  var base_url = $('#base_url').val();
  var assignment_id = $('input[name="assignment_id"]').val();
  var ts = new Date().getTime();
  $("div#uploads").slideUp();
  $("div#files").animate({ 'marginTop':'18px'});
  $('div#files').load(base_url+'freelance/assignments/files/'+assignment_id+' div#files table', {NoCache: ts});
}


$(function(){

   $('a.btn-upload').click(function(ev){
    ev.preventDefault();
     if ($("div#uploads").is(":hidden")) {
      $("div#uploads").slideDown();
      $("div#files").animate({ 'marginTop': "0px"});
    } else {
      $("div#uploads").slideUp();
      $("div#files").animate({ 'marginTop':'18px'});
    }
  });

});
