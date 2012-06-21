var baseURL = $('#base_url').val();

// Event handler for textareas that have maximum length
function countChars(ev) {
  var current_length = $(this).val().length;
  var max_length = $(this).attr('maxlength');

  //This value reflects the number of newline characters.  Browsers count it as 2 characters.
  //However, Javascript counts it as 1.  This allows us to accurately tell the # of chars.
  var value = (current_length - $(this).val().replace(/(\r\n|\n|\r)/g,"").length);
  var length_remaining = max_length - current_length - value;
  var name = $(this).attr('name');
  var span = $('.char-count', 'label[for="'+name+'"]');
  span.text(length_remaining);

  //This makes sure that copy and paste doesn't allow over 500 characters to be put in field.
  $(this).val($(this).val().substring(0,(max_length - value)));

  if( length_remaining < 10 && !span.hasClass('error') )
    span.addClass('error');
  else if( length_remaining > 10 )
    span.removeClass('error');
}

function fillCountryCode(oSel, input) {
  var url = $('#base_url').val() + 'ajax/countryCode/' + oSel + '/';

  if(typeof input == 'undefined')
    input = $('input[name="country_code"]');

  $.getJSON(url, function(country)
  {
    var c = country.country_code.split('-');
    $(input).val(c[0]).change();
    if(c.length > 1)
    {
      $(input).siblings('input[name="area_code"]').val(c[1]).change();
      $(input).siblings('input[name="registration_area_code"]').val(c[1]).change();
    }

  });
}

function setRequired() {
  $('input.required, select.required, textarea.required, input.needed, select.needed, textarea.needed').each(function() {

    if(!/\*/i.test($(this).siblings('label').children('span').text()) && $(this).siblings('label').length > 0)
    {
      $(this).siblings('label').append('<span style="color: red;"> *</span>');
    }
    else if(!/\*/i.test($(this).parent().parent().find('label').children('span').text()))
    {
      $(this).parent().parent().find('label').each(function()
      {
        if( !$(this).hasClass('not-required') )
        {
          $(this).append('<span style="color: red;"> *</span>');
        }
      });
    }
    // TODO fix this to be a css rule later, once the style is finalised by michelle/dunc
  });
}

function unsetRequired() {
  $('input.required, select.required, textarea.required, input.needed, select.needed, textarea.needed').each(function()
  {
    console.log('unsetRequired - ' + $(this).attr('name'));
    $('span', $(this).siblings('label')).remove();
    $('span', $(this).parent().find('label')).remove();
    // TODO fix this to be a css rule later, once the style is finalised by michelle/dunc
  });
}

function changeCountry(ev) {
  var state_div = $('#state-div'),
      url = $('#base_url').val()+'ajax/provinces/'+$(this).val()+'/';
  $.getJSON(url, function(data) {
    if ( data.length > 0 ) {
      var options = '<select name="state" class="required account-info cc-info"><option value="">Select One ...</option>';
      for ( i = 0; i < data.length; i++ ) {
        options += '<option value="'+data[i].code+'">'+data[i].name+'</option>';
      }
      options += '</select><span style = "color: red;"> *</span>';
      state_div.html(options);
      state_div.children('select').autoFill( { type : 'province' } );
      state_div.children('select').focus();
    } else {
      var input = $('<input type="text" name="state" class="account-info cc-info" maxlength = "50" />');
      state_div.html('');
      $('#state-div').append(input);
      input.autoFill( { type : 'province' } );
      state_div.children('input').focus();
    }
  });
}

// Wrapper function for error pop-ups
function showMessage(message) {
  $.fallr('show', { content: message } );
}

// Event handler for the AJAX file remover links
function fileRemover(ev){
  var link = $(this);
  ev.preventDefault();
  var url = $('#base_url').val() + 'files/delete/' + $(this).attr('id') + '/';
  var ts = new Date().getTime();
  $.getJSON(url, {NoCache: ts}, function(data) {
    if( data.success ) link.parent().remove();
    else showMessage(data.message);
  });
}

// Adds a div for a given file description. Is used for multiple files upload
function fileAdder(data, spanLength){
  spanLength = spanLength || 11;
  $('input[name="attachment"]').val('');
  $('div#files-container').append(
     '<div class="span-' + spanLength + ' last file">'
    +'<a href="'+data.file.link+'" class="file" target="_blank">'+data.file.name+'</a>&nbsp;'
    +'<a href="#" class="file-remover" id="'+data.file.id+'">(-) Remove file</a>'
    +'</div>');
  }

// Display help tooltips on hover for controls that have the .help class
// Fetch tooltip content from the next element with a .help-content class
$('.help').each(function(index){
  $(this).qtip({
    content: $(this).next('.help-content').html(),
    style: {
      classes: 'ui-tooltip-dark ui-tooltip-tipsy'
    },
    position: {
      my: 'left center',
      at: 'right center'
    },
    show: 'mouseover',
    hide: 'mouseout'
  });
});
