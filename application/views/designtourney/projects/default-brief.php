<div id="brief" class="span-24 last append-bottom ">
  <!-- BRIEF BUTTON -->
  <ul id="tabs" class="buttons dark-grey light-grey expander">
    <li class="first last" id="brief-button">
      <a href="#">Show Brief</a>
    </li>
  </ul>

  <!-- OTHER TAB BUTTONS -->
  <ul id="tabs" class="buttons dark-grey light-grey">
    <? if( $this->auth_user->owns($project) && !$project->ended() && $page != 'designer' ): ?>
    <li class="first <?= ($page == 'view') ? 'current' : '' ?>">
      <a href="<?= createProjectURL($project) ?>" >View Entries</a>
    </li>
    <li class="last <?= ($page == 'rating') ? 'current' : '' ?>">
      <a href="<?= site_url('designtourney/entries/rate/'.$project->id) ?>">Rate Entries</a>
    </li>
    <? elseif( $page == 'designer' ): ?>
      <li class="first">
        <a href="<?= createProjectURL($project) ?>" >View All Entries</a>
      </li>
      <li class="last">
        <a href="<?= profileLink($user_id) ?>" >View Profile</a>
      </li>
    <? elseif( $page != 'view' ): ?>
      <li class="first last <?= ($page == 'view') ? 'current' : '' ?>">
        <a href="<?= createProjectURL($project) ?>" >View All Entries</a>
      </li>
    <? endif ?>
