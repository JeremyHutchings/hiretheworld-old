<div id="skills" class="container append-bottom">
  <h1><?=$page_title?></h1>
  <?
    foreach ($skills as $category => $skill_list):
      // Filter out 'Other' category
      if ($category != "Other Custom Project"):
      ?>
      <div class="frame border append-bottom">
        <ul class="skilllists">
          <?
          foreach ($skill_list as $index => $skill):
            if ($index % 13 == 0):
              if ((sizeof($skill_list) - $index) == 13):
                echo '<ul class="taglist span-6 last">';
              else:
                echo '<ul class="taglist span-6">';
              endif;
            endif;
            $skillweight = $skill->skill_weight;
            $string = $skill->name . '  (' . $skillweight . ')';
            if ($index % 13 == 12):
              echo '<li class="bottom-line">';
            else:
              echo '<li>';
            endif;
            echo '<a class="taglink span-6" href="'.site_url('skill/'.$skill->skill_url).'">';
            echo '<span class="skillname">'.$skill->name.'</span>';
            echo '<span class="skillnumber">'.'(' . $skillweight . ')'.'</span>';
            echo '</a>';
            echo '</li>';
            if ($index % 13 == 12 || $index == sizeof($skill_list)):
              echo '</ul>';
            endif;
          endforeach;
          ?>
        </ul>
      </div>
    <?
    endif;
  endforeach;
  ?>
</div>