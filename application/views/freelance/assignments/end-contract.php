<div id="content" class="container">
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
        <?= form_label('Reason for closing the contract:', 'reason_id') ?>
      </div>
      <div class="span-16 last prepend-top">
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

      <hr class="span-22 prepend-1 append-1 prepend-top" />

      <? if($assignment->job()->isFixed()): ?>
        <div class="span-8 header-lg align-right prepend-top">
          Amount Remaining:
        </div>
        <div class="span-16 last prepend-top header-lg ">
          <?= money(($paid>0) ? $paid : 0) ?>
        </div>
      <? endif ?>

      <div class="span-8 header-lg align-right prepend-top">
        <?= form_label('Final Payment:') ?>
      </div>
      <div class="span-16 last prepend-top">
        <span class="dollar-sign">$</span>
        <? if($assignment->job()->isHourly()) $paid = 0; ?>
        <?= form_input('amount_number', ($paid>0) ? str_replace('$','',money($paid)) : 0)?>
        <?= form_hidden('amount', ($paid>0) ? $paid : 0) ?>
      </div>

      <div class="span-8 align-right prepend-top">
        <?= form_label('+ Tax') ?>
      </div>
      <div class="span-16 last prepend-top" id="tax"></div>

      <div class="span-10 prepend-4 append-10 prepend-top"><hr /></div>

      <div class="span-8 align-right">
        <?= form_label('Total:') ?>
      </div>
      <div class="span-16 last" id="total-charge"></div>
          
      <div class="span-8 header-lg align-right prepend-top">
        <?= form_label('Password:') ?>
      </div>
      <? if( !$this->auth_user->isHacked() ): ?>
      <div class="span-16 last prepend-top">
        <?= form_password('password','','class="forget required"') ?>
      </div>
      <? endif ?>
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
      <a class="action" href="<?= site_url('freelance/assignments/view/').$assignment->id ?>">Cancel</a>
    </div>

  </form>
</div>
