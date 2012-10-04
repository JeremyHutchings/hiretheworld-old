function reload_form(data)
{
  var form_data = $('#interval-form', data);
  $('#interval-form select[name=bucketsize]').replaceWith($('select[name=bucketsize]', form_data));
  $('#interval-form select[name=numbuckets]').replaceWith($('select[name=numbuckets]', form_data));
  $('#interval-description').replaceWith($('#interval-description', form_data));

  var graph_data = $('#interval-graphdata', data);
  $('#interval-graphdata').replaceWith(graph_data);
}

$('#interval-form select[name=dataset]').live('change', function() {
  $('#interval-form select[name=bucketsize]').val(null);
  $('#interval-form select[name=numbuckets]').val(null);

  $.ajax({
    type    : 'POST',
    url     : window.location.href,
    data    : $('#interval-form').serialize(),
    success : function(data) {
      reload_form(data);
    }
  });
});

$('#interval-form select[name=bucketsize]').live('change', function() {
  $('#interval-form select[name=numbuckets]').val(null);

  $.ajax({
    type    : 'POST',
    url     : window.location.href,
    data    : $('#interval-form').serialize(),
    success : function(data) {
      reload_form(data);
    }
  });
});

$('#interval-form select[name=numbuckets], #interval-form select[name=mode]').live('change', function() {
  $.ajax({
    type    : 'POST',
    url     : window.location.href,
    data    : $('#interval-form').serialize(),
    success : function(data) {
      reload_form(data);
    }
  });
});

$('#refresh-graph').click(function() {
  $.ajax({
    type    : 'POST',
    url     : window.location.href,
    data    : $('#interval-form').serialize(),
    success : function(data) {
      reload_form(data);
    }
  });
});
