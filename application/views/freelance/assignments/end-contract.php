<div id="content" class="container end-contract">
  <div id="page-title" class="span-24 prepend-top">
    <h1>End Contract with <?= $assignment->provider()->_html->displayName() ?></h1>
  </div>

  <form id="form" action="<?= site_url('freelance/assignments/endAssignment/'.$assignment->id) ?>" method="post">
    <?= form_hidden('fee-rate', $assignment->feeRate()) ?>
    <?= form_hidden('tax-rate', $assignment->taxRate()) ?>
    <?= form_hidden('initial-remaining', ($paid>0) ? $paid : 0) ?>

    <div id="payment" class="span-24 frame grey">
      <div class="span-8 header-lg align-right">Contract Title:</div>
      <div class="span-16 last header-lg">
        <a href="<?= site_url('freelance/assignments/view/').$application->assignment()->id ?>"><?= $assignment->job()->_html->title ?></a>
      </div>

      <div class="span-8 header-lg align-right prepend-top">Contractor:</div>
      <div class="span-16 last header-lg blue prepend-top">
        <a href="<?= site_url('profile/').$assignment->provider()->_uri->user_name ?>"><?= $assignment->provider()->_html->displayName() ?></a>
      </div>

      <div class="span-8 header-lg align-right prepend-top">
        Reason for closing the contract:
      </div>
      <div class="span-16 last prepend-top">
        <? foreach( $reasons as $reason ): ?>
          <? if( $reason->id != 4 ): // 4 stands for rejected by freelancer ?>
          <div class="span-13 last">
            <div class="span-1">
              <?= form_radio(array('name'=>'reason_id', 'id'=>$reason->id, 'value'=>$reason->id,'checked'=>false, 'class'=>'required')) ?>
            </div>
            <div class="span-12 last">
              <label for="<?=$reason->id ?>" style="font-weight:normal"><?= _htmltransform($reason->name) ?></label>
            </div>
          </div>
          <? endif ?>
        <? endforeach ?>
      </div>

      <div class="span-22 prepend-1 append-1 prepend-top"><hr /></div>

      <? if( $assignment->job()->isFixed() and ($paid > 0) ): ?>
        <div class="span-20 prepend-2 append-2 prepend-top">
          You have <strong><?= money($paid) ?></strong> remaining in your contract agreements for payment. This amount does NOT include outstanding escrow and payment requests that you have not yet approved. Please enter your password to give the final payment and/or enter an amount you wish to pay.
        </div>
      <? endif ?>

      <div class="span-8 header-lg align-right prepend-top append-bottom">
        <?= form_label('Final Payment:') ?>
      </div>
      <div class="span-16 last prepend-top append-bottom">
        <span class="dollar-sign">$</span>
        <? if($assignment->job()->isHourly()) $paid = 0; ?>
        <?= form_input('amount_number', ($paid>0) ? str_replace('$','',money($paid)) : 0, 'class="forget"')?>
        <?= form_hidden('amount', ($paid>0) ? $paid : 0) ?>
      </div>

      <div class="span-8 align-right append-bottom">
        <?= form_label('+ Tax') ?>
      </div>
      <div class="span-16 last append-bottom" id="tax">$0</div>

      <div class="span-10 prepend-4 append-10 append-bottom"><hr /></div>

      <div class="span-8 align-right">
        <?= form_label('Total:') ?>
      </div>
      <div class="span-16 last" id="total-charge">$0</div>

      <div class="span-8 header-lg align-right prepend-top">
        <?= form_label('Password:') ?>
      </div>
      <? if( !$this->auth_user->isHacked() ): ?>
      <div class="span-16 last prepend-top">
        <?= form_password('password', '', 'class="forget required"') ?>
      </div>
      <? endif ?>
    </div>

    <p class="span-24 prepend-top">
      Thank you for using HiretheWorld. Please take a moment to leave some feedback for the contractor, which will be shown in their public profile. They will in return be asked to do the same for you. We would also appreciate feedback on your experience using HiretheWorld and welcome any suggestions on what we can do to improve.
    </p>

    <div class="block span-24 last">
      <div class="header header-xlg">Feedback for Contractor</div>

      <div class="content">
        <div class="span-10 last">
        <? foreach( $provider_ratings as $rating ): ?>
          <div class="span-10 last">
            <div class="span-5 last header-lg append-bottom">
              <?= _htmltransform($rating->name) ?>
            </div>
            <div class="span-5 last append-bottom">
              <? for( $i=1; $i<=5; $i++ ): ?>
                <?= form_radio('provider_rating['.$rating->id.']', $i, set_radio('provider_rating['.$rating->id.']', $i), 'class="rating required"') ?>
              <? endfor ?>
            </div>
          </div>
        <? endforeach ?>
        </div>

        <div class="span-13 last">
          <div class="header-lg">
            <?= form_label('Additional Comments:', 'comments_for_provider') ?><br/>
          </div>
          <?= form_textarea('comments_for_provider','') ?>
        </div>
      </div>
    </div>

    <div class="block span-24 last prepend-top">
      <div class="header header-xlg">Feedback for HiretheWorld</div>

      <div class="content">
        <div class="span-10 last">
        <? foreach( $site_ratings as $rating ): ?>
          <div class="span-10 last">
            <div class="span-5 last header-lg append-bottom">
              <?= _htmltransform($rating->name) ?>
            </div>
            <div class="span-5 last append-bottom">
              <? for( $i=1; $i<=5; $i++ ): ?>
                <?= form_radio('site_rating['.$rating->id.']', $i, false,'class="rating required"') ?>
              <? endfor ?>
            </div>
          </div>
        <? endforeach ?>
        </div>

        <div class="span-13 last">
          <div class="header-lg">
            <?= form_label('Additional Comments:', 'site_comments') ?><br/>
          </div>
          <?= form_textarea('site_comments','') ?>
        </div>
      </div>
    </div>

    <div class="span-24 align-right last append-bottom prepend-top">
      <a class="action silver" href="<?= site_url('freelance/assignments/view/'.$assignment->id) ?>">Cancel</a>
      <a class="btn-submit action" href="#">End Contract</a>
    </div>

  </form>
</div>
