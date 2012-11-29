window.examples = {animating:!1, hover:!1, filters:[], base_url:"/"};
Array.prototype.indexOf || (Array.prototype.indexOf = function(b, a) {
  var d = this.length >>> 0, c = Number(a) || 0, c = 0 > c ? Math.ceil(c) : Math.floor(c);
  for(0 > c && (c += d);c < d;c++) {
    if(c in this && this[c] === b) {
      return c
    }
  }
  return-1
});
function addView(b, a) {
  typeof a === "undefined" && (a = true);
  var d = b.find('input[name="project_global_id"]').val();
  if(!d) {
    return false
  }
  $.ajax({url:window.examples.base_url + "designtourney/projects/registerView/" + d, dataType:"json", type:"post", success:function(d) {
    if(d.success) {
      if (!b.hasClass('viewed'))
      {
        b.addClass('viewed');
      }

      b.find(".count").html(d.num_views);
      if(a == true) {
        window.location = b.attr("href")
      }
    }
  }});
}
function expandDesign(b) {
  if(!window.examples.animating) {
    window.examples.animating = true;
    var a = b.find('input[name="project_id"]').val();
    $.ajax({url:window.examples.base_url + "designtourney/projects/exampleSlides/true/", data:{project_id:a}, dataType:"json", type:"post", success:function(a) {
      if(a.success) {
        for(var c = "", f = a.entries.length, g = 0;g < f;g++) {
          c = c + ('<img alt="Design Contest Entry" src="' + a.entries[g] + '" style="width: 250px;" class="cycle runner-up hidden">')
        }
        var a = b.find(".project-thumb"), h = b.find(".thumbs");
        h.append(c);
        var i = Math.floor(Math.random() * 200);
        b.addClass("expand");
        h.css({width:"250px", height:"250px"});
        h.after('<div id="nav-' + i + '" class="cycle-nav" class="span-5 align-center">');
        a.data("old-w", a.width());
        a.data("old-h", a.height());
        a.animate({width:"250px", height:"250px"}, function() {
          $("#designs").masonry("reload");
          window.examples.animating = false;
          h.cycle({timeout:2E3, pager:"#nav-" + i, pagerAnchorBuilder:function() {
            return'<a href="#" class="cycle-link">\u25cf</a>'
          }, before:function(a, d) {
            if($(d).hasClass("runner-up")) {
              b.find(".runner-up-ribbon").fadeIn("fast");
              b.find(".winner-ribbon").fadeOut("fast")
            }else {
              b.find(".runner-up-ribbon").fadeOut("fast");
              b.find(".winner-ribbon").fadeIn("fast")
            }
          }})
        })
      }
    }})
  }
}
function collapseDesign(b) {
  if(!window.examples.animating) {
    window.examples.animating = true;
    var a = b.clone(), d = b.parent(), c = b.find(".project-thumb"), f = b.find(".project-info"), g = b.find(".project-name"), h = b.find(".thumbs"), i = b.find(".cycle"), j = b.find(".cycle-nav"), n = b.find(".runner-up-ribbon"), o = b.find(".winner-ribbon"), p = b.find(".view-btn"), k = c.data("old-w"), e = c.data("old-h"), l, m;
    a.css({width:"250px", display:"none"});
    a.find(".thumbs").css({width:k, height:e});
    a.find(".cycle-nav").remove();
    a.find(".project-thumb").css({width:k, height:e});
    a.find(".cycle").hide();
    a.find(".project-info").hide();
    $("body").append(a);
    l = a.outerWidth(true);
    m = a.outerHeight(true);
    a.remove();
    d.css({width:l, height:m});
    $("#designs").masonry("reload");
    c.css({"float":"none", opacity:1, display:"block"});
    f.hide();
    p.hide();
    b.removeClass("expand");
    b.animate({width:"250px"}, function() {
      d.css("z-index", "10");
      g.css({"background-image":'url("/application/images/designboard/open.png")'})
    });
    h.cycle("destroy").css({width:k, height:e});
    j.remove();
    n.fadeOut("fast");
    o.fadeOut("fast");
    i.hide();
    c.animate({width:k, height:e}, function() {
      window.examples.animating = false
    })
  }
}
function applyFilters() {
  for(var b = window.examples.base_url + "graphic-design/examples/", a = "", d = window.examples.filters.length, c = 0;c < d;c++) {
    var f = window.examples.filters[c], a = f == "all" ? "all" : a + f;
    c != d - 1 && (a = a + "-")
  }
  a = d ? a + "/" : a + "all/";
  $("#ajax-loader").show();
  $("#designs").css({opacity:0});
  $("#designs").load(b + a + " #designs", function() {
    expandRandom();
    $("#designs").imagesLoaded(function() {
      $("#designs").animate({opacity:1});
      $("#designs").masonry("reload");
      $("#ajax-loader").hide();
      $("#designs").infinitescroll("update", {nextSelector:"div.navigation a:first"});
      setupQTips()
    })
  })
}
function addFilterDiv(b, a) {
  $(".select-values").append('<div class="select-item"><div class="item-val">' + b + '</div><div class="item-text">' + a + '</div><div class="item-delete"></div></div>')
}
function setupQTips() {
  $(".loves").qtip({content:"Show some love", style:{classes:"ui-tooltip-htw-red ui-tooltip-rounded"}, position:{my:"left center", at:"right center", viewport:true}});
  $(".loves.loved").qtip({content:"Loved", style:{classes:"ui-tooltip-htw-red ui-tooltip-rounded"}, position:{my:"left center", at:"right center", viewport:true}});
  $(".views").qtip({content:"Number of views", style:{classes:"ui-tooltip-htw-yellow ui-tooltip-rounded"}, position:{my:"left center", at:"right center", viewport:true}});
  $(".views.viewed").qtip({content:"Viewed", style:{classes:"ui-tooltip-htw-yellow ui-tooltip-rounded"}, position:{my:"left center", at:"right center", viewport:true}});
  $(".comments").qtip({content:"Number of comments", style:{classes:"ui-tooltip-htw-yellow ui-tooltip-rounded"}, position:{my:"left center", at:"right center", viewport:true}})
}
function loadSlide(b) {
  $("#examples").cycle("pause");
  var a = new Image;
  a.onload = function() {
    if(a.width > 600) {
      var d = Math.round(a.height / a.width * 600);
      a.height = d;
      a.width = 600
    }
    $(b).append(a).attr("title", "");
    $(b).css({top:"50%", "margin-top":"-" + Math.round(a.height / 2) + "px", height:a.height + "px"});
    window.examples.hover || $("#examples").cycle("resume")
  };
  a.src = $(b).attr("title")
}
function design_click(b, a) {
  var d = $(b), c = $(a.target);
  if(!c.hasClass("cycle-link") && !c.hasClass("cta") && !c.hasClass("love-btn") && !c.hasClass("views")) {
    $("#ajax-loader").modal({close:false, maxHeight:70, maxWidth:120});
    var d = d.parent(), f = d.find(".project-info").html(), g = d.find(".project-stats"), h = d.find(".design-title").html(), d = d.find('input[name="project_id"]').val(), i = "", j;
    $.ajax({url:"/designtourney/projects/exampleSlides/", data:{project_id:d}, type:"post", dataType:"json", success:function(a) {
      if(a.success) {
        for(var b = a.entries.length, d = 0;d < b;d++) {
          var c = a.entries[d];
          d == 0 ? j = c : i = i + ('<div class="example" title="' + c + '"></div>')
        }
        var e = new Image;
        e.onload = function() {
          if(e.width > 600) {
            var a = Math.round(e.height / e.width * 600);
            e.height = a;
            e.width = 600
          }
          $.modal.close();
          $.fancybox('<div id="expanded"><div class="expanded-image"><div id="examples"><div class="example" style="margin-top:-' + Math.round(e.height / 2) + "px;height=" + e.height + 'px"><img src ="' + e.src + '" width="' + e.width + '" height="' + e.height + '" /></div>' + i + '</div></div><div class="example-info">' + h + "<br/>" + f + '</div><div class="project-stats">' + g.html() + "</div></div>", {centerOnScroll:true, showNavArrows:false, onComplete:function() {
            $(".expanded-image").append('<div id="expand-nav" class="cycle-nav" class="span-5 align-center">');
            $("#expanded .project-stats .short").hide();
            $("#expanded .project-stats .extended").show();
            addView($("#expanded").find(".views"), false);
            setupQTips();
            $("#examples").cycle({timeout:2E3, pager:"#expand-nav", slideResize:false, pagerAnchorBuilder:function() {
              return'<a href="#" class="cycle-link">\u25cf</a>'
            }, onPagerEvent:function(a, b) {
              b = $(b);
              b.length != 0 && b.find("img").length == 0 && loadSlide(b)
            }, before:function() {
              var a = $(this);
              $("#examples").height() < a.height() && $("#examples").animate({height:a.height()})
            }, after:function(a, b) {
              b = $(b).next(".example");
              b.length != 0 && b.find("img").length == 0 && loadSlide(b)
            }})
          }, onCleanup:function() {
            $("#examples").cycle("destroy");
            $("#expanded .project-stats .short").show();
            $("#expanded .project-stats .extended").hide();
            g.html($("#expanded .project-stats").html())
            setupQTips();
          }})
        };
        e.src = j
      }
    }})
  }
}
function addLove(b) {
  var a = $(b);
  $.ajax({url:a.attr("href"), dataType:"json", success:function(b) {
    if(b.success) {
      var c = 0;
      if(b.num_loves) {
        c = b.num_loves
      }
      a.html(c);
      b.unlove ? a.addClass("loved") : a.removeClass("loved");
      a.attr("href", window.examples.base_url + "designtourney/projects/love/" + b.project_id + "/" + b.unlove + "/")
    }

    replaceDummyButtons();
    setupQTips();
  }});
}
function setupMasonry() {
  $("#designs").masonry({itemSelector:".design-wrapper", columnWidth:5, isAnimated:false})
}
function setupInfiniteScroll() {
  $("#designs").infinitescroll({navSelector:"div.navigation", nextSelector:"div.navigation .next-link a", itemSelector:"#designs .design-wrapper", loading:{img:"/application/images/ajax.gif"}}, function(b) {
    b = $(b).css({opacity:0});
    b.animate({opacity:1});
    $("#designs").masonry("appended", b, true);
    expandRandom();
    setTimeout(function() {
      $("#designs").masonry("reload")
    }, 1E3);
    setupQTips()
  })
}
function expandRandom() {
  var b = $(".design:not(.expand, .cta-box)").length, b = Math.floor(Math.random() * b);
  expandDesign($(".design:not(.expand, .cta-box):eq(" + b + ")"))
}
function setupBinds() {
  var b = $(document);
  b.on({mouseenter:function() {
    window.examples.hover = true;
    $("#examples").cycle("pause")
  }, mouseleave:function() {
    window.examples.hover = false;
    $("#examples").cycle("resume")
  }}, "#examples");
  b.on({mouseenter:function() {
    $(this).find(".hover-project-info").stop(true, true).fadeIn()
  }, mouseleave:function() {
    $(this).find(".hover-project-info").stop(true, true).fadeOut()
  }, click:function(a) {
    design_click(this, a)
  }}, ".design");
  b.on({click:function(a) {
    a.preventDefault();
    addLove(this)
  }}, ".love-btn");
  b.on({click:function() {
    var a = $(this).parent(), b = $(this).siblings(".item-val").html(), b = window.examples.filters.indexOf(b);
    window.examples.filters.splice(b, 1);
    a.remove();
    applyFilters()
  }, mouseenter:function() {
    $(this).addClass("hover")
  }, mouseleave:function() {
    $(this).removeClass("hover")
  }}, ".item-delete");
  b.on({click:function(a) {
    a.preventDefault();
    addView($(this).closest("#expanded").find(".views"))
  }}, ".title-view");
  b.on({click:function(a) {
    a.preventDefault();
    addView($(this))
  }}, ".views")
}
function setupFilters() {
  $(".filters").change(function() {
    var b = $(".select-values"), a = $(this).val(), d = $(this).find('option[value="' + a + '"]').html(), c = window.examples.filters.indexOf("all"), f = window.examples.filters.indexOf(a);
    if(a == "all") {
      b.html("");
      window.examples.filters = []
    }else {
      c !== -1 && window.examples.filters.splice(c, 1);
      f === -1 && addFilterDiv(a, d)
    }
    f === -1 && window.examples.filters.push(a);
    applyFilters()
  }).find('option[value="all"]').prop("selected", true)
}
function initFilters() {
  for(var b = $.parseJSON($('input[name="selected_filters"]').val()), a = b.length, d = 0;d < a;d++) {
    var c = b[d];
    if(c != "all") {
      addFilterDiv(c, $('.filters option[value="' + c + '"]').html());
      window.examples.filters.push(c)
    }
  }
}
$(function() {
  window.examples.base_url = $("#base_url").val();
  setupMasonry();
  setupInfiniteScroll();
  setupBinds();
  expandRandom();
  setupQTips();
  setupFilters();
  initFilters()
});