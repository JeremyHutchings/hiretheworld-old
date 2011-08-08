<div id="header-yellow">
  <div class="container">
    <h1>Fill Out Your Contest Information</h1>
  </div>
</div>
<div id="content" class="container prepend-top">
  <img src="<?= site_url('application/images/brief-progressbar-step1.png'); ?>" />
  <? $hidden_inputs = array('contest_type'=>$type, 'next'=>'', 'video_length'=>isset($contestObj->video_length) ? $contestObj->video_length : 30); ?>
  <? if ( isset($contestObj->id) ) $hidden_inputs['id'] = $contestObj->id; ?>
  <?= form_open(HTW.'viral-contests/contests/add', array('enctype'=>'multipart/form-data', 'id'=>'vt'), $hidden_inputs); ?>
    <div class="right prepend-top">
      <a href="#" class="action large save">Save for later</a>
      <a href="#" class="action large confirm last">Continue to next step</a>
    </div>
    <div class="span-24 section prepend-top">
      <div class="section-head span-24 append-bottom">
        <div class="contest-type span-3">Video Contest</div>
        <div class="section-title">Basic Contest Information</div>
      </div>
      <div class="section-body span-24 append-bottom">
        <div class="span-24 append-bottom prepend-top">
          <?= form_label('Contest Name', 'name', array('class'=>'giant prepend-2 append-1 span-5')); ?>
          <?= form_input(array('name'=>'name', 'value'=>$contestObj->name, 'class'=>'giant span-14 last required','maxlength'=>100)); ?>
        </div>
        <div class="span-24 append-bottom">
          <?= form_label('Contest Deadline', 'contest_length', array('class'=>'medium prepend-2 append-1 span-5')); ?>
          <?= form_input(array('name'=>'contest_length', 'value'=>$contestObj->contest_length, 'class'=>'medium span-2 last')); ?>
          <span class="unit">days</span>
        </div>
        <div class="span-24 append-bottom prepend-top">
          <div class="span-7 prepend-third last">
            <div class="option">
              <?= form_label('Type of Video', 'video_type', array('class'=>'medium span-7')); ?>
              <? foreach ( vt_contest::$_VIDEO_TYPES as $video ): ?>
                <? $video = (object)$video ?>
                <div class="span-7 last align-top">
                  <? $option = isset($contestObj->video_type) ? $contestObj->video_type : 0; ?>
                  <?= form_radio( array('name'=>'video_type','id'=>'video_type_'.$video->id), $video->id, $contestObj->has('video_type',$video), 'class="span-1 required"'); ?>
                  <?= $video->img != null ? '<img src="'.HTW.$video->img.'" />' : ''; ?>
                  <?= form_label ($video->label, 'video_type_'.$video->id); ?>
                </div>
              <? endforeach; ?>
            </div>
          </div>
          <div class="span-7 prepend-1 last">
            <div class="option">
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
          <div class="span-7 prepend-1 last">
            <div class="option">
              <?= form_label('Your Budget', 'contest_budget', array('class'=>'medium span-7')); ?>
              <div class="video_prizes choice_prizes prepend-quarter span-7" name="<?= $contestObj->numberOfPrizes('choice') ?>">
                <? if ($contestObj->numberOfPrizes('choice')): ?>
                  <? $c=1; $op=''; ?>
                  <? foreach ($contestObj->prizes('choice') as $p): ?>
                    <?= form_label(ordinal($c).' Prize'.$op, 'choice_prize', array('class'=>'span-4')); ?>
                    <div class="span-3 last">
                      <?= form_input(array('name'=>'choice_prize['.$p->id.']', 'class'=>'span-3 last', 'value'=>$p->amount)); ?>
                    </div>
                    <? $c++; $op=' (optional)'; ?>
                  <? endforeach ?>
                <? else: ?>
                  <?= form_label('1st Prize', 'choice_prize', array('class'=>'span-4')); ?>
                  <div class="span-3 last">
                    <?= form_input(array('name'=>'choice_prize[]', 'class'=>'span-3')); ?>
                  </div>
                  <?= form_label('2nd Prize (optional)', 'choice_prize', array('class'=>'span-4')); ?>
                  <div class="span-3 last">
                    <?= form_input(array('name'=>'choice_prize[]', 'class'=>'span-3')); ?>
                  </div>
                <? endif ?>
              </div>
              <a href="#" class="choice_prize_adder">(+) Add a Prize</a>
            </div>
          </div>
          <div class="span-23 last prepend-1 prepend-top">
            <div class="align-right span-6">
              <p class="enable_pitches">
                If you have no script, would you like videographers to have the ability to submit pitches before creating a video?
              </p>
              (Extra <?= '$'.$contestObj->feature('enable_pitches')->cost ?>)
            </div>
            <div class="prepend-1 span-10">
              <?= form_radio( array('name'=>'enable_pitches','id'=>'enable_pitches_1'), 1, true); ?>
              <span><?= form_label('Yes please, I\'d like to hear ideas from talented videographers.','enable_pitches_1') ?></span>
            </div>
            <div class="span-6 last">
              <?= form_radio( array('name'=>'enable_pitches','id'=>'enable_pitches_0'), 0, false); ?>
              <span><? form_label('No thanks, I have a script.','enable_pitches_0') ?></span>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="right prepend-top">
      <a href="#" class="action large save">Save for later</a>
      <a href="#" class="action large confirm last">Confirm and pay</a>
    </div>
    <div class="span-24 section prepend-top">
      <div class="section-head span-24 append-bottom">
        <div class="contest-type span-3">Video Contest</div>
        <div class="section-title">Company Information</div>
      </div>
      <div class="section-body span-24 append-bottom">
        <div class="span-7 prepend-1 align-right append-bottom">
          <?= form_label('Subject of your Video Campaign', 'campaign_subject', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 prepend-1 last append-bottom">
          <?= form_dropdown('campaign_subject', vt_contest::$_CAMPAIGN_SUBJECTS, $contestObj->campaign_subject, 'class="span-6"'); ?>
        </div>
        <? foreach ( vt_contest::$_COMPANY_INFO_TEXTAREAS as $textarea ): ?>
          <? $textarea = (object)$textarea ?>
          <? $explaination = $textarea->explaination != null ? '<span class="input_description">'.$textarea->explaination.'</span><br/>' : ''; ?>
          <div class="span-8 prepend-1 align-right append-bottom">
            <?= form_label( $textarea->label.'<br/>'.$explaination.'<span class="chars_left">('.$textarea->max.' characters left)</span>', $textarea->name, array('class'=>'span-8') ) ?>
          </div>
          <div class="span-15 last append-bottom">
          <? $val = $textarea->name ?>
            <?= form_textarea(array('name'=>$textarea->name, 'class'=>'span-12','maxlength'=>$textarea->max, 'value'=>$contestObj->$val)); ?>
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
        <div class="contest-type span-3">Video Contest</div>
        <div class="section-title">Video Message</div>
      </div>
      <div class="section-body span-24 append-bottom">
        <? foreach ( vt_contest::$_VIDEO_MSG_TEXTAREAS as $textarea ): ?>
          <? $textarea = (object)$textarea ?>
          <? $explaination = $textarea->explaination != null ? '<span class="input_description">'.$textarea->explaination.'</span><br/>' : ''; ?>
          <div class="span-8 prepend-1 align-right append-bottom">
            <?= form_label( $textarea->label.'<br/>'.$explaination.'<span class="chars_left">('.$textarea->max.' characters left)</span>', $textarea->name, array('class'=>'span-8') ) ?>
          </div>
          <div class="span-15 last append-bottom">
            <? $val = $textarea->name ?>
            <?= form_textarea(array('name'=>$textarea->name, 'class'=>'span-12', 'maxlength'=>$textarea->max, 'value'=>$contestObj->$val)); ?>
          </div>
        <? endforeach; ?>
        <div class="span-8 prepend-1 align-right append-bottom">
          <?=
            form_label(
              'Sexual Content<br/>'.
              '<span class="input_description">'.
                'Nudity is not allowed in any HiretheWorld Video contests.'.
              '</span><br/>',
              'sexual_content',
              array('class'=>'span-8')
            );
          ?>
        </div>
        <div class="span-15 last append-bottom">
          <?= form_dropdown('sexual_content', vt_contest::$_SEXUAL_CONTENT, $contestObj->sexual_content, 'class="span-6"'); ?>
        </div>
        <div class="span-24">
          <div class="span-8 prepend-1 align-right append-bottom">
            <?= form_label('Language', 'language', array('class'=>'span-8')); ?>
          </div>
          <div class="span-15 last append-bottom">
            <?= form_dropdown('language', vt_contest::$_LANGUAGE, $contestObj->language, 'class="span-6"'); ?>
          </div>
        </div>
        <div class="span-24">
          <div class="span-8 prepend-1 align-right append-bottom">
            <?= form_label( 'Tone and Manner<br/><span class="input_description">Select the ones that best describe the tone and manner of your contest.</span><br/>', 'tone_and_manner', array('class'=>'span-8') ) ?>
          </div>
          <div class="span-15 last append-bottom">
            <? $tones = $contestObj->tones(); ?>
            <? foreach( vt_contest::$_TONE_AND_MANNER as $tm_id=>$tm_label): ?>
              <div class="span-15 last append-bottom">
                <?= form_checkbox( array('name'=>'tone_and_manner[]','id'=>'tone_and_manner-'.$tm_id), $tm_id, $contestObj->has('tone',$tm_id), 'class="span-1"'); ?>
                <span class="span-14 last"><?= form_label( $tm_label, 'tone_and_manner-'.$tm_id ); ?></span>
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
        <div class="contest-type span-3">Video Contest</div>
        <div class="section-title">Contest Materials and Specifications</div>
      </div>
      <div class="section-body span-24 append-bottom">
        <div class="span-8 prepend-1 align-right append-bottom">
          <?= form_label('Upload logo', 'logo', array('class'=>'span-8')); ?>
        </div>
        <div class="span-15 last append-bottom">
          <div class="span-15 last">
            <span class="span-15 append-bottom logo-place">
              <? if ( $contestObj->logo()->exists() ): ?>
                <div class="span-3 append-12 append-bottom last">
                  <img src="<?= $contestObj->logo()->link() ?>" class="contest-logo"/>
                </div>
                <a href="#" id="logo_remover" name="<?= $contestObj->logo_id ?>">(-) Remove logo</a>
                <?= form_hidden('logo_id', $contestObj->logo_id); ?>
              <? else: ?>
                <?= form_upload('logo') ?><a href="#" class="clear-file">(-) Clear</a>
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
              <? if ( $contestObj->exists() ): ?>
                <? foreach($contestObj->files() as $file): $file = $fileObj->load($file) ?>
                  <a href="<?= $file->link() ?>" class="file" name="<?= $file->id ?>"><?= $file->name ?></a>
                  <a href="#" class="file-remover" name="<?= $file->id?>">(-) Remove file</a>
                  <br/>
                <? endforeach ?>
              <? endif ?>
              <?= form_upload('file_1') ?><a href="#" class="clear-file">(-) Clear</a>
              <br/>
            </span>
            <br/>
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
              <?= form_input(array('name'=>'file_formats', 'class'=>'span-6 last hidden', 'value'=>$contestObj->fileFormats($type))) ?>
            </div>
            <a href="#" class="format_adder">(+) Add a file format</a>
          </div>
        </div>
        <div class="span-8 prepend-1 align-right append-bottom">
          <?= form_label( 'Is there a resolution quality standard that the video must meet?<br/><span class="input_description">Higher quality restrications limit the number of directors who can compete in your contest.</span><br/>', 'min_res', array('class'=>'span-8') ) ?>
        </div>
        <div class="span-15 last append-bottom">
          <span class="span-1"><?= form_radio( array('name'=>'toggle_min_res','id'=>'no_min_res'), 'no_min_res', !$contestObj->has('min_res')); ?></span>
          <span class="span-2"><?= form_label('No','no_min_res') ?></span>
          <span class="span-1"><?= form_radio( array('name'=>'toggle_min_res','id'=>'yes_min_res'), 'yes_min_res', $contestObj->has('min_res')); ?></span>
          <span class="span-4">
            <?= form_label('Yes - Please specify:','yes_min_res') ?><br/>
            <?= form_input(array('name'=>'min_res', 'class'=>'span-3 last', 'value'=>$contestObj->min_res)); ?>
          </span>
        </div>
        <div class="span-24">
          <div class="span-8 prepend-1 align-right append-bottom">
            <?= form_label('Every video must have', 'must_haves', array('class'=>'span-8')); ?>
          </div>
          <div class="span-15 last append-bottom">
            <? foreach( $must_haves as $must_have): ?>
              <div class="span-15 last append-bottom">
                <?= form_checkbox( array('name'=>'must_have[]','id'=>'must_have_'.$must_have->id) , $must_have->id, $contestObj->has('must_have',$must_have), 'class="span-1"'); ?>
                <span class="span-14 last">
                  <?= form_label ( $must_have->name , 'must_have_'.$must_have->id ); ?>
                </span>
              </div>
            <? endforeach; ?>
            <div class="span-15 last append-bottom">
              <?= form_checkbox( array('name'=>'other','id'=>'other'),'',$contestObj->mustHaves('custom')->name, 'class="span-1"'); ?>
              <span class="span-14 last">
                <?= form_label("Other - Please specify" , 'other'); ?>
                <br/>
                <?= form_input(array('name'=>'other_must_have', 'class'=>'span-3 last', 'value'=>$contestObj->mustHaves('custom')->name)) ?>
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