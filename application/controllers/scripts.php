<?
/**
 * the scripts controller
 *
 * Manages admin/maintanance scripts
 *
 * @package HTW-Admin
 * @subpackage scripts
 */
class Scripts extends CI_Controller {

  function __construct()
  {
    parent::__construct();
    $this->config->setSite('hiretheworld');
    // ini_set('memory_limit', '64M');
  }

  function copyFilesWrapUp()
  {
    set_time_limit( 300 );
    ini_set('memory_limit', '128M');

    $result =
      $this->db
      ->select('dt_files.*, ADDDATE(dt_projects.start_date, dt_projects.length) as end_date', false)
      ->join('dt_projects_winners', 'dt_projects_winners.id = dt_files.projects_winners_id')
      ->join('dt_projects', 'dt_projects.id = dt_projects_winners.project_id')
      ->where('dt_files.name IS NOT NULL', NULL)->where('dt_files.name !=', '')->get('dt_files')->result();

    foreach( $result as $project )
    {
      if ($project->end_date == NULL)
      {
        $project->end_date = time();
        $project->end_date = date('Y-m-d H:i:s');
      }
      $this->db->insert('files', array('name'=>$project->name, 'hashed_name'=>$project->name, 'source_id'=>$project->projects_winners_id, 'date'=>$project->end_date , 'type'=>6, 'deleted'=>0));
    }
  }

  function copyFilesCandidates()
  {
    set_time_limit( 300 );
    ini_set('memory_limit', '128M');

    $result = $this->db->where('file IS NOT NULL', NULL)->where('file !=', '')->get('fr_candidates')->result();

    foreach( $result as $candidate )
    {
      $this->db->insert('files', array('name'=>$candidate->file, 'hashed_name'=>$candidate->file, 'source_id'=>$candidate->id, 'date'=>$candidate->activity_date, 'type'=>7, 'deleted'=>0));
    }
  }

  function copyFilesMessages()
  {
    set_time_limit( 300 );
    ini_set('memory_limit', '128M');

    $result = $this->db->where('file IS NOT NULL', NULL)->where('file !=', '')->get('messages')->result();

    foreach ( $result as $message )
    {
      $this->db->insert('files', array('name'=>$message->file, 'hashed_name'=>$message->file, 'source_id'=>$message->id, 'date'=>$message->date_sent, 'type'=>8, 'deleted'=>0));
    }
  }

  // function copyFilesComments()
  // {
  //   set_time_limit( 300 );
  //   ini_set('memory_limit', '128M');

  //   $result = $this->db->where('file IS NOT NULL', NULL)->where('file !=', '')->get('comments')->result();

  //   foreach ( $result as $comment )
  //   {
  //     $this->db->insert('files', array('name'=>$comment->file, 'hashed_name'=>$comment->file, 'source_id'=>$comment->id, 'date'=>$comment->date, 'type'=>9, 'deleted'=>0));
  //   }
  // }

  function copyFilesPortfolio()
  {
    set_time_limit( 300 );
    ini_set('memory_limit', '128M');

    $result = $this->db->where('image IS NOT NULL', NULL)->where('image !=', '')->get('portfolio')->result();

    foreach ( $result as $portfolio )
    {
      if ($portfolio->ddate == NULL)
      {
        $portfolio->ddate = time();
        $portfolio->ddate = date('Y-m-d H:i:s');
      }
      $this->db->insert('files', array('name'=>$portfolio->image, 'hashed_name'=>$portfolio->image, 'source_id'=>$portfolio->id, 'date'=>$portfolio->ddate, 'type'=>11, 'deleted'=>0));
    }
  }

  function correctProfileCompleteness()
  {
    $this->load->model('htw_user','user',true);
    $incomplete_users = $this->user->get(array('profile_completeness' => 0));
    foreach ($incomplete_users as $incomplete_user)
    {
      $this->user->read($incomplete_user->id);
      $this->user->searchAcceptance();
    }
  }

  //Has been run on live. Remove once we confirm it worked
  function subscribeUsersJobExpiry()
  {
    $this->load->model('subscription','subscription',true);
    $this->load->model_only('systemlog');
    $this->load->model('job','job',true);
    $this->load->helper('array');
    $job_class = get_class($this->job);

    $subscribed_users_query_result = $this->db->select('user_id')->from('subscriptions')->where('message_type', 3011)->get()->result();
    $subscribed_users = extract_subelements_from_array($subscribed_users_query_result, 'user_id');
    $users = $this->db->select('id')->from('users')->where_not_in('id', $subscribed_users)->get()->result();

    $i = 0;
    foreach ($users as $user)
    {
      if ($i % 400 == 0)
      {
        set_time_limit( 30 );
      }
      echo $user->id."<br /><br />";
      $this->subscription->add($user->id, $job_class, SystemLog::getMessageOffset($job_class, job::$_LOG_TYPES['pending_expiry_message']));
      $i++;
    }
  }

