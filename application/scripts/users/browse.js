$(function(){
  var timeOut;
  $('a.help').each(function() { $(this).qtip({content:{text: $(this).next('div.tooltip').html()}, show:{delay: 300}, position:{my:'bottom center', at: 'top center'}, style:{classes:'tooltip ui-tooltip-light ui-tooltip-rounded'} }); });
  $('a.help').hover(function() { $(this).css('cursor','default'); });
  $('a.help').click(function(ev){ev.preventDefault();});

  var submit = function()
  {
    $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
    $("form#filter-form").ajaxSubmit(
    {
      success: function(data){
        $('#browse-results').html(data);
        $('#browse-results .pagination a').attr('href','#');
        $.modal.close();
        $('a.help').each(function() { $(this).qtip({content:{text: $(this).next('div.tooltip').html()}, show:{delay: 300}, position:{my:'bottom center', at: 'top center'}, style:{classes:'tooltip ui-tooltip-light ui-tooltip-rounded'} }); });
        $('a.help').hover(function() { $(this).css('cursor','default'); });
        $('a.help').click(function(ev){ev.preventDefault();});
      }
    });
  };

  $(':checkbox').live('change',function(ev){

    var context = $(this).parents('div.portalContent');
    if ($(this).is('.filterAll') || $(this).attr('allow_multiple') === 'false')
    {
      var name = $(this).attr('name').split('[');
      name = name[0];
      $(':checkbox',context).not(this).attr('checked',!$(this).attr('checked'));
      $(':checkbox[parent="'+name+'"]').attr('checked','checked').change();
    }
    else {
      $(':checkbox.filterAll',context).attr('checked',false);
    }

    $('input[name="page_number"]','form#filter-form').val(1);

    if (typeof timeOut !== 'undefined') {
      clearTimeout(timeOut);
    }
    timeOut = setTimeout(submit, 600);
  });

  $('div.pagination a').live('click',function(ev)
  {
    ev.preventDefault();
    var page_number = '';
    if( $(this).parent('span').hasClass('next-link') )
      page_number = $('div.pagination:first span.current-link').text() * 1 + 1;
    else if( $(this).parent('span').hasClass('previous-link') )
      page_number = $('div.pagination:first span.current-link').text() * 1 - 1;
    else if( $(this).parent('span').hasClass('first-link') )
      page_number = 1;
    else if( $(this).parent('span').hasClass('last-link') )
      page_number = $('input[name="last-page-number"]').val();
    else
      page_number = $(this).text();
    $('input[name="page_number"]','form#filter-form').val(page_number);
    setTimeout(submit,0);
  });

  $('form#search-form').live('submit',function(ev)
  {
    var keyword = $('input[name="search"]',this).val();
    if( $('form#filter-form').length === 1 )
    {
      ev.preventDefault();
      $('input[name="search"]','form#filter-form').val(keyword);
      timeOut = setTimeout(submit, 1);
    }
  });

  $('a#search-button').live('click',function(ev)
  {
    ev.preventDefault();
    $('form#search-form').submit();
  });
});
