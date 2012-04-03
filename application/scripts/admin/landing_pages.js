/**
* Takes in a JSON object and set the value of the input with the name of each of its properties to the value in the object
*
* @param[in]  obj  The JSON object to iterate over
* @param[in]  name  The of the section that the JSON object represents
*
*/
function setInput(obj, name)
{
  for(var item in obj)
  {
    if (obj.hasOwnProperty(item) && typeof obj[item] != 'object')
    {
      $('input[name="'+name+'['+item+']"]').val(obj[item]);
      $('input[name="'+name+'['+item+']"]').change();
    }
    else if(typeof obj[item] == 'object')
    {
      for(i in obj[item])
      {
        $('input[name="'+name+'['+item+']['+i+']"]').val(obj[item][i]);
        $('input[name="'+name+'['+item+']['+i+']"]').change();
      }
    }
  }
}

/**
* Adds a sample contest to the list of sample contests to display
*
* @param[in]  val  The id of the contest to add to the list of sample contests
*
*/
function addContest(val)
{
  var re = new RegExp('[\s,]'+val+'[\s,]');
  var reS = new RegExp('^'+val+'[\s,]');
  var reE = new RegExp('[\s,]'+val+'$');
  if(!re.test($('input[name="CONTESTS[ids]"]').val()) && !reS.test($('input[name="CONTESTS[ids]"]').val()) && !reE.test($('input[name="CONTESTS[ids]"]').val()))
  {
    if($.trim($('input[name="CONTESTS[ids]"]').val()).length > 0)
    {
      val = ','+val
    }

    $('input[name="CONTESTS[ids]"]').val($('input[name="CONTESTS[ids]"]').val() + val)
  }
}

/**
* Removes a contest from the list of sample contests to display
*
* @param[in]  val  The id of the contest to remove from the list of sample contests
*
*/
function removeContest(val)
{
  var contests = $('input[name="CONTESTS[ids]"]').val().split(',');
  var list = "";
  for(c in contests)
  {
    id = $.trim(contests[c]);
    if(id != val && id != "")
    {
      list += id+',';
    }
  }
  list = list.substring(0, list.length - 1);
  $('input[name="CONTESTS[ids]"]').val(list);
}


/**
* Checks all of the sample contests currently in the list
*/
function addContests()
{
  var contests = $('input[name="CONTESTS[ids]"]').val().split(',');
  for(c in contests)
  {
    id = $.trim(contests[c]);
    $('div.contest_'+id+' input[type="checkbox"].contest_selection_checkbox').attr('checked', true);
  }
}

/**
* Clears all of the checked sample contests
*/
function removeContests()
{
  $('input[type="checkbox"].contest_selection_checkbox').attr('checked', false);
}

/**
* Reads the value of the keywords textarea and returns an array of keywords
*
* @return An array of the keywords for the page
*
*/
function getKeywords()
{
  var keywords = new Array();
  var input = $('#keywords textarea').val().split(/\r?\n?[\r\n]+/mig);
  for(var word in input)
  {
    keywords.push(input[word]);
  }
  return keywords;
}

/**
* Reads all input which will appear on the page and concatenates it into a string
*
* @return A string with the body of the page
*
*/
function getBody()
{
  var body = $('#first_header textarea').val() + ' ' + $('#second_header textarea').val();

  $('div[id^="content_"] textarea').each(function ()
  {
    body = body + ' ' + $(this).val();
  });

  $('textarea[name^="list_item_"]').each(function ()
  {
    body = body + ' ' + $(this).val();
  });

  return body;
}

