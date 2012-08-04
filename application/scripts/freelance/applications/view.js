$(function(){

  $('.view-older-btn').click(function(ev)
  {
    ev.preventDefault();

    $(this).siblings('.revision-list').toggle();
    if( $(this).hasClass('open') )
    {
      $(this).removeClass('open');
    }
    else
    {
      $(this).addClass('open');
    }
  });

  $('.load-revision').click(function(ev)
  {
    ev.preventDefault();
    var terms_id = $(this).siblings('input[name="terms_id"]').val();
    var contract = $(this).parents('.right-col');
    var header = $(this).parents('.application-form').find('.contract-header');

    // Load the contract term
    $.ajax(
    {
      url: '/freelance/jobs/load_terms/',
      dataType: 'json',
      data: {term_id: terms_id},
      type: 'POST',
      success: function(data)
      {
        if( data.success )
        {
          // Construct the contract
          contract_html = '';
          var job = '';
          if ( data.job_type == 'f' )
          {
            job = '<div class="term">'
                    + '<div class="term-title">Budget:</div>'
                    + '<div class="term-value">' + data.bid +'</div>'
                  + '</div>';
          }
          else if( data.job_type == 'h' )
          {
            job = '<div class="term">'
                    + '<div class="term-title">Rate:</div>'
                    + '<div class="term-value">' + data.bid +'<span class="small">/hr</span></div>'
                  + '</div>';
          }
          else
          {
            job = '<div class="term">'
                    + '<div class="term-title">Rate:</div>'
                    + '<div class="term-value">' + data.bid +'<span class="small">/' + data.unit_name + '</span></div>'
                  + '</div>'
                  + '<div class="term">'
                    + '<div class="term-title">Hours/Week:</div>'
                    + '<div class="term-value">' + data.workload +'</div>'
                  + '</div>';

                  /* REMOVING THIS UNTIL WEEKLY CAP IS IMPLEMENTED */
                  /*
                  + '<div class="term">'
                    + '<div class="term-title">Preapproved hourly increments:</div>'
                    + '<div class="term-value">' + parseInt(data.interval / 60000) +'<span class="small">/hr</span></div>'
                  + '</div>';
                  */
          }

          var bid = '<div class="offer-row clearfix ">'
                      + '<div class="job-icon ' + data.icon + '"></div>'
                      + job
                    +'</div>';

          var escrow = '';
          if( data.job_type != 'h' )
          {
            escrow = '<div class="offer-row clearfix ">'
                        + '<div class="term">'
                          + '<div class="term-title">Escrow:</div>'
                          + '<div class="term-value">' + data.upfront + '</div>'
                        + '</div>'
                      +'</div>';
          }

          var deadline = '<div class="offer-row clearfix ">'
                        + '<div class="term">'
                          + '<div class="term-title">Deadline:</div>'
                          + '<div class="term-value">' + data.deadline + '</div>'
                        + '</div>'
                      +'</div>';
          if( data.job_type == 'h' )
          {
            var timeline = '<div class="offer-row clearfix ">'
                          + '<div class="term">'
                           + '<div class="term-title">Project Timeline Settings:</div>'
                           + '<div class="term-value">' + data.timeline + (data.timeline != 'None' ? ' every ' + Math.round(data.interval / 60000) + ' minutes</div>' : '' )
                         + '</div>'
                       +'</div>';
          }
          else
          {
            timeline = '';
          }

          contract_html += bid;
          contract_html += escrow;
          contract_html += deadline;
          contract_html += timeline;

          var contract_header_html =  '<div class="header-term-side">' + data.side + ' offer</div>'
                                   + '<div class="header-term-date">' + data.date + '</div>';

          // Animate the old contract
          contract.find('.current-version').slideUp(350);
          contract.find('.older-version').html(contract_html).slideDown(350);

          // Header
          header.find('.offer-status').show();
          header.find('.current-status').hide();
          header.find('.older-status').html(contract_header_html).show();

          // Close the popup and hide the actions
          contract.find('.view-older-btn').trigger('click');
          contract.find('.action-list').hide();

          // Show the back button
          if( !contract.find('.back-to-contract').length )
            contract.find('.contract-actions').append('<a href="#" class="back-to-contract">Back to Current Offer</a>');

          // hide action buttons
          contract.find('.accept-btn').hide();
          contract.find('.resend-btn').hide();
        }
      }
    });
  });

  $('.back-to-contract').live('click', function(ev)
  {
    ev.preventDefault();

    var contract = $(this).parents('.right-col');
    var header = $(this).parents('.application-form').find('.contract-header');

    contract.find('.older-version').slideUp(350);
    contract.find('.current-version').slideDown(350);
    header.find('.offer-status').hide();
    header.find('.older-status').hide();
    header.find('.current-status').show();
    contract.find('.action-list').show();
    contract.find('.accept-btn').show();
    contract.find('.resend-btn').show();

    // Remove the back button
    $(this).remove();
  });

  // check job type on load
  var job_type = $('#job-type');
  job_type = (job_type.length) ? job_type.html() : false;

  var max_bid = 50000;
  var min_bid = 10;
  var min_percent = 10;
  var min_payment = 10;

  min_bid = (job_type == 'f') ? min_bid : 5;

  var base_url = $('#base_url').val();
  var job_id = $('input[name="job_id"]').val();
  var application_id = $('input[name="application_id"]').val();
  function messageBoxValidation() {
    return $('form#message-box').validate({
      rules: {
        bid: {
          currencyMin: min_bid,
          currencyMax: max_bid
        },
        upfront_percent: {
          min: min_percent,
          max: 100
        },
        upfront_payment: {
          currencyMin: min_payment,
          currencyMax: function(element) {
            if (job_type == 'f')
            {
              var val = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
              val = (isNaN(val)) ? $('input[name="initial_bid"]').val() : val;
              val = (val > min_payment) ? val : min_payment;
              return val;
            }

            return max_bid;
          }
        }
      },
      messages: {
        upfront_percent: {
          min: 'Please enter a valid percentage (at least 10%)',
          max: 'Please enter a valid percentage'
        }
      }
    });
  }

  messageBoxValidation();

  $('a.withdraw').click(function(ev){
    if( !confirm('Are you sure you want to withdraw your application?') )
      ev.preventDefault();
  });
  $('a.reject').click(function(ev){
    if( !confirm('Are you sure you want to decline the offer?') )
      ev.preventDefault();
  });

  function calculate_upfront()
  {
    var bid = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
    var percent = parseFloat($('input[name="upfront_percent"]').val().replace(/,/g, ''));
    var payment = parseFloat($('input[name="upfront_payment"]').val().replace(/,/g, ''));

    bid = (isNaN(bid) || (bid < min_bid)) ? min_bid : bid;
    percent = (isNaN(percent) || (percent < min_percent)) ? min_percent : percent;
    payment = (percent / 100) * bid;

    if (payment < min_payment)
    {
      payment = min_payment;
      percent = (payment / bid) * 100;
    }

    notsuck($('input[name="upfront_percent"]').val(Math.round(percent)));
    notsuck($('input[name="upfront_payment"]').val(payment.toFixed(2)));
  }

  $('input[name="bid"]').keyup(function(ev) {
    var bid = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
    if (bid <= 0)
    {
      var initial_bid = $('input[name="initial_bid"]').val() * 1;
      $('input[name="bid"]').val(initial_bid).keyup();
      return;
    }

  }).change(function(ev) {
    var bid = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
    $('input[name="bid"]').val(bid.toFixed(2));

    if ((job_type == 'f') && (bid >= min_bid))
    {
      calculate_upfront();
    }

  });

  $('input[name="upfront_percent"]').keyup(function(ev) {
    var bid = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
    var percent = parseFloat($('input[name="upfront_percent"]').val().replace(/,/g, ''));

    if ((job_type == 'f') && (bid >= min_bid) && (percent >= min_percent) && (percent <= 100))
    {
      calculate_upfront();
    }

  });

  $('input[name="upfront_payment"]').keyup(function(ev) {
    var bid = parseFloat($('input[name="bid"]').val().replace(/,/g, ''));
    var payment = parseFloat($('input[name="upfront_payment"]').val().replace(/,/g, ''));

    bid = (isNaN(bid) || (bid < min_bid)) ? min_bid : bid;
    payment = (isNaN(payment)) ? min_payment : payment;

    if ((job_type == 'f') && (bid >= min_bid) && (payment >= min_payment) && (payment <= bid))
    {
      var percent = (payment / bid) * 100;
      $('input[name="upfront_percent"]').val(Math.round(percent));
    }

  }).change(function(ev) {
    var payment = parseFloat($('input[name="upfront_payment"]').val().replace(/,/g, ''));
    $('input[name="upfront_payment"]').val(payment.toFixed(2));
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
      replaceDummyButtons();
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
              var bid = (isNaN(temp)) ? 0 : temp.toFixed(2);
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

            $('input[name ="upfront_percent"]').val('');

            var raw_fields = ['bid', 'upfront_percent', 'upfront_payment', 'delivery'];
            for (raw_field_idx in raw_fields)
            {
              var raw_field = raw_fields[raw_field_idx];
              var raw_data_field = 'raw_' + raw_field;
              if (raw_data_field in data)
              {
                var ctrl = $(':input[name=' + raw_field + ']');
                ctrl.val(data[raw_data_field]);
              }

            }

            var ts = new Date().getTime();
            $.get(base_url+'freelance/applications/interviewThread/'+job_id+'/'+application_id+'/', {NoCache: ts}, function(data){
              msgs.find('div.interview-thread').html(data);
              msgs.find('.interview-thread').scrollToEnd();
              form.find('.body').val('');
            });

            $('input[name="attachment"]').val('');
            $('span#upload-file-name').html('');
            $('span#delete-file-icon').hide();
            errorBox.html('&nbsp');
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

  var height = 550;
  if( $('.message-box').length )
  {
    height = 363;
  }

  $('.interview-thread').htwScroll({height: height+ 'px', width: '475px'});
  $('.interview-thread').scrollToEnd();

  $('form[name="message-box"]').each(function(index, element)
  {
    var project_id = $(element).find('input[name="job_id"]').val();
    var freelancer_id = $(element).find('input[name="freelancer_id"]').val();

    XMPPJoinRoom(project_id+"-"+freelancer_id, function(message)
      {
        var from = $(message).attr('from');
        var matches =/\d+-(\d+)@[^\/]+\/(.*)/.exec(from);
        if(matches.length == 0)
        {
          return;
        }
        var freelancer = matches[1];
        var user = matches[2];
        var time = $(message).find('time').text();
        var message = $(message).find('body').text();
        $('input[name="freelancer_id"][value="'+freelancer+'"]').parents('form#message-box').siblings('.interview').find('.comment').parent().append('<div class="comment append-bottom"><div>'+user+' said ('+time+'):</div><div>'+message+'</div></div>');
        $('.interview-thread').scrollToEnd();
        return true;
      });
  });
});

function checkHeight(){
  $('div#coverletter-content').height($('div#coverletter-content').height() + $('div.message-box').height());
};
