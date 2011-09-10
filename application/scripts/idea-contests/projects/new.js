$(function()
{
  $('a.help').tooltip().dynamic();
  $('a.help').live('click',function(ev)
  {
    ev.preventDefault(); 
  });
  $('#budget-box').dialog(
  {
    autoOpen: false,
    height: 750,
    width:900,
    modal: true,
    draggable: true,
    hide: 'slide',
    title: 'Select Your Feature Set'
  });
  $('div.box').click(function(ev)
  {
    ev.preventDefault();
    var project_type_id = $('input[name="project_type_id"]',this).val();

    // Now that we've chosen a project_type, initialize the project model and generate the budget-box
    var base_url = $('#base_url').val();
    var budget_box_url = base_url+'idea-contests/projects/getBudgetBox/'+project_type_id+'/';
    var create_url = base_url+'idea-contests/projects/create/'+project_type_id+'/'
    $('div#budget-box').load(budget_box_url, function() {
      $('div.link-Budget a', 'div#budget-box').attr('href',create_url+$('#Budget-type-id').val()+'/');
      $('div.link-Standard a', 'div#budget-box').attr('href',create_url+$('#Standard-type-id').val()+'/');
      $('div.link-Pro a', 'div#budget-box').attr('href',create_url+$('#Pro-type-id').val()+'/');
      $('a.multiplier-3', 'div#budget-box').addClass('action');

      $.getJSON(base_url+'idea-contests/ajax/minAward/'+project_type_id+'/', function(data)
      {
        $('div.multiplier-1','div#budget-box').html('<em>$'+data.minimum_price+'</em>');
        $('div.min-award.Standard','div#budget-box').html('<em>$'+data.minimum_price * 1.75+'</em>');
        $('div.multiplier-3','div#budget-box').html('<em>$'+data.minimum_price * 3+'</em>');
      });
    });

    $('div#budget-box').dialog('open'); 
  });
});
