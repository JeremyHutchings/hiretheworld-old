$(function() {
  var i;
  $("#pay-with-cc").click(function(ev) {
    ev.preventDefault();
    $("form#payment-form").attr("action", $(this).attr("href"));
    $("div#payment-box").show();
  });
  $("#pay-with-paypal").click(function(ev) {
    ev.preventDefault();
    alert("Please note that PayPal payments could take up to 5 minutes to process. If you are told by PayPal that your payment was successfully posted, Your contest may not start right away. Please allow up to 5 minutes for our systems to communicate with PayPal. Please do not pay twice.");
    $("form#paypal-form").submit();
  });
  $("form#payment-form").validate({
    rules: {
      cardOwner: {
        required: function(element) {
          return $(element).is(":visible");
        }
      },
      cardNumber: {
        required: function(element) {
          return $(element).is(":visible");
        }
      },
      expMonth: {
        required: function(element) {
          return $(element).is(":visible");
        }
      },
      expYear: {
        required: function(element) {
          return $(element).is(":visible");
        }
      },
      CVDNumber: {
        required: function(element) {
          return $(element).is(":visible");
        }
      },
      countryCode: {
        required: function(element) {
          return $(element).is(":visible");
        }
      },
      address1: {
        required: function(element) {
          return $(element).is(":visible");
        }
      },
      city: {
        required: function(element) {
          return $(element).is(":visible");
        }
      },
      provinceCode: {
        required: function(element) {
          return $(element).is(":visible");
        }
      },
      postalCode: {
        required: function(element) {
          return $(element).is(":visible");
        }
      },
      phone: {
        required: function(element) {
          return $(element).is(":visible");
        }
      },
      email: {
        required: function(element) {
          return $(element).is(":visible");
        }
      }
    }
  });
  $('select[name="countryCode"]').change(function(ev) {
    var url = $("#base_url").val() + "ajax/provinces/" + $(this).val() + "/";
    $("#province").hide();
    $('select[name="provinceCode"]').html('<option value="">Select One ...');
    $.getJSON(url, function(data) {
      if (data.length > 0) {
        for (i = 0; i < data.length; i++) {
          $('select[name="provinceCode"]').append('<option value="' + data[i].code + '">' + data[i].name + "</option>");
        }
        $("#province").show();
      } else {
        $('select[name="provinceCode"]').html('<option value="--">Select One ...');
      }
    });
  });
  $('input[type="radio"][name="payment_method_id"]').change(function(ev) {
    if ($(this).val() === "") {
      $("div#new-card").show();
    } else {
      $("div#new-card").hide();
    }
  });
  $("a#submit-payment").click(function(ev) {
    ev.preventDefault();
    $("form#payment-form").submit();
  });
  $('select[name="countryCode"]').change(function(ev) {
    var url = $("#base_url").val() + "ajax/provinces/" + $(this).val() + "/";
    $("#province").hide();
    $('select[name="provinceCode"]').html('<option value="">Select One ...');
    $.getJSON(url, function(data) {
      if (data.length > 0) {
        for (i = 0; i < data.length; i++) {
          $('select[name="provinceCode"]').append('<option value="' + data[i].code + '">' + data[i].name + "</option>");
        }
        $("#province").show();
      } else {
        $('select[name="provinceCode"]').html('<option value="--">Select One ...');
      }
    });
  });
  $('input[name="payment_amount"]').change(function(ev) {
    var amount = $(this).attr("alt");
    $('input[name="amount"]', "#paypal-form").val(amount);
    $('input[name="amount"]', "#payment-form").val(amount);
  });
  $('select[name="countryCode"]').change();
  $('input[type="radio"][name="payment_method_id"]:first').change();
});