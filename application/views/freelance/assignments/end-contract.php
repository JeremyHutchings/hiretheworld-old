<div id="header-yellow">
  <div class="container">
    <h1><?= $page_title ?></h1>
  </div>
</div>
<div id="content" class="container">
  <?= form_hidden('initial-remaining', ($paid>0) ? $paid : 0) ?>
  <form class="span-15 last" id="form" action="<?= site_url('freelance/assignments/endAssignment/'.$assignment->id) ?>" method="post">
    <div class="portalBlock span-24 prepend-top" id="payment">
      <div class="portalContent span-24">
        <div class="span-22 prepend-1 last">
          <div class="span-7 header-lg align-right">
            Contract Title:
          </div>
          <div class="span-8 last header-lg blue">
            <?= $assignment->job()->_html->title ?>
          </div>
        </div>
        <div class="span-22 prepend-1 prepend-top last">
          <div class="span-7 header-lg align-right">
            Contractor:
          </div>
          <div class="span-8 last header-lg blue">
            <?= $assignment->provider()->_html->displayName() ?>
          </div>
        </div>
        <div class="span-22 prepend-1 prepend-top last">
          <div class="span-7 header-lg align-right">
            <?= form_label('Reason for closing the contract:') ?>
          </div>
          <div class="span-13 last">
            <? foreach( $reasons as $reason ): ?>
              <? if( $reason->id != 4 ): // 4 stands for rejected by freelancer ?>
              <div class="span-13 last">
                <div class="span-1">
                  <?= form_radio(array('name'=>'reason_id','id'=>$reason->id, 'value'=>$reason->id,'checked'=>false,'class'=>'required')) ?>
                </div>
                <div class="span-12 last">
                  <label for="<?=$reason->id ?>" style="font-weight:normal"><?= _htmltransform($reason->name) ?></label>
                </div>
              </div>
              <? endif ?>
            <? endforeach ?>
          </div>
        </div>
        <? if($assignment->job()->isFixed()): ?>
          <div class="span-22 prepend-1 prepend-top last">
            <div class="span-7 header-lg align-right">
              Amount Remaining:
            </div>
            <div class="span-4 last">
              <?= money(($paid>0) ? $paid : 0) ?>
            </div>
          </div>
        <? endif ?>
        <div class="span-22 prepend-1 prepend-top last">
          <div class="span-7 header-lg align-right">
            <?= form_label('Final Payment:') ?>
          </div>
          <div class="span-6 last">
            <span class="dollar-sign">$</span>
            <? if($assignment->job()->isHourly()) $paid = 0; ?>
            <?= form_input('amount_number',($paid>0) ? str_replace('$','',money($paid)) : 0)?>
            <?= form_hidden('amount', ($paid>0) ? $paid : 0) ?>
          </div>
        </div>
        <div class="span-22 prepend-1 prepend-top last">
          <div class="span-7 align-right">
            <?= form_label('+ Tax') ?>
          </div>
          <div class="span-3" id="tax">
          </div>
        </div>
        <div class="span-22 last"><div class="span-10 prepend-4"><hr /></div></div>
        <div class="span-22 prepend-1 append-bottom last">
          <div class="span-7 align-right">
            <?= form_label('Amount charged to you:') ?>
          </div>
          <div class="span-3" id="total-charge">
          </div>
        </div>
        <div class="span-22 prepend-1 append-bottom last">
          <div class="span-7 header-lg align-right">
            <?= form_label('Password:') ?>
          </div>
          <? if( !$this->auth_user->isHacked() ): ?>
          <div class="span-7">
            <?= form_password('password','','class="forget required"') ?>
          </div>
          <? endif ?>
          <?= form_hidden('tax-rate', $assignment->taxRate()) ?>
          <?= form_hidden('fee-rate', $assignment->feeRate()) ?>
        </div>
      </div>
    </div>

    <div class="portalBlock span-24 prepend-top" id="feedback">
      <div class="portalHeader span-24">
        <h3>Feedback</h3>
      </div>
      <div class="portalContent note" style="clear: both">
        We hope you had a pleasant experience using HireTheWorld. To complete and close this job, please fill out the following short feedback on your contractor and our services. Thank you.
      </div>
      <div class="portalContent span-24">
        <div class="span-22 prepend-1 prepend-top last">
          <div class="span-7 header-lg align-right">
            <?= form_label('Contractor Feedback:') ?>
          </div>
          <div class="span-13 last">
            <? foreach( $provider_ratings as $rating ): ?>
              <div class="span-12 last">
                <div class="span-3">
                  <?= _htmltransform($rating->name) ?>:
                </div>
                <div class="span-9 last">
                  <? for( $i=1; $i<=5; $i++ ): ?>
                    <?= form_radio('provider_rating['.$rating->id.']',$i,set_radio('provider_rating['.$rating->id.']',$i),'class="rating required"') ?>
                  <? endfor ?>
                </div>
              </div>
            <? endforeach ?>
          </div>
        </div>

        <div class="span-22 prepend-1 prepend-top last">
          <div class="span-7 header-lg align-right">
            <?= form_label('Contractor Comments:') ?>
          </div>
          <div class="span-10 last">
            <?= form_textarea('comments_for_provider','','class="span-9 last"') ?>
          </div>
        </div>

        <div class="span-22 prepend-1 prepend-top last">
          <div class="span-7 header-lg align-right">
            <?= form_label('Site Feedback:') ?>
          </div>
          <div class="span-13 last">
            <? foreach( $site_ratings as $rating ): ?>
              <div class="span-10 last">
                <div class="span-6">
                  <?= _htmltransform($rating->name) ?>:
                </div>
                <div class="span-4 last">
                  <? for( $i=1; $i<=5; $i++ ): ?>
                    <?= form_radio('site_rating['.$rating->id.']',$i,false,'class="rating required"') ?>
                  <? endfor ?>
                </div>
              </div>
            <? endforeach ?>
          </div>
        </div>

        <div class="span-22 prepend-1 prepend-top last">
          <div class="span-7 header-lg align-right">
            <?= form_label('Site Comments:') ?>
          </div>
          <div class="span-10 last">
            <?= form_textarea('site_comments','','class="span-9 last"') ?>
          </div>
        </div>

      </div>
    </div>

    <div class="span-24 align-right last append-bottom prepend-top">
      <a class="btn-submit action" href="#">End Contract</a>
      <a class="action" href="<?= HTW.'freelance/assignments/view/'.$assignment->id ?>">Cancel</a>
    </div>

  </form>
</div>
