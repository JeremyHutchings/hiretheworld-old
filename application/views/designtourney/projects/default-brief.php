<div id="brief" class="row">
  <div id="button-controls" class="span-full">
    <div class="row">
      <? if( $this->project->published() && !$project->refunded ): ?>
        <? // CONTEST OWNER ?>
        <? if( $this->auth_user->owns($project) ): ?>
          <? if( $project->ended() ): ?>
            <div id="wrap-button" class="span">
              <? if( $this->project->winnersSelected() ): ?>
                <? if( $page != 'wrapup' ): ?>
                  <div id="wrap-button">
                    <a class="btn btn-primary <?= ($page == 'wrapup') ? 'current' : '' ?>" href="<?= site_url('designtourney/projects/wrap-up/'.$project->id) ?>">Complete Wrap Up</a>
                  </div>
                <? endif ?>
              <? endif ?>
            </div>
          <? endif ?>
          <? if ($project->winnersSelected() && $this->auth_user->hasAdmin() && isset($entry) && $entry->isWinner()): ?>
            <div id="security-button" class="span">
              <a class="btn" href="<?= site_url('designtourney/entries/securityReport/' . $entry->id) ?>">Security Report</a>
            </div>
          <? elseif( !$project->winnersSelected() ): ?>
            <? if ($this->auth_user->hasAdmin()): ?>
              <div id="extend-button">
                <a class="btn" href="<?= site_url('designtourney/projects/extend/' . $project->id) ?>">Extend Contest</a>
              </div>
            <? endif ?>
          <? endif ?>
        <? else: ?>
          <? // CONTEST WINNER ?>
          <? if( $project->ended() and $this->auth_user->mustCompleteWrapUp($project) ): ?>
            <? if( $page != 'wrapup' ): ?>
              <div id="wrap-button" class="span">
                <a class="btn btn-primary <?= ($page == 'wrapup') ? 'current' : '' ?>" href="<?= site_url('designtourney/projects/wrap-up/'.$project->id) ?>">Complete Wrap Up</a>
              </div>
            <? endif ?>
          <? elseif( !$project->ended() && isset($page) && $page != 'add' && $page != 'entries' ): ?>
            <div id="entry-button" class="span">
             <a href=<?= site_url('designtourney/entries/add/'.$project->id) ?> class="btn btn-success <?= ($page == 'add') ? 'current no-click' : '' ?>">Submit an Entry</a>
            </div>
            <? if ($this->auth_user->exists() && ($this->auth_user->ninja_ban)): ?>
              <?= form_hidden('force-ajax-comments', 1) ?>
              <?= form_hidden('no-broadcast-comments', 1) ?>
            <? endif ?>
          <? endif ?>
          <? if ($project->winnersSelected() && $this->auth_user->hasAdmin() && isset($entry) && $entry->isWinner()): ?>
            <div id="security-button" class="span">
              <a class="action" href="<?= site_url('designtourney/entries/securityReport/' . $entry->id) ?>">Security Report</a>
            </div>
          <? endif ?>
          <? if( !$this->auth_user->loggedIn() && !$project->ended() ): ?>
            <!-- START A CONTEST BUTTON -->
            <div id="contest-button" class="span">
              <a href="<?= site_url('start-a-design-contest/'.$project->projectType()->url_name) ?>" class="btn btn-primary">Start Your Own Contest</a>
            </div>
          <? endif ?>
        <? endif ?>
      <? endif ?>
    </div>
  </div>

  <div class="span-full hidden">
    <!-- LEFT SECTION -->
    <? if( $this->auth_user->owns($project) && !$project->ended() ): ?>
      <div class="row">
        <div class="span">
          <a class="btn btn-primary" href="<?= site_url('designtourney/projects/edit/'.$project->id) ?>" id="edit-brief">Edit Design Brief</a>
        </div>
      </div>
    <? endif ?>
    <div class="row">
      <div class="span3 left-section text-justify space-above">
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
      <div class="span7 right-section">
        <h3>Contest summary</h3>
        <p><?= $project->_html->public_description ?></p>
        <? $rightquestions = $project->briefQuestions(1); ?>
        <? foreach ($rightquestions as $question): ?>
        <? if ($project->getAnswer($question->id) != null): ?>
          <h3><? echo _htmltransform($question->brief_statement) ?></h3>
          <p><?= nl2br(auto_link($project->_html->getAnswer($question->id),'url',true)) ?></p>
        <? endif ?>
        <? endforeach ?>
        <? if ($project->project_type_id == '1' ): ?>
          <div>
            <h3>Styles we are interested in:</h3>
            <? foreach( $project->styles() as $style): ?>
              <div>
                <strong><?= _htmltransform($style->name) ?></strong>
              </div>
              <div>
                <?= $style->description ?>
                <img src="<?= site_url('application/images/projects/'.$style->image_name) ?>" alt="example of <?= $style->name ?>" />
              </div>
            <? endforeach ?>
          </div>
        <? endif ?>
        <? $sliderQuestions = $project->questions( false, 'slider' ); ?>
        <? if( count($sliderQuestions) > 0 ): ?>
          <div class="values">
            <h3> What values should our <?= strtolower( $project->projectType()->_html->name ) ?> communicate </h3>
            <? foreach( $sliderQuestions as $slider ): $label = explode ( ', ', $slider->question_text ); ?>
                <div class="row">
                  <div class="span1 slider-label"><?=$label[0]?></div>
                  <div class="span5">
                    <div id="<?='question_'.$slider->id?>" class="value-slider"></div>
                  </div>
                  <div class="span1 slider-label text-right"><?=$label[1]?></div>
                </div>
                <? $slider_val = $project->getAnswer($slider->id); if ($slider_val == ''): $slider_val = 50; endif; ?>
                <input type="hidden" name="<?='question_'.$slider->id?>" value="<?=$slider_val?>">
            <? endforeach ?>
          </div>
        <? endif ?>
      </div>
    </div>
  </div>
</div>
