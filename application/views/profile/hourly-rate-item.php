<? $hourly_rate = number_format ($user->hourly_rate, 2, '.', '');
if(isset($user->hourly_rate) && $user->hourly_rate != 0)
{
  echo'<div  id="body">$'.$hourly_rate.' USD</div>';
  if($edit)
    echo '<div class="highlight hidden" id="body-edit"></div>';
}