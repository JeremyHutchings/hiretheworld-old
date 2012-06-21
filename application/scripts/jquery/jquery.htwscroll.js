(function($)
{
  jQuery.fn.extend({
    htwScroll: function(options)
    {
      var htw_scroll = this;
      var defaults = {
        wheel_step: 8,
        width: '100%',
        height: '500px',
        scroll_bar_width: '10px',
        scroller_width: '7px',
        scroller_min_height: '30px',
        scroller_color: '#000',
        scroller_opacity: 0.4,
        scroller_border_radius: '5px',
        text_highlight_sensitivity: 1.5,
        always_show_scrollbar: true,
        z_index: '19'
      };

      options = $.extend({} , defaults, options || {} );

      this.each(function()
      {
        var isOverPanel,
            isOverBar,
            isDragg,
            queueHide,
            barHeight,
            wheel_step = 15,
            highlightInterval = null,
            mouse_x,
            mouse_y,
            me = $(this);

        htw_scroll.delta = 0;

        var scrollWrapper = $('<div></div>').css(
        {
          position: 'relative',
          overflow: 'hidden',
          height: options.height,
          width: options.width,
          float: 'left'
        }).attr('class', 'htwScrollDiv');

        me.css(
        {
          overflow: 'hidden',
          height: options.height,
          width: options.width
        });

        // The bar
        var scrollBar = $('<div></div>').css(
        {
          width: options.scroll_bar_width,
          height: '100%',
          position: 'absolute',
          top: 0,
          right: '1px'
        });

        // The knob
        var scroller = $('<div></div>').attr({'class': 'htwScrollBar'}).css(
        {
          background: options.scroller_color,
          width: options.scroller_width,
          position: 'absolute',
          top: 0,
          right: '1px',
          opacity: options.scroller_opacity,
          display: 'none',
          borderRadius: options.scroller_border_radius,
          MozBorderRadius: options.scroller_border_radius,
          WebkitBorderRadius: options.scroller_border_radius,
          borderColor: '#fff',
          borderStyle: 'solid',
          borderWidth: '1px',
          zIndex: options.z_index
        });

        me.wrap(scrollWrapper);
        me.parent().append(scroller);
        me.parent().append(scrollBar);

        scroller.draggable(
        {
          axis: 'y',
          containment: 'parent',
          start: function()
          {
            isDragg = true;
          },
          stop: function()
          {
            isDragg = false;

            if( !options.always_show_scrollbar )
              hideBar();
          },
          drag: function()
          {
            scroll(0, $(this).position().top, false);
          }
        });

        scrollBar.hover(function()
        {
          showBar();
        }, function() {

          if( !options.always_show_scrollbar )
            hideBar();
        });

        scroller.hover(function()
        {
          isOverBar = true;
        }, function() {
          isOverBar = false;
        });

        me.hover(function()
        {
          isOverPanel = true;
          showBar();
        }, function()
        {
          isOverPanel = false;

          if( !options.always_show_scrollbar )
            hideBar();
        });

        var _mouseWheel = function(ev)
        {
          // Make sure wheel is scroller over this panel and there are
          // things to scroll
          if( !isOverPanel || me.outerHeight() == me[0].scrollHeight )
          {
            return;
          }

          // event that's being sent
          var ev = ev || window.event;

          var d = 0;

          // Event has wheel data
          if( ev.wheelDelta )
          {
            d = -ev.wheelDelta /  120;
          }

          if( ev.detail )
          {
            d = ev.detail / 3;
          }

          // scroll
          scroll(0, d, true);

          // dont scroll window
          if(ev.preventDefault)
          {
            ev.preventDefault();
          }
          ev.returnValue = false;
        }

        var scroll = function(x, y, isWheel)
        {

          var d = y;
          var maxTop = me.outerHeight() - scroller.outerHeight();

          if( isWheel )
          {
            d = scroller.position().top + y * options.wheel_step;
            d = Math.max(d, 0);
            d = Math.min(d, maxTop);

            scroller.css({top: d + 'px'});
          }

          // How much we ned to scroll
          var scroll_percent = parseInt(scroller.position().top) / maxTop;
          d = scroll_percent * (me[0].scrollHeight - me.outerHeight());

          me.scrollTop(d);

          // Call the change call back if set.
          if( d != htw_scroll.delta)
          {
            me.trigger('change', [y]);
          }

          htw_scroll.delta = d;

          // Make sure the scroller is shown
          showBar();
        }

        var attachWheel = function()
        {
          if( window.addEventListener )
          {
            this.addEventListener('DOMMouseScroll', _mouseWheel, false);
            this.addEventListener('mousewheel', _mouseWheel, false);
          }
          else
          {
            document.attachEvent("onmousewheel", _mouseWheel);
          }
        }

        attachWheel();

        /**
         * Checks to see if user has highligted something.
         * if so checks the mouse position to see which direction to scroll to.
         */
        var _highlight = function()
        {
          var has_selection = false;

          if( typeof window.getSelection != 'undefined' )
          {
            var sel = window.getSelection();
            if (sel.rangeCount > 0)
            {
              var range = sel.getRangeAt(0);
              if (range.toString())
              {
                has_selection = true;
              }
            }
          }
          else if (typeof document.selection != "undefined")
          {
            var sel = document.selection;
            if (sel.type == "Text")
            {
              var textRange = sel.createRange();
              if (textRange.text != "")
              {
                has_selection = true;
              }
            }
          }

          if( has_selection )
          {
            var offset = me.offset();
            var height = me.height();

            if( mouse_y < (offset.top + 5) )
            {
              scroll(0, -1 * options.text_highlight_sensitivity, true);
            }
            else if ( mouse_y > (offset.top + height - 5) )
            {
              scroll(0, options.text_highlight_sensitivity, true); 
            }
          }
        }

        /**
         * If we have a interval remove it on mouseup
         */
        var _mouseup = function()
        {
          if( highlightInterval )
          {
            clearInterval(highlightInterval);
            highlightInterval = null;
          }
        };

        me.mousedown(function(ev)
        {
          // Make sure we don't recreate the interval
          _mouseup();
          highlightInterval = setInterval(function(){_highlight()}, 100);
        });

        // We need to attach the mouseup event to the document becasue IE does not
        // fire mouse up even if mouse is moved out of the box and then released
        var attachMouseUp = function()
        {
          if( window.addEventListener )
          {
            this.addEventListener('DOMMouseUp', _mouseup, false);
            this.addEventListener('mouseup', _mouseup, false);
          }
          else
          {
            document.attachEvent("onmouseup", _mouseup);
          }
        }

        attachMouseUp();

        /**
         * Need to keep track of the mouse position when highlighting
         */
        me.mousemove(function(ev)
        {
          if( highlightInterval )
          {
            mouse_x = ev.pageX;
            mouse_y = ev.pageY;
          }
        });

        var showBar = function()
        {
          barHeight = Math.max((me.outerHeight() / me[0].scrollHeight) * me.outerHeight(), parseInt(options.scroller_min_height));
          scroller.css({ height: barHeight + 'px' });

          clearTimeout(queueHide);

          if(barHeight >= me.outerHeight())
          {
            return;
          }

          scroller.stop(true, true).fadeIn('fast');
        }

        showBar();

        var hideBar = function()
        {
          queueHide = setTimeout(function()
          {
              if ( !isOverBar && !isDragg )
              {
                scroller.fadeOut('slow');
              }
          }, 200);
        }

      });

      return this;
    },
    getHeight: function()
    {
      var me = $(this);
      return (me[0].scrollHeight - me.outerHeight());
    },
    barHeight: function()
    {
      return $(this).parent().find('.htwScrollBar').height();
    },
    update: function()
    {
      var me = $(this);

      var barHeight = Math.max((me.outerHeight() / me[0].scrollHeight) * me.outerHeight(), 30);
      var scroller = me.parent().find('.htwScrollBar');
      scroller.css({ height: barHeight + 'px' });

      //move the scroller to the correct position
      var maxTop = me.outerHeight() - scroller.outerHeight();
      var d = me.scrollTop();
      var t = (d * maxTop) / ( me[0].scrollHeight - me.outerHeight());
      scroller.css({top: t + 'px'});
    },
    resetScroll: function()
    {
      var me = $(this);
      me.scrollTop(0);
      this.update();
    },
    scrollToEnd: function()
    {
      var me = $(this);
      this.update();

      // Move the scroller to the bottom
      var scroller = me.parent().find('.htwScrollBar');
      var maxTop = me.outerHeight() - scroller.outerHeight();
      scroller.css({top: maxTop + 'px'});
      d = (me[0].scrollHeight - me.outerHeight());
      me.scrollTop(d);
    }
  });

  jQuery.fn.extend(
  {
    htwScroll: jQuery.fn.htwScroll
  });

})(jQuery);
