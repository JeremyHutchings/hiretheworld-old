<div id="header-yellow">
  <div class="container">
    <h1>Fill Out Your Contest Information</h1>
  </div>
</div>
<div id="content" class="container prepend-top">
  <? if ( isset($contestObj->id) ): ?>
    <div class="resume-notice span-24 append-bottom">
      <p class="prepend-half">Resume editing of contest info</p>
    </div>
  <? endif ?>
  <img src="<?= site_url('application/images/brief-progressbar-step1.png'); ?>" />
  <? $hidden_inputs = array('contest_type'=>$type, 'next'=>'', 'video_length'=>isset($contestObj->video_length) ? $contestObj->video_length : 30); ?>
  <? if ( isset($contestObj->id) ) $hidden_inputs['id'] = $contestObj->id; ?>
  <?= form_open(HTW.'viral-contests/contests/preview', array('enctype'=>'multipart/form-data', 'id'=>'vt'), $hidden_inputs); ?>
    <div class="right prepend-top">
      <a href="#" class="action large save">Save for later</a>
      <a href="#" class="action large confirm last">Continue to next step</a>
    </div>
    <div class="span-24 section prepend-top">
      <div class="section-head span-24 append-bottom">
        <div class="contest-type span-3">Viral Contest</div>
        <div class="section-title">Basic Contest Information</div>
      </div>
      <div class="section-body span-24 append-bottom">
        <div class="span-24 append-bottom prepend-top">
          <?= form_label('Contest Name', 'name', array('class'=>'giant prepend-2 append-1 span-5')); ?>
          <?= form_input(array('name'=>'name', 'value'=>isset($contestObj->name) ? $contestObj->name : '', 'class'=>'giant span-14 last')); ?>
        </div>
        <div class="span-24 append-bottom prepend-top">
          <div class="span-22 prepend-1">
            <div class="option timeline-option">
              <?= form_label('Timeline', 'timeline', array('class'=>'medium span-22')); ?>
              <div class="span-22">
                <?= form_label('Contest Start Date', 'start_date', array('class'=>'small span-4')); ?>
                <?= form_input(array('name'=>'start_date', 'value'=>isset($contestObj->start_date) ? $contestObj->start_date : '', 'class'=>'small span-3')); ?>
              </div>
              <? foreach($contestObj->member('_PERIODS') as $period): $period = (object)$period; ?>
                <div class="span-5 prepend-quarter period append-bottom">
                  <? $pname = $period->name ?>
                  <?= form_label($period->label, $pname, array('class'=>'period-label small span-5 prepend-quarter')); ?>
                  <div class="span-5 prepend-quarter period-description">
                    <?= $period->description; ?>
                  </div>
                  <div class="span-5 prepend-quarter">
                    <?= form_input(array('name'=>$period->name, 'class'=>'small span-2', 'value'=>isset($contestObj->$pname) ? $contestObj->$pname : 0)); ?>
                    <span class="unit">days</span>
                  </div>
                </div>
              <? endforeach; ?>
              <div class="span-21 prepend-top prepend-quarter">
                <?= form_label('Preview your timeline', '', array('class'=>'small span-21')); ?>
                <table class="timeline">
                  <tr class="lengths">
                    <? foreach($contestObj->member('_PERIODS') as $period): $period = (object)$period; ?>
                      <td class="<?= $period->name ?>"></td>
                    <? endforeach; ?>
                  </tr>
                  <tr class="progress">
                    <? foreach($contestObj->member('_PERIODS') as $period): $period = (object)$period; ?>
                      <td class="<?= $period->name ?>"></td>
                    <? endforeach; ?>
                  </tr>
                  <tr class="start-dates">
                    <? foreach($contestObj->member('_PERIODS') as $period): $period = (object)$period; ?>
                      <td class="<?= $period->name ?>"></td>
                    <? endforeach; ?>
                  </tr>
                </table>
              </div>
            </div>
          </div>
          <div class="span-15 prepend-1 prepend-top">
            <div class="option fit">
              <?= form_label('Type of Video', 'video_type', array('class'=>'medium span-15')); ?>
              <? foreach( $contestObj->member('_VIDEO_TYPES') as $video): $video = (object)$video; ?>
                <div class="<?= $video->id == 4 ? 'span-4 last ' : 'span-3-5' ?> prepend-top">
                  <? $option = isset($contestObj->video_type) ? $contestObj->video_type : 0; ?>
                  <?= form_radio('video_type', $video->id, $option == $video->id ? true : $video->id == 1 ? true :  false, 'class="span-1"'); ?>
                  <div class="<?= $video->id == 4 ? 'span-3' : 'span-2' ?> last"><?= $video->label; ?></div>
                  <?= $video->img != null ? '<img src="'.HTW.$video->img.'" class="prepend-1"/>' : ''; ?>
                </div>
              <? endforeach; ?>
            </div>
          </div>
          <div class="span-7 prepend-top last">
            <div class="option fit">
              <?= form_label('Length of Video', 'video_length', array('class'=>'medium span-7')); ?>
              <div class="slider prepend-quarter span-6">
                Drag the slider:
                <div id="video-length-slider" class="span-6 prepend-top"></div>
                <div class="digital">00:30</div>
                <div class="span-3 center">minutes</div>
                <div class="span-3 last center">seconds</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="right prepend-top">
      <a href="#" class="action large save">Save for later</a>
      <a href="#" class="action large confirm last">Continue to next step</a>
    </div>
    <div class="span-24 section prepend-top">
      <div class="section-head span-24 append-bottom">
        <div class="contest-type span-3">
          Viral Contest
        </div>
        <div class="section-title">
          Prizes
        </div>
      </div>
      <div class="section-body span-24 append-bottom prizes-body">
        <span class="large prepend-1">
          Choose the prizes you would like to give out
        </span>
        <div class="span-22 prepend-1 prepend-top">
          <div class="option prizes-option">
            <div class="prepend-top prepend-quarter">
              <?= form_label('Your Choice', 'choice', array('class'=>'medium span-22')); ?>
            </div>
            <div class="span-7 prepend-quarter prepend-top">
              <p>
                Choose your favorite video to reward
              </p>
              <? $pnum = $contestObj->getPrizes('choice', 'num_rows') ?>
              <? if ($pnum < 2) $pnum = 2 ?>
              <div class="choice_prizes span-7 append-bottom" name="<?= $pnum ?>">
                <? if ($contestObj->getPrizes('choice', 'num_rows')): ?>
                  <? if ($contestObj->getPrizes('choice', 'num_rows') == 1): ?>
                    <? $p = $contestObj->getPrizes('choice') ?>
                    <?= form_label('1st Prize', 'choice_prize', array('class'=>'span-4')); ?>
                    <div class="span-3 last">
                      <?= form_input(array('name'=>'choice_prize['.$p->id.']', 'class'=>'span-3', 'value'=>$p->amount)); ?>
                    </div>
                    <?= form_label('2nd Prize (optional)', 'choice_prize', array('class'=>'span-4 prepend-top')); ?>
                    <div class="span-3 prepend-top last">
                      <?= form_input(array('name'=>'choice_prize[]', 'class'=>'span-3')); ?>
                    </div>
                  <? else: ?>
                    <? $c=1; $op=''; ?>
                    <? foreach ($contestObj->getPrizes('choice') as $p): ?>
                      <?= form_label(ordinal($c).' Prize'.$op, 'choice_prize', array('class'=>'span-4')); ?>
                      <div class="span-3 last">
                        <?= form_input(array('name'=>'choice_prize['.$p->id.']', 'class'=>'span-3', 'value'=>$p->amount)); ?>
                      </div>
                      <? $c++; $op=' (optional)'; ?>
                    <? endforeach ?>
                  <? endif ?>
                <? else: ?>
                  <?= form_label('1st Prize', 'choice_prize', array('class'=>'span-4')); ?>
                  <div class="span-3 last">
                    <?= form_input(array('name'=>'choice_prize[]', 'class'=>'span-3')); ?>
                  </div>
                  <?= form_label('2nd Prize (optional)', 'choice_prize', array('class'=>'span-4 prepend-top')); ?>
                  <div class="span-3 prepend-top last">
                    <?= form_input(array('name'=>'choice_prize[]', 'class'=>'span-3')); ?>
                  </div>
                <? endif ?>
              </div>
              <a href="#" class="choice_prize_adder">(+) Add a Choice Prize</a>
              <p class="prepend-top">
                Reward videographers for sending in their videos early by giving out early entry prizes
              </p>
              <div class="early_prizes span-7 append-bottom" name="<?= $contestObj->getPrizes('early', 'num_rows') ?>">
                <? if ($contestObj->getPrizes('early', 'num_rows')): ?>
                  <? if ($contestObj->getPrizes('early', 'num_rows') == 1): ?>
                    <? $p = $contestObj->getPrizes('early') ?>
                    <div class="early-prize-group">
                      <div class="span-3 append-1">
                        <?= form_label('Early Entry Prize', 'early_prize', array('class'=>'right')); ?>
                      </div>
                      <div class="span-3 right last">
                        <?= form_input(array('name'=>'early_prize['.$p->id.']', 'class'=>'span-3', 'value'=>$p->amount)); ?>
                      </div>
                      <div class="span-3 append-1">
                        <?= form_label('by this date', 'early_prize_date', array('class'=>'tiny right')); ?>
                      </div>
                      <div class="span-3 right last">
                        <?= form_input(array('name'=>'early_prize_date['.$p->id.']', 'class'=>'span-2 tiny right last', 'value'=>$p->date)); ?>
                      </div>
                    </div>
                  <? else: ?>
                    <? foreach ($contestObj->getPrizes('early') as $p): ?>
                      <div class="early-prize-group">
                        <div class="span-3 append-1">
                          <?= form_label('Early Entry Prize', 'early_prize', array('class'=>'right')); ?>
                        </div>
                        <div class="span-3 right last">
                          <?= form_input(array('name'=>'early_prize['.$p->id.']', 'class'=>'span-3', 'value'=>$p->amount)); ?>
                        </div>
                        <div class="span-3 append-1">
                          <?= form_label('by this date', 'early_prize_date', array('class'=>'tiny right')); ?>
                        </div>
                        <div class="span-3 right last">
                          <?= form_input(array('name'=>'early_prize_date['.$p->id.']', 'class'=>'span-2 tiny right last', 'value'=>$p->date)); ?>
                        </div>
                      </div>
                    <? endforeach ?>
                  <? endif ?>
                <? else: ?>
                  <div class="early-prize-group">
                    <div class="span-3 append-1">
                      <?= form_label('Early Entry Prize', 'early_prize', array('class'=>'right')); ?>
                    </div>
                    <div class="span-3 right last">
                      <?= form_input(array('name'=>'early_prize[]', 'class'=>'span-3')); ?>
                    </div>
                    <div class="span-3 append-1">
                      <?= form_label('by this date', 'early_prize_date', array('class'=>'tiny right')); ?>
                    </div>
                    <div class="span-3 right last">
                      <?= form_input(array('name'=>'early_prize_date[]', 'class'=>'span-2 tiny right last')); ?>
                    </div>
                  </div>
                <? endif ?>
              </div>
              <a href="#" class="early_prize_adder">(+) Add an Early Entry Prize</a>
            </div>
            <div class="span-13 prepend-top prepend-1">
              <p>
                To make it easier for videographers to create videos you will love, fill out this criteria on what you are looking for the most.
              </p>
              <? foreach($contestObj->member('_CRITERIAS') as $key=>$crit): ?>
                <?= form_label($crit, 'criteria'.$key, array('class'=>'span-8 prepend-third last')); ?>
                <div class="span-4 last">
                  <?= form_input(array('name'=>'criteria['.$key.']', 'class'=>'span-3 last', 'value'=>$contestObj->criteria($key)->value)); ?>
                  <span class="prepend-quarter">
                    %
                  </span>
                </div>
              <? endforeach; ?>
            </div>
          </div>
          <div class="span-15 prepend-top">
            <div class="option fit viral-prizes-option">
              <div class="prepend-top prepend-quarter append-bottom">
                <?= form_label('Viral Ranking', 'viral_ranking', array('class'=>'medium span-15')); ?>
              </div>
              <div class="span-7 prepend-quarter">
                <p>
                  Our system give you detailed statistics of how your campaign and the videos are going. Based of a thorough ranking calculation, you can see which videos are the most viral.
                </p>
                <? $pnum = $contestObj->getPrizes('viral', 'num_rows') ?>
                <? if ($pnum < 2) $pnum = 2 ?>
                  <div class="viral_prizes span-7 append-bottom" name="<?= $pnum ?>">
                    <? if ($contestObj->getPrizes('viral', 'num_rows')): ?>
                      <? if ($contestObj->getPrizes('viral', 'num_rows') == 1): ?>
                        <? $p = $contestObj->getPrizes('viral') ?>
                        <?= form_label('1st Prize', 'viral_prize', array('class'=>'span-4')); ?>
                        <div class="span-3 last">
                          <?= form_input(array('name'=>'viral_prize['.$p->id.']', 'class'=>'span-3', 'value'=>$p->amount)); ?>
                        </div>
                        <?= form_label('2nd Prize (optional)', 'viral_prize', array('class'=>'span-4 prepend-top')); ?>
                        <div class="span-3 prepend-top last">
                          <?= form_input(array('name'=>'viral_prize[]', 'class'=>'span-3')); ?>
                        </div>
                      <? else: ?>
                        <? $c=1; $op=''; ?>
                        <? foreach ($contestObj->getPrizes('viral') as $p): ?>
                          <?= form_label(ordinal($c).' Prize'.$op, 'viral_prize', array('class'=>'span-4')); ?>
                          <div class="span-3 last">
                            <?= form_input(array('name'=>'viral_prize['.$p->id.']', 'class'=>'span-3', 'value'=>$p->amount)); ?>
                          </div>
                          <? $c++; $op=' (optional)'; ?>
                        <? endforeach ?>
                      <? endif ?>
                    <? else: ?>
                      <?= form_label('1st Prize', 'viral_prize', array('class'=>'span-4')); ?>
                      <div class="span-3 last">
                        <?= form_input(array('name'=>'viral_prize[]', 'class'=>'span-3')); ?>
                      </div>
                      <?= form_label('2nd Prize (optional)', 'viral_prize', array('class'=>'span-4 prepend-top')); ?>
                      <div class="span-3 prepend-top last">
                        <?= form_input(array('name'=>'viral_prize[]', 'class'=>'span-3')); ?>
                      </div>
                    <? endif ?>
                  </div>
                <a href="#" class="viral_prize_adder">(+) Add a Viral Ranking Prize</a>
              </div>
              <div class="span-7 last">
                <strong>
                  Geographic Bonus Points
                </strong>
                <p>
                  Have control in the way your viral video contest works! In addition to the virality ranking system, give bonus points to reward specific geographic views.
                </p>
                <div class="prepend-half span-6 append-1 last append-bottom geo_bonuses">
                  <? if ($contestObj->getGeoBonuses('num_rows')): ?>
                    <? foreach($contestObj->getGeoBonuses() as $b): ?>
                      <div>
                        <?= form_label('Views in', 'point_multiplier', array('class'=>'span-2')); ?>
                        <?= form_dropdown('country['.$b->id.']', $countries, array($b->country_id), 'class="span-4 last"'); ?>
                      </div>
                      <div class="prepend-2">
                        <?= form_input(array('name'=>'point_multiplier['.$b->id.']', 'class'=>'span-2', 'value'=>$b->multiplier)); ?>
                        <?= form_label('x Points', 'point_multiplier', array('class'=>'span-2 last')); ?>
                      </div>
                    <? endforeach ?>
                  <? else: ?>
                    <div>
                      <?= form_label('Views in', 'point_multiplier', array('class'=>'span-2')); ?>
                      <?= form_dropdown('country[]', $countries, null, 'class="span-4 last"'); ?>
                    </div>
                    <div class="prepend-2">
                      <?= form_input(array('name'=>'point_multiplier[]', 'class'=>'span-2')); ?>
                      <?= form_label('x Points', 'point_multiplier', array('class'=>'span-2 last')); ?>
                    </div>
                  <? endif ?>
                </div>
                <a href="#" class="bonus_adder prepend-half">(+) Add a Bonus Points Rule</a>
              </div>
            </div>
          </div>
          <div class="span-7 prepend-top last">
            <div class="option fit sharing-options">
              <div class="prepend-top prepend-quarter append-bottom">
                <?= form_label('Sharing Prizes', 'sharing_prizes', array('class'=>'medium span-7')); ?>
              </div>
              <div class="span-6 prepend-quarter">
                <p>
                  Encourage people to share your contest and videos by rewarding the person who shares and receives the most click-throughs to your contest.
                </p>
                <? $pnum = $contestObj->getPrizes('sharing', 'num_rows') ?>
                <? if ($pnum < 2) $pnum = 2 ?>
                  <div class="sharing_prizes span-6 append-bottom" name="<?= $pnum ?>">
                    <? if ($contestObj->getPrizes('sharing', 'num_rows')): ?>
                      <? if ($contestObj->getPrizes('sharing', 'num_rows') == 1): ?>
                        <? $p = $contestObj->getPrizes('sharing') ?>
                        <?= form_label('1st Prize', 'sharing_prize', array('class'=>'span-3')); ?>
                        <div class="span-3 last">
                          <?= form_input(array('name'=>'sharing_prize['.$p->id.']', 'class'=>'span-3', 'value'=>$p->amount)); ?>
                        </div>
                        <?= form_label('2nd Prize (optional)', 'sharing_prize', array('class'=>'span-3 prepend-top')); ?>
                        <div class="span-3 prepend-top last">
                          <?= form_input(array('name'=>'sharing_prize[]', 'class'=>'span-3')); ?>
                        </div>
                      <? else: ?>
                        <? $c=1; $op=''; ?>
                        <? foreach ($contestObj->getPrizes('sharing') as $p): ?>
                          <?= form_label(ordinal($c).' Prize'.$op, 'sharing_prize', array('class'=>'span-3')); ?>
                          <div class="span-3 last">
                            <?= form_input(array('name'=>'sharing_prize['.$p->id.']', 'class'=>'span-3', 'value'=>$p->amount)); ?>
                          </div>
                          <? $c++; $op=' (optional)'; ?>
                        <? endforeach ?>
                      <? endif ?>
                    <? else: ?>
                      <?= form_label('1st Prize', 'sharing_prize', array('class'=>'span-3')); ?>
                      <div class="span-3 last">
                        <?= form_input(array('name'=>'sharing_prize[]', 'class'=>'span-3')); ?>
                      </div>
                      <?= form_label('2nd Prize (optional)', 'sharing_prize', array('class'=>'span-3 prepend-top')); ?>
                      <div class="span-3 prepend-top last">
                        <?= form_input(array('name'=>'sharing_prize[]', 'class'=>'span-3')); ?>
                      </div>
                    <? endif ?>
                  </div>
                <a href="#" class="sharing_prize_adder">(+) Add a Sharing Prize</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="right prepend-top">
      <a href="#" class="action large save">Save for later</a>
      <a href="#" class="action large confirm last">Continue to next step</a>
    </div>
    <div class="span-24 section prepend-top">
      <div class="section-head span-24 append-bottom">
        <div class="contest-type span-3">
          Viral Contest
        </div>
        <div class="section-title">
          Company Information
        </div>
      </div>
      <div class="section-body span-24 append-bottom">
        <div class="span-7 prepend-1 align-right append-bottom">
          <?= form_label('Subject of your Video Campaign', 'campaign_subject', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 prepend-1 last append-bottom">
          <?= form_dropdown('campaign_subject', $contestObj->member('_CAMPAIGN_SUBJECTS'), $contestObj->campaign_subject, 'class="span-6"'); ?>
        </div>
        <? foreach( $contestObj->member('_COMPANY_INFO_TEXTAREAS') as $textarea ): $textarea = (object)$textarea; ?>
          <? $explaination = $textarea->explaination != null ? '<span class="input_description">'.$textarea->explaination.'</span><br />' : ''; ?>
          <div class="span-8 prepend-1 align-right append-bottom">
            <?=
              form_label(
                $textarea->label.
                '<br />'.
                $explaination.
                '<span class="chars_left">'.
                  '('.$textarea->max.' characters left)'.
                '</span>',
                $textarea->name,
                array('class'=>'span-8')
              );
            ?>
          </div>
          <div class="span-15 last append-bottom">
          <? $val = $textarea->name ?>
            <?= form_textarea(array('name'=>$textarea->name, 'class'=>'span-12', 'value'=>$contestObj->$val)); ?>
          </div>
        <? endforeach; ?>
      </div>
    </div>
    <div class="right prepend-top">
      <a href="#" class="action large save">Save for later</a>
      <a href="#" class="action large confirm last">Continue to next step</a>
    </div>
    <div class="span-24 section prepend-top">
      <div class="section-head span-24 append-bottom">
        <div class="contest-type span-3">
          Viral Contest
        </div>
        <div class="section-title">
          Video Message
        </div>
      </div>
      <div class="section-body span-24 append-bottom">
        <? foreach( $contestObj->member('_VIDEO_MSG_TEXTAREAS') as $textarea ): $textarea = (object)$textarea; ?>
          <? $explaination = $textarea->explaination != null ? '<span class="input_description">'.$textarea->explaination.'</span><br />' : ''; ?>
          <div class="span-8 prepend-1 align-right append-bottom">
            <?=
              form_label(
                $textarea->label.
                '<br />'.
                $explaination.
                '<span class="chars_left">'.
                  '('.$textarea->max.' characters left)'.
                '</span>',
                $textarea->name,
                array('class'=>'span-8')
              );
            ?>
          </div>
          <div class="span-15 last append-bottom">
            <? $val = $textarea->name ?>
            <?= form_textarea(array('name'=>$textarea->name, 'class'=>'span-12', 'value'=>$contestObj->$val)); ?>
          </div>
        <? endforeach; ?>
        <div class="span-8 prepend-1 align-right append-bottom">
          <?=
            form_label(
              'Sexual Content<br />'.
              '<span class="input_description">'.
                'Nudity is not allowed in any HiretheWorld Viral contests.'.
              '</span><br />',
              'sexual_content',
              array('class'=>'span-8')
            );
          ?>
        </div>
        <div class="span-15 last append-bottom">
          <?= form_dropdown('sexual_content', $contestObj->member('_SEXUAL_CONTENT'), $contestObj->sexual_content, 'class="span-6"'); ?>
        </div>
        <div class="span-24">
          <div class="span-8 prepend-1 align-right append-bottom">
            <?= form_label('Language', 'language', array('class'=>'span-8')); ?>
          </div>
          <div class="span-15 last append-bottom">
            <?= form_dropdown('language', $contestObj->member('_LANGUAGE'), $contestObj->language, 'class="span-6"'); ?>
          </div>
        </div>
        <div class="span-24">
          <div class="span-8 prepend-1 align-right append-bottom">
            <?=
              form_label(
                'Tone and Manner<br />'.
                '<span class="input_description">'.
                  'Select the ones that best describe the tone and manner of your contest.'.
                '</span><br />',
                'tone_and_manner',
                array('class'=>'span-8')
              );
            ?>
          </div>
          <div class="span-15 last append-bottom">
            <? $tones = $contestObj->getTones(); ?>
            <? foreach( $contestObj->member('_TONE_AND_MANNER') as $tm_id=>$tm_label): ?>
              <div class="span-15 last append-bottom">
                <?= form_checkbox('tone_and_manner[]', $tm_id, in_array($tm_id, $tones) ? true : false, 'class="span-1"'); ?>
                <span class="span-14 last"><?= $tm_label; ?></span>
              </div>
            <? endforeach; ?>
          </div>
        </div>
      </div>
    </div>
    <div class="right prepend-top">
      <a href="#" class="action large save">Save for later</a>
      <a href="#" class="action large confirm last">Continue to next step</a>
    </div>
    <div class="span-24 section prepend-top">
      <div class="section-head span-24 append-bottom">
        <div class="contest-type span-3">
          Viral Contest
        </div>
        <div class="section-title">
          Contest Materials and Specifications
        </div>
      </div>
      <div class="section-body span-24 append-bottom">
        <div class="span-8 prepend-1 align-right append-bottom">
          <?= form_label('Upload logo', 'logo', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 last append-bottom">
          <div class="span-15 last">
            <span class="span-15 append-bottom logo-place">
              <? if ( $contestObj->logo ): ?>
                <div class="span-3 append-12 append-bottom last">
                  <img src="<?= $contestObj->logo() ?>" class="contest-logo"/>
                </div>
                <a href="#" class="logo_remover">(-) Remove logo</a>
              <? else: ?>
                <?= form_upload('logo','','class="span-15"') ?>
              <? endif ?>
            </span>
          </div>
        </div>
        <div class="span-8 prepend-1 align-right append-bottom">
          <?= form_label('Upload files', 'contest_files', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 last append-bottom">
          <div class="span-15 last append-bottom">
            <span class="files span-15 append-bottom">
              <? foreach($contestObj->getFiles() as $file): ?>
                <a href="<?= $file ?>">file</a><br/>
              <? endforeach ?>
              <?= form_upload('file_1','','class="span-15"') ?>
            </span>
            <br />
            <a href="#" class="file_adder">(+) Add more files</a>
          </div>
        </div>
        <div class="span-8 prepend-1 align-right append-bottom">
          <?= form_label('Specify which file formats you will need', 'file_formats', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 last append-bottom">
          <div class="span-15 last append-bottom">
            <div class="file_formats span-15">
              <span class="default_file_formats">
                <?= $contestObj->fileFormats($type); ?>
              </span>
              <?=
                form_input(
                  array(
                    'name'=>'file_formats',
                    'class'=>'span-6 last hidden',
                    'value'=>$contestObj->fileFormats($type)
                  )
                );
              ?>
            </div>
            <a href="#" class="format_adder">(+) Add a file format</a>
          </div>
        </div>
        <div class="span-8 prepend-1 align-right append-bottom">
          <?=
            form_label(
              'Is there a resolution quality standard that the video must meet?<br />'.
              '<span class="input_description">'.
                'Higher quality restrications limit the number of directors who can compete in your contest.'.
              '</span><br />',
              'min_res',
              array('class'=>'span-8')
            );
          ?>
        </div>
        <div class="span-15 last append-bottom">
          <span class="span-1"><?= form_radio('toggle_min_res', 'no_min_res', $contestObj->min_res ? false : true); ?></span>
          <span class="span-2">No</span>
          <span class="span-1"><?= form_radio('toggle_min_res', 'yes_min_res', $contestObj->min_res ? true : false); ?></span>
          <span class="span-4">
            Yes - Please specify:<br />
            <?= form_input(array('name'=>'min_res', 'class'=>'span-3 last', 'value'=>$contestObj->min_res)); ?>
          </span>
        </div>
        <div class="span-24">
          <div class="span-8 prepend-1 align-right append-bottom">
            <?= form_label('Every video must have', 'must_haves', array('class'=>'span-8')); ?>
          </div>
          <div class="span-15 last append-bottom">
            <? $mhs = $contestObj->getMustHaves(); ?>
            <? foreach( $contestObj->mustHaves() as $must_have): ?>
              <div class="span-15 last append-bottom">
                <?= form_checkbox('must_have[]', $must_have->id, in_array($must_have->id, $mhs), 'class="span-1"'); ?>
                <span class="span-14 last">
                  <?= $must_have->name; ?>
                </span>
              </div>
            <? endforeach; ?>
            <div class="span-15 last append-bottom">
              <?= form_checkbox('other','', false, 'class="span-1"'); ?>
              <span class="span-14 last">
                Other - Please specify
                <br />
                <?= form_input(array('name'=>'other_must_have', 'class'=>'span-3 last', 'value'=>$contestObj->getOtherMustHave())) ?>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="right prepend-top">
      <a href="#" class="action large save">Save for later</a>
      <a href="#" class="action large confirm last">Continue to next step</a>
    </div>
  <?= form_close(); ?>
</div>