</ul>
  <!--
  <div id="brief-button" class="span-5 frame light-grey expander">
    <a href="#" class="action align-right current dark-grey">Show Brief</a>
  </div> -->
  <div id="button-controls">
  <? if( $this->project->published() && !$project->refunded ): ?>
    <? // CONTEST OWNER ?>
    <? if( $this->auth_user->owns($project) ): ?>
      <? if( $project->ended() ): ?>
        <div id="wrap-button" class="span-6">
          <? if( $this->project->winnersSelected() ): ?>
            <a class="action <?= ($page == 'wrapup') ? 'current' : '' ?>" href="<?= site_url('designtourney/projects/wrap-up/'.$project->id) ?>">Complete Wrap Up</a>
          <? else: ?>
            <a class="action <?= ($page == 'rating') ? 'current' : '' ?>" href="<?= site_url('designtourney/entries/rate/'.$project->id) ?>">Complete Wrap Up</a>
          <? endif ?>
        </div>
      <? endif ?>
      <? if ($project->winnersSelected() && $this->auth_user->hasAdmin() && isset($entry) && $entry->isWinner()): ?>
        <div id="security-button" class="span-6">
          <a class="action" href="<?= site_url('designtourney/entries/securityReport/' . $entry->id) ?>">Security Report</a>
        </div>
      <? elseif( !$project->winnersSelected() ): ?>
        <div id="upgrade-button" class="span-6">
          <a class="action <?= ($page == 'addons') ? 'current' : '' ?>" href="<?= site_url('designtourney/projects/add-ons/'.$project->id) ?>">Upgrades &amp; Add-ons</a>
        </div>

        <? if ($this->auth_user->hasAdmin()): ?>
          <div id="extend-button" class="span-5">
            <a class="action" href="<?= site_url('designtourney/projects/extend/' . $project->id) ?>">Extend Contest</a>
          </div>
        <? endif ?>

      <? endif ?>

    <? else: ?>
      <? // CONTEST WINNER ?>
      <? if( $project->ended() and $this->auth_user->mustCompleteWrapUp($project) ): ?>
        <div id="wrap-button" class="span-6">
          <a class="action <?= ($page == 'wrapup') ? 'current' : '' ?>" href="<?= site_url('designtourney/projects/wrap-up/'.$project->id) ?>">Complete Wrap Up</a>
        </div>
      <? elseif( !$project->ended() ): ?>
        <div id="entry-button" class="span-5">
         <a href=<?= site_url('designtourney/entries/add/'.$project->id) ?> class="action <?= ($page == 'add') ? 'current no-click' : '' ?>">Submit an Entry</a>
        </div>
      <? endif ?>
      <? if ($project->winnersSelected() && $this->auth_user->hasAdmin() && isset($entry) && $entry->isWinner()): ?>
        <div id="security-button" class="span-6">
          <a class="action" href="<?= site_url('designtourney/entries/securityReport/' . $entry->id) ?>">Security Report</a>
        </div>
      <? endif ?>
      <? if( !$this->auth_user->loggedIn() ): ?>
        <!-- START A CONTEST BUTTON -->
        <div id="contest-button" class="span-5">
          <a href="<?= site_url('start-a-design-contest/'.$project->projectType()->url_name) ?>" class="action">Start Your Own Contest</a>
        </div>
      <? endif ?>
    <? endif ?>
  <? endif ?>
  </div>

  <div class="span-24 frame light-grey clear expander-content hidden">
    <!-- LEFT SECTION -->
    <div class="span-6 last">
      <h3>Project Type</h3>
      <?
        if( strtolower( $project->projectType()->_html->name ) == 'web page' ) {
          $num_of_pages = $project->getAnswer( $project->question('number_of_pages')->id );
          $desc = str_replace( '1-5', $num_of_pages, $project->projectType()->_html->description );
        }
        else
          $desc = $project->projectType()->_html->description;
      ?>
      <p><?= $desc ?></p>
      <hr/>
      <? if( $project->projectType()->url_name == 'book-cover' ): ?>
        <h3>Book Title</h3>
      <? else: ?>
        <h3>Project Name</h3>
      <? endif ?>
      <p><?= $project->_html->organization_name ?></p>
      <? $leftquestions = $project->briefQuestions(0); ?>
      <? foreach( $leftquestions as $question ): ?>
        <? if( $project->getAnswer($question->id ) != null): ?>
          <hr/>
          <h3><? echo _htmltransform($question->brief_statement) ?></h3>
          <p><?= $project->_html->getAnswer($question->id) ?></p>
        <? endif?>
      <? endforeach?>
      <? if( count( $project->files() ) ): ?>
        <hr/>
        <h3>Files</h3>
        <ol>
          <? foreach( $project->files() as $file ): $file = $project->file->load( $file ) ?>
            <li>
              <a href="<?= $file->link() ?>" title="Download <?= $file->name ?>"><?= $file->name ?></a>
            </li>
          <? endforeach ?>
        </ol>
      <? endif ?>
      <? foreach ($project->industries() as $industry): ?>
        <? $industries[] = $industry->niche_name ?>
      <? endforeach ?>
      <? if( !empty($industries)): ?>
        <hr/>
        <h3>Industries</h3>
        <p><?=implode(', ', $industries) ?></p>
      <? endif ?>
    </div>
    <? // RIGHT SECTION ?>
    <div class="span-16 prepend-1 last">
      <h3>Contest summary</h3>
      <p><?= $project->_html->public_description ?></p>
      <? $rightquestions = $project->briefQuestions(1); ?>
      <? foreach ($rightquestions as $question): ?>
      <? if ($project->getAnswer($question->id) != null): ?>
      <div class="span-17 append-bottom">
        <h3><? echo _htmltransform($question->brief_statement) ?></h3>
        <p><?= nl2br(auto_link($project->_html->getAnswer($question->id),'url',true)) ?></p>
      </div>
      <? endif ?>
      <? endforeach ?>
      <? if ($project->project_type_id == '1' ): ?>
      <div class="span-17">
        <h3>Styles we are interested in:</h3>
        <? foreach( $project->styles() as $style): ?>
          <div class="span-17 last">
            <strong><?= _htmltransform($style->name) ?></strong>
          </div>
          <div class="span-17 last">
            <?= $style->description ?>
            <img src="<?= site_url('application/images/projects/'.$style->image_name) ?>" alt="example of <?= $style->name ?>" />
          </div>
        <? endforeach ?>
      </div>
      <? endif ?>
      <? $sliderQuestions = $project->questions( false, 'slider' ); ?>
      <? if( count($sliderQuestions) > 0 ): ?>
      <div class="span-16 values prepend-top append-bottom">
        <h3> What values should our <?= strtolower( $project->projectType()->_html->name ) ?> communicate </h3>
        <? foreach( $sliderQuestions as $slider ): $label = explode ( ', ', $slider->question_text ); ?>
            <div class="span-22 last prepend-top prepend-1">
              <div class="span-2 label"><?=$label[0]?></div>
              <div class="span-10">
                <div id="<?='question_'.$slider->id?>" class="value-slider"></div>
              </div>
              <div class="span-2 last label align-right"><?=$label[1]?></div>
            </div>
            <? $slider_val = $project->getAnswer($slider->id); if ($slider_val == ''): $slider_val = 50; endif; ?>
            <input type="hidden" name="<?='question_'.$slider->id?>" value="<?=$slider_val?>">
        <? endforeach ?>
      </div>
      <? endif ?>
    </div>
  </div>
</div>
