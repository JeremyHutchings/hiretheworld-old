<? $this->jsData["skills"] = array() ?>
<? // TOP SECTION ?>
<? $this->load->view("users/profile-provider-info-view"); ?>

<? // LEFT SECTION ?>
<div class="span-7 container last">

  <? if ( $user->id == $this->auth_user->id): ?>
    <? $completeness = $this->auth_user->profileCompleteness() ?>
    <input id="completeness" type="hidden" value="<?= $completeness ?>" />
    
    <? if ( round($completeness*100,0) < 100 ): ?>
      <div id="profile-completion-note" class="span-6 container word-wrap note append-bottom">
        <strong class="left header-lg" id="progressLabel">
          Profile Completeness:&nbsp;<?= round($completeness*100,0) ?>%&nbsp;</strong>
        <div class="span-6 progress"><div class="progressFill hide"></div></div>
        <div class="span-6 small prepend-top">To ensure a higher chance of getting an interview, complete the following:</div>
        <div id="profile-completion-checklist" class="span-6">
          <? // this list has a specific order defined in Feature #1073, and only 3 show at a time ?>
          <ul>
            <? if ( !$user->profileSectionComplete('categories') ): ?>
            <li class="add-portfolio-item"><a href="#" id="add-category-in-profile-completeness">Add 1 job category</a></li>
            <? endif; ?>
            <? if ( !$user->profileSectionComplete('skills') ): ?>
            <li class="add-portfolio-item"><a href="#" id="add-skill-in-profile-completeness">Add <?= 3 - count($user->skills()) ?> skill<? if(3 - count($user->skills()) != 1): ?>s<? endif ?></a></li>
            <? endif; ?>
            <? if ( !$user->profileSectionComplete('employment') ): ?>
            <li class="add-portfolio-item"><a href="#" id="add-employment-in-profile-completeness">Add <?= 2 - count($user->employments()) ?> employment histor<? if(2 - count($user->employments()) != 1): ?>ies<? else: ?>y<? endif ?></a></li>
            <? endif; ?>
            <? if ( !$user->profileSectionComplete('education') ): ?>
            <li class="add-portfolio-item"><a href="#" id="add-education-in-profile-completeness">Add 1 education history</a></li>
            <? endif; ?>
            <? if ( !$user->profileSectionComplete('availability') ): ?>
            <li class="add-portfolio-item"><a href="#" id="add-availability-in-profile-completeness">Add your availability</a></li>
            <? endif; ?>
            <? if ( !$user->profileSectionComplete('title') ): ?>
            <li class="add-portfolio-item"><a href="#" id="add-title-in-profile-completeness">Add your position title</a></li>
            <? endif; ?>
            <? if ( !$user->profileSectionComplete('role') ): ?>
            <li class="add-portfolio-item"><a href="#" id="add-role-in-profile-completeness">Add your primary role</a></li>
            <? endif; ?>
            <? if ( !$user->profileSectionComplete('about') ): ?>
            <li class="add-portfolio-item"><a href="#" id="add-about-in-profile-completeness">Add a description of yourself</a></li>
            <? endif; ?>
            <? if ( !$user->profileSectionComplete('hourlyRate') ): ?>
            <li class="add-portfolio-item"><a href="#" id="add-hourlyRate-in-profile-completeness">Add your preferred hourly rate</a></li>
            <? endif; ?>
            <? if ( !$user->profileSectionComplete('english') ): ?>
            <li class="add-portfolio-item"><a href="#" id="add-english-in-profile-completeness">Add your English proficiency</a></li>
            <? endif; ?>
            <? if ( !$user->profileSectionComplete('portfolio') ): ?>
            <li class="add-portfolio-item"><a href="<?= HTW.'freelancer-profile/'.$this->auth_user->_html->user_name.'/portfolio#add-portfolio-item' ?>">Add <?= 3 - count($user->portfolio()) ?> portfolio item<? if(3 - count($user->portfolio()) != 1): ?>s<? endif ?></a></li>
            <? endif; ?>
          </ul>
        </div>
      </div>
    <? endif ?>
  <? endif ?>
  
  <? // Invitation Display ?>  
  <? if ($this->auth_user->numberOfJobs('open') > 0  and $user->id != $this->auth_user->id): ?>
    <?
      // manually create the dropdown list here because we want to exclude users who have withdrawn
      $filteredJobs = array();
      foreach ($openJobs as $k => $v)
      {
        if ( !isset($openRestrictedJobs[$k]) )
        {
          $filteredJobs[$k] = $v;
        }
        elseif ( !in_array($user->id, $openRestrictedJobs[$k]) )
        {
          $filteredJobs[$k] = $v;
        }
      }
    ?>
    <? if ( (count($filteredJobs) > 1) and ($this->auth_user->id != $user->id) ): ?>
      <div class="invited-message-box hide">
        <a id="invited-x-text" class="invited-x" href="#">X</a>
      </div>
      <div id="invite-box" class="invite-box-class span-6 last note append-bottom">
        <div class="invite-button span-6 last">
          <a href="#" class="invitation action large" title="Invite Contractor">Invite to Apply</a>
          Invite <?= $user->_html->displayName() ?> to apply to your active job posting(s)
        </div>
        <div class="span-6 last invitation-details hide">
          <div class="span-6 last header-xlg">
            Invite contractor to work
          </div>
          <div class="span-6 last invite-box">
            <div class="span-6 last prepend-top">
              <div class="span-6 header-sm">
                <?= form_label('Job Opening:') ?>
              </div>
              <div class="span-6 last">
                <form>
                  <?= form_dropdown('job_id',$filteredJobs,'','class="required job_id span-6"') ?>
                  <?= form_hidden('candidate_id',$user->id) ?>
                </form>
              </div>
            </div>
            <div class="span-6 last prepend-top">
              <div class="span-6">
                <div class="header-sm">
                  <?= form_label('Message (Optional)','invite_msg') ?>
                </div>
                <div class="charRemaining">
                  (<span class="count">500</span> characters remaining)
                </div>
              </div>
              <div class="span-6 last">
                <form class="invMsgForm">
                  <?= form_textarea( 'invite_msg', '', 'class="invTxt" maxlength="500" style="resize: none"' ) ?>
                </form>
              </div>
            </div>
            <div class="span-7 last prepend-top">
              <div class="span-3">
                <a href="#" class="action send-invitation append-bottom">Invite</a>
              </div>
              <div class="span-3 last">
                <a href="#" class="action cancel-invitation">Cancel</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    <? endif ?>
  <? endif ?>
  
  <? // Relationship Display ?>
  <? if ($user->hasRelationship('provider')):?>  
    <? $relationship = $user->relationship('provider'); ?>
    <div class="span-7 left-profile">
      <div class="relationship span-6 last append-bottom">
        <div class="provider-relationship-header provider-relationship-vertical">Your relationship with <?= $user->_html->displayName() ?>:</div>
        <div class="provider-relationship-content provider-relationship-vertical">
          <div class="provider-relationship-counter"><?= count( $relationship['previously_contracted'] ) ?></div>
          <img class="provider-relationship-arrow" src="<?= site_url('application/images/arrow-black-right.png') ?>" />
          Previously Contracted
          <? if (count( $relationship['previously_contracted'] )>0): ?>
            <div class="provider-content-tooltip">
              <ul class="provider-content-list container provider-tooltip-vertical">
                <? for ($i=0; $i < min(5, sizeof($relationship['previously_contracted'])); $i++): ?>
                  <li>
                  <a href="<?= site_url('freelance/assignments/view/'.$relationship['previously_contracted'][$i]->assignment_id) ?>">
                    <? if ( strlen(_htmltransform($relationship['previously_contracted'][$i]->title)) > 13 ): ?>
                      <?= substr(_htmltransform($relationship['previously_contracted'][$i]->title) , 0, 13)."..." ?>
                    <? else: ?>
                      <?= _htmltransform($relationship['previously_contracted'][$i]->title); ?>
                    <? endif ?>
                  </a>
                  </li>
                <? endfor ?>
              </ul>
            </div>
          <? endif ?>
        </div>
        <div class="provider-relationship-content provider-relationship-vertical">
          <div class="provider-relationship-counter"><?= count( $relationship['currently_contracted'] ) ?></div>
          <img class="provider-relationship-arrow" src="<?= site_url('application/images/arrow-black-right.png') ?>" />
          Currently Contracted
          <? if (count( $relationship['currently_contracted'] )>0): ?>
            <div class="provider-content-tooltip">
              <ul class="provider-content-list container provider-tooltip-vertical">
                <? for ($i=0; $i < min(5, sizeof($relationship['currently_contracted'])); $i++): ?>
                  <li>
                  <a href="<?= site_url('freelance/assignments/view/'.$relationship['currently_contracted'][$i]->assignment_id) ?>">
                    <? if ( strlen(_htmltransform($relationship['currently_contracted'][$i]->title)) > 13 ): ?>
                      <?= substr(_htmltransform($relationship['currently_contracted'][$i]->title) , 0, 13)."..." ?>
                    <? else: ?>
                      <?= _htmltransform($relationship['currently_contracted'][$i]->title); ?>
                    <? endif ?>
                  </a>
                  </li>
                <? endfor ?>
              </ul>
            </div>
          <? endif ?>
        </div>
        <div class="provider-relationship-content provider-relationship-vertical">
          <div class="provider-relationship-counter"><?= count( $relationship['invited'] ) ?></div>
          <img class="provider-relationship-arrow" src="<?= site_url('application/images/arrow-black-right.png') ?>" />
          Invited
          <? if (count( $relationship['invited'] )>0): ?>
            <div class="provider-content-tooltip">
              <ul class="provider-content-list container provider-tooltip-vertical">
                <? for ($i=0; $i < min(5, sizeof($relationship['invited'])); $i++): ?>
                  <li>
                  <a href="<?= site_url('freelance/jobs/view/'.$relationship['invited'][$i]->job_id).'/invited/' ?>">
                    <? if ( strlen(_htmltransform($relationship['invited'][$i]->title)) > 13 ): ?>
                      <?= substr(_htmltransform($relationship['invited'][$i]->title) , 0, 13)."..." ?>
                    <? else: ?>
                      <?= _htmltransform($relationship['invited'][$i]->title); ?>
                    <? endif ?>
                  </a>
                  </li>
                <? endfor ?>
              </ul>
            </div>
          <? endif ?>
        </div>
      </div>
    </div>
  <? endif ?>
  
  <? // Feedback and Portfolio Display ?>
  
  <div id="profileLeft" class="span-7 container last">
    <? $this->feedback = $user->feedbackFull('provider'); ?>
    <? $this->load->view("users/profile-provider-ratings"); ?>
    <? if ( ($this->auth_user->id == $user->id) or ( count($portfolioObject->all($user)) > 0 ) ): ?>
    <div id="featuredPortfolioItem" class="span-7 append-bottom">
      <div class="span-7 header-lg last"><strong>Featured Portfolio Item</strong></div>
      <div class="span-7 last">
        <a href="<?= HTW.'freelancer-profile/'.$user->_html->user_name.'/portfolio' ?>">
        <? $image = $portfolioObject->featured($user); ?>
        <? if(!$image): ?>
        <div class="portfolioPlaceholder"></div>
        <? else: ?>
        <img src="<?= get_link($this->config->item('container_bucket'),portfolio::$_FILE_BUCKET.'/'.$image) ?>"  class="portfolioFeatured" />
        <? endif ?>
      </div>
      <div class="span-7 last">
        <b>View entire Portfolio</b></a>
      </div>
    </div>
    <? endif ?>
  <? // ACTIVITY SUMMARY ?>
    <div id="activitySummary" class="span-7 append-bottom prepend-top">
      <div class="span-4 last">Member Since</div>
      <div class="span-3 last">&nbsp;<?= dateShort($user->registration_date) ?></div>    
      <div class="span-4 last">Last Worked</div>
      <div class="span-3 last">&nbsp;<?= dateShort($user->last_active) ?></div>    
      <div class="span-4 last">Contest Participated In</div>
      <div class="span-3 last">&nbsp;<?= $dt_user->numberOfTourneysParticipated() ?></div>    
      <div class="span-4 last">Contests Won</div>
      <div class="span-3 last">&nbsp;<?= $dt_user->numberOfTourneysWon() ?></div>    
      <div class="span-4 last">Completed Assignments</div>
      <div class="span-3 last">&nbsp;<?= $fr_user->numberOfAssignments('completed') ?></div>    
      <div class="span-4 last">Active Assignments</div>
      <div class="span-3 last">&nbsp;<?= $fr_user->numberOfAssignments('in progress') ?></div>    
      <div class="span-4 last">Total Earned</div>
      <div class="span-3 last">&nbsp;<?= money($user->totalEarned()) ?></div>    
      <div class="span-4 last">Hours Paid</div>
      <div class="span-3 last">&nbsp;<?= format_number($fr_user->hours(),2) ?></div>    
    </div>
  </div>
