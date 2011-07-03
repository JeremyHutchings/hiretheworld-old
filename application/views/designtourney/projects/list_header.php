<link  rel="stylesheet" type="text/css" href="<?= site_url('application/css/projects/commons.css') ?>" />
<div class="projects-header span-24 last">

  <div class="sub-space span-24 last">
  </div>  
  
  <div class="bd block-background span-24 last">
    <ul>
      
      <li><a href="<?= HTW.'designtourney/projects/all' ?>" <?= ($page== "list")?"class=\"selected\"":""?> >All Projects</a></li>
      <li><a href="<?= HTW.'designtourney/projects/vwatched' ?>  " <?= ($page== "watched")?"class=\"selected\"":""?>  >Watched Projects</a></li>
      <li><a href="<?= HTW.'designtourney/projects/mine'  ?>" <?= ($page== "mine")?"class=\"selected\"":""?> >My Projects</a></li>
    </ul>
  </div>

</div>
