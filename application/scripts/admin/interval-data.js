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

  $('#ajax-loader').modal({close:false});
  $.ajax({
    type    : 'POST',
    url     : window.location.href,
    data    : $('#interval-form').serialize(),
    success : function(data) {
      reload_form(data);
      $.modal.close();
    }
  });
});

$('#interval-form select[name=bucketsize]').live('change', function() {
  $('#interval-form select[name=numbuckets]').val(null);

  $('#ajax-loader').modal({close:false});
  $.ajax({
    type    : 'POST',
    url     : window.location.href,
    data    : $('#interval-form').serialize(),
    success : function(data) {
      reload_form(data);
      $.modal.close();
    }
  });
});

$('#interval-form select[name=numbuckets], #interval-form select[name=mode]').live('change', function() {
  $('#ajax-loader').modal({close:false});
  $.ajax({
    type    : 'POST',
    url     : window.location.href,
    data    : $('#interval-form').serialize(),
    success : function(data) {
      reload_form(data);
      $.modal.close();
    }
  });
});

$('#refresh-graph').click(function() {
  $('#ajax-loader').modal({close:false});
  $.ajax({
    type    : 'POST',
    url     : window.location.href,
    data    : $('#interval-form').serialize(),
    success : function(data) {
      reload_form(data);
      $.modal.close();
    }
  });
});
