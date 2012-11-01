<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html>
<head><style type="text/css">
.ReadMsgBody {width: 100%;}
.ExternalClass {width: 100%;}
span.yshortcuts { color:#000; background-color:none; border:none;}
span.yshortcuts:hover,
span.yshortcuts:active,
span.yshortcuts:focus {color:#000; background-color:none; border:none;}
</style>

</head>
<body>
<p>
  Hi <?= $user->first_name ?>,
</p>
<p>
  I thought it would be a good time to follow up on your <?= $project->projectType()->name ?> project for <?= ( empty($project->organization_name) )? 'your business' : $project->organization_name ?>.
</p>
<p>
  <a href="<?= site_url('designtourney/projects/edit/'.$project->id) ?>"><?= site_url('designtourney/projects/edit/'.$project->id) ?></a>
<p>
  Feel free to get in touch if you have any questions about how HiretheWorld works or if you need any help in getting the most out of your design contests. I'll be following your progress and will jump in if I see any easy ways to make your contest better.
</p>
<p>
  Have you found all the information you need to decide if HiretheWorld is the right place to get this project done?
</p>
<p>
  Don’t hesitate to reach out if I can help you with anything.
</p>
<p>
  Best,
</p>
<p>
  Andrew
</p>
<table><tr><td> </td></tr></table>

<style type="text/css">
.ReadMsgBody {width: 100%;}
.ExternalClass {width: 100%;}
span.yshortcuts { color:#000; background-color:none; border:none;}
span.yshortcuts:hover,
span.yshortcuts:active,
span.yshortcuts:focus {color:#000; background-color:none; border:none;}
</style>
</body>
</html>