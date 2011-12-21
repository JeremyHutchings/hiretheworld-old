$(function()
{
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

  var showTooltip = function() {
    $('div.instance-title.tooltip-hover').each(function(){
      var link = $(this).next('input[name="img_link"]').val().replace(/&amp;/g, '&');
      var self = $(this);
      self.qtip({
        content: 
        {
          // Set the text to an image HTML string with the correct src URL to the loading image you want to use
          text: '<img class="throbber" src="'+link+'" alt= "loading..."/>',
          title: {
             text: 'Winning entry for '+$(this).text(), // Give the tooltip a title using each elements text
          }
         },
        position: {
          my: 'right center',
          at: 'left center',
          viewport: $(window),
        },
        style: {
          classes: 'ui-tooltip-light',
          width: 370
        },
        show: {
          solo: true
        }
      });
    });

    $('span#detail-star-rating').each(function(){
      var self = $(this);
      self.qtip({
        content: self.prev('div#star-ratings'),
        position: {
            my: 'bottom center',
            at: 'top center'
          },
        style: {
          classes: 'ui-tooltip-light',
            width: 240
        }
      });
    })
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