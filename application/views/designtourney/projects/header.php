<div id="message-box" class="hidden">
  <form id="message-form" method="post" action="<?= HTW.'messages/send' ?>" enctype="multipart/form-data">
  <div class="span-3">
    <?= form_label('Subject','subject') ?>
  </div>
  <div class="span-6 last">
    <?= form_input('subject','','class="span-6 last required"') ?>
  </div>
  <div class="span-9 last">
    <?= form_textarea('body','','class="span-9 last required"') ?>
  </div>
  <div class="span-3">
    <?= form_label('Attachment') ?>
  </div>
  <div class="span-6 last">
    <?= form_upload('attachment') ?>
  </div>
  <?= form_hidden('receiver_name',$project->owner()->displayName()) ?>
  <?= form_hidden('receiver_id',$project->owner()->id) ?>
  <?= form_hidden('ajax','1') ?>
  </form>
</div>
<input type="hidden" id="page_number" value="<?= isset($page_number)? $page_number : '1'?>" />
<input type="hidden" name="project_id" value="<?= $project->id ?>" />
<div id="project-header">
  <div id="header-yellow">
    <div class="container">
      <div class="span-15">
        <h1 class="word-wrap"><?= $project->_html->name ?></h1>
        <? if( !$project->published() and $this->auth_user->owns($project) ): ?>
          <a href="<?= HTW.'designtourney/projects/delete/'.$project->id ?>" title="delete project" class="delete-project">
            <img src="<?= site_url('application/images/delete.png') ?>" alt="delete" />
          </a>
        <? endif ?>
        <ul class="project-info">
          <li>Held by: <a href="<?= HTW.'employer-profile/'.$project->owner()->_html->user_name.'/' ?>"><?= $project->owner()->_html->displayName() ?></a>
            <? if( $this->auth_user->canMessage($project->owner()) ): ?>
            ( <a href="#" id="send-message">Send Message</a> )
            <? endif ?>
          </li>
          <li>
            Project type:
            <a href="<?= HTW.'designtourney/projects/list/'.url_title(strtolower($project->projectType()->category()->name)).'/'.url_title(strtolower($project->projectType()->name)).'/'.$project->projectType()->id.'/1' ?>" title="view all projects in this category">
              <?= $project->projectType()->_html->name ?>
            </a>
          </li>
        </ul>
      </div>
      <? if( !$this->auth_user->loggedIn() ): ?>
        <div class="span-24">
          <a href="<?= site_url('users/register/?register_action=start-a-contest') ?>" class="action-right right">Register and Start Your Contest Now!</a>
        </div>
      <? endif ?>
      <div id="sub-tabs" class="span-24">
        <ul>
          <? if( $this->project->published() ): ?>
            <li <?= ($page== "entries")? 'class="current"' : '' ?>><a href="<?= HTW.'designtourney/project/'.url_title($project->name).'/entries/'.$project->id ?>">Entries</a></li>
          <? endif ?>
          <li <?= ($page== "brief")? 'class="current"' : '' ?>><a href="<?= HTW.'designtourney/project/'.url_title($project->name).'/brief/'.$project->id ?>">Design brief</a></li>
          <? if( $this->auth_user->owns($project) ): ?>
            <li <?= ($page == "rating")? 'class="current"' : '' ?>>
              <? if( $project->published() and !$project->ended() ): ?>
                <a href="<?= HTW.'designtourney/entries/rate/'.$project->id ?>">Rate Entries</a>
              <? elseif( $project->published() and !$project->winnersSelected() and !$project->status('Complete') ): ?>
                <a href="<?= HTW.'designtourney/entries/rate/'.$project->id ?>">Wrap Up</a>
              <? endif ?>
            </li>
            <? if( $project->published() and !$project->status('Wrap Up') and !$project->status('Complete') ): ?>
              <li <?= ($page == 'addons')? 'class="current"' : '' ?>>
                <a href="<?= HTW.'designtourney/projects/add-ons/'.$project->id ?>">Add-Ons</a>
              </li>
            <? endif ?>
          <? elseif( $project->published() and !$this->auth_user->owns($project) and !$project->ended() ): ?>
            <li <?= ($page == "add")? 'class="current"' : '' ?>>
              <a href="<?= HTW.'designtourney/entries/add/'.$project->id ?>">Submit Entry</a>
            </li>
          <? endif ?>
          <? if( $project->ended() and ( $this->auth_user->owns($project) and $project->winnersSelected() or $this->auth_user->wins($project) ) ): ?>
            <li <?= ($page== "wrapup")? 'class="current"' : '' ?>>
              <a href="<?= HTW.'designtourney/projects/wrap-up/'.$project->id ?>">Wrap Up</a>
            </li>
          <? endif ?>
        </ul>
      </div>
      <div class="links container">
        <ul class="links">
          <? if( $project->published() and $this->auth_user->owns($project) ): ?> <!--  and $project->is('gt') -->
            <li><a href="#" id="vote" class="mail" rel="#ask_div">Ask your friends</a></li>
            <div id="ask_div" class="tooltip">
              Want to know how your friends or colleagues feel about the entries? Send them this unique link and ask them to vote for their favourite designs:
              <br /><br />
              <a href="<?= HTW.'designtourney/projects/vote/'.$project->id.'/'.$project->_html->code ?>">
                <?= HTW.'designtourney/projects/vote/'.$project->id.'/'.$project->_html->code ?>
              </a>
            </div>
            <? if( !$project->ended() ): ?>
              <li><a href="#" class="close">End Contest</a></li>
              <div id="close_div" class="tooltip">
                Are you sure you want to end your contest early?  Notifications will be sent out to all participants.
                <br /><br />
                <a href="<?= HTW.'designtourney/projects/closeContest/'.$project->id ?>" class="action right">
                  End Contest
                </a>
              </div>
            <?endif ?>
          <? endif ?>
          <? if( $this->auth_user->owns($project) and !$this->project->published() ): ?>
            <li><a href="<?= HTW.'designtourney/projects/create/'.$project->projectType()->id.'/'.$budgetType['id'].'/'.$project->id ?>" class="update">Update brief</a>
          <? endif ?>
          <? if( $project->published() ): ?>
            <li><a href="#" id="showStats" class="statistics">Show Statistics</a></li>
          <? endif ?>
        </ul>
      </div>
    </div>
  </div>
  <div class="container">
    <? $winning_entry = $project->winners(1)->entry() ?>
    <? if ( $project->winnersSelected() and !$this->auth_user->owns($project) and $this->auth_user->id !== $winning_entry->designer()->id ): ?>
      <div class="span-24 append-bottom">
        <h1 class="prepend-top append-bottom align-center" id="question">
          Are you using the WORLD's BEST <?= $project->projectType()->name ?> Design Process?
        </h1>
        <div class="span-8" id="win-frame">
          <img src="<?= site_url('application/images/contest-winner-ribbon.png') ?>" id="win-ribbon" />
          <img src="<?= get_link($this->config->item('container_bucket'), $project->bucket().'/'.$winning_entry->name()) ?>" class="span-8" id="winning-entry"/>
          <div class="span-8 align-right append-bottom">
            Winning design by: <a href="<?= site_url('freelancer-profile/'.$winning_entry->designer()->user_name) ?>" class="bold"><?= $winning_entry->designer()->user_name ?></a>
          </div>
          <img src="<?= site_url('application/images/100percent-satisfaction-guarantee-ribbon.png') ?>" />
        </div>
        <? $name = strtolower($project->projectType()->name) ?>
        <div class="span-15 prepend-1 last">
          <div class="append-bottom" id="blurp">
            Set a budget, tell us what you want, and relax as you watch <b>hundreds of <?= $name ?> design concepts</b> roll in.
            Entries arrive within hours and our <b>money-back guarantee</b> ensures there is no risk.
          </div>
          <div class="append-bottom" id="stats">
            Look below to see how <?= $project->owner()->user_name ?> ran a successful contest for <span>$<?= $project->combinedPrizeAmounts() ?></span>
            and received <span><?= $project->numberOfEntries() ?></span> custom <span><?= $name ?> design entries</span> in <span><?= $project->length ?> days</span>!
          </div>
          <div class="align-center">
            <? if ( $this->auth_user->loggedIn() ): ?>
              <a href="<?= site_url('designtourney/projects/new') ?>" class="action extra-large">Get Your Perfect <?= $project->projectType()->name ?> Now</a>
            <? else: ?>
              <a href="<?= site_url('users/register/?register_action=start-a-contest') ?>" class="action extra-large">Get Your Perfect <?= $project->projectType()->name ?> Now</a>
            <? endif ?>
            <br/>
            <a href="<?= site_url('designtourney/projects/open/'.strtolower($project->projectType()->category()->name).'/'.$name.'/'.$project->projectType()->id.'/1') ?>">see more <?= $name ?>s designed for happy customers</a>
          </div>
        </div>
      </div>
      <hr/>
    <? else: ?>
      <div class="span-24 prepend-top">
        <div class="span-8">
          <strong>Prize(s): </strong>
        </div>
        <div class="span-5">
          <strong>Entries: </strong>
        </div>
        <div class="span-6">
          <strong>Ends in: </strong>
        </div>
        <div class="span-5 last">
          <a class="a2a_dd right" href="https://www.addtoany.com/share_save">
            <img src="https://static.addtoany.com/buttons/share_save_171_16.png" width="171" height="16" alt="Share/Bookmark"/>
          </a>
        </div>
      </div>
      <div class="span-24">
        <div class="span-8">
          <? if( count( $project->prizes() ) > 1 ): ?>
            <div class="span-4 big-text">
              <div class="small-font">Total</div>
              <?= money( $project->combinedPrizeAmounts(),true) ?>
            </div>
          <? endif ?>
          <div class="span-4 last big-text">
            <div class="small-font">1st Prize</div>
            <?= money( $project->prize(1)->amount,true ) ?>
            <? if( count( $project->prizes() ) > 1 ): ?>
              <? $title = ''; $i = 1; ?>
              <? foreach( $project->prizes() as $prize ): ?>
                <? $title .= '<strong>Prize '.$i.'</strong>: '.money($prize->amount).'<br />'; $i++; ?>
              <? endforeach ?>
              <div class="span-3 append-1 small-font">
                <a class="help" href="#" title="<?= $title ?>">+ <?= count( $project->prizes() ) - 1 ?> more prize<? if(count($project->prizes())>2): ?>s<? endif ?></a>
              </div>
            <? endif ?>
          </div>
        </div>
        <div class="span-5 big-text margin-top">
          <?= $project->numberOfEntries() ?>
        </div>
        <div class="span-7 big-text margin-top">
          <? $date = diff($project->end_date()) ?>
          <? if ($date): ?>
            <?= $date->days.' d '.$date->hours.' h '.$date->minutes.' m' ?>
          <? else: ?>
            Ended
          <? endif ?>
        </div>
        <div class="span-4 last margin-top">
          <? if( $project->ended() ): ?>
            <div class="span-4 last font-red">
              Contest has ended
            </div>
          <? endif ?>
          <?
            if( is_null($project->last_rated) )
              $last_rated = 'Not rated yet';
            else
            {
              $last_rated = diff(date('Y-m-j H:i:s'),$project->last_rated);
              $last_rated = 'Rated <abbr class="timeago" title="'.$project->last_rated.'">'.date('F j, Y, g:i a', strtotime($project->last_rated)).'</abbr>';
            }
          ?>
          <div class="span-4 last">
            <?= $last_rated ?>
          </div>
        </div>
      </div>

      <div class="span-24 prepend-top last">
        <hr />
      </div>

      <div id="statsContainer"></div>
      <? if($page == 'entries'): ?>
        <input type="hidden" id="uri" value="project/<?= url_title($project->name) ?>/entries/<?= $project->id ?>" />
      <? elseif( $page == 'rating' ): ?>
        <input type="hidden" id="uri" value="entries/rate/<?= $project->id ?>" />
          <?= form_hidden('rating','1') ?>
      <? endif ?>
    <? endif ?>
  </div>
</div>
