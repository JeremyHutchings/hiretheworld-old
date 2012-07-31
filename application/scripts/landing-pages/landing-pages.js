function loadContestSelection() {
  $.get($('#base_url').val() + 'admin/contest_selection/' + $('#niche_list').val() + '/' + $('#niche_type').val(), function (data) {
    $('#contest-list').html(data.view);
    $('.contest_selection_checkbox').each(function (ev){
      var re = new RegExp("\\b(" + $(this).val() + ")\\b", 'g');
      if($('#contest_ids').val().match(re, "") != null) {
        $(this).siblings('img').css('border-color', '#0978be');
        $(this).prop("checked", true);
      }
    });
    $('.contest_selection_checkbox').change(function (ev) {
      if($(this).is(':checked')) {
        $(this).siblings('img').css('border-color', '#0978be');
        if($('#contest_ids').val() == '') {
          $('#contest_ids').val($(this).val());
        } else {
          $('#contest_ids').val( $('#contest_ids').val() + ',' + $(this).val());
        }
      } else {
        $(this).siblings('img').css('border-color','transparent');
        var re = new RegExp("(^|,)(" + $(this).val() + ")\\b", 'g');
        $('#contest_ids').val($('#contest_ids').val().replace(re, ""));
        $('#contest_ids').val($('#contest_ids').val().replace(/^,/, ""));
      }
    });
    $('#contest-list img').click( function (ev) {
      $(this).siblings('.contest_selection_checkbox').trigger('click');
    });
  }, 'json');
}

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

$(document).ready( function() {

    $(window).scroll( function() {
        if ($(window).scrollTop() > $('.navbar').offset().top)
            $('#menu').addClass('floating');
        else
            $('#menu').removeClass('floating');
    } );

    $('#save-button').click(function (ev) {
      ev.preventDefault();
      var href = $(this).attr('href');
      $.post($('#base_url').val() + 'admin/new_landing_pages/' + $('#page_id').val() + '/save/', $("#edit-form").serialize(), function (data) {
        if(/^\d+$/.test(data)) {
          window.location = href + data;
        }
      });
    });

    $('#page_id').change(function (ev) {
      window.location = $('#base_url').val() + 'admin/new_landing_pages/' + $('#page_id').val();
    });

    $('#niche_list').live('change', function (ev) {
      loadContestSelection();
    });

    $('#niche_type').live('change', function (ev) {
      loadContestSelection();
    });

    $('#add-contests').live('click', function (ev) {
      ev.preventDefault();
      $('#contest-selection').slideToggle();
      loadContestSelection();
    });

} );