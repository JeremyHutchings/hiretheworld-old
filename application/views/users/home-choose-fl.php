<div id="freelance-info">
  <div>
    <h3>As a designer, you may want to take advantage of our daily digest emails which let you know about new jobs and projects.</h3>
    <div id="checkboxes" class="last">
        <?= form_checkbox('','','checked','class="selectAll"') ?>
        <?= form_label('I want to hear about new projects!', 'jobs') ?>
        <?= form_checkbox('','','checked','class="selectAll"') ?>
        <?= form_label('I want to hear about new contests!', 'jobs') ?>
    </div>
    <h4>What day of the week would you like to recieve these emails?</h4>
    <div id="days-list" class="last append-bottom">
      <div id="sunday" class="day">Su</div>
      <div id="monday" class="day selected-button">Mo</div>
      <div id="tuesday" class="day">Tu</div>
      <div id="wednesday" class="day selected-button">We</div>
      <div id="thursday" class="day">Th</div>
      <div id="friday" class="day selected-button">Fr</div>
      <div id="saturday" class="day">Sa</div>
    </div>
    <hr />
    <h3>What design skills do you have?</h3>
    <div id="skills">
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
  </div>
</div>