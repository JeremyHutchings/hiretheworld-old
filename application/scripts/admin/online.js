$(function() {
  var online_requery_default_time = 5000;
  var online_requery_default_length = 1;

  var base_url = $('#base_url').val();
  var data_url = base_url + 'admin/online_data/';

  var template_row = $('#template-container .template-row');

  var server_time = null;
  var server_offset = null;

  function update_online(minutes)
  {
    var url = data_url;
    if (typeof(minutes) !== 'undefined')
    {
      url += minutes + '/';
    }

    // insert new rows
    $.getJSON(url, function(data) {
      server_time = data.time;
      server_offset = data.offset;
      for (var key in data.data)
      {
        var row = data.data[key];
        if ($('#user-' + row.user_id).length === 0)
        {
          insert_row(row);
        }
        else if ($('#user-' + row.user_id).attr('u_modified') < row.u_modified)
        {
          $('#user-' + row.user_id).remove();
          insert_row(row);
        }

      }
    });

    delete_expired_rows();
  }

  function insert_row(data)
  {
    var new_row = template_row.clone();

    new_row.attr('class', 'data-row');
    new_row.attr('id', 'user-' + data.user_id);
    new_row.attr('u_modified', data.u_modified);
    new_row.attr('slid', data.id);

    $('td', new_row).each(function() {
      var el = $(this);
      var el_class = el.attr('class');

      if (data[el_class])
      {
        el.text(data[el_class]);
      }
      else
      {
        el.text('');
      }

    });

    // override fields
    $('.full_name', new_row).html('<a href="' + base_url + 'admin/loginAs/' + data.user_id + '/" target="_blank">' + data.user_name + '</a> (' + data.first_name + ' ' + data.last_name + ') <a href="#" class="kick" title="Kick user off the site."><img width="12" src="/application/images/icon/admin-kick.png"></a>');

    if ((data.lat !== null) && (data.long !== null))
    {
      var geo_data = Array();
      if (data.city)
      {
        geo_data.push(data.city);
      }
      if (data.region)
      {
        geo_data.push(data.region);
      }
      if (data.country)
      {
        geo_data.push(data.country);
      }

      var geo_string = (geo_data.length) ? ('+(' + geo_data.join(',+') + ')') : '';
      var geo_url = 'https://maps.google.com/maps?q=' + data.lat + ',+' + data.long + geo_string;
      $('.lat', new_row).html('<a href="' + geo_url + '" target="_blank">' + data.lat + '</a>');
      $('.long', new_row).html('<a href="' + geo_url + '" target="_blank">' + data.long + '</a>');
    }

    $('#data-container .header-row').after(new_row);
  }

  function delete_expired_rows()
  {
    // delete expired rows
    var minutes = parseInt($('#minutes').val(), 10);
    if (minutes)
    {
      var time_begin = server_time - (minutes * 60);
      $('#data-container tr[u_modified]').each(function() {
        var row = $(this);
        if (row.attr('u_modified') < time_begin)
        {
          row.remove();
        }

      });

    }

  }

  $('#minutes').change(function() {
    var minutes = parseInt($('#minutes').val(), 10);

    update_online(minutes);
    $('#users > .container > div > h1 > span').text(minutes);
  });

  $('a.kick').live('click', function(ev) {
    ev.preventDefault();

    if (!confirm("with great power..."))
    {
      return;
    }

    var container = $(this).closest('tr');
    var slid = container.attr('slid');
    var user = container.attr('id').replace(/\D/g, '');
    var ip = $('.ip_address', container).text();

    ip = (ip === '') ? 0 : ip;

    var baseUrl = $('#base_url').val();
    var url = baseUrl + 'admin/online_kick/' + slid + '/' + user + '/' + ip + '/';

    $.getJSON(url, function(data) {
      container.remove();
    });
  });

  $('#minutes').change();
  setInterval(function() {
    update_online(online_requery_default_length);
  }, online_requery_default_time);
});