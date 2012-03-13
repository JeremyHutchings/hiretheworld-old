(function($)
{
	jQuery.fn.extend({
		htwScroll: function()
		{
			this.each(function()
			{
				var isOverPanel, isOverBar, isDragg, queueHide, barHeight;
				var wheel_step = 15;

				var scrollWrapper = $('<div></div>');
				var me = $(this);



				scrollWrapper.css({
					position: 'relative',
					overflow: 'hidden',
					height: '500px',
					width: 'auto',
					float: 'left'
				}).attr('class', 'htwScrollDiv');

				me.css({
					overflow: 'hidden',
					height: '500px',
					width: 'auto'
				});

				// The bar
				var scrollBar = $('<div></div>').css(
				{
					width: '10px',
					height: '100%',
					position: 'absolute',
					top: 0,
					right: '1px'
				});

				// The knob
				var scroller = $('<div></div>').attr({'class': 'htwScrollBar'}).css({
					background: '#000',
					width: '7px',
					position: 'absolute',
					top: 0,
					right: '1px',
					opacity: 0.4,
					display: 'none',
					borderRadius: '5px',
					MozBorderRadius: '5px',
					WebkitBorderRadius: '5px' ,
					zIndex: 19
				});

				me.wrap(scrollWrapper);
				me.parent().append(scroller);
				me.parent().append(scrollBar);

				scroller.draggable(
				{
					axis: 'y',
					containment: 'parent',
					start: function() { isDragg = true; },
					stop: function() { isDragg = false; hideBar(); },
					drag: function(e)
					{
						scroll(0, $(this).position().top, false);
					}
				});

				scrollBar.hover(function()
				{
					showBar();
				}, function() {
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
					hideBar();	
				});

				var _mouseWheel = function(ev)
				{
					// Wheel scrolled but not over 
					// this div
					if( !isOverPanel ) 
						return;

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
						d = scroller.position().top + y * wheel_step;
						d = Math.max(d, 0);
						d = Math.min(d, maxTop);

						scroller.css({top: d + 'px'});
					}

					// How much we ned to scroll
					scroll_percent = parseInt(scroller.position().top) / maxTop;
					d = scroll_percent * (me[0].scrollHeight - me.outerHeight());

					me.scrollTop(d);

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


				var showBar = function()
				{
              barHeight = Math.max((me.outerHeight() / me[0].scrollHeight) * me.outerHeight(), 30);
              scroller.css({ height: barHeight + 'px' });

					clearTimeout(queueHide);
					
					if(barHeight >= me.outerHeight())
					{
						return;
					}

					scroller.fadeIn('fast');
				}

             var hideBar = function()
             {
                  queueHide = setTimeout(function()
                  {
                      if (!isOverBar && !isDragg)
                      {
                      	scroller.fadeOut('slow');
                      }
                  }, 200);
             }

			});



			return this;
		}
	});

	jQuery.fn.extend(
	{
		htwScroll: jQuery.fn.htwScroll
	});

})(jQuery);