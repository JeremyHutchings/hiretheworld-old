/*****************************************************************************
jQuery Placeholder 1.1.9

Copyright (c) 2010 Michael J. Ryan (http://tracker1.info/)

Dual licensed under the MIT and GPL licenses:
  http://www.opensource.org/licenses/mit-license.php
  http://www.gnu.org/licenses/gpl.html

------------------------------------------------------------------------------

Sets up a watermark for inputted fields... this will create a LABEL.watermark
tag immediately following the input tag, the positioning will be set absolute,
and it will be positioned to match the input tag.

To activate:

  $('input[placeholder],textarea[placeholder]').placeholder();


NOTE, when changing a value via script:

  $('#input_id').val('new value').change(); //force change event, so placeholder sets properly


To style the tags as appropriate (you'll want to make sure the font matches):

  label.placeholder {
    cursor: text;       <--- display a cursor to match the text input

    padding: 4px 4px 4px 4px;   <--- this should match the border+padding
                      for the input field(s)
    color: #999999;       <--- this will display as faded
  }

You'll also want to have the color set for browsers with native support
  input:placeholder, textarea:placeholder {
    color: #999999;
  }
  input::-webkit-input-placeholder, textarea::-webkit-input-placeholder {
    color: #999999;
  }

------------------------------------------------------------------------------

Thanks to...
  http://www.alistapart.com/articles/makingcompactformsmoreaccessible
  http://plugins.jquery.com/project/overlabel

  This works similar to the overlabel, but creates the actual label tag
  based on the placeholder attribute on the input tag, instead of
  relying on the markup to provide it.

HTW Modified to support HTML inside placeholders:
- remove the placeholder attribute and replace it with placeholder_html
- use .html to create labels instead of .text
- exclude elements with class "placeholder-exclude"
- set the 'placeholder' attribute on focus

*****************************************************************************/

