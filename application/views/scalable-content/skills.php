<div id="skills" class="container">
  <h1>Skills</h1>
  <br/>
  <br/>
  <? foreach ($skills as $category => $skill_list): ?>
    <h2><?=$category ?></h2>
    <table>
      <? foreach ($skill_list as $index => $skill): ?>
        <?=($index % $skillsPerRow == 0 ? '<tr>' : '') ?>
          <td>
            <a href="<?=site_url('skill/'.urlencode(str_replace(' ', '-',str_replace('-', '_', $skill->name)))) ?>"><?= $skill->name ?></a>
          </td>
        <?=($index % $skillsPerRow == $skillsPerRow-1 ? '</tr>' : '') ?>
      <? endforeach ?>
    </table>
  <? endforeach ?>
</div>