  public function addUserSettings()
  {
    set_time_limit(30000000000000000);
    $this->load->model('notification', 'notification', true);
    $notifications = $this->db->select('notifications')->from('users')->group_by('notifications')->get()->result();

    $temp = array();
    foreach(notification::$_NOTIFICATIONS as $id => $cur)
    {
      $temp[$cur['parent']][] = $id;
    }

    foreach($notifications as $noti)
    {
      $sets = explode('|', $noti->notifications);
      foreach(notification::$_SUB_GROUPS as $id => $event)
      {
        if( !array_key_exists($id, $temp) )
          $wants_email = 0;
        else
        {
          $intersects = array_intersect($temp[$id], $sets);
          $wants_email = (empty($intersects))? 0 : 1;
        }
        $this->db->query(
          "INSERT INTO users_settings (user_id, event_id, wants_email, wants_sharing) SELECT id, $id, $wants_email, 0 from users where notifications = '{$noti->notifications}'"
        );
      }
    }
    echo 'done';
  }

  // make sure addUserSettings is run before this
  public function fixNotifications()
  {
    $notifications = $this->db->select('notifications')->from('users')->group_by('notifications')->get()->result();

    foreach($notifications as $noti)
    {
      $notis = explode('|', $noti->notifications);
      $temp = '';
      foreach($notis as $cur)
      {
        $pos = strpos($cur, '_');
        if($pos !== false)
        {
          $day = explode('_', $cur);
          $temp .= '26_'.$day[1].'|';
        }
      }
      $this->db->update('users', array('notifications'=>$temp), array('notifications'=>$noti->notifications) );
    }
  }

  function subscribeUsersContestExtension()
  {
    $this->load->model('subscription','subscription',true);
    $this->load->model_only('systemlog');
    $this->load->model('project','project',true);
    $this->load->helper('array');
    $project_class = get_class($this->project);
    $message_type = SystemLog::getMessageOffset($project_class, project::$_LOG_TYPES['paid_extension']);

    $subscribed_users_query_result = $this->db->select('user_id')->from('subscriptions')->where('message_type', $message_type)->get()->result();
    $subscribed_users = extract_subelements_from_array($subscribed_users_query_result, 'user_id');
    $this->db->select('id')->from('users');
    if (!empty($subscribed_users))
      $this->db->where_not_in('id', $subscribed_users);
    $users = $this->db->get()->result();
    $i = 0;
    foreach ($users as $user)
    {
      if ($i % 400 == 0)
      {
        set_time_limit( 30 );
      }
      echo $user->id."<br /><br />";
      $this->subscription->add($user->id, $project_class, $message_type);
      $i++;
    }
  }

  function createEntryThumb($entryId)
  {
    $this->load->model('entry');
    $this->load->library('s3');
    $this->load->helper('s3_auth');

    $this->entry->read($entryId);

    $bucket = $this->entry->project()->bucket();
    $container = $this->config->item('container_bucket');

    $image = $this->s3->getObject($this->entry->name(), $bucket);
    $link = './application/tmp/'.$this->entry->name();
    file_put_contents($link, $image);

    $this->entry->createThumb($link);
    unlink($link);
  }