(function($){

  var ph = "PLACEHOLDER-INPUT";
  var phl = "PLACEHOLDER-LABEL";
  var boundEvents = false;
  var default_options = {
    labelClass: 'placeholder'
  };

  //bind to resize to fix placeholders when the page resizes (fields are hidden/displayed, which can change positioning).
  $(window).resize(checkResize);

  $.fn.placeholder = function(options) {
    bindEvents();

    var opts = $.extend(default_options, options)

    this.each(function(){
      var rnd=Math.random().toString(32).replace(/\./,'')
        ,input=$(this)
        ,label=$('<label style="position:absolute;display:none;top:0;left:0;"></label>');

      // support the placeholder-exclude flag
      if (input.hasClass('placeholder-exclude') || input.hasClass('placeholder-initialized'))
      {
        return;
      }

      // flag that we've been initialized
      input.addClass('placeholder-initialized');

      // convert placeholder attribute to placeholder_html
      input.attr('placeholder_text', input.attr('placeholder'));
      input.attr('placeholder_html', input.attr('placeholder'));
      input.removeAttr('placeholder');

      if (!input.attr('placeholder_html') || input.data(ph) === ph) return; //already watermarked

      //make sure the input tag has an ID assigned, if not, assign one.
      if (!input.attr('id')) input.attr('id', 'input_' + rnd);

      // detect for required
      var placeholder_html = '' + input.attr('placeholder_html');
      if (input.hasClass('required'))
      {
        placeholder_html += '<span class="required-star">*</span>';
      }

      label .attr('id',input.attr('id') + "_placeholder")
          .data(ph, '#' + input.attr('id')) //reference to the input tag
          .attr('for',input.attr('id'))
          .addClass(opts.labelClass)
          .addClass(opts.labelClass + '-for-' + this.tagName.toLowerCase()) //ex: watermark-for-textarea
          .addClass(phl)
          .html(placeholder_html);

      // hard-code the color because it's the easiest way to do this
      label.css('color', '#cccccc');

      // clone css of input into label
      var clone_elements = ['height', 'width', 'padding-left', 'padding-right', 'padding-top', 'padding-bottom', 'font-size', 'font-family'];
      for (var key in clone_elements)
      {
        var css_element = clone_elements[key];
        label.css(css_element, input.css(css_element));
      }

      // set margin to margin + border
      var cardinals = ['top', 'bottom', 'left', 'right'];
      for (var key in cardinals)
      {
        var cardinal = cardinals[key];

        var margin = parseInt(input.css('margin-' + cardinal));
        var border = parseInt(input.css('border-' + cardinal + '-width'));

        label.css('margin-' + cardinal, (margin + border) + 'px');
      }

      var div = $('<span style="position: relative"></span>').insertBefore(input);
      div.append(input);
      input
        .data(phl, '#' + label.attr('id'))  //set a reference to the label
        .data(ph,ph)    //set that the field is watermarked
        .addClass(ph)   //add the watermark class
        .after(label)   //add the label field to the page

      //setup overlay
      itemFocus.call(this);
      itemBlur.call(this);
    });
  };

  $.fn.unplaceholder = function(){
    this.each(function(){
      var input=$(this),
        label=$(input.data(phl));

      if (input.data(ph) !== ph) return;

      label.remove();
      input.removeData(ph).removeData(phl).removeClass(ph).unbind('change',itemChange);
    });
  };

  function bindEvents() {
    if (boundEvents) return;

    //prepare live bindings if not already done.
    $("form").live('reset', function(){
      $(this).find('.' + ph).each(itemBlur);
    });
    $('.' + ph)
      .live('keydown',itemFocus)
      .live('mousedown',itemFocus)
      .live('mouseup',itemFocus)
      .live('mouseclick',itemFocus)
      .live('focus',itemFocus)
      .live('focusin',itemFocus)
      .live('blur',itemBlur)
      .live('focusout',itemBlur)
      .live('change',itemChange);
      ;
    $('.' + phl)
      .live('click', function() {  $($(this).data(ph)).focus(); })
      .live('mouseup', function() {  $($(this).data(ph)).focus(); });
    bound = true;

    boundEvents = true;
  };

  function itemChange() {
    var input = $(this);
    if (!!input.val()) {
      $(input.data(phl)).hide();
      return;
    }
    if (input.data(ph+'FOCUSED') != 1) {
      showPHL(input);
    }
  }

  function itemFocus() {
    // set the placeholder attribute before hiding the label
    var placeholder_text = $(this).attr('placeholder_text');
    placeholder_text += ($(this).hasClass('required')) ? ' *' : '';
    $(this).attr('placeholder', placeholder_text);

    $($(this).data(ph+'FOCUSED',1).data(phl)).hide();
  };

  function itemBlur() {
    var that = this;
    showPHL($(this).removeData(ph+'FOCUSED'));

    //use timeout to let other validators/formatters directly bound to blur/focusout work
    setTimeout(function(){
      var input = $(that);

      //if the item wasn't refocused, test the item
      if (input.data(ph+'FOCUSED') != 1) {
        showPHL(input);
      }
    }, 200);
  };

  function showPHL(input, forced) {
    var label = $(input.data(phl));
    if (!input.is(":visible"))
    {
      label.hide();
      return;
    }

    //if not already shown, and needs to be, show it.
    if ((forced || label.css('display') == 'none') && !input.val())
    {
      // detect for required
      var placeholder_html = '' + input.attr('placeholder_html');
      if (input.hasClass('required'))
      {
        placeholder_html += '<span class="required-star">*</span>';
      }

      // clone css of input into label
      var clone_elements = ['height', 'width', 'padding-left', 'padding-right', 'padding-top', 'padding-bottom', 'font-size', 'font-family'];
      for (var key in clone_elements)
      {
        var css_element = clone_elements[key];
        label.css(css_element, input.css(css_element));
      }

      // set margin to margin + border
      var cardinals = ['top', 'bottom', 'left', 'right'];
      for (var key in cardinals)
      {
        var cardinal = cardinals[key];

        var margin = parseInt(input.css('margin-' + cardinal));
        var border = parseInt(input.css('border-' + cardinal + '-width'));

        label.css('margin-' + cardinal, (margin + border) + 'px');
      }

      label
        .html(placeholder_html)
        .css('top', input.position().top + 'px')
        .css('left', input.position().left + 'px')
        .css('display', 'block');

      // now that the label is visible, remove the placeholder
      input.removeAttr('placeholder');
    }

  }

  var cr;
  function checkResize() {
    if (cr) window.clearTimeout(cr);
    cr = window.setTimeout(checkResize2, 50);
  }
  function checkResize2() {
    $('.' + ph).each(function(){
      var input = $(this);
      var focused = $(this).data(ph+'FOCUSED');
      if (!focused) showPHL(input, true);
    });
  }

  // force a call to checkResize to make sure placeholders are
  // initialized
  setTimeout(function() {
    checkResize();
  }, 100);

}(jQuery));
