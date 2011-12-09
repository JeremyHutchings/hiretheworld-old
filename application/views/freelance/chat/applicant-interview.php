<? if( !$job->allowMessage($this->auth_user) and $this->auth_user->id == $application->provider_id): ?>
    <div>
      <b>Your application status has been changed. If the Employer decides to initiate contact, their message will show here.</b>
    </div>
<? elseif( !$job->allowMessage($application->provider_id) and $this->auth_user->isAdministrator() and !($this->auth_user->owns($job) or $this->auth_user->id == $application->provider_id)): ?>
    <div>
      <b>The contractor's application status has been changed, and they cannot currently send messages</b>
    </div>
<? elseif( $this->auth_user->owns($job) and $application->is('hired') ): ?>
    <div>
      <b>You can continue to send messages in the <a href = "<?= site_url('freelance/assignments/view/'.$application->assignment()->id.'/') ?>">contract page</a></b>
    </div>
<? endif ?>