$(function()
{
  $('select[name="files"]').live('change', function()
  {
    // Clear
    $('#basic_list_items_container').html('');
    $('#list_items_container').html('');
    $('#contest_selection_list').html('');

    $('input[type="text"]').val('');
    $('textarea').val('');
    $('select').not(this).val('');
    $('input[type="checkbox"]').prop("checked", false);

    if($(this).val() != "")
    {
      var url = $('#base_url').val()+'admin/landing_pages/'+encodeURIComponent($(this).val());
      $.get(url, function(data)
      {
        // CONFIG_INFO
        $('select[name="niche"]').val(data.CONFIG_INFO.niche);
        $('select[name="niche"]').change();
        $('select[name="layout_type"]').val(data.CONFIG_INFO.layout_type);
        $('select[name="layout_type"]').change();

        // HEADER
        $('select[name="HEADER[header_style]"]').val(data.HEADER.header_style);
        $('input[name="HEADER[first_header]"]').val(data.HEADER.first_header);
        $('input[name="HEADER[second_header]"]').val(data.HEADER.second_header);
        $('select[name="HEADER[header_style]"]').change();
        $('input[name="HEADER[first_header]"]').change();
        $('input[name="HEADER[second_header]"]').change();

        // CONTENT
        setInput(data.CONTENT, 'CONTENT');

        // LIST
        var i = 0;
        while(i < data.LIST.list_items_count)
        {
          if($('#basic_list_items_container').find('textarea[name="list_item_'+i+'"]').length == 0)
          {
            $('#basic_list_items_container').append('<div><div class="span-4 first"><label for="list_item_'+i+'">List Item:</label></div><div class="append-bottom span-10"><textarea name="list_item_'+i+'" cols="90" rows="12"></textarea></div><br /></div>');
            $('#list_items_container').append('<div><div class="span-4 first"><label for="LIST['+i+'][]">List Item:</label></div><div class="span-10"><input type="text" name="LIST[list_item]['+i+']" class="list_item"></div><br /></div>');
          }

          i++;
        }
        setInput(data.LIST, 'LIST');

        // CATEGORY
        setInput(data.CATEGORY, 'CATEGORY');

        // PAGE_INFO
        setInput(data.PAGE_INFO, 'PAGE_INFO');

        // CONTENT_FLAGS
        for(var item in data.CONTENT_FLAGS)
        {
          if (data.CONTENT_FLAGS.hasOwnProperty(item))
          {
            $('input[name="CONTENT_FLAGS['+item+']"]').prop("checked", data.CONTENT_FLAGS[item]);
            $('input[name="CONTENT_FLAGS['+item+']"]').change();
          }
        }

        // CONTESTS
        setInput(data.CONTESTS, 'CONTESTS');

        // MAIN_IMAGE
        setInput(data.MAIN_IMAGE, 'MAIN_IMAGE');

        // KEYWORDS
        setInput(data.KEYWORDS, 'KEYWORDS');

      }, 'json');
    }
    else
    {
    }
  });

  $('select[name="niche"]').live('change', function()
  {
    if($(this).val() != "")
    {
      var url = $('#base_url').val()+'admin/contest_selection/'+$(this).val();
      $.get(url, function(data)
      {
        $('#contest_selection_list').html(data.view);
        $('input[name="CONTESTS[ids]"]').change();
      }, 'json');
    }
  });

  $('input[type="submit"]').live('click', function(ev)
  {
    if($(this).attr('name') == 'check_seo')
    {
      return;
    }
    ev.preventDefault();
    if($('select[name="niche"]').val() != '')
    {
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      var name = $(this).attr('name');
      var url = $('form').attr('action');

      if( name == "preview")
      {
        url += 'preview/';
      }

      $('form').ajaxSubmit(
      {
        dataType: 'json',
        url: url,
        success: function(data)
        {
          if( data.success )
          {
            alert("Saved");
            $("IFRAME").parent().show();
            $("IFRAME").attr('src', data.url);
          }
          else
          {
            alert(data.error);
          }
          $.modal.close();
        },
        error: function(data)
        {
          alert("Could not save "+data);
          $.modal.close();
        }
      });
    }
  });

  $('#advanced-link').live('click', function(ev)
  {
    ev.preventDefault();
    if($('#advanced-config:hidden').length > 0)
    {
      $('#advanced-config').slideDown();
    }
    else
    {
      $('#advanced-config').slideUp();
    }
  });

  $('.add-list-item').live('click', function(ev)
  {
    ev.preventDefault();
    var i = $('.list_item').length;
    $('#basic_list_items_container').append('<div><div class="span-4 first"><label for="list_item_'+i+'">List Item:</label></div><div class="append-bottom span-10"><textarea name="list_item_'+i+'" cols="90" rows="12"></textarea></div><br /></div>');
    $('#list_items_container').append('<div><div class="span-4 first"><label for="LIST[list_item]['+i+']">List Item:</label></div><div class="span-10"><input type="text" name="LIST[list_item]['+i+']" class="list_item" /></div><br /></div>');
    $('input[name="LIST[list_items_count]"]').val($('.list_item').length);
    $('input[name="LIST[list_items_count]"]').change();

  });

  $('.remove-list-item').live('click', function(ev)
  {
    ev.preventDefault();
    var i = $('.list_item').length - 1;
    $('textarea[name="list_item_'+i+'"]').parent().parent().remove();
    $('input[name="LIST[list_item]['+i+']"]').parent().parent().remove();
    $('input[name="LIST[list_items_count]"]').val($('.list_item').length);
    $('input[name="LIST[list_items_count]"]').change();
  });

  $('select[name="layout_type"]').live('change', function()
  {
    // Clear
    $('#basic_list_items_container').html('');
    $('#list_items_container').html('');
    $('#contest_selection_list').html('');

    if($(this).val() == 0)
    {
      $('#first_header, #second_header, #image, #alt_text, #page_description, #page_title, #list_items, #url, #displayName, #nicheList, #contest_selection, #keywords').slideDown();
      $('#content_block_1, #content_block_step_1, #content_block_step_2, #content_block_step_3').slideDown();
      $('select[name="HEADER[header_style]"]').val('1');
      $('input[name="CONTENT_FLAGS[start_contest_now]"]').attr('checked', false);
      $('input[name="CONTENT_FLAGS[get_now_button_1]"]').attr('checked', true);
      $('input[name="CONTENT_FLAGS[three_simple_steps]"]').attr('checked', true);
      $('input[name="CONTENT_FLAGS[contest_samples]"]').attr('checked', true);
      $('input[name="CONTENT_FLAGS[under_samples_tagline]"]').attr('checked', false);
      $('input[name="CONTENT_FLAGS[great_designs]"]').attr('checked', false);
      $('input[name="CONTENT_FLAGS[recent_contests]"]').attr('checked', true);
      $('input[name="CONTENT_FLAGS[faq]"]').attr('checked', true);
      $('input[name="CONTENT_FLAGS[get_now_button_2]"]').attr('checked', true);
      $('input[name="PAGE_INFO[current]"]').val('design');

      var count = 3;
    }
    else if($(this).val() == 1)
    {
      $('#first_header, #second_header, #image, #alt_text, #page_description, #page_title, #list_items, #url, #displayName, #nicheList, #contest_selection, #keywords').slideDown();
      $('#content_block_1, #content_block_2, #content_block_middle, #content_block_step_1, #content_block_step_2, #content_block_step_3').slideDown();
      $('select[name="HEADER[header_style]"]').val('2');
      $('input[name="CONTENT_FLAGS[start_contest_now]"]').attr('checked', false);
      $('input[name="CONTENT_FLAGS[get_now_button_1]"]').attr('checked', true);
      $('input[name="CONTENT_FLAGS[three_simple_steps]"]').attr('checked', true);
      $('input[name="CONTENT_FLAGS[contest_samples]"]').attr('checked', true);
      $('input[name="CONTENT_FLAGS[under_samples_tagline]"]').attr('checked', false);
      $('input[name="CONTENT_FLAGS[great_designs]"]').attr('checked', false);
      $('input[name="CONTENT_FLAGS[recent_contests]"]').attr('checked', false);
      $('input[name="CONTENT_FLAGS[faq]"]').attr('checked', true);
      $('input[name="CONTENT_FLAGS[get_now_button_2]"]').attr('checked', true);
      $('input[name="PAGE_INFO[current]"]').val('design');

      var count = 3;
    }
    else if($(this).val() == 2)
    {
      var count = 0;
    }
    else
    {
      $('#first_header, #second_header, #image, #alt_text, #page_description, #page_title, #list_items, #url, #displayName, #nicheList, #contest_selection, #keywords').slideUp();
      $('#content_block_1, #content_block_2, #content_block_3, #content_block_middle, #content_block_step_1, #content_block_step_2, #content_block_step_3').slideUp();
      var count = 0;
    }

    $('input[name="LIST[list_items_count]"]').val(count);
    var i = 0;
    while(i < count)
    {
       $('#basic_list_items_container').append('<div><div class="span-4 first"><label for="list_item_'+i+'">List Item:</label></div><div class="append-bottom span-10"><textarea name="list_item_'+i+'" cols="90" rows="12"></textarea></div><br /></div>');
       $('#list_items_container').append('<div><div class="span-4 first"><label for="LIST[list_item]['+i+']">List Item:</label></div><div class="span-10"><input type="text" name="LIST[list_item]['+i+']" class="list_item" /></div><br /></div>');
       i++;
    }
  });

  // Input Synchronization
  $('#first_header textarea, input[name="HEADER[first_header]"]').live('change', function() { $('#first_header textarea, input[name="HEADER[first_header]"]').val($(this).val()) } );
  $('#second_header textarea, input[name="HEADER[second_header]"]').live('change', function() { $('#second_header textarea, input[name="HEADER[second_header]"]').val($(this).val()) } );
  $('#image input, input[name="MAIN_IMAGE[image]"]').live('change', function() { $('#image input, input[name="MAIN_IMAGE[image]"]').val($(this).val()) } );
  $('#alt_text input, input[name="MAIN_IMAGE[alt_text]"]').live('change', function() { $('#alt_text input, input[name="MAIN_IMAGE[alt_text]"]').val($(this).val()) } );
  $('#page_title input, input[name="PAGE_INFO[page_title]"]').live('change', function() { $('#page_title input, input[name="PAGE_INFO[page_title]"]').val($(this).val()) } );
  $('#page_description textarea, input[name="PAGE_INFO[page_description]"]').live('change', function() { $('#page_description textarea, input[name="PAGE_INFO[page_description]"]').val($(this).val()) } );

  $('#content_block_1 textarea, input[name="CONTENT[content_block_1]"]').live('change', function() { $('#content_block_1 textarea, input[name="CONTENT[content_block_1]"]').val($(this).val()) } );
  $('#content_block_2 textarea, input[name="CONTENT[content_block_2]"]').live('change', function() { $('#content_block_2 textarea, input[name="CONTENT[content_block_2]"]').val($(this).val()) } );
  $('#content_block_3 textarea, input[name="CONTENT[content_block_3]"]').live('change', function() { $('#content_block_3 textarea, input[name="CONTENT[content_block_3]"]').val($(this).val()) } );
  $('#content_block_middle textarea, input[name="CONTENT[content_block_middle]"]').live('change', function() { $('#content_block_middle textarea, input[name="CONTENT[content_block_middle]"]').val($(this).val()) } );
  $('#content_block_step_1 textarea, input[name="CONTENT[content_block_step_1]"]').live('change', function() { $('#content_block_step_1 textarea, input[name="CONTENT[content_block_step_1]"]').val($(this).val()) } );
  $('#content_block_step_2 textarea, input[name="CONTENT[content_block_step_2]"]').live('change', function() { $('#content_block_step_2 textarea, input[name="CONTENT[content_block_step_2]"]').val($(this).val()) } );
  $('#content_block_step_3 textarea, input[name="CONTENT[content_block_step_3]"]').live('change', function() { $('#content_block_step_3 textarea, input[name="CONTENT[content_block_step_3]"]').val($(this).val()) } );

  $('textarea[name*="list_item_"], input[name*="LIST[list_item]["]').live('change', function() { var i = ($(this).attr('name')).match(/\d+/)[0]; $('textarea[name="list_item_'+i+'"], input[name="LIST[list_item]['+i+']"]').val($(this).val()) } );

  $('input[name="url"], input[name="PAGE_INFO[category]"]').live('change', function() { $('input[name="url_hidden"], input[name="url"], input[name="PAGE_INFO[category]"]').val($(this).val()) } );
  $('input[name="displayName"], input[name="CATEGORY[category_text]"]').live('change', function() { $('input[name="displayName"], input[name="CATEGORY[category_text]"]').val($(this).val()) } );

  $('#keywords textarea').live('change', function() { $('input[name="KEYWORDS[keywords]"]').val($(this).val().replace(/,/mig,'\\,').replace(/\r?\n?[\r\n]+/mig,',')) } );
  $('input[name="KEYWORDS[keywords]"]').live('change', function() { $('#keywords textarea').val($(this).val().replace(/([^\\]),/mig,'$1\n').replace(/\\,/mig,'\,')) } );

  $('input[type="checkbox"].contest_selection_checkbox').live('change', function() { if($(this).attr('checked')) { addContest($(this).val()) } else { removeContest($(this).val()) } } );
  $('input[name="CONTESTS[ids]"]').live('change', function() { removeContests(); addContests() } );

  $('select[name="niche"]').live('change', function() { $('input[name="CONFIG_INFO[niche]"]').val($(this).val()) } );
  $('select[name="layout_type"]').live('change', function() { $('input[name="CONFIG_INFO[layout_type]"]').val($(this).val()) } );

  //////////////////////////////////////////////////////////////////////
  //
  // SEO Rules
  //
  //////////////////////////////////////////////////////////////////////

  // Keywords in Page Title
  function SEO_keywords_title()
  {
    var title = $('#page_title input').val();
    var keywords = getKeywords();

    for(keyword in keywords)
    {
      var regex = new RegExp(keywords[keyword], 'mig');
      var count = title.match(regex);

      if (count == null || count.length < 1)
      {
        $('#page_title input').qtip({content: { text:"The page title doesn't contain the keyword "+keywords[keyword] }, position: { my: 'left center', at: 'right center', container: $('#page_title').parent() }, hide: false });
        $('#page_title input').qtip('show');
        return false;
      }
      else if (count.length > 2)
      {
        $('#page_title input').qtip({content: { text:"The page title contains the keyword "+keywords[keyword] + " " + count.length + " times. Each keywords should appear in the page title at least once and no more than twice" }, position: { my: 'left center', at: 'right center', container: $('#page_title').parent() }, hide: false });
        $('#page_title input').qtip('show');
        return false;

      }
    }
    return true;
  }

  // Keywords Position in Title
  function SEO_keywords_title_position()
  {
    var title = $('#page_title input').val();
    var title_first_part = title.length/4;
    var keywords = getKeywords();

    for(keyword in keywords)
    {
      if(title.toLowerCase().indexOf(keywords[keyword].toLowerCase()) <= title_first_part)
      {
        return true;
      }
    }

    $('#page_title input').qtip({content: { text:"The page title doesn't contain any keywords in the first 25%."}, position: { my: 'left center', at: 'right center', container: $('#page_title').parent() }, hide: false });
    $('#page_title input').qtip('show');
    return false;
  }

  // Page Title 66 or Fewer Characters
  function SEO_title_length()
  {
    if($('#page_title input').val().length > 66)
    {
      $('#page_title input').qtip({content: { text:"Please keep the length of the page title to under 66 characters" }, position: { my: 'left center', at: 'right center', container: $('#page_title').parent() }, hide: false });
      $('#page_title input').qtip('show');
      return false;
    }
    return true;
  }

  // Page Title SEO
  $('#page_title input').live('change', function()
  {
    $('#page_title input').qtip('destroy');
    if(SEO_keywords_title() && SEO_keywords_title_position() && SEO_title_length())
    {
      $('#page_title input').qtip('destroy');
    }
  });

  // Keywords in Page Description
  function SEO_keywords_page_description()
  {
    var text = $('#page_description textarea').val();
    var keywords = getKeywords();

    for(keyword in keywords)
    {
      var regex = new RegExp(keywords[keyword], 'mig');
      var count = text.match(regex);

      if (count == null || count.length < 1)
      {
        $('#page_description textarea').qtip({content: { text:"The page description does not contain the keyword "+keywords[keyword]+"." }, position: { my: 'left center', at: 'right center', container: $('#page_description').parent() }, hide: false });
        $('#page_description textarea').qtip('show');
        return false;
      }
      else if (count.length > 3)
      {
        $('#page_description textarea').qtip({content: { text:"The page description contains the keyword "+keywords[keyword]+" "+count.length+" times. Keyord should appear in the page description at least once and no more than three times." }, position: { my: 'left center', at: 'right center', container: $('#page_description').parent() }, hide: false });
        $('#page_description textarea').qtip('show');
        return false;

      }
    }
    return true;
  }

  // Page Description 156 or Fewer Characters
  function SEO_description_length()
  {
    if($('#page_description textarea').val().length > 156)
    {
      $('#page_description textarea').qtip({content: { text:"Please keep the length of the page description to under 156 characters." }, position: { my: 'left center', at: 'right center', container: $('#page_description').parent() }, hide: false });
      $('#page_description textarea').qtip('show');
      return false;
    }
    return true;
  }

  // Page Description SEO
  $('#page_description textarea').live('change', function()
  {
    $('#page_description textarea').qtip('destroy');
    if(SEO_keywords_page_description() && SEO_description_length())
    {
      $('#page_description textarea').qtip('destroy');
    }
  });

  // Keywords in Body
  function SEO_keywords_body()
  {
    var body = getBody();
    var keywords = getKeywords();

    for(keyword in keywords)
    {
      var regex = new RegExp(keywords[keyword], 'mig');
      var count = body.match(regex);
      if (count == null)
      {
        count = 0;
      }
      else
      {
        count = count.length;
      }
      if(count < 4)
      {
        $('#first_header textarea').qtip({content: { text:"The page contains the keyword "+keywords[keyword]+" "+count+" times. Each keyword should appear in the body at least 4 times." }, position: { my: 'left center', at: 'right center', container: $('#first_header').parent() }, hide: false });
        $('#first_header textarea').qtip('show');
        return false;
      }
    }
    return true;
  }

  // Characters in Body
  function SEO_characters_body()
  {
    var body = getBody().replace('\s', '');
    var keywords = getKeywords();

    if(body.length < 300)
    {
      $('#first_header textarea').qtip({content: { text:"The page should contain at least 300 characters." }, position: { my: 'left center', at: 'right center', container: $('#first_header').parent() }, hide: false });
      $('#first_header textarea').qtip('show');
      return false;
    }
    return true;
  }

  // Words in Body
  function SEO_words_body()
  {
    var body = getBody();
    var count = body.match(/\b\S+\b/mig);

    if(count == null || count.length < 50)
    {
      $('#first_header textarea').qtip({content: { text:"The page should contain at least 50 words." }, position: { my: 'left center', at: 'right center', container: $('#first_header').parent() }, hide: false });
      $('#first_header textarea').qtip('show');
      return false;
    }
    return true;
  }

  // Keywords in H1
  function SEO_keywords_H1()
  {
    if($('select[name="HEADER[header_style]"]').val() == 1)
    {
      var header = $('#first_header textarea');
    }
    else
    {
      var header = $('#second_header textarea');
    }

    var headerText = header.val();
    var keywords = getKeywords();

    for(keyword in keywords)
    {
      var regex = new RegExp(keywords[keyword], 'mig');
      var count = headerText.match(regex);

      if (count == null || count.length < 1)
      {
        header.qtip({content: { text:"The header does not contain the keyword "+keywords[keyword]+"." }, position: { my: 'left center', at: 'right center', container: header.parent().parent() }, hide: false });
        header.qtip('show');
        return false;
      }
      else if (count.length > 2)
      {
        header.qtip({content: { text:"The header contains the keyword "+keywords[keyword]+" "+count.length+" times. Keyword should appear in the header at least once and no more than twice." }, position: { my: 'left center', at: 'right center', container: header.parent().parent() }, hide: false });
        header.qtip('show');
        return false;

      }
    }
    return true;
  }

  // Keywords Position in H1
  function SEO_keywords_H1_position()
  {
    if($('select[name="HEADER[header_style]"]').val() == 1)
    {
      var header = $('#first_header textarea');
    }
    else
    {
      var header = $('#second_header textarea');
    }

    var headerText = header.val();
    var headerText_first_part = headerText.length/4;
    var keywords = getKeywords();

    for(keyword in keywords)
    {
      if(headerText.toLowerCase().indexOf(keywords[keyword].toLowerCase()) <= headerText_first_part)
      {
        return true;
      }
    }

    header.qtip({content: { text:"The H1 doesn't contain any keywords in the first 25%."}, position: { my: 'left center', at: 'right center', container: header.parent().parent() }, hide: false });
    header.qtip('show');
    return false;
  }

  // strong or em Tag in Body
  function SEO_strong_tag_body()
  {
    var body = getBody();
    var count = body.match(/(<strong>.*<\/strong>)|(<em>.*<\/em>)/mig);

    if(count == null || count.length < 1)
    {
      $('#first_header textarea').qtip({content: { text:"The page should contain a strong or em tag around a keyword." }, position: { my: 'left center', at: 'right center', container: $('#first_header').parent() }, hide: false });
      $('#first_header textarea').qtip('show');
      return false;
    }
    return true;
  }

  // Body SEO
  $('#first_header textarea, #second_header textarea, div[id^="content"] textarea, div[id^="list_item"] textarea').live('change', function()
  {
    $('#first_header textarea').qtip('destroy');
    $('#second_header textarea').qtip('destroy');
    if(SEO_keywords_body() && SEO_characters_body() && SEO_words_body() && SEO_keywords_H1() && SEO_keywords_H1_position() && SEO_strong_tag_body())
    {
      $('#first_header textarea').qtip('destroy');
      $('#second_header textarea').qtip('destroy');
    }
  });

  // Keywords in Image Alt
  function SEO_keywords_image_alt()
  {
    var alt = $('input[name="alt_text"]').val();
    var keywords = getKeywords();

    for(keyword in keywords)
    {
      if(alt.toLowerCase().indexOf(keywords[keyword].toLowerCase()) == -1)
      {
        $('input[name="alt_text"]').qtip({content: { text:"The image alt info does not contain the keyword "+keywords[keyword]+"." }, position: { my: 'left center', at: 'right center', container: $('input[name="alt_text"]').parent().parent() }, hide: false });
        $('input[name="alt_text"]').qtip('show');
        return false;
      }
    }

    return true;
  }

  // Image Alt SEO
  $('input[name="alt_text"]').live('change', function()
  {
    $('input[name="alt_text"]').qtip('destroy');
    if(SEO_keywords_image_alt())
    {
      $('input[name="alt_text"]').qtip('destroy');
    }
  });


  // Keywords in URL
  function SEO_keywords_URL()
  {
    var url = $('#url input').val();
    var keywords = getKeywords();

    for(keyword in keywords)
    {
      var k = keywords[keyword].toLowerCase();
      k = k.replace(/\s+/mig, '-');
      if(url.toLowerCase().indexOf(k) != -1)
      {
        return true;
      }
    }

    $('#url input').qtip({content: { text:"The URL should contain one of the keyword."}, position: { my: 'left center', at: 'right center', container: $('#url').parent() }, hide: false });
    $('#url input').qtip('show');
    return false;
  }

  // URL SEO
  $('#url input').live('change', function()
  {
    $('#url input').qtip('destroy');
    if(SEO_keywords_URL())
    {
      $('#url input').qtip('destroy');
    }
  });

  // Run All SEO checks
  function SEO ()
  {
    $('#page_title input').qtip('destroy');
    if(SEO_keywords_title() && SEO_keywords_title_position() && SEO_title_length())
    {
      $('#page_title input').qtip('destroy');
    }

    $('#page_description textarea').qtip('destroy');
    if(SEO_keywords_page_description() && SEO_description_length())
    {
      $('#page_description textarea').qtip('destroy');
    }

    $('input[name="alt_text"]').qtip('destroy');
    if(SEO_keywords_image_alt())
    {
      $('input[name="alt_text"]').qtip('destroy');
    }


    $('#first_header textarea').qtip('destroy');
    $('#second_header textarea').qtip('destroy');
    if(SEO_keywords_body() && SEO_characters_body() && SEO_words_body() && SEO_keywords_H1() && SEO_keywords_H1_position() && SEO_strong_tag_body())
    {
      $('#first_header textarea').qtip('destroy');
      $('#second_header textarea').qtip('destroy');
    }

    $('#url input').qtip('destroy');
    if(SEO_keywords_URL())
    {
      $('#url input').qtip('destroy');
    }
  }

  $('textarea[name="keywords"]').live('change', function()
  {
    SEO();
  });

  $('input[name="check_seo"]').live('click', function(ev)
  {
    SEO();
    ev.stopPropagation();
  });

});
