<div id="wrap-up-page">
  <div id="content">
    <div class="container">
      <div class="row">
        <div class="span12">
          <div id="page-title">
            <? if ($page == 'designer'): ?>
              <h1 itemprop="name"><?= $user_name."'s entries for ".$project->_html->name ?></h1>
            <? else: ?>
              <h1 itemprop="name"><?= $project->_html->name ?></h1>
            <? endif ?>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="span12">
          <div class="well well-small">
            <div class="row">
              <div class="span-full">
                <? $this->load->view('projects/header-v2') ?>
                <? if( $this->auth_user->owns($project) ): ?>
                  <div class="span">
                    <? foreach( $winners as $winner ): $winner = $projectWinnerObject->load($winner) ?>
                      <div class="prize-status">
                        <?= $winner->requiresRating() ? '<a href="#prize-'. $winner->prize_rank .'">' : '<b>' ?>Prize <?= $winner->prize_rank ?><?= $winner->requiresRating() ? '</a>' : '</b>' ?>
                        <?
                          if
                          (
                            ($project->status == project::$_STATUS['Complete']) ||
                            (
                              $winner->confirmed &&
                              (
                                (!$winner->requiresRating()) ||
                                $winner->rating()->ratedBy($this->auth_user)
                              )
                            )
                          ):
                        ?>
                          <p>Status: <img src="<?= site_url('application/images/status-3.png') ?>" alt="Done" /></p>
                          <p class="status-text">complete</p>
                        <? else: ?>
                          <p>Status: <img src="<?= site_url('application/images/status-2.png') ?>" alt="Download Files" /></p>
                          <p class="status-text">in progress ...</p>
                        <? endif ?>
                      </div>
                    <? endforeach ?>
                  </div>
                <? endif ?>
                <? foreach( $winners as $winner ): ?>
                  <?
                    $projectWinner = $projectWinnerObject->load($winner);
                    $budgetType = $project->budgetType();
                    $minimum_prize = round($project->minimumPrize() * $budgetType['prize_multiplier']);
                  ?>
                  <? if( $projectWinner->mustConfirm() && ( $this->auth_user->owns($project) or $this->auth_user->owns($projectWinner->entry()) ) ): ?>
                    <div class="row" id="prize-<?= $winner->prize_rank ?>">
                      <div class="space-above section span-full">
                        <div class="section-header">
                            <img src=<?= $projectWinner->entry()->file()->thumb('small_thumb_bucket') ?> alt="Winning entry" />
                            <h1><strong>Prize <?= $winner->prize_rank ?></strong></h1>
                            <p>Winner: <a href="<?= profileLink($projectWinner->entry()->designer()) ?>" title="profile"><?= $projectWinner->entry()->designer()->_html->displayName() ?></a></p>
                        </div>
                        <div class="row">
                          <div class="span">
                            <div class="section-progress-bar">
                              <? if( $this->auth_user->owns($project) ): ?>
                                <? if( !$projectWinner->confirmed ): ?>
                                  <img src="<?= site_url('application/images/wrapup-progressbar-client-step2.png') ?>" alt="Step 2" class="step-image" />
                                <?
                                  elseif
                                  (
                                    ($project->status != project::$_STATUS['Complete']) &&
                                    $projectWinner->requiresRating() &&
                                    (!$projectWinner->rating()->ratedBy($this->auth_user))
                                  ):
                                ?>
                                  <img src="<?= site_url('application/images/wrapup-progressbar-client-step3.png') ?>" alt="Step 3" class="step-image" />
                                <? else: ?>
                                  <img src="<?= site_url('application/images/wrapup-progressbar-client-complete.png') ?>" alt="Complete" class="step-image" />
                                <? endif ?>
                              <? else: ?>
                                <? if( !$projectWinner->confirmed ): ?>
                                  <img src="<?= site_url('application/images/wrapup-progressbar-designer-step2.png') ?>" alt="Step 2" class="step-image" />
                                <? elseif ($projectWinner->requiresRating() && (!$projectWinner->rating()->ratedBy($this->auth_user))): ?>
                                  <img src="<?= site_url('application/images/wrapup-progressbar-designer-step3.png') ?>" alt="Step 3" class="step-image" />
                                <? else: ?>
                                  <img src="<?= site_url('application/images/wrapup-progressbar-designer-complete.png') ?>" alt="Complete" class="step-image" />
                                <? endif ?>
                              <? endif ?>
                            </div>
                            <div class="section-instructions">
                              <? if( $this->auth_user->owns($project) ): ?>
                                <? if( !$projectWinner->confirmed ): ?>
                                  <p>You will be notified when your winning applicant uploads the requested files. You may communicate directly with your designer using the form below. When you are happy with the files, please continue to next step to confirm the files and obtain your contract.</p>
                                <?
                                  elseif
                                  (
                                    ($project->status != project::$_STATUS['Complete']) &&
                                    $projectWinner->requiresRating() &&
                                    (!$projectWinner->rating()->ratedBy($this->auth_user))
                                  ):
                                ?>
                                  <p>Please fill out the feedback form below to complete the wrap up for this prize and obtain your contract.</p>
                                <? else: ?>
                                  <p>Awesome! You've completed the wrap up for this prize. We'll always keep the files and the contract here for you, in case you need them in the future.</p>
                                <? endif ?>
                              <? else: ?>
                                <? if( !$projectWinner->confirmed ): ?>
                                  <p>Congratulations! Please include your <strong><?= commaDelimit($project->_html->fileFormats(),'name') ?></strong> files into a <strong>.zip</strong> or <strong>.rar</strong> file and upload them. The sooner you upload the files the faster we can issue payment.<br />
                                  Once you do, please <strong>wait</strong> for the contest holder to accept those files and you can then complete the last step.</p>
                                <?
                                  elseif
                                  (
                                    ($project->status != project::$_STATUS['Complete']) &&
                                    $projectWinner->requiresRating() &&
                                    (!$projectWinner->rating()->ratedBy($this->auth_user))
                                  ):
                                ?>
                                  <p>Please fill out the feedback form below to transfer the prize into your account</p>
                                <? else: ?>
                                  <p>The prize has been transferred to your account.</p>
                                <? endif ?>
                              <? endif ?>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="section-actions span">
                            <? if( !$projectWinner->confirmed): ?>
                              <p>
                                <strong>Uploaded Files ( <?= count( $project->winningFiles($winner->prize_rank)) ?> )</strong>
                              </p>
                              <? if( $this->auth_user->owns($project) and count( $project->winningFiles($winner->prize_rank) ) > 0 ): ?>
                                <div class="span6">
                                  <ol>
                                    <? foreach( $project->winningFiles($winner->prize_rank) as $file ): $file = $fileObj->load( $file ) ?>
                                      <li>
                                        <a href="<?= $file->link(); ?>"><?= $file->name; ?></a>
                                      </li>
                                    <? endforeach ?>
                                  </ol>
                                </div>
                                <div class="span4">
                                  <form class="confirm-form" method="post" action="<?= site_url('designtourney/projects/confirm/'.$project->id.'/'.$winner->prize_rank) ?>">
                                    <label class="checkbox">
                                      <?= form_checkbox(array('name'=>'approve','id'=>'approve-' . $winner->prize_rank,'value'=>1,'checked'=>false,'class'=>'required')) ?>
                                      I'm happy with these files
                                    </label>
                                    <div>
                                      <a href="#" class="btn btn-success btn-large action confirm-files">Continue to next step</a>
                                    </div>
                                  </div>
                                </form>
                              <? elseif( $this->auth_user->owns($project) ): ?>
                                <p>
                                  Designer has not uploaded any files yet.
                                  <?= zenhelp('upload', 'When the designer uploads your winning design files, they will appear here.') ?>
                                </p>
                              <? elseif( $this->auth_user->owns($projectWinner->entry()) ): ?>
                                <div class="row">
                                  <div class="span6">
                                    <form class="upload-form" method="post" action="<?= site_url('designtourney/projects/processUpload') ?>" enctype="multipart/form-data">
                                        <?= form_upload('file','','class="required zip-file"') ?>
                                        <div>
                                          <small class="hint">File size should be less than 50 MB.</small>
                                        </div>
                                        <div class="space-above">
                                          <label class="checkbox">
                                            <?= form_checkbox(array('name'=>'accept','id'=>'accept-' . $winner->prize_rank,'value'=>'1','checked'=>false,'class'=>'required')) ?>
                                            Accept the transfer of rights <a href="<?=$projectWinner->entry()->contract()->link()?>" target="_blank">contract</a>
                                          </label>
                                        </div>
                                      <div>
                                        <a href="#" class="btn btn-large btn-success action upload-file">Upload Final Files</a>
                                      </div>
                                      <?= form_hidden('entry_id',$projectWinner->entry()->id) ?>
                                    </form>
                                  </div>
                                </div>
                                <? if( count( $project->winningFiles($winner->prize_rank) ) > 0 ): ?>
                                  <ol>
                                    <? foreach( $project->winningFiles( $winner->prize_rank ) as $file ): $file = $fileObj->load( $file ) ?>
                                      <li>
                                        <a href="<?= $file->link() ?>"><?= $file->name ?></a> [ <a href="<?= site_url('designtourney/projects/removeFile/'.$project->id.'/'.$file->id) ?>" title="delete file" class="delete">remove</a> ]
                                      </li>
                                    <? endforeach ?>
                                  </ol>
                                <? endif ?>
                              <? endif ?>
                            <? elseif( $this->auth_user->owns($project) ): ?>
                              <?
                                if
                                (
                                  ($project->status != project::$_STATUS['Complete']) &&
                                  $projectWinner->requiresRating() &&
                                  (!$projectWinner->rating()->ratedBy($this->auth_user))
                                ):
                              ?>
                                <form class="rating-form" method="post" action="<?= site_url('designtourney/projects/saveRating') ?>">
                                  <div class="row">
                                    <div class="span-full last">
                                      <?= form_label('<strong>How would you rate the designer?</strong>') ?>
                                    </div>
                                    <div class="span space-above">
                                      <? foreach( $provider_ratings as $rating ): ?>
                                        <div class="row">
                                          <div class="span last">
                                            <div class="span2">
                                              <?= _htmltransform($rating->name) ?>:
                                            </div>
                                            <div class="span last">
                                              <? for( $i=1; $i<=5; $i++ ): ?>
                                                <?= form_radio('provider_rating['.$rating->id.']',$i,false,'class="rating required"') ?>
                                              <? endfor ?>
                                            </div>
                                          </div>
                                        </div>
                                      <? endforeach ?>
                                    </div>
                                    <div class="span-full space-above">
                                      <?= form_label('<strong>Do you have any comments on the designer?</strong>') ?>
                                      <?= form_textarea( array('name'=>'comments_for_provider', 'class'=>'input-xxlarge', 'rows'=>2) ) ?>
                                    </div>
                                    <?
                                      if
                                      (
                                        $project->requiresRating() &&
                                        (!$projectWinner->rating()->ratedBy($this->auth_user, 'site')) &&
                                        (count($project->prizes(true)) == 0)
                                      ):
                                    ?>
                                      <div class="span-full space-above">
                                        <?= form_label('<strong>How would you rate Hiretheworld.com?</strong>') ?>
                                      </div>
                                      <div class="span space-above">
                                        <? foreach( $site_ratings as $rating ): ?>
                                          <div class="row">
                                            <div class="span4">
                                              <?= _htmltransform($rating->name) ?>:
                                            </div>
                                            <div class="span">
                                              <? for( $i=1; $i<=5; $i++ ): ?>
                                                <?= form_radio('site_rating['.$rating->id.']', $i, false, 'class="rating required"') ?>
                                              <? endfor ?>
                                            </div>
                                          </div>
                                        <? endforeach ?>
                                      </div>
                                      <div class="span-full space-above">
                                        <?= form_label('<strong>Do you have any comments on Hiretheworld.com?</strong>') ?>
                                        <?= form_textarea( array('name'=>'site_comments', 'class'=>'input-xxlarge', 'rows'=>2) ) ?>
                                      </div>
                                    <? endif ?>
                                    <div class="span space-above">
                                      <a href="#" class="btn btn-success btn-large action submit-rating">Continue to next step</a>
                                    </div>
                                  </div>
                                  <?= form_hidden('project_winner_id',$projectWinner->id) ?>
                                </form>
                              <? else: ?>
                                <ol>
                                  <? foreach( $project->winningFiles($winner->prize_rank) as $file ): $file = $fileObj->load( $file ) ?>
                                    <li>
                                      <a href="<?= $file->link() ?>"><?= $file->name ?></a>
                                    </li>
                                  <? endforeach ?>
                                </ol>
                                <div class="row">
                                  <div class="span">
                                    <a href="<?= $projectWinner->entry()->contract()->link() ?>">Download Contract</a>
                                  </div>
                                  <div class="span offset7">
                                    <a href="<?= site_url('freelance/jobs/hire/' . $projectWinner->entry()->designer()->user_name) ?>" class="action btn btn-primary">
                                      Hire <?= $projectWinner->entry()->designer()->_html->displayName() ?> For More Work!
                                    </a>
                                    <br />
                                    <br />
                                    <a href="<?= site_url('start-a-design-contest') ?>" class="action btn btn-primary">
                                      Start a New Contest
                                    </a>
                                  </div>
                                </div>
                              <? endif ?>
                            <? elseif( $this->auth_user->owns($projectWinner->entry() ) ): ?>
                              <? if ($projectWinner->requiresRating() && (!$projectWinner->rating()->ratedBy($this->auth_user))): ?>
                                <form class="rating-form" method="post" action="<?= site_url('designtourney/projects/saveRating') ?>">
                                  <div class="row">
                                    <div class="span-full">
                                      <?= form_label('<strong>How would you rate the employer?</strong>') ?>
                                      <div class="span space-above">
                                        <? foreach( $client_ratings as $rating ): ?>
                                          <div class="row">
                                            <div class="span2">
                                              <?= _htmltransform($rating->name) ?>:
                                            </div>
                                            <div class="span">
                                              <? for( $i=1; $i<=5; $i++ ): ?>
                                                <?= form_radio('client_rating['.$rating->id.']',$i,false,'class="rating required"') ?>
                                              <? endfor ?>
                                            </div>
                                          </div>
                                        <? endforeach ?>
                                      </div>
                                    </div>
                                    <div class="span-full space-above">
                                      <?= form_label('<strong>Do you have any comments on the employer?</strong>') ?>
                                      <?= form_textarea( array('name'=>'comments_for_client', 'class'=>'input-xxlarge', 'rows'=>2) ) ?>
                                    </div>
                                    <div class="span-full space-above">
                                      <?= form_label('<strong>How would you rate Hiretheworld.com?</strong>') ?>
                                      <div class="span">
                                        <? foreach( $site_ratings as $rating ): ?>
                                          <div class="row">
                                            <div class="span4">
                                              <?= _htmltransform($rating->name) ?>:
                                            </div>
                                            <div class="span">
                                              <? for( $i=1; $i<=5; $i++ ): ?>
                                                <?= form_radio('site_rating['.$rating->id.']',$i,false,'class="rating required"') ?>
                                              <? endfor ?>
                                            </div>
                                          </div>
                                        <? endforeach ?>
                                      </div>
                                    </div>
                                    <div class="span-full space-above">
                                      <?= form_label('<strong>Do you have any comments on Hiretheworld.com?</strong>') ?>
                                      <?= form_textarea( array('name'=>'site_comments', 'class'=>'input-xxlarge', 'rows'=>2) ) ?>
                                    </div>
                                    <div class="span space-above">
                                      <a href="#" class="btn btn-success btn-large action submit-rating">Continue to next step</a>
                                    </div>
                                  </div>
                                  <?= form_hidden('project_winner_id',$projectWinner->id) ?>
                                </form>
                              <? endif ?>
                            <? endif ?>
                            <div class="row">
                              <div class="span10">
                                <hr />
                              </div>
                            </div>
                            <div class="row">
                              <div class="span-full">
                                <p><strong>Entry Discussion</strong></p>
                              </div>
                              <div class="span10 prepend-top">
                                <? if( $this->auth_user->owns($project)): ?>
                                  Did you know that HiretheWorld makes it easy to hire your designers for ongoing work? Our hiring tools, like our escrow system, are 100% free to use.
                                  <?= zenhelp(false, 'No fees for employers, ever. HiretheWorld makes money by charging our community of freelancers a small fee for using our site and having access to our job board. If you\'d like to learn more about hiring individual workers, click <a target="_blank" href="' . site_url('how-it-works/projects-employers') . '">here</a>.') ?>
                                <? else: ?>
                                    Remember, any payment for ongoing or maintenance work should be handled through HiretheWorld. Using our escrow service will help keep you secure and help us find more clients for you. It's also an important part of our <a target="_blank" href="http://help.hiretheworld.com/entries/20247661-contractor-code-of-conduct" rel="guidelines">user guidelines</a>.
                                <? endif ?>
                              </div>
                            </div>

                            <div class="row contest wrapup comments-v2">
                              <a name="comment-area"></a>
                              <input type="hidden" id="current_sorter" value="desc"/>
                              <div class="span-full">
                                <?= $this->load->view('comments/form', array(
                                      'assets' => $assets,
                                      'system_project_id' => $projectWinner->entry()->project_get_project_id(),
                                      'employer_id' => $project->owner_id,
                                      'freelancer_id' => $projectWinner->entry()->designer_id
                                )); ?>
                                <div class="comments">
                                  <div class="comment-thread comments-translate-you">
                                    <? $comments = $commentObject->entry($projectWinner->entry(), array('comments.date'=>'desc'), $this->auth_user->isAdministrator()); ?>
                                    <?= $this->load->view('comments/list', array('comments' => $comments)) ?>
                                  </div>
                                </div>
                              </div>
                            </div>

                          </div>
                        </div>
                      </div>
                    </div>
                  <? endif ?>
                <? endforeach ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