  function toPNG()
  {
    set_time_limit( 30000000000000 );
    $this->load->model('portfolio');
    $this->load->library('s3');
    $this->load->helper('s3_auth');
    $this->load->helper('file');
    $portfolios = $this->db->get('portfolio_item')->result();
    foreach( $portfolios as $portfolio )
    {
      $this->portfolio->load( $portfolio ); 
      if( $this->portfolio->file()->exists() )
      {
        $file = file::$_UPLOAD_PATH.$this->portfolio->file()->hashed_name;
        $content = $this->s3->getObject( $this->portfolio->file()->hashed_name, $this->portfolio->file()->type()->bucket );
        file_put_contents($file, $content);
        $mime = get_mime_by_info( $file );
        if( strstr( $mime, 'image' ) !== false and strstr($mime, 'png') === false )
        {
          convert_to_png($file);
          $file_info = explode('.', $this->portfolio->file()->hashed_name);
          $file_info[ count( $file_info ) - 1 ] = 'png';
          $hash_name = implode('.', $file_info);

          $name = $this->portfolio->file()->name;
          $name = explode('.', $name);
          $name[ count($name) -1 ] = 'png';
          $name = implode('.', $name);
          $this->portfolio->file()->name = $name;
          $this->portfolio->file()->temp_path = file::$_UPLOAD_PATH.$hash_name;
          $this->portfolio->file()->hashed_name = $hash_name;
          $this->portfolio->file()->mime_type = $mime;
          $this->portfolio->file()->in_bucket = 0;
          $this->portfolio->file()->save();
        }
      }
    }
  }

  function createPortfolioThumb()
  {
    echo "start<br />";
    set_time_limit( 30000000000000 );
    $this->load->model('portfolio');
    $this->load->library('s3');
    $this->load->helper('s3_auth');

    $portfolios = $this->db->get('portfolio_item')->result();
    $bucket = "porfolio-images";
    echo $bucket.'<br />';
    foreach($portfolios as $portfolio)
    {
      $this->portfolio->load( $portfolio );
      if( $this->portfolio->file()->exists() and !$this->portfolio->file()->createThumb() )
      {
        echo ' For file id '. $this->portfolio->file()->id.' and name '.$this->portfolio->file()->hashed_name.' we have this error: '.$this->image_lib->display_errors().'<br />';
      }
    }
    echo 'done';
  }

  function addMimeTypes()
  {
    set_time_limit( 30000000000000 );
    $this->load->model('file');
    $this->load->helper('file');
    $this->load->library('s3');
    $files = $this->file->all();
    foreach ($files as $file)
    {
      if( !empty( $file->hashed_name ) and empty( $file->mime_type ) )
      {
        $this->file->load( $file );
        $file = file::$_UPLOAD_PATH.$this->file->hashed_name;
        $content = $this->s3->getObject( $this->file->hashed_name, $this->file->type()->bucket );
        file_put_contents($file, $content);
        $this->file->mime_type = get_mime_by_info( $file );
        if( $this->file->mime_type === false )
          unset( $this->file->mime_type );
        $this->file->save();
        unlink( $file );
      }
    }
  }

  function saveJob($jobId)
  {
    $this->load->model('job');
    $this->job->read($jobId);
    $this->job->save();
  }

  function saveContest($contestId)
  {
    $this->load->model('project');
    $this->project->read($contestId);
    $this->project->save();
  }

  public function correctSubscription()
  {
    $this->load->model('htw_user');
    $users = $this->db->query('select c.user_id id from contractors c, users u where  not exists (select * from users_system_messages m where c.user_id=m.user_id and m.message_id=5) and u.id=c.user_id and u.last_active>\'2011-08-01\'')->result();
    foreach ($users as $user)
    {
      $this->htw_user->read($user->id);
      $this->htw_user->recordSystemMessageAction('complete_subscription', 'close');
      echo $user->id;
    }
  }

  public function updateUserProfileCompleteness()
  {
    $this->load->model('htw_user');
    $users = $this->htw_user->get('users');
    foreach($users as $user)
    {
      $this->htw_user->read($user->id);
      $this->htw_user->updateProfileCompleteness();
    }
    echo "Done";
  }

