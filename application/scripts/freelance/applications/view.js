$(function(){
  var base_url = $('#base_url').val();
  var job_id = $('input[name="job_id"]').val();
  var application_id = $('input[name="application_id"]').val();
  $('a.withdraw').click(function(ev){
    if( !confirm('Are you sure you want to withdraw your application?') )
      ev.preventDefault();
  });
  $('a.reject').click(function(ev){
    if( !confirm('Are you sure you want to decline the offer?') )
      ev.preventDefault();
  });

  messageBoxValidation();

  var percent = $('input[name="upfront_percent"]');
  var payment = $('input[name="upfront_payment"]');
  var bid = $('input[name="bid"]');
  bid.keyup(function(ev)
  {
    var prc = '';
    if($(this).val().replace(/ /g, '') != '')
    {
      if(payment.val() != '')
        prc = payment.val() / $(this).val() * 100;
      else
        prc = $('input[name="view-upfront-payment"]').val() / $(this).val() * 100;
    }
    if(prc != '' && !isNaN(prc) && isFinite(prc)){
      percent.val(Math.ceil(prc).toFixed(0));
      percent.keyup();
    }
    else
      percent.val('');

  });

  percent.keyup(function(ev)
  {
    if($(this).val().replace(/ /g, '') != '')
      var prc = $(this).val();
    else
    {
      var prc = $('input[name="view-upfront-percent"]').val();
      payment.val('');
      if( $(this).is(':blur'))
        $(this).val(prc);
    }
    if(bid.val().replace(/ /g, '') != '')
      var amount = ( prc / 100 ) * bid.val().replace(/,/g, '');
    else
      var amount = ( prc / 100 ) * $('input[name="view-bid"]').val().replace(/,/g, '');

    amount = (isNaN(amount)) ? 0 : amount;
    payment.val(amount.toFixed(2));
  });

  payment.keyup(function(ev)
  {
    if(bid.val().replace(/ /g, '') != '')
      var amount = bid.val().replace(/,/g, '');
    else
      var amount = $('input[name="view-bid"]').val().replace(/,/g, '');
    if( amount>0 )
    {
      if($(this).val().replace(/ /g, '') != ''){
        var prc = ( $(this).val() / amount ) * 100;
        percent.val(Math.ceil(prc).toFixed(0));
      }
      else
        percent.val('');
    }
  });

  var originalHeight = $('div#coverletter-content').height()-20;
  var allowedHeight = $('div.left-col').parent().height() - $('div#application-header').height() - 60;
  var currentHeight = 0;
  if( $('div#coverletter-content').height() > allowedHeight )
  {
    $('div#coverletter-content').height(allowedHeight);
    $('a#read-more').show();
  }

  $("a#read-more").live('click', function(ev){
    ev.preventDefault();
    if(currentHeight > allowedHeight){
      currentHeight = allowedHeight;
      $('a#read-more').html('Read More');
    }
    else {
      currentHeight = originalHeight;
      $('a#read-more').html('Close');
    }
    $('div#coverletter-content').height(currentHeight);
  });

  $('a.btn-post-comment').click(function(ev)
  {
    //Proper Validation
    ev.preventDefault();
    if( $.trim( $(this).parent().siblings('textarea[name="body"]').val() ) !== '' )
    {
      $(this).parents('form').submit();
    }
    else
    {

      alert('Did you forget to type your comment?');
    }
  });

  $('a.icon-reply').each(function()
  {
    $(this).click(function(ev)
    {
      ev.preventDefault();

      $(this).parent().parent().find('form.reply-form').slideToggle();
    });
  });

  $('a.btn-submit').click(function(ev){
    ev.preventDefault();

    var form = $(this).parents('form#message-box');
    var loader = form.parent().find('#ajax-loader-local');
    var msgs = form.parent().find('div.interview');
    var errorBox = form.parent().find('div#error-box');
    var bid_increment = $('input[name="bid-increment"]');

    if( $('input[name="bid"]').val() != null )
      $('input[name="bid"]').val($('input[name="bid"]').val().replace(/,| /g, ''));
    if( $('input[name="upfront_percent"]').val() == '')
      if( $('input[name="bid"]').val().replace(/ /g, '') != '' )
        $('input[name="upfront_percent"]').val( Math.ceil(100 * Number($('input[name="view-upfront-payment"]').val()) / Number($('input[name="bid"]').val())).toFixed(0) );
      else
        $('input[name="upfront_percent"]').val( Math.ceil(100 * $('input[name="upfront_payment"]').val()/$('input[name="view-bid"]').val()) );
    var messageBoxValidator = messageBoxValidation();
    if(messageBoxValidator.form()){
      loader.show();
      msgs.change();
      form.ajaxSubmit({
        dataType: 'json',
        success: function(data) {
          loader.hide();
          if(data.success == true) {
            if( 'bid' in data ) {
              var temp = parseFloat(data.bid);
              if(temp > 1)
                var bid = temp.toFixed(0);
              else
                var bid = temp.toFixed(2);
              var tail = $('input[name="bid-increment"]').val();
              $('div#view-bid').html('$'+ bid + tail);
              $('input[name="bid"]').val('');
              $('input[name="view-bid"]').val(data.bid + ' ' + bid_increment);
            }
            if( 'upfront_payment' in data ) {
              $('div#view-upfront-payment').html(data.upfront_payment);
              $('input[name="view-upfront-payment"]').val(data.payment);
              $('input[name="upfront_payment"]').val('');
            }
            if( 'delivery' in data) {
              $('div#view-delivery').html(data.delivery);
              $('select[name="delivery"]').val(0);
            }

            var ts = new Date().getTime();
            $.get(base_url+'freelance/applications/interviewThread/'+job_id+'/'+application_id, {NoCache: ts}, function(data){
              msgs.find('div.interview-thread').html(data).change();
              form.find('.body').val('');
            });

            $('input[name="attachment"]').val('');
            $('span#upload-file-name').html('');
            $('span#delete-file-icon').hide();
            errorBox.html('&nbsp');
            $('input[name ="upfront_percent"]').val('');
          }
          else {
            if( data.action == 'login' ) window.location = base_url+'/users/login';
            else errorBox.html(data.message);
          }
          form.find('.ok').removeClass('ok');
        },
        error: function(){loader.hide();form.find('.ok').removeClass('ok');}
      });
    }
  });

  $('input[name = "attachment"]').change(function(ev){
    var fileinputs = $(this).parents('div.fileinputs');
    var filename = $(this).val();
    filename = filename.substring(filename.lastIndexOf('\\')+1)
    var displayname = fileinputs.find('span#upload-file-name');
    var icon = fileinputs.find('span#delete-file-icon');
    displayname.html(filename);
    displayname.show();
    icon.show();
  });

  $('span#delete-file-icon').live('click',function(ev)
    {
      var fileinputs = $(this).parents('div.fileinputs');
      fileinputs.find('input[name = "attachment"]').val('');
      fileinputs.find('span#upload-file-name').html('');
      $(this).hide();
    })

  $('div.interview').change(function(ev){
    $(this).scrollTop($(this).find('div.interview-thread').height()+30);
  }).change();
});

function checkHeight(){
  $('div#coverletter-content').height($('div#coverletter-content').height() + $('div.message-box').height());
};

function messageBoxValidation(){
  return $('form#message-box').validate({
    rules: {
      bid: {min: 0.01},
      upfront_percent: {min: 0, max: 100}
    },
    messages: {
      bid: {
        min: 'Bids must be at least $0.01'
      },
      upfront_percent: {
        min: 'Please enter a valid percentage',
        max: 'Please enter a valid percentage'
      }
    }
  });
}