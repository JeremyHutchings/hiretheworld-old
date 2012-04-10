<div id="skills" class="container">
  <h1>Skills</h1>
  <? foreach ($skills as $category => $skill_list): ?>
    <div class="frame border append-bottom">
      <h2><?=$category ?></h2>
<!--       <table>
        <? foreach ($skill_list as $index => $skill): ?>
          <?=($index % $skillsPerRow == 0 ? '<tr>' : '') ?>
            <td>
              <a href="<?=site_url('skill/'.$skill->skill_url) ?>"><?= $skill->name ?></a>
            </td>
          <?=($index % $skillsPerRow == $skillsPerRow-1 ? '</tr>' : '') ?>
        <? endforeach ?>
      </table> -->
      <ul class="tagcloud">
        <?
        foreach ($skill_list as $index => $skill):
            $skillweight = $skill->skill_weight;
            if     ($skillweight < 10)  { $skillsize = 1; }
            elseif ($skillweight < 15)  { $skillsize = 2; }
            elseif ($skillweight < 20)  { $skillsize = 3; }
            elseif ($skillweight < 30)  { $skillsize = 4; }
            elseif ($skillweight < 50)  { $skillsize = 5; }
            elseif ($skillweight < 60)  { $skillsize = 6; }
            elseif ($skillweight < 75)  { $skillsize = 7; }
            elseif ($skillweight < 100) { $skillsize = 8; }
            elseif ($skillweight < 125) { $skillsize = 9; }
            elseif ($skillweight < 150) { $skillsize = 10; }
            elseif ($skillweight < 200) { $skillsize = 11; }
            else {
              $skillsize = 12;
            }
            echo '<li><a class="taglink tagsize-'.$skillsize.'" href="'.site_url('skill/'.$skill->skill_url).'">'.$skill->name.'</a></li>';
        endforeach
        ?>
      </ul>
    </div>
  <? endforeach ?>
</div>