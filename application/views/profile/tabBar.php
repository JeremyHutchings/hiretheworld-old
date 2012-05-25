<? $viewPublic = $edit ? '' : ($owns?'/true':'') ?>
<div class="append-bottom" id="tabs-container">
  <ul id="tabs" class="buttons dark-grey">
    <? $tabs = array();
      if(!$user->overviewEmpty() || $edit)
        $tabs[] = "overview";
      if($numberOfActivities > 0 || $edit)
        $tabs[] = "feedback";
      if(!empty($portfolio) || $edit)
        $tabs[] = "portfolio";

      for($i=0, $size = sizeof($tabs); $i < $size; ++$i)
      {
        if($i==0 && $size==1)
          echo '<li class="first last current" id = "' . $tabs[$i] . '">';
        elseif($i==0)
          echo '<li class="first current" id = "' . $tabs[$i] . '">';
        elseif($i==$size-1)
          echo '<li class="last" id = "' . $tabs[$i] . '">';
        else
          echo '<li class="" id = "' . $tabs[$i] . '">';
        if($tabs[$i]=='overview')
          echo '<h2><a href="#" id="profile-tabs-' . $tabs[$i] . '" title="Overview">Overview</a></h2>';
        elseif($tabs[$i]=='feedback')
          echo '<h2><a href="#" id="profile-tabs-' . $tabs[$i] . '" title="Feedback & History">Feedback &#38; History</a></h2>';
        elseif($tabs[$i]=='portfolio')
          echo '<h2><a href="#" id="profile-tabs-' . $tabs[$i] . '" title="Portfolio">Portfolio</a></h2>';
      }

      if (count($tabs))
      {
        echo '<div id="active-profile-tab" class="hidden">' . $tabs[0] . '</div>';
      }
    ?>
  </ul>
</div>