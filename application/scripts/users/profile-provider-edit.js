$(function(){
  var overview = ('div#overview');
  var edit = function(section, name, id){
    $.get($('#base_url').val()+'users/edit_'+name+'/'+id, function(data)
    {
      section.show().html(data);
      //$('textarea').autoResize();

      $('a.btn-submit-'+name).click(function(ev){
        ev.preventDefault();
        var form = $('form#'+name+'-form');
        form.ajaxSubmit({
          success: function(data){
            console.log(data);
          }
        })
      });

      onEditHandler();
      $('a.cancel-'+name).click(function(ev){
        ev.preventDefault();
        section.hide();
        section.prev('#body').show();
      });      
    })
  }

  var closeOther = function(){
    
  }

  var add = function(section, name){
    $.get($('#base_url').val()+'users/edit_'+name+'/', function(data)
    {
      section.show().html(data);
      $('a.btn-submit-'+name).click(function(ev){
        ev.preventDefault();
      });
      $('a.cancel-'+name).click(function(ev){
        ev.preventDefault();
        section.hide();
        section.prev('#body').show();
      });      
    })
  }

  var onEditHandler = function(){  
      if( $('input[name="present"]').is(':checked') )
        $('select[name="end_month"],select[name="end_year"]').parent().hide();
    
      $('input[name="present"]').click(function(ev)
      {
        $('select[name="end_month"],select[name="end_year"]').parent().toggle();
        if( $(this).is(':checked') )
          $('input[name="end_date"]').val('(NULL)');
      });
      var start_date = $('select[name="start_year"]').val()+'-'+$('select[name="start_month"]').val()+'-01';
      if( $('input[name="present"]').is(':checked') )
        var end_date = '(NULL)';
      else
        var end_date = $('select[name="end_year"]').val()+'-'+$('select[name="end_month"]').val()+'-01';
      $('input[name="start_date"]').val(start_date);
      $('input[name="end_date"]').val(end_date);
  };

  $('a#add-info').click(function(ev){
    ev.preventDefault();
    parent = $(this).parent().parent().parent();
    add(parent.find('#body-add'), parent.find('input[name="section_name"]').val());
  });

  $('div#sub-section').find('#body').mouseover(function(){
    $(this).addClass('highlight');
    $(this).css('cursor', 'pointer');
  }).click(function(){
    edit($(this).next('#body-edit'), $(this).parent().find('input[name="section_name"]').val(), $(this).find('input[name="field_id"]').val());
    $(this).hide();
  });

  $('div#sub-section').find('#body').mouseout(function(){
    $(this).removeClass('highlight');
    $(this).css('cursor', 'auto');
  });

  $('a#privacy').click(function(ev){
    ev.preventDefault();
    var setting = $(this).parent().find('div.privacy-setting');
    setting.toggle();
    
    // align the current selected item with the arrow
    var current = setting.find('div.current');
    var offset = $(this).position().top - current.position().top;
    current.parent().css('top', offset - 4);
  });


  var w = $(".progressFill").parent().width()*$("#completeness").val();
  $(".progressFill").width(w).show();
  
})