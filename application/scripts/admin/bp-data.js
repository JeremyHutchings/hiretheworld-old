$('#bp-form select[name=dataset]').live('change', function() {
  $.ajax({
    type    : 'POST',
    url     : window.location.href,
    data    : $('#bp-form').serialize(),
    success : function(data) {
      var form_data = $('#bp-form', data);
      $('#bp-form select[name=bucketsize]').replaceWith($('select[name=bucketsize]', form_data));
      $('#bp-form select[name=numbuckets]').replaceWith($('select[name=numbuckets]', form_data));
      $('#bp-description').replaceWith($('#bp-description', form_data));

      var graph_data = $('#bp-graphdata', data);
      $('#bp-graphdata').replaceWith(graph_data);
    }
  });
});

$('#bp-form select[name=bucketsize]').live('change', function() {
  $.ajax({
    type    : 'POST',
    url     : window.location.href,
    data    : $('#bp-form').serialize(),
    success : function(data) {
      var form_data = $('#bp-form', data);
      $('#bp-form select[name=numbuckets]').replaceWith($('select[name=numbuckets]', form_data));
      $('#bp-description').replaceWith($('#bp-description', form_data));
    }
  });
});

$('#bp-form select[name=numbuckets], #bp-form select[name=mode]').live('change', function() {
  $.ajax({
    type    : 'POST',
    url     : window.location.href,
    data    : $('#bp-form').serialize(),
    success : function(data) {
      var form_data = $('#bp-form', data);
      $('#bp-description').replaceWith($('#bp-description', form_data));

      var graph_data = $('#bp-graphdata', data);
      $('#bp-graphdata').replaceWith(graph_data);
    }
  });
});
