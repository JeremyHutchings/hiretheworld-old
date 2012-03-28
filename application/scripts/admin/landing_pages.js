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
    if (obj.hasOwnProperty(item))
    {
      $('input[name="'+name+'['+item+']"]').val(obj[item]);
    }
  }
}

$(function()
{
  $('select[name="niche"]').live('change', function()
  {
    // Save the current value of files
    $('input[name="niche"]').val($('select[name="niche"] option:selected').text());

    // Clear
    $('#list_items_container').html('');
    $('form input[type="text"]').val('');
    $('form select').val('');
    $('form input[type="checkbox"]').prop("checked", false);

    if($(this).val() != "")
    {
      var url = $('#base_url').val()+'admin/landing_pages/'+encodeURIComponent($('select[name="niche"] option:selected').text());
      $.get(url, function(data)
      {
        // HEADER
        $('select[name="HEADER[header_style]"]').val(data.HEADER.header_style);
        $('input[name="HEADER[first_header]"]').val(data.HEADER.first_header);
        $('input[name="HEADER[second_header]"]').val(data.HEADER.second_header);

        // CONTENT
        setInput(data.CONTENT, 'CONTENT');

        // LIST
        $('input[name="LIST[list_items_count]"]').val(data.LIST.list_items_count);
        for(var item in data.LIST.list_item)
        {
           $('#list_items_container').append('<div class="span-6"><label for="LIST[list_item][]">List Item:</label></div>'+
              '<div class="span-10"><input type="text" name="LIST[list_item][]" value="'+data.LIST.list_item[item]+'"></div><br />');
        }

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
          }
        }

        // CONTESTS
        setInput(data.CONTESTS, 'CONTESTS');

        // MAIN_IMAGE
        setInput(data.MAIN_IMAGE, 'MAIN_IMAGE');

      }, 'json');
    }
  });

  $('input[type="submit"]').live('click', function(ev)
  {
    ev.preventDefault();
    if($('select[name="niche"]').val() != '')
    {
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      $('form').ajaxSubmit(
      {
        dataType: 'json',
        success: function(data)
        {
          if( data.success )
          {
            alert("Saved");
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

  $('#advanced-link').live('click', function()
  {
    if($('#advanced-config:hidden').length > 0)
    {
      $('#advanced-config').slideDown();
    }
    else
    {
      $('#advanced-config').slideUp();
    }
  });
});
