<div id="freelance-info">
  <div id="step-1">
    <h3>As a designer, you may want to take advantage of our daily digest emails which let you know about new jobs and projects.</h3>
    <div id="checkboxes" class="append-bottom last">
        <?= form_checkbox('projects','','checked','class="emailSelector" id="projects"') ?>
        <?= form_label('I want to hear about new projects!', 'projects') ?>
        <?= form_checkbox('contests','','checked','class="emailSelector" id="contests"') ?>
        <?= form_label('I want to hear about new contests!', 'contests') ?>
    </div>
    <h4 id="days-title">What day of the week would you like to recieve these emails?</h4>
    <div id="days-list" class="last append-bottom">
      <div id="sunday" class="day">Su</div>
      <div id="monday" class="day selected-button">Mo</div>
      <div id="tuesday" class="day">Tu</div>
      <div id="wednesday" class="day selected-button">We</div>
      <div id="thursday" class="day">Th</div>
      <div id="friday" class="day selected-button">Fr</div>
      <div id="saturday" class="day">Sa</div>
    </div>

    <div id="skills">
      <hr />
      <h3>What design skills do you have?</h3>
    <?
    foreach ($skills as $category => $skill_list):
      // Filter out 'Other' category
      if ($category != "Other Custom Project"):
      ?>
        <ul class="skilllists">
          <?
          foreach ($skill_list as $index => $skill):
            if ($index % $split_point == 0):
              if ((sizeof($skill_list) - $index) <= $split_point):
                if ((sizeof($skill_list) % $split_point) > 0):
                  $margin = (($split_point - (sizeof($skill_list) % $split_point)) * 40);
                else:
                  $margin = 0;
                endif;
                echo '<ul class="taglist span-5 last" style="margin-bottom:'.$margin.'px">';
              else:
                echo '<ul class="taglist span-5">';
              endif;
            endif;

            if ($index % $split_point == ($split_point - 1) || ($index == (sizeof($skill_list)-1))):
              echo '<li class="bottom-line">';
            else:
              echo '<li>';
            endif;

            $toecho = '<a class="taglink span-5" href="#">'
            .'<span class="skillname">'.$skill->name.'</span>'
            .'</a>'
            .'</li>';
            echo $toecho;

            if (($index % $split_point == ($split_point - 1)) || ($index == (sizeof($skill_list)-1))):
              echo '</ul>';
            endif;

          endforeach;
          ?>
        </ul>
      <?
      endif;
    endforeach;
    ?>
    </div>
    <div class="space">&nbsp;</div>
    <a href="#" id="next" class="action multi-click">Next</a>
  </div>
  <div id="step-2" class="hidden">
    <div id="expectations">
      <p>
        <a href="#" id="return-to-step-1">return to first step</a>
      </p>
      <h1>HiretheWorld's Community Expectations</h1>
      <p class="description">To keep our community fair and competitive, we need to ensure all of our
        members understand what is expected of them. Any members who are unable to
        respect these guidelines will face consequences ranging from a warning to an
        indefinite suspension. Please keep these guidelines in mind and help us make
        HiretheWorld an awesome place to work!</p>

      <div class="warng red">
        <p>Please note that you will not be able to apply to projects until you accept these terms.</p>
      </div>

      <div class="insidehr">
        <form id="expectations-form" action="<?= site_url("users/agreeToTerms/") ?>" method="post">
          <div class="heading grey">
            <? $this->load->helper('form'); ?>
            <?= form_checkbox(array('name'=>'cbox-1', 'id'=>'cbox-1', 'class'=>'required')); ?>
            <?= form_label('<b>I agree to receive all payments through HiretheWorld.</b>','cbox-1'); ?>
          </div>

          <div class="pgraph">
            <p>
              Accepting or encouraging payment outside of HiretheWorld and failure to
              report any attempt by another member to pay or accept payment outside of
              HiretheWorld is a violation that severely damages the HiretheWorld community.
            </p>
            <p class="last"><strong>Note:</strong> Your commitment to keep payments
              going through HiretheWorld continues for the length of your relationship
              with clients found on HTW.</p>
          </div>

          <div class="heading">
              <?= form_checkbox(array('name'=>'cbox-2', 'id'=>'cbox-2', 'class'=>'required')); ?>
              <?= form_label('<b>I agree to refrain from posting contact information in my cover letter.</b>','cbox-2'); ?>
          </div>

          <div class="pgraph">
            <p>
              This includes messaging systems (Skype, Gchat etc.), phone number, email,
              contact information in any uploaded files, and external links to other sites.
            </p>
            <p class="last"><strong>Note:</strong> Sharing this information after
              receiving a message from the employer is welcome.</p>
          </div>
        </div>
      </form>

      <a id="button-4" class="agree-btn action multi-click passthrough" href="#">Yes, I Agree</a>
      <a id="button-5" class="disagree-btn passthrough" href="#">Skip This</a>
    </div>
  </div>
</div>