<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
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
