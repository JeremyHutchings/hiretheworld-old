<div id="edit" class="span-24 prepend-top last">
  <h3><a href="<?= site_url('admin/'.$page) ?>"><?= ucfirst($page) ?></a>&nbsp;&gt;&nbsp;<?= $page_description ?></h3>
  <form id="edit-form" method="post" action="<?= site_url('admin/process/campaign') ?>">
  <?= form_fieldset('Basic Campaign Details'); ?>
    <?= form_hidden('id',$campaign->id) ?>
    <ul>
      <li class="fieldrow">
        <?= form_label('Code','code') ?>
        <?= form_input('code',$campaign->code,'class="required campaign_code jesusbig" maxlength="10" id="code"') ?>
        <p>Just letters and numbers, dots dashes and underscores - everything else will get stripped out; 10 chars. max.</p>
      </li>
      <li class="fieldrow">
        <?= form_label('Description','description') ?>
        <?= form_input('description',$campaign->description,'class="required" maxlength="250" id="description"') ?>
      </li>
      <li class="fieldrow">
        <?= form_label('Expiration Date','expiry') ?>
        <?= form_input('expiry',(!$campaign->expiry)?date('Y-m-d',strtotime('+5 years')):$campaign->expiry,'class="dateISO date required" id="expiry"') ?>
      </li>
    </ul>
  <?= form_fieldset_close(); ?>

  <?= form_fieldset('Google Analytics Campaign Integration'); ?>
    <p class="info">This integrates your campaign into Google Analytics, so you can easily track campaign activity there. <a href="http://support.google.com/googleanalytics/bin/answer.py?hl=en&answer=55518" target="_blank">Read more information about how this works</a>.</p>
    <ul>
      <li class="fieldrow">
        <?= form_label('Public URL', 'uri') ?>
        <?= form_input('uri', $campaign->uri, 'id="uri"') ?>
        <?= form_button('uri_autofill', 'Redo from Code', 'id="uri_autofill"') ?>
      </li>
      <li class="fieldrow under">
        <?= form_label('Public URL Preview', 'preview_public_uri', array('disabled' => 'disabled')) ?>
        <?= form_input('preview_public_uri', '', 'disabled="disabled" id="preview_public_uri" style="width: 500px;"') ?>
        <p>This is the URL that you'll be handing out to the public. Doesn't need to be a real page: <a href="#" id="preview_public_uri_test" target="_blank">test</a></p>
      </li>
      <li class="fieldrow">
        <?= form_label('Internal URL', 'redirect') ?>
        <?= form_input('redirect', $campaign->redirect, 'id="redirect"') ?>
      </li>
      <li class="fieldrow under">
        <?= form_label('Internal URL Preview', 'preview_redirect', array('disabled' => 'disabled')) ?>
        <?= form_input('preview_redirect', '', 'disabled="disabled" id="preview_redirect" style="width: 500px;"') ?>
        <p>This is the URL that the public URL will redirect to. Needs to be a real page - <strong>i.e. this link MUST work: <a href="#" id="redirect_test" target="_blank">test</a></strong><br />
        <p>Must not contain leading or trailing slashes, nor the server name</p>
      </li>
      <li class="fieldrow">
        <?= form_label('Campaign Source', 'utm_source') ?>
        <?= form_input('utm_source', $campaign->utm_source, 'id="utm_source"') ?>
        <p>utm_source: Required for GA integration. Use utm_source to identify a search engine, newsletter name, or other referral source. Example: google, citysearch, newsletter4, ubc, nserc, etc...</p>
      </li>
      <li class="fieldrow">
        <?= form_label('Campaign Medium', 'utm_medium') ?>
        <?= form_input('utm_medium', $campaign->utm_medium, 'id="utm_medium"') ?>
        <p>utm_medium: Required for GA integration. Use utm_medium to identify a medium such as email or cost-per-click or other marketing medium. Example: cpc, banner, email, website, flyer, event. etc...</p>
      </li>
      <li class="fieldrow">
        <?= form_label('Campaign Name', 'utm_campaign', array('disabled' => 'disabled')) ?>
        <?= form_input('utm_campaign', $campaign->utm_campaign, 'id="utm_campaign" disabled="disabled"') ?>
        <p>utm_campaign: Required for GA integration. Used for keyword analysis. Use utm_campaign to identify a specific product promotion, strategic campaign product, promo code, or slogan
Example: spring_sale</p>
        <p>Currently set to the same as Campaign Code, above.</p>
      </li>
      <li class="fieldrow">
        <?= form_label('Final URL Preview', 'preview_final_uri', array('disabled' => 'disabled')) ?>
        <?= form_input('preview_final_uri', '', 'disabled="disabled" id="preview_final_uri" style="width: 700px;"') ?>
        <p>The user won't see this until after they're click on the link, so it's doesn't matter what it looks like. Just here for confirmation - don't do anything with it.</p>
      </li>
    </ul>
    <p class="notice">You should always have your Campaign automatically integrated into Google Analytics. In the unlikely event that you cannot let this happen for some reason, click <a id="remove_ga_integration">here</a> to clear these settings.</p>
  <?= form_fieldset_close(); ?>

  <?= form_fieldset('Email Campaign Details'); ?>
    <p class="info">This sends an email to the new user when they register via this campaign. This is currently not very user friendly to setup, sorry.</p>
    <ul>
      <li class="fieldrow">
        <?= form_label('Email Subject','email_subject') ?>
        <?= form_input('email_subject',$campaign->email_subject,'maxlength="250" id="email_subject" style="width: 500px;"') ?>
        <p>Subject line for the email.</p>
      </li>
      <li class="fieldrow">
        <?= form_label('Email Template','email_file') ?>
        <?= form_input('email_file',$campaign->email_file,'maxlength="50" id="email_file"') ?>
        <p>Expects the name of an email template - i.e. a .php view file from application/views/emails/campaigns/</p>
      </li>
      <li class="fieldrow">
        <?= form_label('Email Attachment','email_attachment') ?>
        <?= form_input('email_attachment',$campaign->email_attachment,'maxlength="50" id="email_attachment" style="width: 500px;"') ?>
        <p>Expects an Amazon S3 URI</p>
      </li>
    </ul>
  <?= form_fieldset_close(); ?>

  <?= form_fieldset('Promo Codes'); ?>
    <ul>
      <li class="fieldrow">
        <?= form_label('Linked Promo Code ID','promo_code_id') ?>
        <?= form_input('promo_code_id',$campaign->promo_code_id, 'id="promo_code_id"') ?>
        <p>Link this campaign to a Promo Code. If you do this, a user eventually registering via this campaign will get the promo codes' credit added to their HTW account balance.Therefore, this needs to be a cash credit promo code, otherwise this doesn't have any effect.</p>
      </li>
    </ul>
  <?= form_fieldset_close(); ?>

  <?= form_fieldset('Other???'); ?>
    <p class="error">I have no idea what this stuff does. Probably nothing, but I would leave it alone if I were you.</p>
    <ul>
      <li class="fieldrow">
        <?= form_label('Landing Page','landing_page') ?>
        <?= form_input('landing_page',$campaign->landing_page,'maxlength="100" id="landing_page"') ?>
      </li>
    </ul>
  <?= form_fieldset_close(); ?>

  <a href="#" class="action">Save</a>
  <?= form_hidden('route_id',$campaign->route_id) ?>
  </form>
</div>
