$(function()
{
  var url = $('#base_url').val()+'ajax/featuredEntries/0/6/';
  $.getJSON(url,function(data)
  {
    for(var i = 0; i < data.length; i++)
    {
      var list_item = $('<div class="featured-entry"><a href="'+data[i].link+'" title="View all '+data[i].num_entries+'"><img src="'+data[i].image+'" alt="idea entry for '+data[i].project_name+'" class="featured-entry" /><br />View all '+data[i].num_entries+' Entries</a></div>');
      $('div#featured-entries').append(list_item);
    }
    $('div:last','div#featured-entries').addClass('last');
    $('img:last','div#featured-entries').addClass('last');
  });

  $("#welcome").jCarouselLite({
    btnNext: '.next',
    btnPrev: '.prev',
    visible: 1,
    speed: 2000,
    pauseOnHover: true
    });
});

