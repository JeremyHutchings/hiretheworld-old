<? // POP-UP MESSAGE WINDOW ?>
<div id="message-box" class="hidden">
  <form id="message-form" method="post" action="<?= site_url('messages/send') ?>" enctype="multipart/form-data">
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
  <?= form_hidden('receiver_name',$project->owner()->_html->displayName()) ?>
  <?= form_hidden('receiver_id',$project->owner()->id) ?>
  <?= form_hidden('ajax','1') ?>
  </form>
</div>

<? // PAGE HEADER ?>
<div id="page-header" itemscope="itemscope" itemtype="http://schema.org/Event">

  <? // HIDDEN FIELDS ?>
  <input type="hidden" id="page_number" value="<?= isset($page_number)? $page_number : '1'?>" />
  <input type="hidden" name="project_id" value="<?= $project->id ?>" />
  <? if( $page == 'entries' ): ?>
    <input type="hidden" id="uri" value="project/<?= url_title($project->name) ?>/entries/<?= $project->id ?>" />
  <? elseif( $page == 'rating' ): ?>
    <input type="hidden" id="uri" value="entries/rate/<?= $project->id ?>" />
      <?= form_hidden('rating','1') ?>
  <? endif ?>

  <? //PROJECT MICRODATA  ?>
  <meta itemprop="startDate"    content="<?= $project->start_date ?>"/>
  <meta itemprop="endDate"      content="<?= date_format(date_add(date_create($project->start_date), date_interval_create_from_date_string($project->length.' days')), 'Y-m-d H:i:s') ?>"/>
  <meta itemprop="duration"     content="<?= $project->length?>"/>
  
  <? // TITLE ?>
  <div id="page-title" class="container">
    <!--  <a href="">< Back to wherever we came from</a> -->
    <h1 itemprop="name"><?= $project->_html->name ?></h1>  
    Held by 
    <span itemprop="performers" itemscope="itemscope" itemType="http://schema.org/Person">
      <a itemprop="url" rel="author" href="<?= site_url('employer-profile/'.$project->owner()->_html->user_name) ?>">
        <span itemprop="name"><?= $project->owner()->_html->displayName() ?></span>
      </a>
    </span>
    <? if( $this->auth_user->canMessage($project->owner()) ): ?>
     ( <a href="#" id="send-message">Send Message</a> )
    <? endif ?>
     in 
    <a href="<?= site_url('designtourney/projects/list/'.url_title(strtolower($project->projectType()->category()->name)).'/'.url_title(strtolower($project->projectType()->name)).'/'.$project->projectType()->id.'/1') ?>" title="view all projects in this category">
      <?= $project->projectType()->_html->name ?> Design
    </a>
    <? if( !$this->auth_user->loggedIn() ): ?>
    <div class="span-24">
      <a href="<?= site_url('designtourney/projects/new') ?>" class="action-right right">Start Your Contest Now!</a>
    </div>
    <? endif ?>
  </div>

  <div id="header-yellow">
    <div class="container">
      <div class="span-15">
        <h1 class="word-wrap" itemprop="name"><?= $project->_html->name ?></h1>
        <? if( !$project->published() and $this->auth_user->owns($project) ): ?>
          <a href="<?= site_url('designtourney/projects/delete/'.$project->id) ?>" title="delete project" class="delete-project">
            <img src="<?= site_url('application/images/delete.png') ?>" alt="delete" />
          </a>
        <? endif ?>
        <ul class="project-info">
          <li>Contest Holder: <span itemprop="performers" itemscope="itemscope
          " itemType="http://schema.org/Person"><a itemprop="url" rel="author" href="<?= site_url('employer-profile/'.$project->owner()->_html->user_name) ?>"><span itemprop="name"><?= $project->owner()->_html->displayName() ?></span></a></span>
            <? if( $this->auth_user->canMessage($project->owner()) ): ?>
            ( <a href="#" id="send-message">Send Message</a> )
            <? endif ?>
          </li>
          <li>
            Contest Type:
            <a href=<?= site_url("browse/".url_title("{$project->projectType()->name} Design Contests") . ":(c{$project->projectType()->id})") ; ?> title="view all projects in this category">
              <?= $project->projectType()->_html->name ?> Design
            </a>
            <meta itemprop="description" content="<?= $project->projectType()->_html->name ?> Design Contest">
          </li>
        </ul>
      </div>
      <? if( !$this->auth_user->loggedIn() ): ?>
        <div class="span-24">
          <a href="<?= site_url('designtourney/projects/new') ?>" class="action-right right">Start Your Contest Now!</a>
        </div>
      <? endif ?>
      <div class="links container">
        <ul class="links">
          <? if( $project->published() and $this->auth_user->owns($project) ): ?> <!--  and $project->is('gt') -->
            <li><a href="#" id="vote" class="mail" rel="#ask_div">Ask your friends</a></li>
            <div id="ask_div" class="tooltip">
              Want to know how your friends or colleagues feel about the entries? Send them this unique link and ask them to vote for their favourite designs:
              <br /><br />
              <a href="<?= site_url('designtourney/projects/vote/'.$project->id.'/'.$project->_html->code) ?>">
                <?= site_url('designtourney/projects/vote/'.$project->id.'/'.$project->_html->code) ?>
              </a>
            </div>
            <? if( !$project->ended() ): ?>
              <li><a href="#" class="close">End Contest</a></li>
              <div id="close_div" class="tooltip">
                Are you sure you want to end your contest early?  Notifications will be sent out to all participants.
                <br /><br />
                <a href="<?= site_url('designtourney/projects/closeContest/'.$project->id) ?>" class="action right">
                  End Contest
                </a>
              </div>
            <?endif ?>
          <? endif ?>
          <? if( $this->auth_user->owns($project) and !$this->project->published() ): ?>
            <li><a href="<?= site_url('designtourney/projects/new/'.$this->project->id) ?>" class="update">Update brief</a>
          <? endif ?>
          <? if( $project->published() ): ?>
            <li><a href="#" id="showStats" class="statistics">Show Statistics</a></li>
          <? endif ?>
        </ul>
      </div>
      <div id="sub-tabs" class="span-24">
        <ul>
          <? if( $this->project->published() ): ?>
            <li <?= ($page== "entries")? 'class="current"' : '' ?>><a href="<?= site_url('designtourney/project/'.url_title($project->name).'/entries/'.$project->id) ?>">Entries</a></li>
          <? endif ?>
          <li <?= ($page== "brief")? 'class="current"' : '' ?>><a href="<?= site_url('designtourney/project/'.url_title($project->name).'/brief/'.$project->id) ?>">Design Brief</a></li>
          <? if( $this->auth_user->owns($project) ): ?>
            <li <?= ($page == "rating")? 'class="current"' : '' ?>>
              <? if( $project->published() and !$project->ended() ): ?>
                <a href="<?= site_url('designtourney/entries/rate/'.$project->id) ?>">Rate Entries</a>
              <? elseif( $project->published() and !$project->winnersSelected() and !$project->status('Complete') ): ?>
                <a href="<?= site_url('designtourney/entries/rate/'.$project->id) ?>">Wrap Up</a>
              <? endif ?>
            </li>
            <? if( $project->published() and !$project->status('Wrap Up') and !$project->status('Complete') ): ?>
              <li <?= ($page == 'addons')? 'class="current"' : '' ?>>
                <a href="<?= site_url('designtourney/projects/add-ons/'.$project->id) ?>">Add-Ons</a>
              </li>
            <? endif ?>
          <? elseif( $project->published() and !$this->auth_user->owns($project) and !$project->ended() ): ?>
            <li <?= ($page == "add")? 'class="current"' : '' ?>>
              <a href="<?= site_url('designtourney/entries/add/'.$project->id) ?>">Submit Entry</a>
            </li>
          <? endif ?>
          <? if( $project->ended() and ( $this->auth_user->owns($project) and $project->winnersSelected() or $this->auth_user->wins($project) ) ): ?>
            <li <?= ($page== "wrapup")? 'class="current"' : '' ?>>
              <a href="<?= site_url('designtourney/projects/wrap-up/'.$project->id) ?>">Wrap Up</a>
            </li>
          <? endif ?>
        </ul>
      </div>
    </div>
  </div>
  <div class="container">
    <? $winning_entry = $project->winners(1)->entry() ?>
    <? if ( $project->winnersSelected() and !$this->auth_user->owns($project) and $this->auth_user->id !== $winning_entry->designer()->id ): ?>
      <? if( $mktBanner ): ?>
        <div class="span-24 append-bottom">
          <? $name = strtolower($project->projectType()->_html->name) ?>
          <h1 class="prepend-top append-bottom align-center" id="question">
            <? if( $page == 'entries' ): ?>
              Are you looking for the World's BEST <?= $name ?> designers?
            <? elseif( $page == 'brief' ): ?>
              Are you using the World's BEST <?= $project->projectType()->_html->name ?> Design Process?
            <? endif ?>
          </h1>
          <div class="span-8" id="win-frame">
            <img src="<?= site_url('application/images/contest-winner-ribbon.png') ?>" id="win-ribbon" alt="<?= $project->projectType()->_html->name ?> Design Contest winner" />
            <img src="<?= get_link($this->config->item('container_bucket'), $project->bucket().'/'.$winning_entry->name()) ?>" class="span-8" id="winning-entry" alt="New <?= $name ?> by <?= $winning_entry->designer()->_html->user_name ?> for <?= $project->owner()->_html->user_name ?>" />
            <div class="span-8 align-right append-bottom">
              Winning <?= $name ?> design by <a href="<?= site_url('freelancer-profile/'.$winning_entry->designer()->_html->user_name) ?>" class="bold"><?= $winning_entry->designer()->_html->user_name ?></a>
            </div>
            <img src="<?= site_url('application/images/100percent-satisfaction-guarantee-ribbon.png') ?>" alt="100% satisfaction guaranteed in HiretheWorld's <?= $project->projectType()->_html->name ?> Design Contests" />
          </div>
          <div class="span-15 prepend-1 last">
            <div class="append-bottom" id="stats">
              <?= $project->owner()->_html->user_name ?> ran a successful contest for only <span>$<?= $project->combinedPrizeAmounts() ?></span>
              and received <span><?= $project->numberOfEntries() ?> custom <?= $name ?> designs</span> from <span><?= $project->designersCount() ?> designers</span>
              in <span><?= $project->length ?> days</span>!
            </div>
            <div class="append-bottom" id="blurp">
              You, too, can get your <b>perfect <?= $name ?></b>! Set a budget, tell us what you want, and relax as you
              <? if( $page == 'entries' ): ?>
                watch <b>hundreds of <?= $name ?> design concepts</b> roll in.
              <? else: ?>
                <a href="<?= site_url('designtourney/project/'.url_title($project->name).'/entries/'.$project->id) ?>">watch <b>hundreds of <?= $name ?> design concepts</b> roll in</a>.
              <? endif ?>
              Entries arrive within hours, and our <b>money-back guarantee</b> ensures there is no risk.
            </div>
            <div class="align-center">
              <a href="<?= site_url('designtourney/projects/new') ?>" class="action large">Get Your Perfect <?= $project->projectType()->_html->name ?> Now</a>
              <br/>
              <? if( ($name == 'stationery') or (substr($name,-1,1) == 's') ): ?>
                <? $name_plural = $name; ?>
              <? else: ?>
                <? $name_plural = $name.'s'; ?>
              <? endif ?>
              <? if( $name == 'package graphics' ): ?>
                <a href="<?= site_url('packaging-design') ?>">see more <?= $name_plural ?> designed for happy customers</a>
              <? elseif( $name == 'web page'): ?>
                <a href="<?= site_url('website-design') ?>">see more <?= $name_plural ?> designed for happy customers</a>
              <? elseif( $name == 'button &amp; icon'): ?>
                <a href="<?= site_url('icons-buttons-design') ?>">see more <?= $name_plural ?> designed for happy customers</a>
              <? elseif( $name != 'banner ad' || $name != 'clothing' || $name != 'twitter background'): ?>
                <a href="<?= site_url(url_title($name . "-design")) ?>">see more <?= $name_plural ?> designed for happy customers</a>
              <? else: ?>
                <a href="<?= site_url('graphic-design') ?>">see more <?= $name_plural ?> designed for happy customers</a>
              <? endif ?>
            </div>
          </div>
        </div>
        <hr/>
      <? endif ?>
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

    <? endif ?>
    <div id="statsContainer"></div>
  </div>

  <? // SUBNAVIGATION ?>
  <ul id="tabs" class="buttons dark-grey">
    <li class="first <?= ($filter_tab == 'active') ? 'current' : '' ?>">
      <a href="<?= site_url('freelance/jobs/mine/active') ?>" title="My Jobs In Progress">
        My Jobs<? $cnt = $this->auth_user->numberOfJobs('active', true); if ($cnt>0) echo ' ('.$cnt.')'; ?>
      </a>
    </li>
    <li class="<?= ($filter_tab == 'draft') ? 'current' : '' ?>">
      <a href="<?= site_url('freelance/jobs/mine/draft') ?>" title="Draft Job Postings">
        Drafts<? $cnt = $this->auth_user->numberOfJobs('draft', true); if ($cnt>0) echo ' ('.$cnt.')'; ?>
      </a>
    </li>
    <li class="last <?= ($filter_tab == 'archive') ? 'current' : '' ?>">
      <a href="<?= site_url('freelance/jobs/mine/archive') ?>" title="Archive">
        Archive<? $cnt = $this->auth_user->numberOfJobs('archive', true); if ($cnt>0) echo ' ('.$cnt.')'; ?>
      </a>
    </li>
 </ul>      

  <a class="action-tab" href="<?= site_url('freelance/jobs/create/') ?>" title="Post a Job">Post a Job</a>
</div>
