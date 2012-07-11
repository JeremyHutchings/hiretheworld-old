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

            if ($index % $split_point == 0):
              if ((sizeof($skill_list) - $index) == $split_point):
                echo '<ul class="taglist span-6 last">';
              else:
                echo '<ul class="taglist span-6">';
              endif;
            endif;

            if ($index % $split_point == ($split_point - 1)):
              echo '<li class="bottom-line">';
            else:
              echo '<li>';
            endif;

            $toecho = '<a class="taglink span-6" href="'.site_url('skill/'.$skill->skill_url).'">'
            .'<span class="skillname">'.$skill->name.'</span>'
            .'<span class="skillnumber">'.'(' . $skill->skill_weight . ')'.'</span>'
            .'</a>'
            .'</li>';
            echo $toecho;

            if (($index % $split_point == ($split_point - 1)) || ($index == sizeof($skill_list))):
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