  function sendMail()
  {
    $this->load->helper('email');
    $this->load->model('htw_user', 'user', true);
    $users = $this->user->db->query("
      select users.*
      from users
      where users.user_name IN ('Jackrabbit','rohmatjuni','ginalin','scott_c','nonoy11','aathipandian','Rocker','junekidamaru','bent','curtis','Miche2525','sc','ewaller','TahiaDesign','Sotiris','NickHolmesHolmes','DeannaAnderson','KRISPOR','SonicStrings','Nanthu','garyjjones','kelbernal','kkatyus','graphicsyndicate','ShineDesign','gisting','sansun007','mangeorge','jecoaff','karmadesigner','SorenCreativeDesign','absoluca','gentursuria','r6y6a6n','Harlym','jeloboy','mian4work','idlefreebird','nightday','Shubhroneel','careolyn','Sally Lambert','ElisG','SamChanchan','aesthetic007','johnsonpr','Peter','misslok','Val','twinR','mreles','darpingcharloulie','bo_junior','mariapriya','tokianuki','tokianuki','pinkstorm','elvandar','weinna','prezmedia','logotweek','mikekoubou','mikekoubou','alylbaker','alylbaker','IlianaK.','hecho','whoisntjohngalt','gabinet.co.uk','thesadad','checkers','ndy-design','ragingjd','sabhariprasad','shelbybarnes','kichael','brookerag','freeter1','Marta','samtestingfreelancer','rhian029','fredddy','Tantowi','meriza rachelin','brodjob','gomino','rick','easylearn','kurtdani','ovieth tsuyu','enzidesign','suke','vonwalton','tygraphics','jeddaryl','anggasgira','rasharahal','spotonmusic','sandesign','GeMo','yaoshe','vasile2','lacik','gdmilabo','gdmilabo','Monom','davyassin','rgylen','printaboy','shinchan62','gfreemanart','cinemad','elli.genie','mochamachi','anna7278','reeandra','khalee','rugarte','ravallejera','Artoire','ideaguy','Trinova','tampang2011','thomas121','lochan2','judistrawberry','ericolisboa','Original','Original','kreativeFingers','myrtouela','bev','whitneyholland','noelcastro','sofyou','ndstr','tutimich','dutareza','katesrobyn','Becca','since thursday','paradocity','andrehul','ferdyceplok','zack_lee','Jonnyabs','troy.L','mtdesign','kato','kami_h','merelyverygood','Hennell','Milone','musica213','Jaydaniels','lilis','laurayw','barbaraaraya','avalos','a','slaine_bettyful','grifterprime','Deni','Moag13','Rayen','smith1979','Chettar1214','nitishguptakir','rawlatitudes','ugartedruben','ftw','ugarteruben','zachdaulton','acwinwong','quibuyen_rowena','ex_tr3me07','ex_tr3me07','timchow','SMORTEN','jordan1991','jason1','tkfilm','collinm6','azizdhamani','jondanguilan','jondanguilan','williamwrockwell','pdrasko','AdamTemple','Roush Designs','Juan Jose Sotelo','chimpiki','zedsdead','chubi_15','nate6273','iambienz','davidiaz23','kkilco200','hearyztheano','rzfzfmeqzias','m.hillar','randomatbest','Johnny Coughlin 2','jgoodon','realityjk','HTW','Fragment','jianaustin','jianaustin','aceaustria','nhine18','ppanteleakos','ekoso','DArsenault22','Linescrew','theprinceofpie','Esther','BKinger','jaynay57','Shazanah','bocha','Robertson','Lomax','datapicard','Adrian Horvath','hayat787','joehans','jerald','Huka-Huka','avclubvids','Dgoudie','mattwhammer','shan.parmar','sdburbank','scott','limaunsur','patrick  singh','navs','SanjayJ','Jimi Cuell','jamescuell','ContactParagone','markrigler','Werther','0045de','anchorboltstudios','mario','Hasan','Jonmrose','tupholme','TallOrder','johnnypanzo','BCK','firmanstories','iKra','massanie_tari','Ulderick','Jeremiah Stanley','philasko','tobitegboje','mwarren86','ealiya','ngfocus24','Rmah','kmila111','SheIsSoLush','Hjeron','tkomori','Dustree','happyjoel','PrairieCoastFilms','RYCSLK','jamdol','geotony777','assemblyproductions','mrwaynechung','OneCosmonaut','nelsonguerrarojas','Neimuntas','jerinkid','Derek','mgch','Galen Brown','marise','Tikital','angelodago','HiTech','Test1','VioletaCotero','Moto','Jimmyjumpnjive','jakedsnake','rmalone','Kadik','mksnyder1990','domozoo','tgalang','cella123','nextlevel1','Ramy','Videodrome','IronicTShirt','Latham Film','mpurp','sabidi20','dcgott','NoLyfeEnt','Jrdmedia','kael','Zeek Earl','jorgeferes','jleproductions','LameDuckAsylum','4Norsemen','robken0174','LaughDog','FrankTheTank','Donia','LaDonia','Recondo','bjohnso33','SmokingChicken','derobert','corestudios','Grenar','jacenK','MKULTRA76','Beau.Design','jarbal73','brandond','ZygaMedia','azeus2','heyj6','lainmejia','Jeremy Wechter','johnkk','xaviernator','dragomran','bipinjnath','rbengtsson','stephenm','keith','rmfurqan','jbinder','SHRED246','jas34','Luis Marin','cheureaux','TCA Media','ppondpost','solution','Jman3743','beaudavismultimedia','mattdickey','stanley237','danballuff','Tesla','vadimus','plasti75','aksaklani','AngelikA','goffaramma','anna404','dottenbreit','L-SCHLEGS','Jay Parikh','cristinaist','jehniferbenoit','focks','rpavon','mattkalinowski','VishComm','edgar.rosa','Yaowa','dougsnip','okimangelo','rebelapotheosis','-Brian-','hellofriend','aeproductions','farjasum','moimeme','lucabis','anto215','Bvocunit','briankauf','Idan Menin','MaxDionne','agitator','arash.afrooze','bennie2010','jfilms','Saurabh Sikka','vicentiugarbacea','nishant202','nhale','Justin Bertrand','bradam2711','evantest','micabradley','mindeyes','luciavarni','chadapearce','danbo','mira','McCormick','ineedrevelation','raymundo','doedheth','HerbertBros','knnt89','Segadx','davidplusplus','Booga','Mquental','indieshane','Fabbio','nickels','test2','phoenixfilms','nsa27','VictoriaR','lols','SuperClark','jaescor','roots','9i9i','Mark','hillarypierce','jeffrock1','pharhaanxapher','Jaycim87','ryantheisen330','Jillibean64','psychohelmer','sanaattiq','CoryColer','DynamicDru','Daniel Ceccorulli','Hari Kapoor','Daniel Nehme','clovenguth','DavidNMedia','Travis Blackwell','Roland Moreau','_marin','Jackm','cfeldman10','cygb','markus','awangsuhartomo','Adam Thorsfeldt','d-yehia','issamali','jdeschutter','kcxxcz','Goose','liamgideon','vicentiu.garbacea','Jeremy W','fotogrrl','cal3star','younesdory','dahjoat','doruker','Sebmasse','marszal929','gege','knightskyproductions','wjohnston','barrybrown5','ffilms','cs','houstonz924','odt241','Nestor','Bachua','shashankgupta','SteveK','keithcarter','noshad246','michellengai-a','michelle-b','brooklotzkar','new.world.banana.producti','asakb24','joshhasty','Lefky','Tidwell791','noeldperez','joedirector','VideoSnapScott','TSwiernik','hypersonik','devsam-f','mcgrathdar','infamousfilmzz21','jjdelorimier','guyspaull','fennerjw','DavidBrownTV','couchfort','jannu','jannu','Jon','rembrandtjurin','rekeenan','dmilner1986','jeffbrandt','Nana','muttchild','JNXSOFT','Skapo','barryseybert','blackwellproduction','dx8it','K_Knight','lmahone','JonathanKoh','Mediarezstudio','Reezy','DTFProductions','David Newton Dunn','kylekroz','1308films','ecllin','lancelotedward','anelle','grichard','fmimpulse','immediateinfo','Creative931','Wiley Lawson','Dr.Logo','crtcaldwell','mnski.apol','mandragorian','wesleyhouston','Lukowichmedia','cambrosio','joebiggsmedia','mreed99','Joel McCarthy','payaa','rtc1085','bottle','asura20000','Tobin Gannon','ricrock22','wmueller5','jeydoublecee','sonofacrow','morgochapman','adorante3','m.sanogueira','BuBaH91','rugarte1','mindmedia','markos0091','ryanessery','sbchapman89','adamg30','peterb40','nico_soriano','dlcatherwood','afroflix','Daniel Jones','green','paulmjoseph13','coraljo','msanogueira','Jeff Chan','stammy','Misael','Jarts1985','hongyanh','NaYaKno','fernandokz','royceda510','OreoCookie','boydrr','ikiyubara','kbproductions','bodenseebob','Dreamheadz','maddhatter_21','Stephan DuVal','fightstacy','victory_im','vivianchan','yermi','sparrow','alexrogozea','Yoda','thenowhereman','iduy dz','humblemonarch','uzumaki','Dlamx','meditatingbunnystudio','valadis','silvaalan','Ernie P','domnero','InnovativeVideo','byrnesmarie','StudioJR360','ysaac007','cdiego91','nbmedia12','deux','louc4u','carol056','phillips','alessandro','RichardLalonde','vimanti','sf7','Koeifan','kipradt','POoZA','greatslave0','gianper','pgw','AustynJeffs','Transmuted','nelsonramm','eluxent','gerry','Marianna','fredrikhlmbrg','dalinka','minicapy','chandezin','sierrat','kimpuler','crayonfire','hwthompson','DocHollywood','stephensawchuk','froozle','dstlry','kxaproductions','dannyajm','keekee360','keekee360','Samslug','William Medina','Rami') group by users.id")->result();
    $data['recipients'] = '';
    $data['from']['email_address'] = 'evan@hiretheworld.com';
    $data['from']['name'] = 'Evan Duxbury';
    $data['reply_to']['email_address'] = 'evan@hiretheworld.com';
    $data['reply_to']['name'] = 'Evab Duxbury';
    $data['subject'] = 'Viral Video Contests Re-Launch';
    $data['exclude_footer'] = true;
    $br = '';
    foreach( $users as $user )
    {
      $data['recipients'] .= $br . $user->email_address;
      $br = ',';
    }
    sendMassEmail('emails/tips', $data);
  }

  /**
   * Adds the new notification columns for all the users
   *   -New Question Posted
   *   -Comment Reply
   *   -New Clarification posted by the job owner
   */
  public function updateNotifications()
  {
    $users = $this->db->get('users')->result();
    foreach($users as $user)
    {
      $this->db->insert('users_settings', array( 'user_id'=>$user->id, 'event_id'=>'32', 'wants_email'=>'1', 'wants_sharing'=>'0' ));
      $this->db->insert('users_settings', array( 'user_id'=>$user->id, 'event_id'=>'33', 'wants_email'=>'1', 'wants_sharing'=>'0' ));
      $this->db->insert('users_settings', array( 'user_id'=>$user->id, 'event_id'=>'34', 'wants_email'=>'1', 'wants_sharing'=>'0' ));
    }
  }

  /*function fixNotifications()
  {
    $this->load->model('htw_user', 'user', true);
    $filters = $this->db->where('name', 'Open Jobs & Contests')->get('users_filters')->result();
    $counter = 0;
    foreach( $filters as $filter )
    {
      $this->user->read( $filter->user_id );
      if( $this->user->exists() and !$this->user->prefers(37) and !$this->user->isClient() )
      {
        $this->user->notifications .= '37|';
        $this->user->save();
        $counter++;
      }
    }
    echo $counter;
  }

  function fixFilters()
  {
    $this->db->query("UPDATE users SET notifications = '1|2|3|4|5|6|7|9|10|11|12|13|15|16|17|19|21|22|24|25|26|28|30|31|32|33|36|38|41|51|52|54|56|58|1|3|4|5|6|8|9|10|11|12|13|14|17|18|19|20|21|22|23|27|29|30|31|32|35|37_2|37_4|37_6|38|39|40|50|52|53|54|' WHERE notifications IS NULL AND id > 3209");
    $this->db->query("UPDATE users SET notifications = REPLACE(notifications,'37_3|37_6','37_2|37_4|37_6') WHERE notifications LIKE '%37_3|37_6|%'");

    $subs = $this->db->order_by('id','desc')->get('users_filters')->result();
    $counter = 0;
    foreach( $subs as $sub )
    {
      $this->db->query( "DELETE FROM users_filters WHERE `name` = 'Open Freelance Jobs' AND display_order = 0 AND sort_order = 'time|amount|total|entries|type' AND global_status_mask = 6 AND modified_low = '-1.00' AND modified_high = '-1.00' AND time_low = '-1.00' AND time_high = '-1.00' AND amount_low = '-1.00' AND amount_high = '-1.00' AND total_low = '-1.00' AND total_high = '-1.00' AND entries_low = '-1.00' AND entries_high = '-1.00' AND user_id = ".$sub->user_id);
      $counter++;
    }
    echo 'deleted '.$counter;

    $this->db->query("UPDATE users_filters SET `name` = 'Open Jobs & Contests', subcategory_list_freelance = '{\"0\":0}', subcategory_list_contest = '{\"0\":0}' WHERE `name` = 'Open Design Contests' AND display_order = 0 AND sort_order = 'time|amount|total|entries|type' AND global_status_mask = 6 AND modified_low = '-1.00' AND modified_high = '-1.00' AND subcategory_list_contest = '{\"3\":3}' AND subcategory_list_freelance = '' AND time_low = '-1.00' AND time_high = '-1.00' AND amount_low = '-1.00' AND amount_high = '-1.00' AND total_low = '-1.00' AND total_high = '-1.00' AND entries_low = '-1.00' AND entries_high = '-1.00'");
  }*/
}
