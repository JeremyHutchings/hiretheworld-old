<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
    <style type="text/css">
    .fake_css {
      /* see: http://www.emailonacid.com/blog/details/C6/ensure_that_your_entire_email_is_rendered_by_default_in_the_iphone_ipad */
      width:100%;
      display: block;
      -webkit-text-size-adjust:none;
      margin: 1em 0;
      color: black;
      text-decoration: none;
      border-bottom: none;
      background: none;
      padding-bottom:0px;
      padding-left:0px;
      padding-right:0px;
      background:none;
      border-bottom:thin;
      border-bottom-style:double;
      background-repeat:repeat;
      border-left-color:#C06;
      background-attachment:scroll;
      border:thin;
      page-break-before:auto;
      page-break-before:avoid;
      page-break-inside:inherit;
      azimuth:center-left;
      vertical-align:inherit;
      font-stretch:extra-condensed;
      font-size-adjust:none;
      list-style-image: none;
      counter-reset:none;
      letter-spacing:normal;
      empty-cells:inherit;
      elevation:higher;
    }
    </style>
  </head>
  <body>
    <div class="container" style="width:650px; font-family: Arial, sans-serif;">
      <!-- Header Starts -->
      <? if( !isset($exclude_header) ): ?>
        <div style="font-size:250%;">
          <strong>Hire</strong>the<strong>World</strong>
          <hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:8px; margin-top:0" />
        </div>
      <? endif ?>
      <div>
        <?
          # Output the main Email body
          $this->load->view($view);
          # Output the footer
          if( !isset($exclude_footer) ):
            if( isset($newsletter) ):
              # Newsletters are sent via Mailchimp and have a slight variant of the regular footer.
              $this->load->view('emails/includes/mailchimp-newsletter-footer-2');
            else:
              $this->load->view('emails/includes/standard-footer');
            endif;
          endif;
        ?>
      </div>
    </div>
  </body>
</html>
