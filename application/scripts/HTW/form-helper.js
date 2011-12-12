var baseURL = $('#base_url').val();

// Event handler for textareas that have maximum length
function countChars(ev) {
  var current_length = $(this).val().length;
  var max_length = $(this).attr('maxlength');
  var length_remaining = max_length - current_length;
  var name = $(this).attr('name');
  var span = $('.char-count', 'label[for="'+name+'"]');
  span.text(max_length - current_length);
  
  if( length_remaining < 10 && !span.hasClass('error') )
    $(this).val() = field.val().substring(0,maxlen);
  else if( length_remaining > 10 )
    span.removeClass('error');
}

// Wrapper function for error pop-ups
function showMessage(message) {
  $.fallr('show', { content: message } );
}

// Event handler for the AJAX file remover links
function fileRemover(ev){
  var link = $(this);
  ev.preventDefault();
  var url = $('#base_url').val() + 'files/delete/' + $(this).attr('id');
  var ts = new Date().getTime();
  $.getJSON(url, {NoCache: ts}, function(data) {
    if( data.success ) link.parent().remove();
    else showMessage(data.message);
  });
}

// Adds a div for a given file description. Is used for multiple files upload
function fileAdder(data){
  $('input[name="attachment"]').val('');
  $('div#files-container').append(
     '<div class="span-11 last file">'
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
