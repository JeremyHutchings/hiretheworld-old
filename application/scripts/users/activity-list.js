


$(function()
{

  var showTooltip = function() {
    $('div.instance-title.tooltip-hover').live('mouseover', function(){
      var link = $(this).prev('input[name="img_link"]').val().replace(/&amp;/g, '&');
      $(this).next('div.tooltip').find('div#image').html($('<img />', { src: link }));
    });

    $('div.instance-title.tooltip-hover').tooltip({
      position: 'top center',
      offset: [-20,0],
      relative: true
    }).dynamic();
  }

  var update = function(url) {
    $('#ajax-loader').modal({
      close: false,
      maxHeight: 70,
      maxWidth: 120
    });

    $.get(url, function(data){
      $('#list').html(data);
      // javascript doesn't support dots.  to catch all characters, we have to use a character class and its negation. DERP DERP DERP
      data = data.replace(/^[\s\S]*<!-- BEGIN CONTENT -->([\s\S]*)<!-- END CONTENT -->[\s\S]*$/, '$1');
      $('#thispage').val($('#this-page', $('#list')).html());
      var filter = $('input[name="current_filter"]').val();
      var order = $('input[name="current_order"]').val();
      $('select[name="entry_filter"]').val(filter);
      $('select[name="entry_sorter"]').val(order);
      $.modal.close();
      showTooltip();
    });
  }

  showTooltip();

	$('input[name="current_filter"]').val('all');
  $('input[name="current_order"]').val('desc');

  $('.pagination a').live('click', function(ev){
    ev.preventDefault();

    // track current page number
    var href = $(this).attr('href');
    $('input[name = "thispage"]').val(href.replace(/^[\s\S]*=(\d+)$/, '$1'));
    update(href);
  });

	$('select[name="entry_filter"]').live('change', function(ev)
	{
		var filter = $(this).val();
    var order = $('select[name="entry_sorter"]').val();
		var url = $('#base_url').val()+'users/updateFeedback/'+$('input[name="username"]').val()+'/';
		url += filter + '/' + order;
    update(url);
		$('input[name="current_filter"]').val(filter);
	});	
	
	$('select[name="entry_sorter"]').live('change', function(ev){
		var filter = $('select[name="entry_filter"]').val();
    var order = $(this).val();
    var url = $('#base_url').val()+'users/updateFeedback/'+$('input[name="username"]').val()+'/';
    url += filter + '/' + order;
    update(url);
    $('input[name="current_order"]').val(order);
	});
});