</div>
<? // RIGHT SECTION ?>
<div id="profileRight" class="span-17 last">
<? // FREELANCERS ONLY ?>
  <div id="categoriesEdit" class="hide portalBlock span-17"></div>
  <? // AREAS OF EXPERTISE (JOB CATEGORIES) ?>
  <div id="categoriesView" class="portalBlock span-17">
    <div class="portalHeader span-17 last">
      <h3>Job Categories</h3>
      <? if( $edit ): ?>
      <div class="profileEdit span-3 last">
        <a href="#" class="action" id="edit-categories">
          <img src="<?= HTW.'application/images/icon/CTA-edit-icon.png' ?>" />&nbsp;edit
        </a>
      </div>
      <? endif; ?>
    </div>
    <div class="portalContent span-17">
    <? $br = ""; ?>
    <? foreach($user->categories() as $category): $category = $categoryObject->load($category) ?>
      <?= $br ?>
      <div class="span-5 append-bottom last"><strong><?= $category->_html->name ?></strong></div>
      <div class="span-12 append-bottom last"><?= commaDelimit($user->subcategories($category),'name') ?></div>
      <? $br = '<hr class="span-16" />'; ?>
    <? endforeach ?> 
    </div>
  </div>

  <? // SKILLS ?>
  <div id="skillsView" class="portalBlock span-17">
  <? if( $edit ): ?>
    <div id="skillsEditView" class="portalHeader span-17">
      <h3>Skills</h3>
      <div class="profileAdd span-3 last">
        <a href="#" class="action" id="add-skill">
          <img src="<?= HTW.'application/images/icon/CTA-add-icon.png' ?>" />&nbsp;add
        </a>
      </div>
    </div>
    <div id="skillsEditHeader" class="portalHeaderEdit span-17 hide">
      <h3>Add a New Skill</h3>
      <div class="profileCancel span-3 last">
        <a href="#" class="action" id="cancel-skills">Cancel</a>
      </div>
      <div class="submit profileSave span-3 last">
        <a class="btn-submit-skills action" href="#">Save</a>
      </div>
    </div>
    <div class="portalContent span-17">
      <div id="skillsAdd" class="hide rowNew span-16 last"></div>
      <div id="skillsSubheader" class="subheader span-16">
        <div class="span-3"><strong>Skill</strong></div>
        <div class="span-2"><strong>Level</strong></div>
        <div class="span-2"><strong >Exp. (Years)</strong></div>
        <div class="span-2"><strong>Last Used</strong></div>
        <div class="span-5 last"><strong>Description</strong></div>
        <hr class="span-16" />
      </div>
    <? foreach($user->skills() as $skill): $skill = $skillObject->load($skill); ?>
      <? $key = "skill_".$skill->id;
         $this->jsData["skills"][$key] = array(
            "id"            => $skill->id,
            "editButton"    => "#btnedit_$key",
            "deleteButton"  => "#btndel_$key",
            "viewDiv"       => "#view_$key",
            "editDiv"       => "#edit_$key"
          );
      ?>
      <div id="<?= "view_$key" ?>" class="span-17 last rowNormal">
        <div class="span-3 append-bottom"><?= $skill->_html->name ?></div>
        <div class="span-2 append-bottom"><?= skill::$_LEVELS[$skill->level] ?></div>
        <div class="span-2 append-bottom"><?= $skill->experience ?></div>
        <div class="span-2 append-bottom"><?= ($skill->last_used)?$skill->last_used:'&nbsp;' ?></div>
        <div class="span-5 append-bottom"><?= ($skill->_html->description)?$skill->_html->description:'&nbsp;' ?></div>
        <div class="profileActions hide">
          <a href="#" class="action" id="<?= "btnedit_$key" ?>">
            <img src="<?= HTW.'application/images/icon/CTA-edit-icon.png' ?>" />
          </a>
          <a href="#" class="action" id="<?= "btndel_$key" ?>">
            <img src="<?= HTW.'application/images/icon/CTA-delete-icon.png' ?>" />
          </a>
        </div>
      </div>
      <div id="<?= "edit_$key" ?>" class="hide rowEdit span-16 last"></div>
      <? endforeach ?>
    </div>
  <? else: ?>
    <div class="portalHeader span-17">
      <h3>Skills</h3>
    </div>
    <div class="portalContent">
      <div id="skillsSubheader" class="subheader span-17">
        <div class="span-3 "><strong>Skill</strong></div>
        <div class="span-2"><strong>Level</strong></div>
        <div class="span-2"><strong>Experience</strong></div>
        <div class="span-2"><strong>Last Used</strong></div>
        <div class="span-7 last"><strong>Description</strong></div>
        <hr class="span-16" />
      </div>
    <? $br = "append-bottom"; ?>
    <? foreach($user->skills() as $skill): $skill = $skillObject->load($skill) ?>
      <div class="container span-16 last">
        <div class="span-3 <?= $br ?>"><?= $skill->_html->name ?></div>
        <div class="span-2 <?= $br ?>"><?= skill::$_LEVELS[$skill->level] ?></div>
        <div class="span-2 <?= $br ?>"><?= $skill->experience ?></div>
        <div class="span-2 <?= $br ?>"><?= ($skill->last_used)?$skill->last_used:'&nbsp;' ?></div>
        <div class="span-7 last <?= $br ?>"><?= ($skill->_html->description)?$skill->_html->description:'&nbsp;' ?></div>
      </div>
      <? $br = "append-bottom"; ?>
    <? endforeach ?>
    </div>
  <? endif ?>
  </div>

  <? // EMPLOYMENT HISTORY ?>
  <div id="employmentView" class="portalBlock span-17">
  <? if( $edit ): ?>
    <div id="employmentEditView" class="portalHeader span-17">
      <h3>Employment History</h3>
      <div class="profileAdd span-3 last">
        <a href="#" class="action" id="add-employment">
          <img src="<?= HTW.'application/images/icon/CTA-add-icon.png' ?>" />&nbsp;add
        </a>
      </div>
    </div>
    <div id="employmentEditHeader" class="portalHeaderEdit span-17 hide">
      <h3>Add a New Employment Record</h3>
      <div class="profileCancel span-3 last">
        <a href="#" class="action" id="cancel-employment">Cancel</a>
      </div>
      <div class="submit profileSave span-3 last">
        <a class="btn-submit-employment action" href="#">Save</a>
      </div>
    </div>
    <div class="portalContent span-17">
      <div id="employmentAdd" class="hide rowNew span-16 last"></div>
      <? $br = ""; ?>
      <? foreach($fr_user->employments() as $employment): $employment = $employmentObject->load($employment) ?>
        <? $key = "employment_".$employment->id;
           $this->jsData["employment"][$key] = array(
              "id"            => $employment->id,
              "editButton"    => "#btnedit_$key",
              "deleteButton"  => "#btndel_$key",
              "viewDiv"       => "#view_$key",
              "editDiv"       => "#edit_$key"
            );
        ?>
        <?= $br ?>
        <div id="<?= "view_$key" ?>" class="span-16 last rowNormal">
          <div class="span-11"><strong><?= $employment->_html->company ?></strong></div>
          <div class="span-5 align-right last">
              <?= dateShort($employment->start_date) ?>
              &nbsp;-&nbsp;
              <?= ($employment->end_date)?dateShort($employment->end_date):'Present' ?>
          </div>
          <div class="span-16 last"><?= $employment->_html->position ?></div>
          <div class="span-14 last prepend-top"><?= nl2br($employment->_html->description) ?></div>
          <div class="profileActions hide">
            <a href="#" class="action" id="<?= "btnedit_$key" ?>">
              <img src="<?= HTW.'application/images/icon/CTA-edit-icon.png' ?>" />
            </a>
            <a href="#" class="action" id="<?= "btndel_$key" ?>">
              <img src="<?= HTW.'application/images/icon/CTA-delete-icon.png' ?>" />
            </a>
          </div>
        </div>
        <div id="<?= "edit_$key" ?>" class="hide rowEdit span-16 last"></div>
        <? $br = '<hr class="span-16"/>'; ?>
     <? endforeach ?>
    </div>
  <? else: ?>
    <div id="employmentEditView" class="portalHeader span-17">
      <h3>Employment History</h3>
    </div>
    <div class="portalContent span-17">
      <? $br = ""; ?>
      <? foreach($fr_user->employments() as $employment): $employment = $employmentObject->load($employment) ?>
        <?= $br ?>
        <div class="span-16 last rowNormal">
          <div class="span-11"><strong><?= $employment->_html->company ?></strong></div>
          <div class="span-5 align-right last">
              <?= dateShort($employment->start_date) ?>
              &nbsp;-&nbsp;
              <?= ($employment->end_date)?dateShort($employment->end_date):'Present' ?>
          </div>
          <div class="span-16 last"><?= $employment->_html->position ?></div>
          <div class="span-14 last prepend-top"><?= nl2br($employment->_html->description) ?></div>
        </div>
        <? $br = '<hr class="span-16"/>'; ?>
     <? endforeach ?>
    </div>
  <? endif ?>
  </div>

  <? // EDUCATION ?>
  <div id="educationView" class="portalBlock span-17">
    <? if( $edit ): ?>
    <div id="educationEditView" class="portalHeader span-17">
      <h3>Education</h3>
      <div class="profileAdd span-3 last">
        <a href="#" class="action" id="add-education">
          <img src="<?= HTW.'application/images/icon/CTA-add-icon.png' ?>" />&nbsp;add
        </a>
      </div>
    </div>
    <div id="educationEditHeader" class="portalHeaderEdit span-17 hide">
      <h3>Add a New Education Record</h3>
      <div class="profileCancel span-3 last">
        <a href="#" class="action" id="cancel-education">Cancel</a>
      </div>
      <div class="submit profileSave span-3 last">
        <a class="btn-submit-education action" href="#">Save</a>
      </div>
    </div>
    <div class="portalContent span-17">
      <div id="educationAdd" class="hide rowNew span-16 last"></div>
      <? $br = ""; ?>
      <? foreach($fr_user->education() as $education): $education = $educationObject->load($education) ?>
        <? $key = "education_".$education->id;
           $this->jsData["education"][$key] = array(
              "id"            => $education->id,
              "editButton"    => "#btnedit_$key",
              "deleteButton"  => "#btndel_$key",
              "viewDiv"       => "#view_$key",
              "editDiv"       => "#edit_$key"
            );
        ?>
        <?= $br ?>
        <div id="<?= "view_$key" ?>" class="span-16 last rowNormal">
          <div class="span-11"><strong><?= $education->_html->school ?></strong></div>
          <div class="span-5 align-right last">
              <?= dateShort($education->start_date) ?>
              &nbsp;-&nbsp;
              <?= ($education->end_date)?dateShort($education->end_date):'Present' ?>
          </div>
          <div class="span-16 last"><?= $education->_html->area_of_study ?>,&nbsp;<?= $education->_html->degree ?></div>
          <div class="span-14 last prepend-top"><?= nl2br($education->_html->description) ?></div>
          <div class="profileActions hide">
            <a href="#" class="action" id="<?= "btnedit_$key" ?>">
              <img src="<?= HTW.'application/images/icon/CTA-edit-icon.png' ?>" />
            </a>
            <a href="#" class="action" id="<?= "btndel_$key" ?>">
              <img src="<?= HTW.'application/images/icon/CTA-delete-icon.png' ?>" />
            </a>
          </div>
        </div>
        <div id="<?= "edit_$key" ?>" class="hide rowEdit span-16 last"></div>
        <? $br = '<hr class="span-16"/>'; ?>
     <? endforeach ?>
    </div>
    <? else: ?>
    <div id="educationEditView" class="portalHeader span-17">
      <h3>Education</h3>
    </div>
    <div class="portalContent span-17">
      <? $br = ""; ?>
      <? foreach($fr_user->education() as $education): $education = $educationObject->load($education) ?>
        <?= $br ?>
        <div class="span-16 last rowNormal">
          <div class="span-11"><strong><?= $education->_html->school ?></strong></div>
          <div class="span-5 align-right last">
              <?= dateShort($education->start_date) ?>
              &nbsp;-&nbsp;
              <?= ($education->end_date)?dateShort($education->end_date):'Present' ?>
          </div>
          <div class="span-16 last"><?= $education->_html->area_of_study ?>,&nbsp;<?= $education->_html->degree ?></div>
          <div class="span-14 last prepend-top"><?= nl2br($education->_html->description) ?></div>
        </div>
        <? $br = '<hr class="span-16"/>'; ?>
     <? endforeach ?>
    </div>
    <? endif ?>
  </div>
  
<? //endif ?>
<? // END - FREELANCERS ONLY ?>
</div>
