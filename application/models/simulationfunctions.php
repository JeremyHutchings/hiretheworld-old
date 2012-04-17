<?
// Used as a dummy object for the admin simulation function
// Currently includes all functions used by the email views
class SimulationFunctions extends BaseModel
{
  function name()
  {
    return $this->name;
  }

  function exists()
  {
      return $this->exists;
  }

  function displayName()
  {
    return $this->name;
  }

  function cardType()
  {
    return $this->type;
  }

  function is($type)
  {
    switch($type)
    {
      case 'inProgress':
        return $this->inprogress == 'true' || $this->inprogress == 'yes';
        break;
      default:
        return $this->is == $type;
        break;
    }
  }

  function amount($param)
  {
    return $this->amount;
  }

  function source()
  {
    return $this;
  }

  function job()
  {
    if(isset($this->job_name))
      $this->name = $this->job_name;
    if(isset($this->job_title))
      $this->title = $this->job_title;
    return $this;
  }

  function owner()
  {
    if(isset($this->owner_name))
      $this->name = $this->owner_name;
    return $this;
  }

  function application()
  {
    return $this;
  }

  function provider()
  {
    if(isset($this->provider_name))
      $this->name = $this->provider_name;
    return $this;
  }

  function credentials()
  {
    return $this->credentials;
  }

  function owns()
  {
    return $this->owns == 'true';
  }

  function requiresRating()
  {
    return $this->requiresRating == 'true';
  }

  function client()
  {
    if(isset($this->client_name))
      $this->name = $this->client_name;
    return $this;
  }

  function method()
  {
    return $this;
  }

  function getContestType()
  {
    return $this->contest_type;
  }

  function rank()
  {
    return $this->rank;
  }

  function prize($param = null)
  {
    return $this;
  }

  function project()
  {
    return $this;
  }
}
?>
