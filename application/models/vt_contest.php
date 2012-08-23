<?php if( ! defined('BASEPATH') ) exit('No direct script access allowed');
// project model depends on the BaseProject model
$ci = &get_instance();
$ci->load->model_only('BaseProject');

class VT_Contest extends BaseProject
{
  var $id;
  var $user_id;
  var $name;
  var $description;
  var $contest_type;
  var $video_type;
  var $contest_length;
  var $video_length;
  var $enable_pitches;
  var $campaign_subject;
  var $brand_info;
  var $video_theme;
  var $primary_msg;
  var $secondary_msg;
  var $target_market;
  var $desired_action;
  var $desired_reaction;
  var $sexual_content;
  var $language;
  var $min_res;
  var $start_date;
  var $dl_period;
  var $ul_period;
  var $tracking_period;
  var $prize_period;
  var $logo_id;
  var $end_date;
  var $status;

  var $_table;

  static $_LISTING_FEE_MULTIPLIER = 0.2;
  static $_STATUSES = array(1=>'draft', 2=>'paid', 3=>'available', 4=>'finished');
  static $_CONTEST_TYPES = array('video'=>1, 'viral'=>2);
  static $_PRIZE_TYPES = array('choice'=>1, 'early'=>2, 'viral'=>3, 'sharing'=>4);
  static $_CAMPAIGN_SUBJECTS = array(1=>'Product', 2=>'Service', 3=>'Public cause or issue', 4=>'Other');
  static $_SEXUAL_CONTENT = array(1=>'No Preference', 2=>'G', 3=>'PG-13', 4=>'Edgy, but not R-rated');
  static $_LANGUAGE = array(1=>'No Preference', 2=>'G', 3=>'PG-13', 4=>'Edgy, but not R-rated');
  static $_TONE_AND_MANNER = array(1=>'Family-oriented', 2=>'Edgy', 3=>'Funny', 4=>'Informative', 5=>'Professional', 6=>'Silly', 7=>'No Preference - Be Creative!');
  static $_SHARE_URL = 'share-contest/(:contest-name)/(:contest-id)/(:user-id)';
  /** @var static array */
  static $_TAXES = array(
    array('state'=>'AB', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'BC', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'MB', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'NB', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'NL', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'NS', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'NT', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'NU', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'ON', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'PE', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'QC', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'SK', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'YT', 'start_date'=>'2009-01-01', 'end_date'=>'2010-05-31', 'rate'=>0.05),
    array('state'=>'AB', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'BC', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.12),
    array('state'=>'MB', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'NB', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.13),
    array('state'=>'NL', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.13),
    array('state'=>'NS', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.15),
    array('state'=>'NT', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'NU', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'ON', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.13),
    array('state'=>'PE', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'QC', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'SK', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05),
    array('state'=>'YT', 'start_date'=>'2010-06-01', 'end_date'=>null, 'rate'=>0.05)
  );
  static $_CRITERIAS =
    array(
      1=>'Delivers key messages',
      2=>'Meets creative brief',
      3=>'Maintains brand standards',
      4=>'Targets right audience',
      5=>'Overall appeal',
      6=>'Popularity/virality',
      7=>'Likelihood for people to take a desired action'
    );
  static $_PERIODS =
    array(
      array(
        'id'=>1,
        'name'=>'dl_period',
        'label'=>'Download Period',
        'timeline_label'=>'Download',
        'description'=>'Videographers download the director\'s package.'
      ),
      array(
        'id'=>2,
        'name'=>'ul_period',
        'label'=>'Upload & Scoring Periodd',
        'timeline_label'=>'Upload & Scoring Period',
        'description'=>'Videographers upload their videos and tracking begins.'
      ),
      array(
        'id'=>3,
        'name'=>'tracking_period',
        'label'=>'Additional Scoring',
        'timeline_label'=>'Additional Scoring',
        'description'=>'Contest is closed for new entries and data is collected for running videos.'
      ),
      array(
        'id'=>4,
        'name'=>'prize_period',
        'label'=>'Prize Distribution Period',
        'timeline_label'=>'Prize Distribution',
        'description'=>'Campaign is finished and prizes are distributed to the winners.'
      )
    );
  static $_FEATURES =
    array(
      array('id'=>1, 'name'=>'enable_pitches', 'label'=>'Pitches', 'cost'=>50, 'contest_type'=>'video')
    );
  static $_VIDEO_TYPES =
    array(
      array('id'=>1, 'label'=>'No Preference', 'img'=>null),
      array('id'=>2, 'label'=>'Filmed', 'img'=>'application/images/video-type-fil.png'),
      array('id'=>3, 'label'=>'Animated', 'img'=>'application/images/video-type-ani.png'),
      array('id'=>4, 'label'=>'Motion Typography', 'img'=>'application/images/video-type-typ.png')
    );
  static $_COMPANY_INFO_TEXTAREAS =
    array(
      array(
        'name'=>'description',
        'label'=>'Public Description of the Project',
        'explaination'=>null,
        'max'=>500
      ),
      array(
        'name'=>'brand_info',
        'label'=>'Brand Information',
        'explaination'=>null,
        'max'=>300
      )
    );
  static $_VIDEO_MSG_TEXTAREAS =
    array(
      array(
        'name'=>'video_theme',
        'label'=>'Would you like to suggest a theme for your video?',
        'explaination'=>null,
        'max'=>200
      ),
      array(
        'name'=>'primary_msg',
        'label'=>'Primary Key Message of Your Campaign',
        'explaination'=>'If you had only one sentence to communicate your key message to your target audience, what would it be?',
        'max'=>200
      ),
      array(
        'name'=>'secondary_msg',
        'label'=>'Secondary Key Message of Your Campaign',
        'explaination'=>null,
        'max'=>200
      ),
      array(
        'name'=>'target_market',
        'label'=>'Target Market',
        'explaination'=>'Describe the audience that you are trying to target with your campaign.',
        'max'=>500
      ),
      array(
        'name'=>'desired_action',
        'label'=>'Desired Action',
        'explaination'=>'Describe the desired action you would like the audience to take after watching your video.',
        'max'=>200
      ),
      array(
        'name'=>'desired_reaction',
        'label'=>'Desired Reaction',
        'explaination'=>'Describe how you would like your audience to feel after watching your video?',
        'max'=>200
      )
    );
  static $_SOURCE_TYPES = array(
    array('id'=>1, 'source'=>'other'),
    array('id'=>2, 'source'=>'facebook.com'),
    array('id'=>3, 'source'=>'twitter.com'),
    array('id'=>4, 'source'=>'linkedin.com'),
    array('id'=>5, 'source'=>'digg.com'),
    array('id'=>6, 'source'=>'reddit.com'),
    array('id'=>7, 'source'=>'stumbleupon.com'),
    array('id'=>8, 'source'=>'email')
  );

