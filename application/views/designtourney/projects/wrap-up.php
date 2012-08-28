<div id="wrap-up-page">
  <div id="content">
    <div class="container">
    <? $this->load->view('projects/header') ?>
      <? if( $this->auth_user->owns($project) ): ?>
        <div class="span-24 append-bottom">
          <? foreach( $winners as $winner ): $winner = $projectWinnerObject->load($winner) ?>
            <div class="prize-dashboard">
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
            </div>
          <? endforeach ?>
        </div>
      <? endif ?>
      <? foreach( $winners as $winner ): ?>
        <?
          $projectWinner = $projectWinnerObject->load($winner);
          $budgetType = $project->budgetType();
          $minimum_prize = $project->minimumPrize() * $budgetType['prize_multiplier'];
        ?>
        <? if( ( $project->prize( $winner->prize_rank )->amount >=  $minimum_prize  ) and ( $this->auth_user->owns($project) or $this->auth_user->owns($projectWinner->entry()) ) ): ?>
          <div class="span-24 append-bottom" id="prize-<?= $winner->prize_rank ?>">
            <div class="section span-24">
              <div class="section-header">
                  <img src=<?= $projectWinner->entry()->file()->thumb('small_thumb_bucket') ?> alt="Winning entry" />
                  <h1><strong>Prize <?= $winner->prize_rank ?> : <?= money($project->prize($winner->prize_rank)->amount, true) ?></strong></h1>
                  <p>Winner: <a href="<?= profileLink($projectWinner->entry()->designer()) ?>" title="profile"><?= $projectWinner->entry()->designer()->_html->displayName() ?></a></p>
              </div>
              <div class="span-24">
                <div class="section-progress-bar">
                  <? if( $this->auth_user->owns($project) ): ?>
                    <? if( !$projectWinner->confirmed ): ?>
                      <img src="<?= site_url('application/images/wrapup-progressbar-client-step2.png') ?>" alt="Step 2" />
                    <?
                      elseif
                      (
                        ($project->status != project::$_STATUS['Complete']) &&
                        $projectWinner->requiresRating() &&
                        (!$projectWinner->rating()->ratedBy($this->auth_user))
                      ):
                    ?>
                      <img src="<?= site_url('application/images/wrapup-progressbar-client-step3.png') ?>" alt="Step 3" />
                    <? else: ?>
                      <img src="<?= site_url('application/images/wrapup-progressbar-client-complete.png') ?>" alt="Complete" />
                    <? endif ?>
                  <? else: ?>
                    <? if( !$projectWinner->confirmed ): ?>
                      <img src="<?= site_url('application/images/wrapup-progressbar-designer-step2.png') ?>" alt="Step 2" />
                    <? elseif ($projectWinner->requiresRating() && (!$projectWinner->rating()->ratedBy($this->auth_user))): ?>
                      <img src="<?= site_url('application/images/wrapup-progressbar-designer-step3.png') ?>" alt="Step 3" />
                    <? else: ?>
                      <img src="<?= site_url('application/images/wrapup-progressbar-designer-complete.png') ?>" alt="Complete" />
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
                      <p>Please fill out the feedback from below to transfer the prize into your account</p>
                    <? else: ?>
                      <p>The prize has been transferred to your account.</p>
                    <? endif ?>
                  <? endif ?>
                </div>
              </div>
              <div class="section-actions span-22 last prpend-top append-bottom">
                <? if( !$projectWinner->confirmed): ?>
                  <p>
                    <strong>Uploaded Files ( <?= count( $project->winningFiles($winner->prize_rank)) ?> )</strong>
                  </p>
                  <div class="span-22 last">
                    <? if( $this->auth_user->owns($project) and count( $project->winningFiles($winner->prize_rank) ) > 0 ): ?>
                      <div class="span-11">
                        <ol>
                          <? foreach( $project->winningFiles($winner->prize_rank) as $file ): $file = $fileObj->load( $file ) ?>
                            <li>
                              <a href="<?= $file->link(); ?>"><?= $file->name; ?></a>
                            </li>
                          <? endforeach ?>
                        </ol>
                      </div>
                      <div class="span-11 last">
                        <form class="confirm-form" method="post" action="<?= site_url('designtourney/projects/confirm/'.$project->id.'/'.$winner->prize_rank) ?>">
                          <div class="span-1 prepend-6">
                            <?= form_checkbox(array('name'=>'approve','id'=>'approve-' . $winner->prize_rank,'value'=>1,'checked'=>false,'class'=>'required')) ?>
                          </div>
                          <div class="span-4 last">
                            <?= form_label("I'm happy with these files", 'approve-' . $winner->prize_rank) ?>
                          </div>
                          <div class="span-11 align-right prepend-top last">
                            <a href="#" class="action confirm-files">Continue to next step</a>
                          </div>
                        </div>
                      </form>
                    <? elseif( $this->auth_user->owns($project) ): ?>
                      <p>
                        Designer has not uploaded any files yet.
                        <?= zenhelp('upload', 'When the designer uploads your winning design files, they will appear here.') ?>
                      </p>
                    <? elseif( $this->auth_user->owns($projectWinner->entry()) ): ?>
                      <div class="span-11">
                        <form class="upload-form" method="post" action="<?= site_url('designtourney/projects/processUpload') ?>" enctype="multipart/form-data">
                          <div class="span-11">
                            <?= form_upload('file','','class="required zip-file"') ?><br />
                            <span class="hint">File size should be less than 50 MB.</span>
                          </div>
                          <div class="span-11 prepend-top">
                            <div class="span-1">
                              <?= form_checkbox(array('name'=>'accept','id'=>'accept-' . $winner->prize_rank,'value'=>'1','checked'=>false,'class'=>'required')) ?>
                            </div>
                            <div class="span-10 last">
                              <?= form_label('Accept the transfer of rights <a href="'.$projectWinner->entry()->contract()->link().'" target="_blank">contract</a>','accept-' . $winner->prize_rank) ?>
                            </div>
                          </div>
                          <div>
                            <a href="#" class="action upload-file">Upload Final Files</a>
                          </div>
                          <?= form_hidden('entry_id',$projectWinner->entry()->id) ?>
                        </form>
                      </div>
                      <? if( count( $project->winningFiles($winner->prize_rank) ) > 0 ): ?>
                        <div class="span-11 last">
                          <ol>
                            <? foreach( $project->winningFiles( $winner->prize_rank ) as $file ): $file = $fileObj->load( $file ) ?>
                              <li>
                                <a href="<?= $file->link() ?>"><?= $file->name ?></a> [ <a href="<?= site_url('designtourney/projects/removeFile/'.$project->id.'/'.$file->id) ?>" title="delete file" class="delete">remove</a> ]
                              </li>
                            <? endforeach ?>
                          </ol>
                        </div>
                      <? endif ?>
                    <? endif ?>
                  </div>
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
                      <div class="span-22 last">
                        <div class="span-22 last">
                          <div class="span-22 last">
                            <?= form_label('How would you rate the designer?') ?>
                          </div>
                          <div class="span-14 prepend-8 last">
                            <? foreach( $provider_ratings as $rating ): ?>
                              <div class="span-14 last">
                                <div class="span-3">
                                  <?= _htmltransform($rating->name) ?>:
                                </div>
                                <div class="span-11 last">
                                  <? for( $i=1; $i<=5; $i++ ): ?>
                                    <?= form_radio('provider_rating['.$rating->id.']',$i,false,'class="rating required"') ?>
                                  <? endfor ?>
                                </div>
                              </div>
                            <? endforeach ?>
                          </div>
                        </div>
                        <div class="span-22 prepend-top last">
                          <div class="span-8">
                            <?= form_label('Do you have any comments on the designer?') ?>
                          </div>
                          <div class="span-14 last">
                            <?= form_textarea('comments_for_provider','','class="span-9 last"') ?>
                          </div>
                        </div>
                        <?
                          if
                          (
                            $project->requiresRating() &&
                            (!$projectWinner->rating()->ratedBy($this->auth_user, 'site')) &&
                            (count($project->prizes(true)) == 0)
                          ):
                        ?>
                          <div class="span-22 last">
                            <div class="span-22 last">
                              <?= form_label('How would you rate Hiretheworld.com?') ?>
                            </div>
                            <div class="span-14 prepend-8 last">
                              <? foreach( $site_ratings as $rating ): ?>
                                <div class="span-14 last">
                                  <div class="span-6">
                                    <?= _htmltransform($rating->name) ?>:
                                  </div>
                                  <div class="span-8 last">
                                    <? for( $i=1; $i<=5; $i++ ): ?>
                                      <?= form_radio('site_rating['.$rating->id.']', $i, false, 'class="rating required"') ?>
                                    <? endfor ?>
                                  </div>
                                </div>
                              <? endforeach ?>
                            </div>
                          </div>
                          <div class="span-22 prepend-top last">
                            <div class="span-8">
                              <?= form_label('Do you have any comments on Hiretheworld.com?') ?>
                            </div>
                            <div class="span-14 last">
                              <?= form_textarea('site_comments','','class="span-9 last"') ?>
                            </div>
                          </div>
                        <? endif ?>
                        <div class="span-22 align-right prepend-top last">
                          <a href="#" class="action submit-rating">Continue to next step</a>
                        </div>
                      </div>
                      <?= form_hidden('project_winner_id',$projectWinner->id) ?>
                    </form>
                  <? else: ?>
                    <div class="span-22 last">
                      <ol>
                        <? foreach( $project->winningFiles($winner->prize_rank) as $file ): $file = $fileObj->load( $file ) ?>
                          <li>
                            <a href="<?= $file->link() ?>"><?= $file->name ?></a>
                          </li>
                        <? endforeach ?>
                      </ol>
                    </div>
                    <div class="span-22 last">
                      <a href="<?= $projectWinner->entry()->contract()->link() ?>">Download Contract</a>
                    </div>
                    <div class="span-22 align-right prepend-top last">
                      <a href="<?= profileLink($projectWinner->entry()->designer(), '#hire-me') ?>" class="action">
                        Hire <?= $projectWinner->entry()->designer()->_html->displayName() ?> For More Work!
                      </a>
                      <br />
                      <br />
                      <a href="<?= site_url('designtourney/projects/new') ?>" class="action">
                        Start a New Contest
                      </a>
                    </div>
                  <? endif ?>
                <? elseif( $this->auth_user->owns($projectWinner->entry() ) ): ?>
                  <? if ($projectWinner->requiresRating() && (!$projectWinner->rating()->ratedBy($this->auth_user))): ?>
                    <form class="rating-form" method="post" action="<?= site_url('designtourney/projects/saveRating') ?>">
                      <div class="span-22 last">
                        <div class="span-22 last">
                          <div class="span-22 last">
                            <?= form_label('How would you rate the employer?') ?>
                          </div>
                          <div class="span-14 prepend-8 last">
                            <? foreach( $client_ratings as $rating ): ?>
                              <div class="span-14 last">
                                <div class="span-3">
                                  <?= _htmltransform($rating->name) ?>:
                                </div>
                                <div class="span-11 last">
                                  <? for( $i=1; $i<=5; $i++ ): ?>
                                    <?= form_radio('client_rating['.$rating->id.']',$i,false,'class="rating required"') ?>
                                  <? endfor ?>
                                </div>
                              </div>
                            <? endforeach ?>
                          </div>
                        </div>
                        <div class="span-22 prepend-top last">
                          <div class="span-8">
                            <?= form_label('Do you have any comments on the employer?') ?>
                          </div>
                          <div class="span-14 last">
                            <?= form_textarea('comments_for_client','','class="span-9 last"') ?>
                          </div>
                        </div>
                        <div class="span-22 last">
                          <div class="span-22 last">
                            <?= form_label('How would you rate Hiretheworld.com?') ?>
                          </div>
                          <div class="span-14 prepend-8 last">
                            <? foreach( $site_ratings as $rating ): ?>
                              <div class="span-14 last">
                                <div class="span-6">
                                  <?= _htmltransform($rating->name) ?>:
                                </div>
                                <div class="span-8 last">
                                  <? for( $i=1; $i<=5; $i++ ): ?>
                                    <?= form_radio('site_rating['.$rating->id.']',$i,false,'class="rating required"') ?>
                                  <? endfor ?>
                                </div>
                              </div>
                            <? endforeach ?>
                          </div>
                        </div>
                        <div class="span-22 prepend-top last">
                          <div class="span-8">
                            <?= form_label('Do you have any comments on Hiretheworld.com?') ?>
                          </div>
                          <div class="span-14 last">
                            <?= form_textarea('site_comments','','class="span-9 last"') ?>
                          </div>
                        </div>
                        <div class="span-22 align-right prepend-top last">
                          <a href="#" class="action submit-rating">Continue to next step</a>
                        </div>
                      </div>
                      <?= form_hidden('project_winner_id',$projectWinner->id) ?>
                    </form>
                  <? endif ?>
                <? endif ?>
                <div class="span-22 prepend-top last">
                  <hr />
                </div>
                <div class="span-22 last">
                  <form class="comment-form" method="post" action="<?= site_url('designtourney/projects/addWinnerComment') ?>">
                    <div class="span-22 last">
                      <p><strong>Entry Discussion</strong></p>
                    </div>
                    <div class="span-22 last">
                      <?= form_textarea('body','','class="span-21 box required"') ?>
                    </div>
                    <div class="span-17 prepend-top">
                      <? if( $this->auth_user->owns($project)): ?>
                        Did you know that HiretheWorld makes it easy to hire your designers for ongoing work? Our hiring tools, like our escrow system, are 100% free to use.
                        <?= zenhelp(false, 'No fees for employers, ever. HiretheWorld makes money by charging our community of freelancers a small fee for using our site and having access to our job board. If you\'d like to learn more about hiring individual workers, click <a target="_blank" href="' . site_url('how-it-works/projects-employers') . '">here</a>.') ?>
                      <? else: ?>
                        Remember, any payment for ongoing or maintenance work should be handled through HiretheWorld. Using our escrow service will help keep you secure and help us find more clients for you. It's also an important part of our <a target="_blank" href="https://hiretheworld.zendesk.com/entries/20247661-contractor-code-of-conduct" rel="guidelines">user guidelines</a>.
                      <? endif ?>
                    </div>
                    <div class="span-3 prepend-small align-right prepend-top last">
                      <a href="#" class="action silver submit-comment">Add Comment</a>
                    </div>
                    <?= form_hidden('entry_id',$projectWinner->entry()->id) ?>
                    <?= form_hidden('user_id',$this->auth_user->id) ?>
                  </form>
                </div>
                <div class="span-22 prepend-top last">
                  <? foreach( $commentObject->entry($projectWinner->entry(), array('comments.date'=>'desc'), $this->auth_user->isAdministrator()) as $comment ): $comment = $commentObject->load($comment) ?>
                      <? $deleted = ($comment->deleted) ? 'deleted' : '' ?>
                    <div class="comment clear">
                      <div class="comment-avatar">
                        <a rel="author" href="<?= profileLink($comment->author()) ?>"><img src="<?= $comment->author(35)->avatar() ?>" alt="Avatar of <?= $comment->author()->_html->user_name ?>" /></a>
                        <? $badge = $comment->author()->getBadge('htw-approved'); ?>
                        <? if( $badge ): ?>
                          <img src="<?= $badge->small_url(); ?>" class="badge">
                          <div class="help-content hidden"><?= $badge->_html->description ?></div>
                        <? endif ?>
                      </div>
                      <div class="span-19 last box <?= $deleted ?> <?= ($comment->user_id == $project->owner_id)? 'owner': '' ?>">
                        <div class="span-17" id="comment-header">
                          <? $label= '' ?>
                          <? $highlight = '' ?>
                          <? $label_text = '' ?>
                          <? if ($comment->author()->owns($project, true)): ?>
                            <? $label = 'holder-label' ?>
                            <? $highlight = 'holder-highlight' ?>
                            <? $label_text = 'CONTEST HOLDER' ?>
                          <? endif ?>
                          <? if ($comment->author()->isAdministrator()): ?>
                            <? $label = 'admin-label' ?>
                            <? $highlight = 'admin-highlight' ?>
                            <? $label_text = 'ADMIN' ?>
                          <? endif ?>
                          <? if ($this->auth_user->owns($comment, true)): ?>
                            <? $label = 'commenter-label' ?>
                            <? $highlight = 'commenter-highlight' ?>
                            <? $label_text = 'YOU' ?>
                          <? endif ?>

                          <a  rel="author" href="<?= profileLink($comment->author()) ?>" class="<?= $highlight ?>"><?= $comment->author()->_html->user_name ?></a>
                          <? if ($label_text != ''): ?>
                            <span id="<?= $label ?>"><?= $label_text ?></span>
                          <? endif ?>
                          <p class="comment-time"><?= dateTime($comment->date)?> </p>
                        </div>
                        <? if( $this->auth_user->owns($comment) ): ?>
                          <div class="span-2 last">
                          <a href="<?= site_url('designtourney/comments/delete/'.$comment->id) ?>" class="icon-delete delete-comment" title="delete">Delete</a>
                          </div>
                        <? endif ?>
                        <hr />
                        <div class="span-19">
                          <? $entry_numbers = $comment->entry_numbers(); ?>
                          <? $entries = $project->getEntryByNumber($entry_numbers); ?>
                          <? $usernames = $comment->usernames(); ?>
                          <? $users = htw_user::getValidUsers($usernames); ?>
                          <?= nl2br(username_urls(entry_urls(auto_link($comment->_html->body,'url',true), $entries), $users)) ?>
                        </div>
                      </div>
                    </div>
                  <? endforeach ?>
                </div>
              </div>
            </div>
          </div>
        <? endif ?>
      <? endforeach ?>
    </div>
  </div>
</div>
