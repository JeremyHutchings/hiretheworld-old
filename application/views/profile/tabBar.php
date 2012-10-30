<div id="tab-container">
  <ul id="tabs" class="nav nav-tabs">
    <li><h2><a href="#" id="profile-tabs-portfolio" title="Portfolio" data-toggle="tab">Portfolio</a></h2></li>
    <li><h2><a href="#" id="profile-tabs-winningdesigns" title="Winning Designs" data-toggle="tab">Winning Designs</a></h2></li>
    <li><h2><a href="#" id="profile-tabs-feedback" title="Feedback" data-toggle="tab">Feedback</a></h2></li>
  </ul>
</div>

<!--
<div class="append-bottom" id="tabs-container">
  <ul id="tabs" class="nav nav-tabs">
    <? $tabs = array();
      if(!empty($portfolio) || $owns)
        $tabs[] = "portfolio";
      //if(!empty($winningdesigns))
      //  $tabs[] = "winningdesigns";
      if($numberOfActivities > 0 || $owns)
        $tabs[] = "feedback";

      for($i=0, $size = sizeof($tabs); $i < $size; ++$i)
      {
        if($i==0 && $size==1)
          echo '<li class="current" id="' . $tabs[$i] . '" data-toggle="tab">';
        elseif($i==0)
          echo '<li class="current" id="' . $tabs[$i] . '" data-toggle="tab">';
        elseif($i==$size-1)
          echo '<li class="" id="' . $tabs[$i] . '" data-toggle="tab">';
        else
          echo '<li class="" id="' . $tabs[$i] . '" data-toggle="tab">';

        if($tabs[$i]=='portfolio')
          echo '<h2><a href="#" id="profile-tabs-' . $tabs[$i] . '" title="Portfolio">Portfolio</a></h2>';
        elseif($tabs[$i]=='winningdesigns')
          echo '<h2><a href="#" id="profile-tabs-' . $tabs[$i] . '" title="Winning Designs">Winning Designs</a></h2>';
        elseif($tabs[$i]=='feedback')
          echo '<h2><a href="#" id="profile-tabs-' . $tabs[$i] . '" title="Feedback">Feedback</a></h2>';
      }

      if (count($tabs))
      {
        echo '<div id="active-profile-tab" class="hidden">' . $tabs[0] . '</div>';
      }
    ?>
  </ul>
</div>

-->