  function __construct()
  {
    parent::__construct();
    $this->_table = 'vt_contests';
    $this->_project_type = $this->config->item('sites')->viral_contests;

    $this->_project_field_name = 'name';
  }

  public function is($what)
  {
    if ( $what == 'viral' or $what == 'video' )
      return $what == $this->contestType();
    if ( $what == 'available' )
      return ( $this->status == array_search($what, self::$_STATUSES) );
    else
      return $this->status == array_search($what, self::$_STATUSES);
  }

  public function currentPeriod()
  {
    // before the download period ( hasn't started )
    $before_dl = !$this->is('available');
    if ( $before_dl )
      $result = false;

    // in the download period
    $after_dl = time_compare(dbdate(), '>=', $this->date('dl', 'Y-m-d'));
    $before_ul = time_compare(dbdate(), '<', $this->date('ul', 'Y-m-d'));
    if ( $after_dl and $before_ul )
      $result = 1;

    // in the upload period
    $after_ul = time_compare(dbdate(), '>=', $this->date('ul', 'Y-m-d'));
    $before_tracking = time_compare(dbdate(), '<', $this->date('tracking', 'Y-m-d'));
    if ( $after_ul and $before_tracking )
      $result = 2;

    // in the tracking period
    $after_tracking = time_compare(dbdate(), '>=', $this->date('tracking', 'Y-m-d'));
    $before_prize = time_compare(dbdate(), '<', $this->date('prize', 'Y-m-d'));
    if ( $after_tracking and $before_prize )
      $result = 3;

    // in the prize distribution period
    $after_prize = time_compare(dbdate(), '>=', $this->date('prize', 'Y-m-d'));
    $before_end = time_compare(dbdate(), '<', $this->date('end', 'Y-m-d'));
    if ( $after_prize and $before_end )
      $result = 4;

    // contest ended ( no period )
    $after_end = time_compare(dbdate(), '>=', $this->date('end', 'Y-m-d'));
    if ( $after_end )
      $result = false;

    // return a period object
    return $this->periodObj($result);
  }

  public function periodObj($param)
  {
    foreach( self::$_PERIODS as $p )
    {
      if ( in_array($param, $p) )
        return (object)$p;
    }
    return false;
  }

