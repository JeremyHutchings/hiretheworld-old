<h3>Contest Started</h3>
<hr style="border: 0; color:#dfdfdf; background-color:#dfdfdf; height:3px; margin-top:0" />
<p>Hello <?= $user->_html->first_name ?>,</p>
<p>
  Congratulations, your contest has officially started! Submissions are currently being generated from over 100 countries from around the world.
</p>
<p>
  In order for you to get the most value out of your contest, we make the following recommendations:
</p>
<ol>
  <li>
    <strong>Provide lots of feedback as often as possible</strong>: You can increase the quality and quantity of entries by interacting frequently with your designers. Project leaders who provide comments on every design submitted and consistently provide star rating to their project's entries will get the most out of a contest. Try to be active at least once a day, but more is better.
  </li>
  <li>
    <strong>Attract attention to your contest</strong>: You can raise the profile of your contest by trying the following viral marketing techniques:
    <ul>
      <li>
        <strong><a href="http://www.twitter.com/">Tweet your contest</a></strong>: Use Twitter to get public opinion, provide feedback and attract designers.
      </li>
      <li>
        <strong>Advertise your contest on <a href="http://www.craigslist.com/">craigslist</a> or equivalent online ad site</strong>: Local designers love to participate in local contests. Putting a quick ad up with a link to your contest will garner extra logos.
      </li>
      <li>
        <strong>Advertise your contest on your <a href="http://www.facebook.com/">Facebook</a> or <a href="http://www.linkedin.com/">LinkedIn</a> status</strong>: You never know where help is going to come from! Post a link and ask for opinions... it's also a good way for people to hear about your new business!
      </li>
    </ul>
  </li>
</ol>
<p>
  You can view the entries on your <a href="<?= email_url(contest_uri($project).'project/'.url_title($project->name).'/'.$project->id, false, $email_address) ?>">project page</a>:<br />
  <a href="<?= email_url(contest_uri($project).'project/'.url_title($project->name).'/'.$project->id, false, $email_address) ?>"><?= site_url(contest_uri($project).'project/'.url_title($project->name).'/'.$project->id) ?></a>
</p>
<p>
  We hope this helps, and please feel free to contact us and provide feedback. We have integrated lots of Project Leader input into the design of the site since we launched.
</p>
