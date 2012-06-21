<div id="edit" class="span-24 prepend-top last">
  <h3><a href="<?= site_url('admin/'.$page) ?>"><?= ucfirst($page) ?></a>&nbsp;&gt;&nbsp;<?= $page_description ?></h3>
  <form id="edit-form" method="post" action="<?= site_url('admin/process/campaign') ?>">
  <?= form_fieldset('Basic Campaign Details'); ?>
    <?= form_hidden('id',$campaign->id) ?>
    <ul>
      <li class="fieldrow">
        <?= form_label('Code','code') ?>
        <?= form_input('code',$campaign->code,'class="required campaign_code jesusbig has_counter" maxlength="10" id="code" tabindex="1"') ?>
        <p class="hint">This is the bit that goes after the ?c=. Just letters &amp; numbers, dots dashes &amp; underscores - everything else will get stripped out; 10 chars. max.</p>
      </li>
      <li class="fieldrow">
        <?= form_label('Description','description') ?>
        <?= form_input('description',$campaign->description,'class="required has_counter" maxlength="250" id="description" tabindex="2"') ?>
        <p class="hint">Please tell us what this campaign is going to be used for and what it's going to be measuring.</p>
      </li>
      <li class="fieldrow">
        <?= form_label('Expiration Date','expiry') ?>
        <?= form_input('expiry',(!$campaign->expiry)?date('Y-m-d',strtotime('+5 years')): date('Y-m-d',strtotime($campaign->expiry)),'class="dateISO date required" id="expiry" tabindex="3"') ?>
      </li>
    </ul>
  <?= form_fieldset_close(); ?>

  <?= form_fieldset('Google Analytics Campaign Integration'); ?>
    <p class="info">This integrates your campaign into Google Analytics, so you can easily track campaign related activity. <a href="http://support.google.com/googleanalytics/bin/answer.py?hl=en&amp;answer=55518" target="_blank">Read more information about how this works</a>.</p>
    <ul>
      <li class="fieldrow">
        <?= form_label('Public URL', 'uri') ?>
        <?= form_input('uri', $campaign->uri, 'id="uri" tabindex="4"') ?>
        <?= form_button('uri_autofill', 'Redo from Code', 'id="uri_autofill"') ?>
      </li>
      <li class="fieldrow under">
        <?= form_label('Public URL Preview', 'preview_public_uri', array('disabled' => 'disabled')) ?>
        <?= form_input('preview_public_uri', '', 'id="preview_public_uri" disabled="disabled" class="jesusbig" style="width: 500px; font-weight: bold;" tabindex="5"') ?>
        <p class="hint">This is the URL that you'll be handing out to the public and people will be clicking on. Doesn't need to be a real page: <a href="#" id="preview_public_uri_test" target="_blank">test</a></p>
      </li>
      <li class="fieldrow">
        <?= form_label('Internal URL', 'redirect') ?>
        <?= form_input('redirect', $campaign->redirect, 'id="redirect" class="redirect" tabindex="6"') ?>
      </li>
      <li class="fieldrow under">
        <?= form_label('Internal URL Preview', 'preview_redirect', array('disabled' => 'disabled')) ?>
        <?= form_input('preview_redirect', '', 'disabled="disabled" id="preview_redirect" style="width: 500px;"') ?>
        <p class="hint">This is the URL that the public URL will redirect to. Needs to be a real page - <strong>i.e. this link MUST work: <a href="#" id="redirect_test" target="_blank">test</a></strong><br />
      </li>
      <li class="fieldrow">
        <?= form_label('Campaign Source', 'utm_source') ?>
        <?= form_input('utm_source', $campaign->utm_source, 'id="utm_source" tabindex="7"') ?>
        <p class="hint">utm_source: Required for GA integration. Use utm_source to identify a search engine, newsletter name, or other referral source. Example: google, citysearch, newsletter4, ubc, nserc, etc...</p>
      </li>
      <li class="fieldrow">
        <?= form_label('Campaign Medium', 'utm_medium') ?>
        <?= form_input('utm_medium', $campaign->utm_medium, 'id="utm_medium" tabindex="8"') ?>
        <p class="hint">utm_medium: Required for GA integration. Use utm_medium to identify a medium such as email or cost-per-click or other marketing medium. Example: cpc, banner, email, website, flyer, event. etc...</p>
      </li>
      <li class="fieldrow">
        <?= form_label('Campaign Name', 'utm_campaign') ?>
        <?= form_input('utm_campaign', $campaign->utm_campaign, 'id="utm_campaign" tabindex="9"') ?>
        <p class="hint">utm_campaign: Required for GA integration. Used for keyword analysis. Use utm_campaign to identify a specific product promotion, strategic campaign product, promo code, or slogan. Example: spring_sale. Currently defaults to the Campaign Code.</p>
      </li>
      <li class="fieldrow">
        <?= form_label('Final URL Preview', 'preview_final_uri', array('disabled' => 'disabled')) ?>
        <?= form_textarea(array('name' => 'preview_final_uri', 'value' => '', 'disabled' => 'disabled', 'id' => 'preview_final_uri', 'style' => 'width: 700px; height: 50px;')) ?>
        <p class="hint">The user won't see this until after they've click the Public URL and been redirected, so it's doesn't matter what it looks like. Just here for confirmation - don't do anything with it.</p>
      </li>
    </ul>
    <p class="notice">You should always have your Campaign automatically integrated with Google Analytics. In the unlikely event that you cannot let this happen for some specific reason, click <a id="remove_ga_integration">here</a> to clear these settings.</p>
  <?= form_fieldset_close(); ?>

  <?= form_fieldset('Email Campaign Details'); ?>
    <p class="info">This automatically sends an email to the new user when they register via this campaign. This is currently not very user friendly to setup, sorry. If you don't want an automatic email, leave this blank.</p>
    <ul>
      <li class="fieldrow">
        <?= form_label('Email Subject Line','email_subject') ?>
        <?= form_input('email_subject',$campaign->email_subject,'maxlength="250" class="has_counter" id="email_subject" style="width: 500px;" tabindex="10"') ?>
        <p class="hint">Subject line for the email.</p>
      </li>
      <li class="fieldrow">
        <?= form_label('Email Template','email_file') ?>
        <?= form_input('email_file',$campaign->email_file,'maxlength="50" class="has_counter" id="email_file" tabindex="11"') ?>
        <p class="hint">Expects the name of an email template - i.e. a .php view file from application/views/emails/campaigns/</p>
      </li>
      <li class="fieldrow">
        <?= form_label('Email Attachment','email_attachment') ?>
        <?= form_input('email_attachment',$campaign->email_attachment,'maxlength="50" class="has_counter" id="email_attachment" style="width: 500px;" tabindex="12"') ?>
        <p class="hint">Expects an Amazon S3 URI</p>
      </li>
    </ul>
  <?= form_fieldset_close(); ?>

  <?= form_fieldset('Promo Codes'); ?>
    <ul>
      <li class="fieldrow">
        <?= form_label('Linked Promo Code ID','promo_code_id') ?>
        <?= form_input('promo_code_id',$campaign->promo_code_id, 'id="promo_code_id" maxlength="10" class="has_counter" tabindex="14"') ?>
        <p class="hint">Link this campaign to a Promo Code. If you do this, a user eventually registering via this campaign will get the promo codes' credit added to their HTW account balance.Therefore, this needs to be a cash credit promo code, otherwise this doesn't have any effect.</p>
      </li>
    </ul>
  <?= form_fieldset_close(); ?>

  <a href="#" class="action" tabindex="15">Save</a>
  <?= form_hidden('route_id',$campaign->route_id) ?>
  </form>
</div>
