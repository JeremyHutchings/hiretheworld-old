function gotoStartContest(ev)
{
  ev.preventDefault();
  window.location = $("#base_url").val() + "start-a-design-contest/"+$("select[name=contest_type] option:selected").val()+"/";
}

function updatePricing()
{
  var type = $("select[name=contest_type] option:selected").val();
  $(".budget.price p").text("$"+pricing[type].budget);
  $(".pro.price p").text("$"+pricing[type].pro);
  $(".last.price p").text("$"+pricing[type].elite);
}

$(function()
{
  updatePricing();
  $('.icon-question-sign').popover({placement: 'right', trigger: 'hover', html: true, animation: true, delay: 100});
  $('.tcolumn.first i.icon-question-sign').parent().hover(
    function () {
      $(this).children('i.icon-question-sign').popover('show');
    },
    function () {
      $(this).children('i.icon-question-sign').popover('hide');
    }
  );

  clickFunction = function(ev)
  {
    if($(".trow.upgrade:visible").size() > 0)
    {
      // Hide upgrades
      $(".trow.upgrade").css("display", "none");
      $(".upgrade-dropdown i").removeClass("icon-caret-down");
      $(".upgrade-dropdown i").addClass("icon-caret-right");
      $(".upgrade-float").show();
    }
    else
    {
      // Show upgrades
      $(".trow.upgrade").css("display", "table-row");
      $(".upgrade-dropdown i").removeClass("icon-caret-right");
      $(".upgrade-dropdown i").addClass("icon-caret-down");
      $(".upgrade-float").hide();
    }

    ev.preventDefault();
    ev.stopPropagation();
  };

  $(".upgrade-float").click(clickFunction);
  $(".upgrade-dropdown").click(clickFunction);

  $(".budget.price a.btn").click(gotoStartContest);
  $(".pro.price a.btn").click(gotoStartContest);
  $(".last.price a.btn").click(gotoStartContest);

  $("select[name=contest_type]").change(function(obj)
  {
    updatePricing();
  });
});

// Hard Coded Pricing
var pricing =
  {
    'logo':
      {
        'budget': 265,
        'pro': 395,
        'elite': 895
      },
    'website':
      {
        'budget': 665,
        'pro': 1017,
        'elite': 2317
      },
    'brochure':
      {
        'budget': 365,
        'pro': 551,
        'elite': 1251
      },
    'business-card':
      {
        'budget': 265,
        'pro': 395,
        'elite': 895
      },
    'packaging':
      {
        'budget': 465,
        'pro': 706,
        'elite': 1606
      },
    'book-cover':
      {
        'budget': 365,
        'pro': 551,
        'elite': 1251
      },
    'twitter':
      {
        'budget': 265,
        'pro': 395,
        'elite': 895
      },
    'button-icon':
      {
        'budget': 265,
        'pro': 395,
        'elite': 895
      },
    'banner':
      {
        'budget': 265,
        'pro': 395,
        'elite': 895
      },
    'clothing':
      {
        'budget': 265,
        'pro': 395,
        'elite': 895
      },
    'custom':
      {
        'budget': 265,
        'pro': 395,
        'elite': 895
      }
  };
