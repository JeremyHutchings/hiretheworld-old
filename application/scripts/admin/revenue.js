$(function()
{
  $('input.date').datepicker({dateFormat: 'yy-mm-dd'});
  $('tr.clickable').click(function(ev)
  {
    $(this).next('tr').toggle(); 
  });
  
  $('a#filter-link').click(function(ev)
  {
    $('div#filter-content').toggle(); 
  });

  $('a#submit-date').click(function(ev)
  {
    ev.preventDefault();
    var start_date = $('input[name="start_date"]').val();
    var end_date = $('input[name="end_date"]').val();
    var type = $('#chart-type-select').val();
    
    location.href = $('#base_url').val()+'admin/newRevenue/'+start_date+'/'+end_date+'/'+type+'/'; 
  });

  $('#chart-type-select').change(function()
  {
    var start_date = $('input[name="start_date"]').val();
    var end_date = $('input[name="end_date"]').val();
    
    location.href = $('#base_url').val() + 'admin/newRevenue/' + start_date + '/' + end_date + '/' + $(this).val(); 
  });

  $('.export-btn').click(function(ev)
  {
    ev.preventDefault();

    var start_date = $('input[name="start_date"]').val();
    var end_date = $('input[name="end_date"]').val();
    var type = $('#chart-type-select').val();

    location.href = $('#base_url').val() + 'admin/newRevenue/' + start_date + '/' + end_date + '/' + type + '/true'; 
  });

  $('a#add-expense').click(function(ev)
  {
    ev.preventDefault();
    $('div#expense-container').toggle();
  });

  $('a#submit-expenses').click(function(ev)
  {
    $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
    ev.preventDefault();
    var category = $('select[name="category_id"]').val();
    var amount = $('input[name="amount"]').val();
    var date = $('select[name="year"]').val()+'-'+$('select[name="month"]').val()+'-01';
    var url = $('#base_url').val()+'admin/saveExpenses/'+category+'/'+amount+'/'+date+'/';

    $.getJSON(url, function(data)
    {
      if( data.result == true )
      {
        $('select[name="category_id"]').val('');
        $('input[name="amount"]').val('');
        $.modal.close();
      }
    });
  });

  $('a#add-category').click(function(ev)
  {
    ev.preventDefault();
    var name = prompt('Name this category');
    if( $.trim(name) != '' )
    {
      $('#ajax-loader').modal({close:false,maxHeight:70,maxWidth:120});
      var url = $('#base_url').val()+'admin/addCategory/'+name+'/expense/';
      $.getJSON(url, function(data)
      {
        if( data.result == true )
        {
          var option = $('<option value="'+data.id+'" selected="selected">'+data.name+'</option>');
          $('option','select[name="category_id"]').removeAttr('selected');
          $('select[name="category_id"]').append(option);
          $.modal.close();
        }
        else
        {
          $.modal.close();
          alert('Unable to save the category.'); 
        }
      }) 
    }
  });
});
