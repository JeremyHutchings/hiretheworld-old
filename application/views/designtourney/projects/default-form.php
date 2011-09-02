<div id="contest-form">
  <input type="hidden" id="listing-fee" value="<?= $budgetType['fee'] ?>" />
  <div id="header-yellow">
    <div class="container">
      <h1>Fill Out Your Contest Information</h1>
    </div>
  </div>
  <div id="content">
    <div class="container prepend-top">
      <div class="span-24">
        <img src="<?= site_url('application/images/brief-progressbar-step1.png') ?>" alt="step 1" />
      </div>
      <form id="brief-form" action="<?= site_url('designtourney/projects/process') ?>" method="post" enctype="multipart/form-data">
        <div class="span-24 align-right prepend-top">
          <a href="#" class="action large save cancel">Save for later</a>
          <a href="#" class="action large confirm last">Continue to next step</a>
        </div>
        <? if ($project->project_type_id == '1' ): ?>
        <div class="span-24 prepend-top">
          <div class="section span-24">
            <div class="section-header">
              <div class="span-3 design-contest-header">
                Design Contest
              </div>
              <h1>Styles you like</h1>
            </div>
            <div class="span-23 prepend-1 prepend-top">
              <div class="span-1">
                <?= form_checkbox(array('name'=>'all', 'id'=>'all', 'value'=>0)); ?>
              </div>
              <div class="span-22 last append-bottom">
                <label for="all">I'm not sure what I want</label>
              </div>
            </div>
            <? foreach( $styles as $style): ?>
              <div class="span-23 prepend-1 last append-bottom">
                <div class="span-1">
                  <?= form_checkbox(array('name'=>'style_id[]', 'id'=>'style_id_'.$style->id, 'value'=>$style->id, 'checked'=>$project->hasStyle($style))); ?>
                </div>
                <div class="span-22 last">
                  <div class="span-22 last">
                    <label for="style_id_<?=$style->id?>"><?=_htmltransform($style->name)?></label>
                  </div>
                  <div class="span-22 last">
                    <label style="font-weight: normal;" for="style_id_<?=$style->id?>"><? eval("?>".$style->description."<?"); ?></label>
                  </div>
                </div>
              </div>
            <? endforeach ?>
          </div>
        </div>
        <? endif ?>
        <div class="span-24 prepend-top">
          <div class="section span-24">
            <div class="section-header">
              <div class="span-3 design-contest-header">
                Design Contest
              </div>
              <h1>Contest Information</h1>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-5 prepend-6">
                <?= form_label('Contest Name<br />( <span class="char-count">60</span> characters remaining )','name') ?>
              </div>
              <div class="span-13 last append-bottom">
                <?= form_input('name',$project->name,'class="span-8 required char-count help" maxlength="60"') ?>
                <div class="tooltip">
                  Give your project a fun name but be aware this field will appear in search engines.
                </div>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-5 prepend-6">
                <?= form_label('Provide a public description of your project<br />( <span class="char-count">160</span> characters remaining )','public_description') ?>
              </div>
              <div class="span-13 last append-bottom">
                <?= form_textarea('public_description',$project->public_description,'class="span-8 required char-count help" maxlength="160"') ?>
                <div class="tooltip">
                  Concisely tell our community what you are looking to have designed. Do not share any sensitive details in this section as it will be made visible to the world.
                </div>
              </div>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-5 prepend-6">
                <?= form_label('Set your budget','') ?>
              </div>
              <div class="span-13 last append-bottom">
                <? $prizeCount = $project->numberOfPrizes(); ?>
                <? if( $prizeCount > 0 ): $index = 1 ?>
                  <? $prizeCount = ($prizeCount < 2) ? 2 : $prizeCount; ?>
                  <? for ($i = 0; $i < $prizeCount; $i++): ?>
                    <div class="span-13 last append-bottom prize">
                      <div class="span-3">
                        <span class="prize-label">
                          Prize <?= $index ?>
                          <? if( $index > 1): ?>
                            ( <em>optional</em> )
                          <? endif ?>
                        </span>
                      </div>
                      <div class="span-3">
                        <? if( $index == 1 ): ?>
                          <?= form_input('prize['.$index.']',$project->prize($index)->amount,'class="span-3 required number help" min="'.$project->projectType()->minimum_price * $budgetType['prize_multiplier'].'"') ?>
                        <? else: ?>
                          <?= form_input('prize['.$index.']',$project->prize($index)->amount,'class="span-3 number help" min="0"') ?>
                        <? endif ?>
                        <div class="tooltip">
                          <ul>
                            <li>Contests with multiple or higher value awards receive the best results.</li>
                            <li>Minimum prize for a <?= $project->projectType()->_html->name ?> contest is <?= money($project->projectType()->minimum_price * $budgetType['prize_multiplier'],true) ?></li>
                            <li>You may grant additional awards below the <?=  money($project->projectType()->minimum_price * $budgetType['prize_multiplier'],true) ?> level for incentive purposes only.</li>
                          </ul>
                        </div>
                      </div>
                      <? if( $index > 1): ?>
                        <div class="span-7 last">
                          <a href="#" class="remove-prize">remove</a>
                        </div>
                      <? endif ?>
                    </div>
                    <? $index++; ?>
                  <? endfor ?>
                <? else: ?>
                  <div class="span-13 last append-bottom prize">
                    <div class="span-3">
                      <span class="prize-label">Prize 1</span>
                    </div>
                    <div class="span-10 last">
                      <?= form_input('prize[1]','','class="span-3 required number help" min="'.$project->projectType()->minimum_price * $budgetType['prize_multiplier'].'"') ?>
                      <div class="tooltip">
                        <ul>
                          <li>Contests with multiple or higher value awards receive the best results.</li>
                          <li>Minimum prize for a <?= $project->projectType()->_html->name ?> contest is <?= money($project->projectType()->minimum_price * $budgetType['prize_multiplier'],true) ?></li>
                          <li>You may grant additional awards below the <?=  money($project->projectType()->minimum_price * $budgetType['prize_multiplier'],true) ?> level for incentive purposes only.</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="span-13 last append-bottom prize">
                    <div class="span-3">
                      <span class="prize-label">Prize 2 ( <em>optional</em> )</span>
                    </div>
                    <div class="span-3">
                      <?= form_input('prize[2]','','class="span-3 number"') ?>
                    </div>
                    <div class="span-7 last">
                      <a href="#" class="remove-prize">remove</a>
                    </div>
                  </div>
                <? endif ?>
                <div class="span-3">
                  <a href="#" id="add-prize">(+) Add prize</a>
                </div>
              </div>
            </div>
            <div class="span-24 append-bottom">
              <div class="span-5 prepend-6">
                <?= form_label('Choose your contest length','length') ?>
              </div>
              <div class="span-13 last append-bottom">
                <?= form_input('length',$project->length,'class="span-3 required digits help" min="'.$budgetType['min_length'].'" max="'.$budgetType['max_length'].'" ') ?> days
                <div class="tooltip">
                  How long would you like your contest to run? It can range from <?= $budgetType['min_length'] ?> to <?= $budgetType['max_length'] ?> days.
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="span-24 prepend-top">
          <div class="section span-24">
            <div class="section-header">
              <div class="span-3 design-contest-header">
                Design Contest
              </div>
              <h1>Features</h1>
            </div>
            <div class="span-23 prepend-1 last append-bottom prepend-top">
              <div class="span-3">
                <?= form_label('Included') ?>
              </div>
              <div class="span-20 last">
                <? foreach( $project->features('existing') as $feature ): ?>
                  <? $checkboxArray = array(
                    'name'=>'features['.$feature['id'].']', 
                    'id'=>'features['.$feature['id'].']',
                    'value'=>$feature['id'],
                    'checked'=>$project->is($feature)
                  );
                  if(!$feature['can_edit'])
                    $checkboxArray['disabled'] = 'disabled';
                  ?>
                  <div class="span-19 prepend-1 append-bottom">
                    <div class="span-19 last">
                      <div class="span-1">
                        <?= form_checkbox($checkboxArray) ?>
                      </div>
                      <div class="span-18 last">
                        <label for="<?='features['.$feature['id'].']'?>"><?= $feature['name'] ?> ( <?= money($feature['price'],true) ?> ):</label><?= ' '.$feature['description'] ?>
                      </div>
                    </div>
                  </div>
                <? endforeach ?>
              </div>
            </div>
            <? if( count($project->features('not-existing'))>0 ): ?>
            <div class="span-23 prepend-1 last append-bottom prepend-top">
              <div class="span-3">
                <?= form_label('Extra') ?>
              </div>
              <div class="span-20 last">
                <? foreach( $project->features('not-existing') as $feature ): ?>
                  <? $checkboxArray = array(
                    'name'=>'features['.$feature['id'].']', 
                    'id'=>'features['.$feature['id'].']',
                    'value'=>$feature['id'],
                    'checked'=>$project->is($feature)
                  );
                  if(!$feature['can_edit'])
                    $checkboxArray['disabled'] = 'disabled';
                  ?>
                  <div class="span-19 prepend-1 append-bottom">
                    <div class="span-19 last">
                      <div class="span-1">
                        <?= form_checkbox($checkboxArray) ?>
                      </div>
                      <div class="span-18 last">
                        <label for="<?='features['.$feature['id'].']'?>"><?= $feature['name'] ?> ( <?= money($feature['price'],true) ?> ):</label><?= ' '.$feature['description'] ?>
                      </div>
                    </div>
                  </div>
                <? endforeach ?>
              </div>
            </div>
            <? endif ?>
          </div>
        </div>
        <div class="span-24 prepend-top">
          <div class="section span-24">
            <div class="section-header">
              <div class="span-3 design-contest-header">
                Design Contest
              </div>
              <h1>Contest Information</h1>
            </div>
              <? if( $project->projectType()->_html->name == 'Small Website' ): ?>
            <? $maximum_pages = 4; ?>
        <? else: ?>
          <? $maximum_pages = 10; ?>
          <? endif?>
            <? foreach ($mandatory_questions as $question): ?>
            <div class="span-24 prepend-top">
              <div class="span-6 prepend-1">
                <? if ($question->max_length):?>
                  <?= form_label(_htmltransform($question->question_text) . '<br />( <span class="char-count">' . $question->max_length . '</span> characters remaining )', 'question'.'_'.$question->id) ?>
                <? else:?>
                  <?= form_label(_htmltransform($question->question_text), 'question'.'_'.$question->id) ?>
                <? endif ?>
              </div>
              <div class="span-17 last append-bottom">
                <? if ($question->max_length):?>
                  <?= form_textarea('question'.'_'.$question->id, $project->getAnswer($question->id), 'class="span-15 required char-count" maxlength="' . $question->max_length . '"') ?>
                <? elseif (_htmltransform($question->question_name) == 'number_of_pages'): ?>
                  <?= form_input('question'.'_'.$question->id, $project->getAnswer($question->id),'class="required help digits" max="'. $maximum_pages .'" title="Please specify the exact number of pages you would like designed in this contest."') ?>
                <? else: ?>
          <?= form_textarea('question'.'_'.$question->id, $project->getAnswer($question->id), 'class="span-15 required" ') ?>
                <? endif ?>
                </div>
            </div>
            <? endforeach ?>
            <div class="span-24 prepend-top append-bottom">
              <div class="span-23 prepend-1 last">
                <a href="#" id="more-info-link">Want to be more descriptive?</a>
              </div>
            </div>
            <div id="more-info" class="hidden">
            <? foreach ($optional_questions as $question) :?>
              <div class="span-24 prepend-top">
                <div class="span-6 prepend-1 append-bottom">
                <? if (_htmltransform($question->question_name) == 'tagline'): ?>
                      <?= form_label(_htmltransform($question->question_text), 'question'.'_'.$question->id) ?>
                    </div>
                    <div class="span-17 last append-bottom">
                      <?= form_input('question'.'_'.$question->id,$project->getAnswer($question->id),'class="span-8"') ?>
                <? else: ?>
                    <? if ($question->max_length):?>
                    <?= form_label(_htmltransform($question->question_text) . '<br />( <span class="char-count">' . $question->max_length . '</span> characters remaining )', 'question'.'_'.$question->id) ?>
                  <? else:?>
                    <?= form_label(_htmltransform($question->question_text), 'question'.'_'.$question->id) ?>
                  <? endif ?>
                </div>
                <div class="span-17 last append-bottom">
                <? if ($question->max_length):?>
                    <?= form_textarea('question'.'_'.$question->id, $project->getAnswer($question->id), 'class="span-15 char-count" maxlength="' . $question->max_length . '"') ?>
                  <? else:?>
                    <?= form_textarea('question'.'_'.$question->id, $project->getAnswer($question->id), 'class="span-15"') ?>
                  <? endif ?>
                <? endif ?>
                </div>
              </div>
            <? endforeach?>
            </div>
          </div>
        </div>
        <div class="span-24 prepend-top">
          <div class="section span-24">
            <div class="section-header">
              <div class="span-3 design-contest-header">
                Design Contest
              </div>
              <h1>Contest Material</h1>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-6 prepend-1">
                <?= form_label('Upload a file','') ?>
              </div>
              <div class="span-17 last append-bottom">
                <?= form_upload('file_1','','class="help" id="upload"') ?>
                <div class="tooltip">
                  Here you can upload screen shots, logos or materials that you like or dislike or any files you'd like to share with our community. The maximum file size is 5 MB.
                </div>
              </div>
              <? if( $project->file() ): ?>
                <div class="span-6 prepend-1">
                  <?= form_label('Existing File') ?>
                </div>
                <div class="span-17 last">
                  <a href="<?= get_link($this->config->item('container_bucket'),'dt-projects-files/'.$project->file()->file) ?>" title="file"><?= $project->file()->file ?></a>
                  [ <a href="<?= HTW.'designtourney/projects/removeFile/'.$project->id ?>" class="remove-file">remove</a> ]
                </div>
              <? endif ?>
            </div>
            <div class="span-24 prepend-top">
              <div class="span-6 prepend-1">
                <?= form_label('Specify which file formats you will need','') ?>
              </div>
              <div class="span-17 last append-bottom">
                <div class="span-17 last">
                  <? echo $project->projectType()->_html->name ?> projects usually require <strong><?= commaDelimit($project->fileFormats(),'name') ?></strong> Files.
                </div>
                <div class="span-17 last">
                  <a href="#" id="add-file-format">Add file formats</a>
                </div>
                <div class="span-17 last hidden" id="file-formats">
                  <?= form_input('file_formats',commaDelimit($project->fileFormats(),'name')) ?>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="span-24 align-right prepend-top">
          <a href="#" class="action large save cancel">Save for later</a>
          <a href="#" class="action large confirm last">Continue to next step</a>
        </div>
        <?= form_hidden('id',$project->id) ?>
        <?= form_hidden('budget_type_id',$budgetType['id']) ?>
        <?= form_hidden('project_type_id',$project->project_type_id) ?>
        <?= form_hidden('owner_id',$this->auth_user->id) ?>
        <?= form_hidden('draft','') ?>
      </form>
    </div>
  </div>
</div>