  public function owner()
  {
    $index = '_owner_of_contest_'.$this->id;
    if ( !isset( $this->_custom_vars[$index] ) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('vt_user', $name, true);
      $ci->$name->read( $this->user_id );
      $this->$index = $ci->$name;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function contestType()
  {
    $index = '_contest_type_'.$this->id;
    if ( !isset( $this->_custom_vars[$index] ) )
    {
      $this->$index = array_search($this->contest_type, self::$_CONTEST_TYPES);
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function campaignSubject()
  {
    $index = '_campaign_subject_'.$this->id;
    if ( !isset( $this->_custom_vars[$index] ) )
    {
      $this->$index = self::$_CAMPAIGN_SUBJECTS[$this->campaign_subject];
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function numberOfPitches($status=null)
  {
    $ci = &get_instance();

    if ($status)
    {
      if ( !is_numeric($status) )
      {
        $ci = &get_instance();
        $ci->load->model('pitch');
        $status = $ci->pitch->statusId($status);
      }
      return $ci->db->get_where('vt_pitches', array('contest_id'=>$this->id, 'status'=>$status))->num_rows();
    }
    else
      return $ci->db->get_where('vt_pitches', array('contest_id'=>$this->id))->num_rows();
  }

  public function status( $code )
  {
    foreach( self::$_STATUSES as $key=>$value )
    {
      if( $value == $code )
        return $key;
    }
    return false;
  }

  public function date($type, $format='F j, Y')
  {
    if ( $type == 'start' or $type == 'start_date' )
      return date($format, strtotime($this->start_date));
    if ( $type == 'dl' or $type == 'dl_period' )
      return $this->date('start', $format);
    if ( $type == 'ul' or $type == 'ul_period' )
      return date($format, strtotime($this->date('dl', $format).' + '.$this->dl_period.' days'));
    if ( $type == 'tracking' or $type == 'tracking_period' )
      return date($format, strtotime($this->date('ul', $format).' + '.$this->ul_period.' days'));
    if ( $type == 'prize' or $type == 'prize_period' )
      return date($format, strtotime($this->date('tracking', $format).' + '.$this->tracking_period.' days'));
    if ( $type == 'end' or $type == 'end_date' )
      return date($format, strtotime($this->end_date));
  }

  public function numberOfBonusWeeks()
  {
    return round( ( $this->ul_period + $this->tracking_period ) / 7, 0 );
  }

  public function logo()
  {
    $ci = &get_instance();
    $logo = $ci->load->model_temp('file');
    $type = $logo->type('vcbl');
    $logo->read( array('source_id'=>$this->id, 'type'=>$type->id, 'deleted'=>0) );
    return $logo;
  }

  public function directorsPackage()
  {
    $index = '_file_'.$this->id;
    if ( !isset( $this->_custom_vars[$index] ) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('file', $name, true);
      $ci->load->helper('s3_auth');
      $this->$index = get_link( $ci->config->item('container_bucket').'/'.$ci->$name->type('vcbf')->bucket, "vcdp-".$this->id.".zip");
    }
    return $this->$index;
  }

  public function videoLength()
  {
    $obj = array();
    $obj['minutes'] = floor( $this->video_length / 60 );
    $obj['seconds'] = $this->video_length % 60;
    return (object)$obj;
  }

  public function contestLength()
  {
    if ( isset( $this->contest_length ) )
      return $this->contest_length;
    else
    {
      $len = 0;
      foreach(self::$_PERIODS as $period)
      {
        $n = $period['name'];
        $len += $this->$n;
      }
      return $len;
    }
  }

  public function prizeAmount($type = null)
  {
    $ci = &get_instance();

    if (!$type)
      return $ci->db->select('SUM(`amount`) as total')->where(array('contest_id'=>$this->id))->get('vt_prizes')->row()->total;
    else
      return $ci->db->select('SUM(`amount`) as total')->where(array('contest_id'=>$this->id, 'type'=>self::$_PRIZE_TYPES[$type]))->get('vt_prizes')->row()->total;
  }

  public function count($of = 'entries')
  {
    $ci = &get_instance();

    switch ($of)
    {
      case 'entries':
        $table = 'vt_entries';
        break;
      case 'pitches':
        $table = 'vt_pitches';
        break;
      case 'prizes':
        $table = 'vt_prizes';
        break;
      case 'participants':
        $table = 'vt_contests_participants';
        break;
    }
    return $ci->db->select('COUNT(`id`) as count')->get_where($table, array('contest_id'=>$this->id))->row()->count;
  }

  public function timeLeft()
  {
    return diff( $this->date('end', 'Y-m-d H:i:s'), dbtime() );
  }

  public function videoType()
  {
    foreach ( self::$_VIDEO_TYPES as $v )
    {
      $v = (object)$v;
      if ( $v->id == $this->video_type )
        return $v->label;
    }
  }

  public function listingFee()
  {
    return $this->prizeAmount() * self::$_LISTING_FEE_MULTIPLIER;
  }

  public function mustHaves( $type = 'all' )
  {
    $ci = &get_instance();

    if( $type == 'all' )
      return $ci->db->select('vt_must_haves.*')->join('vt_must_haves', 'vt_must_haves.id=vt_contests_must_haves.must_have_id')->get_where('vt_contests_must_haves', array('contest_id'=>$this->id))->result();
    elseif( $type == 'custom' )
    {
      $ci = &get_instance();
      $name = '_must_have_'.$type.'_'.$this->id.'_model';
      $ci->load->model('vt_must_have', $name, true);
      $must_have = $ci->db->select('vt_must_haves.*')->join('vt_must_haves', 'vt_must_haves.id=vt_contests_must_haves.must_have_id')->get_where('vt_contests_must_haves', array('contest_id'=>$this->id, 'vt_must_haves.default'=>0))->row();
      $ci->$name->load( $must_have );
      return $ci->$name;
    }
  }

  public function fileFormats($contest_type = '2', $format = true)
  {
    $ci = &get_instance();

    if( $this->exists() )
      $file_formats =
        $ci->db
          ->select('vt_file_formats.*')
          ->join('vt_contests_file_formats', 'vt_contests_file_formats.file_format_id=vt_file_formats.id')
          ->where('vt_contests_file_formats.contest_id', $this->id)
          ->get('vt_file_formats')
          ->result();
    else
      $file_formats = $ci->db->where('default', '1')->where('contest_type', $contest_type)->get('vt_file_formats')->result();
    if ( $format )
    {
      $formats = array();
      foreach( $file_formats as $file_format )
        $formats[] = $file_format->name;
      return implode($formats, ', ');
    }
    else
      return $file_formats;
  }

  public function allowEntries()
  {
    $today_is_after_ul_period = time_compare(dbdate(), '>=', $this->date('ul', 'Y-m-d'));
    $today_is_before_tracking_period = time_compare(dbdate(), '<', $this->date('tracking', 'Y-m-d'));
    return $today_is_after_ul_period and $today_is_before_tracking_period;
  }

  public function allowJoin()
  {
    $today_is_after_tracking_period = time_compare(dbdate(), '>=', $this->date('tracking', 'Y-m-d'));
    return !$today_is_after_tracking_period;
  }

  public function saveMustHaves($must_haves, $other_must_have = false)
  {
    $ci = &get_instance();

    $ci->db->delete('vt_contests_must_haves', array('contest_id'=>$this->id));
    if ( $must_haves )
    {
      foreach( $must_haves as $must_have )
      {
        $ci->db->insert('vt_contests_must_haves', array('contest_id'=>$this->id, 'must_have_id'=>$must_have));
      }
      if( $other_must_have )
      {
        $ci->db->insert('vt_must_haves', array('name'=>$other_must_have, 'default'=>0) );
        $ci->db->insert('vt_contests_must_haves', array('contest_id'=>$this->id, 'must_have_id'=>$ci->db->insert_id()));
      }
    }
  }

  public function saveFileFormats($file_formats)
  {
    $ci = &get_instance();

    $ci->db->delete('vt_contests_file_formats', array('contest_id'=>$this->id));
    foreach( $file_formats as $file_format )
    {
      $file_format = trim($file_format);
      $result = $ci->db->where('name', $file_format)->get('vt_file_formats');
      if ( $result->num_rows() == 1 )
        $id = $result->row()->id;
      else
      {
        $ci->db->insert('vt_file_formats', array('name'=>$file_format, 'default'=>0));
        $id = $ci->db->insert_id();
      }
      $ci->db->insert('vt_contests_file_formats', array('contest_id'=>$this->id, 'file_format_id'=>$id));
    }
  }

  public function earlyPrizes()
  {
    $ci = &get_instance();

    $index = '_prizes_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = true;
      $prizes = $ci->db->get_where('vt_prizes', array('contest_id'=>$this->id, 'type'=>self::$_PRIZE_TYPES['early']))->result();
      $this->$index=array();
      foreach($prizes as $prize)
      {
        $prize->days = diff($prize->award_date, $this->start_date)->days;
        $prize->award_date = date('F j, Y', strtotime($prize->award_date));
        $prize->type = array_search($prize->type, self::$_PRIZE_TYPES);
        array_push($this->$index, $prize);
      }
      $this->$index = (object)$this->$index;
    }
    return $this->$index;
  }

  public function periodEnd($period, $format='Y-m-d H:i:s')
  {
    $index = '_period_end_'.$period.'_'.$format.'_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = true;
      switch($period)
      {
        case 'dl_period':
          $this->$index = dbtime(strtotime($this->start_date.'+'.$this->dl_period.' days'));
        break;
        case 'ul_period':
          $this->$index = dbtime(strtotime($this->periodEnd('dl_period').'+'.$this->ul_period.' days'));
        break;
        case 'tracking_period':
          $this->$index = dbtime(strtotime($this->periodEnd('ul_period').'+'.$this->tracking_period.' days'));
        break;
        case 'prize_period':
          $this->$index = dbtime(strtotime($this->periodEnd('tracking_period').'+'.$this->prize_period.' days'));
        break;
      }
    }
    return $this->$index;
  }

  public function contestProgress()
  {
    $index = '_contest_progress_'.$this->id.'_'.$this->start_date;
    if( !isset($this->_custom_vars[$index]) )
    {
      $today = dbtime();
      $this->_custom_vars[$index] = true;
      $this->$index = diff($today, $this->start_date);
    }
    return $this->$index;
  }

  public function duration($unit='week', $periods = null)
  {
    if( is_null($periods) )
    {
      $end_date = $this->end_date;
      $start_date = $this->start_date;
    }
    else
    {
      $start_date = $this->date($periods[0]);
      $end_date = $this->periodEnd($periods[1]);
    }
    switch ($unit)
    {
      case 'week':
        return round((strtotime($end_date) - strtotime($start_date))/60/60/24/7);
        break;
      case 'day':
        return round((strtotime($end_date) - strtotime($start_date))/60/60/24);
        break;
      case 'hour':
        return round((strtotime($end_date) - strtotime($start_date))/60/60);
        break;
      case 'minute':
        return round((strtotime($end_date) - strtotime($start_date))/60);
        break;
      case 'second':
        return round((strtotime($end_date) - strtotime($start_date)));
        break;
    }
  }

  public function bonusPerWeek()
  {
    return 100 / $this->numberOfBonusWeeks();
  }

  public function bonusForWeek($week_number, $decimal_form = false)
  {
    if ( $decimal_form )
      return round( $this->bonusPerWeek() * $week_number, 2 ) / 100;
    else
      return round( $this->bonusPerWeek() * $week_number, 2 );
  }

  public function bonusCalculated($date)
  {
    $ci = &get_instance();

    return
      $ci->db
        ->join('vt_entries', 'vt_entries.id=vt_entries_bonuses.entry_id')
        ->where( array('vt_entries.contest_id'=>$this->id, 'vt_entries_bonuses.date'=>$date) )
        ->get('vt_entries_bonuses')
        ->num_rows() >= 1;
  }

  public function pitches()
  {
    $ci = &get_instance();

    $index = '_pitches_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $ci->load->model('pitch', $index, true);
      $this->$index = $ci->db->where( array('contest_id'=>$this->id, 'status'=>pitch::$_STATUS['0']['id']) )->order_by('id', 'asc')->get('vt_pitches')->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function videos($status = 'queued', $start = null, $count = null)
  {
    $ci = &get_instance();

    $index = '_videos_'.$this->id.'_'.$status.'_'.$start.'_'.$count;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = true;
      $ci->load->model('vt_entry', $index, true);
      if( is_numeric($start) and is_numeric($count) )
        $ci->db->limit($count, $start);
      $this->$index = $ci->db->where( array('contest_id'=>$this->id, 'status'=>$ci->$index->statusId($status)) )->order_by('date', 'desc')->get('vt_entries')->result();
    }
    return $this->$index;
  }

  public function numberOfVideos($status = 'queued', $start_date = null, $end_date = null)
  {
    $ci = &get_instance();

    $index = '_number_of_videos_'.$this->id.'_'.$status.'_'.$start_date.'_'.$end_date;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = true;
      $ci->load->model('vt_entry', $index, true);
      if( is_null($start_date) )
        $this->$index = count( $this->videos( $status ) );
      else
        $this->$index = $ci->db->select('count(`id`) as total', false)
          ->where( array('contest_id'=>$this->id, 'status'=>$ci->$index->statusId($status), 'date >='=>$start_date, 'date <'=>$end_date) )
          ->get('vt_entries')
          ->row()->total;
    }
    return intval($this->$index);
  }

  public function statusId($status)
  {
    return array_search($status, self::$_STATUSES);
  }

  public function numberOfParticipants( $start_date = null, $end_date = null )
  {
    $ci = &get_instance();

    $index = '_number_of_participants_'.$this->id.'_'.$start_date.'_'.$end_date;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->_custom_vars[$index] = true;
      $ci->load->model('vt_entry', $index, true);
      if( !is_null($start_date) )
        $ci->db->where( array('date >='=>$start_date) );
      if( !is_null($end_date) )
        $ci->db->where( array('date <'=>$end_date) );
      $this->$index = $ci->db->select('user_id')
        ->where( array('contest_id'=>$this->id, 'status'=>$ci->$index->statusId('approved')) )
        ->group_by('user_id')
        ->get('vt_entries')
        ->num_rows();
    }
    return intval($this->$index);
  }

  public function saveTones($tones)
  {
    $ci = &get_instance();

    if ( $tones )
    {
      foreach(self::$_TONE_AND_MANNER as $tone_id=>$tone)
      {
        if ( in_array($tone_id, $tones) )
        {
          if ( ! $ci->db->get_where('vt_contests_tones', array('contest_id'=>$this->id, 'tone_id'=>$tone_id))->num_rows() )
            $ci->db->insert('vt_contests_tones', array('contest_id'=>$this->id, 'tone_id'=>$tone_id));
        }
        else
        {
          if ( $ci->db->get_where('vt_contests_tones', array('contest_id'=>$this->id, 'tone_id'=>$tone_id))->num_rows() )
            $ci->db->delete('vt_contests_tones', array('contest_id'=>$this->id, 'tone_id'=>$tone_id));
        }
      }
    }
  }

  public function tones()
  {
    $ci = &get_instance();

    $index = '_tones_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $tones = array();
      foreach ( $ci->db->get_where('vt_contests_tones', array('contest_id'=>$this->id))->result() as $tone)
        $tones[] = $tone->tone_id;
      $this->_custom_vars[$index] = $tones;
    }
    return $this->_custom_vars[$index];
  }

  public function saveCriterias($crits)
  {
    $ci = &get_instance();

    foreach( $crits as $key=>$crit )
    {
      if( is_numeric($crit) )
      {
        if ($ci->db->get_where('vt_contests_criterias', array('contest_id'=>$this->id, 'criteria_id'=>$key))->num_rows())
          $ci->db->update('vt_contests_criterias', array('value'=>$crit), array('contest_id'=>$this->id, 'criteria_id'=>$key));
        else
          $ci->db->insert('vt_contests_criterias', array('contest_id'=>$this->id, 'criteria_id'=>$key, 'value'=>$crit));
      }
    }
  }

  public function criteria($id)
  {
    $ci = &get_instance();

    $criteria->value = '';
    if ($ci->db->get_where('vt_contests_criterias', array('contest_id'=>$this->id, 'criteria_id'=>$id))->num_rows())
      $criteria = $ci->db->get_where('vt_contests_criterias', array('contest_id'=>$this->id, 'criteria_id'=>$id))->row();
    return $criteria;
  }

  public function criterias()
  {
    $ci = &get_instance();

    return $ci->db->order_by('value', 'desc')->get_where('vt_contests_criterias', array('contest_id'=>$this->id))->result();
  }

  public function savePrizes( $prizes, $type, $dates=array() )
  {
    $ci = &get_instance();

    if( !empty($dates) )
    {
      asort($dates);
      $temp_array = array();
      foreach( $dates as $id => $value )
        $temp_array[$id] = $prizes[$id];
      $prizes = $temp_array;
    }
    else
      arsort( $prizes );
    $ci->db->delete( 'vt_prizes', array('contest_id'=>$this->id, 'type'=>$type) );
    foreach( $prizes as $id=>$prize_amount )
    {
      if ($prize_amount)
      {
        if ( !isset($dates[$id]) )
          $dates[$id] = null;
        $ci->db->insert('vt_prizes', array('contest_id'=>$this->id, 'amount'=>$prize_amount, 'type'=>$type, 'award_date'=>$dates[$id]));
      }
    }
  }

  public function saveGeoBonuses($countries, $mults)
  {
    $ci = &get_instance();

    $ci->db->delete( 'vt_contests_geo_bonuses', array('contest_id'=>$this->id) );
    foreach( $countries as $id=>$country_id )
    {
      if ($country_id)
        $ci->db->insert('vt_contests_geo_bonuses', array('contest_id'=>$this->id, 'country_id'=>$country_id, 'multiplier'=>$mults[$id]));
    }
  }

  public function geoBonuses()
  {
    $ci = &get_instance();
    $ci->load->model('country');
    $result = $ci->db->get_where('vt_contests_geo_bonuses', array('contest_id'=>$this->id))->result();
    foreach ($result as $b)
    {
      $b->country = $ci->country->read($b->country_id)->name;
    }
    return $result;
  }

  public function numberOfGeoBonuses()
  {
    $ci = &get_instance();

    return $ci->db->get_where('vt_contests_geo_bonuses', array('contest_id'=>$this->id))->num_rows();
  }

  public function sexualContent()
  {
    return self::$_SEXUAL_CONTENT[$this->sexual_content];
  }

  public function language()
  {
    return self::$_LANGUAGE[$this->language];
  }

  public function prizes( $type = null )
  {
    $ci = &get_instance();

    if (is_string($type))
      $ci->db->where('type', self::$_PRIZE_TYPES[$type]);
    return $ci->db->order_by('id', 'asc')->get_where('vt_prizes', array('contest_id'=>$this->id))->result();
  }

  public function shares($user_id,$date=null, $referer = null)
  {
    $ci = &get_instance();

    if (!is_null($referer) && $referer != 'total')
    {
      $referer = self::sourceType($referer);
      $ci->db->where( array('referer_id'=> $referer->id) );
    }

    $result = $ci->db->select('COUNT(*) as clicks, date', false)
                       ->where( array('user_id'=>$user_id, 'contest_id'=>$this->id, 'date'=>$date) )
                       ->not_like( 'user_agent', 'bot')
                       ->not_like( 'user_agent', 'http')
                       ->not_like( 'user_agent', '.com')
                       ->not_like( 'user_agent', 'Python-urllib')
                       ->not_like( 'user_agent', 'Java/')
                       ->not_like( 'user_agent', 'NING')
                       ->not_like( 'user_agent', 'API')
                       ->not_like( 'user_agent', 'Fetcher')
                       ->not_like( 'user_agent', 'RockMeltEmbedService')
                       ->not_like( 'user_agent', 'MEF_expand')
                       ->not_like( 'user_agent', 'HTMLParser')
                       ->not_like( 'user_agent', 'PyCurl')
                       ->where('user_agent is not null', NULL)
                       ->group_by('date')
                       ->get('vt_contests_shares');
    if($result->num_rows() > 0)
    {
      return $result->row()->clicks;
    }
    else
    {
      return 0;
    }
  }

  public function sharesByDate($date, $total=false)
  {
    $ci = &get_instance();

    if($total === true)
    {
      $ci->db->where(array('date <='=>$date));
    }
    else
    {
      $ci->db->where( array('date'=>$date) );
    }
    return $ci->db->select('COUNT(*) as clicks, user_id, user_name', false)
                    ->join('users', 'users.id = vt_contests_shares.user_id')
                    ->where( array('contest_id'=>$this->id) )
                    ->not_like( 'user_agent', 'bot')
                    ->not_like( 'user_agent', 'http')
                    ->not_like( 'user_agent', '.com')
                    ->not_like( 'user_agent', 'Python-urllib')
                    ->not_like( 'user_agent', 'Java/')
                    ->not_like( 'user_agent', 'NING')
                    ->not_like( 'user_agent', 'API')
                    ->not_like( 'user_agent', 'Fetcher')
                    ->not_like( 'user_agent', 'RockMeltEmbedService')
                    ->not_like( 'user_agent', 'MEF_expand')
                    ->not_like( 'user_agent', 'HTMLParser')
                    ->not_like( 'user_agent', 'PyCurl')
                    ->where('user_agent is not null', null)
                    ->group_by('user_id')
                    ->order_by('clicks', 'desc')
                    ->get('vt_contests_shares')->result();

  }

  /**
   * Returns the minimum date that sharing data is available. default is start of the contest
   * @return date string in the format 'F j, Y'
   */
  public function getMinimumShareDate()
  {
    $ci = &get_instance();

    $result = $ci->db->select('DATE_FORMAT(MIN(date), \'%M %e, %Y\') as min_date', false)
                    ->where(array('contest_id'=> $this->id))
                    ->limit(1)
                    ->get('vt_contests_shares')->row();

    if(!empty($result->min_date))
    {
      return $result->min_date;
    }
    else
    {
      return $this->date('start');
    }
  }

  public function obtainablePrizes()
  {
    $ci = &get_instance();

    $early_entry_prizes = $ci->db->get_where('vt_prizes', array('contest_id'=>$this->id, 'type' => self::$_PRIZE_TYPES['early'], 'award_date >=' => dbdate()))->result();
    $prizes = array_merge($early_entry_prizes, $this->prizes('choice'), $this->prizes('viral'), $this->prizes('sharing'));

    return $prizes;
  }

  public function numberOfPrizes( $type = null )
  {
    $ci = &get_instance();

    if (is_string($type))
      $ci->db->where('type', self::$_PRIZE_TYPES[$type]);
    return $ci->db->order_by('id', 'asc')->get_where('vt_prizes', array('contest_id'=>$this->id))->num_rows();
  }

  public static function sourceType($source)
  {
    if (is_numeric($source))
    {
      foreach( self::$_SOURCE_TYPES as $type )
      {
        $type = (object)$type;
        if( $type->id == $source )
          return $type;
      }
    }
    else
    {
      // t.co is the twitter shortner
      if( $source == 't.co' ) $source = 'twitter.com';

      $other_type = null;
      foreach( self::$_SOURCE_TYPES as $type )
      {
        $type = (object)$type;
        if( $type->source == $source )
          return $type;
        elseif( $type->source == 'other' )
          $other_type = $type;
      }
      return $other_type;
    }
  }

  public function saveSharingPoints($user)
  {
    $ci = &get_instance();
    $ip = $ci->session->userdata('ip_address');
    $referer = url_cleanup($_SERVER['HTTP_REFERER']);
    $source_type = $this->sourceType($referer);
    $referer_id = $source_type->id;
    $user_agent = $ci->session->userdata('user_agent');
    $ci->db->insert('vt_contests_shares', array('contest_id'=>$this->id, 'user_id'=>$user->id, 'ip'=>$ip, 'user_agent'=>$user_agent, 'referer_id'=>$referer_id, 'date'=>dbdate(), 'raw_referrer'=>$_SERVER['HTTP_REFERER']) );
  }

  public function clientBonuses()
  {
    $ci = &get_instance();

    $index = '_client_bonuses_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $this->$index = $ci->db->where( array('contest_id'=>$this->id) )->get('vt_contests_geo_bonuses')->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function topCountries()
  {
    $ci = &get_instance();

    $index = '_top_countries_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $data = array();
      $results = $ci->db->join('vt_entries', 'vt_entries_views.entry_id=vt_entries.id')->where( array('vt_entries.contest_id'=>$this->id))->get('vt_entries_views')->result();
      foreach($results as $result)
      {
        $country_id = $result->country_id;
        $country = $ci->db->where(array('id'=>$country_id))->get('countries')->row();
        if (!isset($data[$country->name]))
          $data[$country->name] = 0;
        $data[$country->name] += $result->views;
      }
      $this->$index = $data;
      arsort($this->$index);
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function mostCommentedVideos()
  {
    $index = '_most_commented_videos_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('vt_entry', $name, true);
      $entries = $this->videos('approved');
      foreach( $entries as $entry )
      {
        $ci->$name->load( $entry );
        $entries_array[ $ci->$name->numberOfComments() ][] = $entry;
      }
      $this->$index = $entries_array;
      krsort($this->$index);
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function topClientRating()
  {
    $index = '_top_client_rating_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('vt_entry', $name, true);
      $entries = $this->videos('approved');
      foreach($entries as $entry)
      {
        $ci->$name->load( $entry );
        $entries_array[ $ci->$name->rating ][] = $entry;
      }
      $this->$index = $entries_array;
      krsort($this->$index);
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function topViews()
  {
    $index = '_top_views_'.$this->id;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('vt_entry', $name, true);
      $entries = $this->videos('approved');
      foreach($entries as $entry)
      {
        $ci->$name->load( $entry );
        $entries_array[ $ci->$name->numberOfViews() ][] = $entry;
      }
      $this->$index = $entries_array;
      krsort($this->$index);
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function topSocial( $source = 'total')
  {
    $index = '_top_social_points'.$this->id.'_'.$source;
    if( !isset($this->_custom_vars[$index]) )
    {
      $today = dbtime(strtotime('Today Midnight'));
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('vt_entry', $name, true);
      $entries = $this->videos('approved');
      foreach($entries as $entry)
      {
        $ci->$name->load( $entry );
        $entries_array[ $ci->$name->socialPoints($ci->$name->date, $today, $source) ][] = $entry;
      }
      $this->$index = $entries_array;
      krsort($this->$index);
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function topFeedback($source = 'total')
  {
    $index = '_top_diggs_'.$this->id.'_'.$source;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('vt_entry', $name, true);
      $entries = $this->videos('approved');
      $today = dbtime(strtotime('Today Midnight'));
      foreach($entries as $entry)
      {
        $ci->$name->load( $entry );
        $entries_array[ $ci->$name->feedbackPoints($ci->$name->date, $today, $source) ][] = $entry;
      }
      $this->$index = $entries_array;
      krsort($this->$index);
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function weeklyWinner($week_number)
  {
    $ci = &get_instance();

    $index = '_weekly_winner_'.$this->id.'_'.$week_number;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('vt_entry', $name, true);
      $start_date = strtotime( $this->date('ul_period', 'Y-m-d H:i:s') );
      $date = dbtime(strtotime('+ '.$week_number.' weeks', $start_date));
      $query = '
        SELECT vt_entries.*, SUM(vt_entries_bonuses.points) as points
        FROM vt_entries
        JOIN vt_entries_bonuses ON vt_entries_bonuses.entry_id = vt_entries.id
        WHERE vt_entries.contest_id = '.$this->id.'
        AND vt_entries_bonuses.date = \''.$date.'\'
        GROUP BY vt_entries.id
        ORDER BY points DESC
      ';
      $result = $ci->db->query($query);
      if( $result->num_rows() )
        $ci->$name->load($result->row());
      $this->$index = $ci->$name;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function leader($date)
  {
    $index = '_contest_leader_'.$this->id.'_'.$date;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $highest_points = $index.'_model_highest_points';
      $ci = &get_instance();
      $ci->load->model('vt_entry', $name, true);
      $ci->load->model('vt_entry', $highest_points, true);
      foreach( $this->videos('approved') as $entry )
      {
        $ci->$name->load( $entry );
        if( !$ci->$highest_points->exists() or $ci->$name->points('total', $ci->$name->date, $date) > $ci->$highest_points->points('total', $ci->$highest_points->date, $date) )
          $ci->$highest_points->load( $ci->$name );
      }
      $this->$index = $ci->$highest_points;
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function entries($status, $start_date, $end_date)
  {
    $ci = &get_instance();

    $index = '_entries_'.$this->id.'_'.$status.'_'.$start_date.'_'.$end_date;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('vt_entry', $name, true);
      $this->$index = $ci->db->where( array('contest_id'=>$this->id, 'status'=>vt_entry::statusId($status), 'date >='=>$start_date, 'date <'=>$end_date) )->get('vt_entries')->result();
      $this->_custom_vars[$index] = true;
    }
    return $this->$index;
  }

  public function views($type, $start_date, $end_date)
  {
    $index = '_views_'.$this->id.'_'.$type.'_'.$start_date.'_'.$end_date;
    if( !isset($this->_custom_vars[$index]) )
    {
      $name = $index.'_model';
      $ci = &get_instance();
      $ci->load->model('vt_entry', $name, true);
      $entries = $this->entries('approved', $start_date, $end_date);
      $this->$index = 0;
      if ( $type == 'total' )
      {
        foreach( $entries as $entry )
        {
          $ci->$name->load( $entry );
          $this->$index += $ci->$name->numberOfViews($start_date, $end_date);
        }
      }
      elseif ( $type == 'youtube' )
      {
        foreach( $entries as $entry )
        {
          $ci->$name->load( $entry );
          $this->$index += $ci->$name->viewsByType('WATCH', $start_date, $end_date);
        }
      }
      elseif ( $type == 'hiretheworld' )
      {
        foreach( $entries as $entry )
        {
          $ci->$name->load( $entry );
          $this->$index += $ci->$name->referrals($start_date, $end_date, vt_entry::sourceType('hiretheworld.com'));
        }
      }
      elseif ( $type == 'other' )
      {
        foreach( $entries as $entry )
        {
          $ci->$name->load( $entry );
          $this->$index +=
            $ci->$name->viewsByType('EMBEDDED', $start_date, $end_date);
        }

        $this->$index -= $this->views('hiretheworld', $start_date, $end_date);
      }
      $this->_custom_vars[$index] = true;
    }
    return intval($this->$index);
  }

  public function features()
  {
    $return = array();
    foreach ( self::$_FEATURES as $feature )
    {
      $feature = (object)$feature;
      if ( $feature->contest_type == $this->contestType() )
        $return[] = $feature;
    }
    return $return;
  }

  public function files()
  {
    $ci = &get_instance();
    $ci->load->model('file');
    return $ci->file->get( array('source_id'=>$this->id, 'type'=>$ci->file->type('vcbf')->id, 'deleted'=>0) );
  }

  public function feature($feature_name)
  {
    foreach ( self::$_FEATURES as $feature )
    {
      $feature = (object)$feature;
      if ( $feature->name == $feature_name )
        return $feature;
    }
    return false;
  }

  public function has($type, $property = null)
  {
    $ci = &get_instance();

    switch($type)
    {
      case 'videos':
        return ( $this->numberOfVideos($property) > 0 );
        break;
      case 'entries':
        return ( $this->numberOfVideos($property) > 0 );
        break;
      case 'must_have':
        return $this->exists() and $ci->db->where('must_have_id', $property->id)->where('contest_id', $this->id)->get('vt_contests_must_haves')->num_rows() == 1;
      break;
      case 'tone':
        return in_array($property, $this->tones());
      break;
      case 'video_type':
        return $this->video_type == $property->id;
      break;
      case 'min_res':
        return is_numeric( $this->min_res );
      break;
    }
  }

  public function tax($item = null)
  {
    $contest_tax = 0;
    $feature_tax = 0;
    $extension_tax = 0;
    if( $this->owner()->address()->country()->code == 'CA' )
    {
      if( is_null($item) )
      {
        $contest_tax = $this->listingFee() * $this->taxRate();
      }
      else
      {
        switch($item)
        {
          case 'extension_tax':
            $extension_tax = self::$_EXTENSION_FEE * $this->taxRate();
            break;
        }
      }
    }
    return $contest_tax + $feature_tax + $extension_tax;
  }

  /**
   * Returns the tax rate for this project.
   *
   * @return float;
   */
  public function taxRate()
  {
    if( $this->is('available') )
      $date = $this->start_date;
    else
      $date = dbtime();
    if( $this->owner()->address($date)->country()->code == 'CA' )
    {
      foreach( self::$_TAXES as $tax )
      {
        if( strtotime($tax['start_date']) <= strtotime($date) and ( is_null($tax['end_date']) or strtotime($tax['end_date']) >= strtotime($date) ) and $tax['state'] == $this->owner()->address($date)->state )
        {
          return $tax['rate'];
          break;
        }
      }
    }
    else
      return 0;
  }

  public function cost()
  {
    $return['subtotal'] = $this->prizeAmount() + $this->listingFee();
    $return['total'] = $return['subtotal'] + $this->tax();
    $return['remaining'] = $return['total'] - $this->amountPaid();
    return (object)$return;
  }

  /**
   * Checks to see if a contest has been fully paid for ( including taxes )
   *
   * @return boolean;
   */
  public function fullyPaid()
  {
    $ci = &get_instance();
    $ci->load->model('payment');
    $amount_paid = $this->amountPaid();
    return !empty( $amount_paid ) and  money( $amount_paid ) == money( $this->cost()->total );
  }

  public function hasPromoCode()
  {
    return false;
  }

  public function allowPitches()
  {
    $today_is_before_tracking_period = time_compare(dbdate(), '<', $this->date('tracking', 'Y-m-d'));
    return $this->enable_pitches and $today_is_before_tracking_period;
  }

  public function adjustment()
  {
    return 0;
  }

  /**
   * Saves the contest data, and the prize date, if date is passed.
   *
   * @param string $date: optional date parameter. If passed, we'll set the prize dates to the date.
   *
   * @return boolean;
   */
  public function save( $date = null )
  {
    $ci = &get_instance();

    if( parent::save() and $date )
    {
      $ci->db->update( 'vt_prizes', array('date'=>$date), array('vt_prizes.contest_id'=>$this->id, 'date IS NULL'=>null) );
      return true;
    }
    return false;
  }

  /**
   * Returns the total amount paid for this contest
   *
   * @return float;
   */
  public function amountPaid()
  {
    $amount_paid = 0;
    $ci = &get_instance();
    $ci->load->model('payment');
    $amount_paid = payment::totalPaidFor($this, 'viral contest fee');
    return $amount_paid;
  }

  public function getContestType()
  {
    switch ( $this->contest_type )
    {
      case self::$_CONTEST_TYPES['viral']:
        return category::$_TYPES['viral_contest'];
      case self::$_CONTEST_TYPES['video']:
        return category::$_TYPES['video_contest'];
    }
  }

  function setOwner( $user )
  {
    $ci = &get_instance();

    $ci->db->where('user_id', $user->id);
  }

  function setWatcher( $user )
  {
    return null;
  }

  public function validIdentifier($identifier, $id)
  {
    $ci = &get_instance();

    return $ci->db->get_where('vt_entries', array('contest_id'=>$id, 'identifier'=>$identifier))->num_rows();
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_global_status()
  {
    $ci = &get_instance();
    $ci->load->model_only('SystemProject');

    // using definition from: $_STATUSES = array(1=>'draft', 2=>'paid', 3=>'available', 4=>'finished');
    switch ((int)$this->status)
    {
      case 1 : return SystemProject::$_GLOBAL_STATUS['draft'];
      case 2 : return SystemProject::$_GLOBAL_STATUS['draft'];
      case 3 : return SystemProject::$_GLOBAL_STATUS['open'];
      case 4 : return SystemProject::$_GLOBAL_STATUS['archive'];
      default: return SystemProject::$_GLOBAL_STATUS['unset'];
    }

  }

  /**
   * See superclass documentation.
   *
   * @return date
   */
  public function project_get_date()
  {
    switch ($this->status)
    {
      case 1:
      case 2:
        return $this->start_date;
      default:
        return $this->date('end', 'Y-m-d');
    }

  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_amount()
  {
    $ci = &get_instance();

    $ci->load->helper('array');

    $prizes = extract_subelements_from_array($this->obtainablePrizes(), 'amount');
    rsort($prizes);

    return isset($prizes[0]) ? $prizes[0] : 0;
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_total()
  {
    return $this->prizeAmount();
  }

  /**
   * See superclass documentation.
   *
   * @return int
   */
  public function project_get_entries()
  {
    return $this->numberOfVideos('approved');
  }

  /*
  * Returns the URL that gets shared
  */
  public function shareUrl( $user )
  {
    $url = self::$_SHARE_URL;
    $url = str_replace('(:contest-name)', url_title($this->name), $url);
    $url = str_replace('(:contest-id)', $this->id, $url);
    if( !empty($user ) && $user->exists() )
      $url = str_replace('(:user-id)', $user->id, $url);
    return site_url( $url );
  }

  public function validateChild()
  {
    $valid = true;
    if( !$this->_ov->valid_id_not_required( $this->id ) )
    {
      $this->session->set_validationmsg('Invalid ID');
      $valid = false;
    }
    if( !$this->_ov->is_natural_no_zero( $this->user_id ) )
    {
      $this->session->set_validationmsg('Invalid user ID');
      $valid = false;
    }
    if( !$this->_ov->required( $this->name) )
    {
      $this->session->set_validationmsg('Name is required');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->name, 75 ) )
    {
      $this->session->set_validationmsg('Name cannot exceed max length of 75');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->public_description, 500 ) )
    {
      $this->session->set_validationmsg('Public description cannot exceed max length of 500');
      $valid = false;
    }
    if( !$this->_ov->max_length( $this->logo, 50 ) )
    {
      $this->session->set_validationmsg('Logo cannot exceed max length of 50');
      $valid = false;
    }
    if( !$this->_ov->required( $this->start_date ) )
    {
      $this->session->set_validationmsg('Start date is required');
      $valid = false;
    }
    elseif( !$this->_ov->valid_datetime( $this->start_date ) )
    {
      $this->session->set_validationmsg('Invalid start date');
      $valid = false;
    }
    if( !$this->_ov->required( $this->end_date ) )
    {
      $this->session->set_validationmsg('End date is required');
      $valid = false;
    }
    elseif( !$this->_ov->valid_datetime( $this->end_date ) )
    {
      $this->session->set_validationmsg('Invalid end date');
      $valid = false;
    }
    if( !$this->_ov->is_natural( $this->dl_period ) )
    {
      $this->session->set_validationmsg('Invalid preparation period');
      $valid = false;
    }
    if( !$this->_ov->is_natural( $this->ul_period ) )
    {
      $this->session->set_validationmsg('Invalid upload period');
      $valid = false;
    }
    if( !$this->_ov->is_natural( $this->tracking_period ) )
    {
      $this->session->set_validationmsg('Invalid tracking period');
      $valid = false;
    }
    if( !$this->_ov->is_natural( $this->prize_period ) )
    {
      $this->session->set_validationmsg('Invalid prize period');
      $valid = false;
    }
    return $valid;
  }
}
