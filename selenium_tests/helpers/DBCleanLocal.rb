#!/usr/bin/ruby
require "rubygems"
require "optparse"
require "mysql"
require "yaml"
require "erb"

if( File.dirname(__FILE__) != 'helpers' and File.dirname(__FILE__) != './helpers' and !(File.dirname(__FILE__) =~ /selenium_tests\/helpers$/))
  puts File.dirname(__FILE__) 
  puts 'Please call this from the selenium_tests root directory!'
  exit
end

db = YAML.load(ERB.new(File.read(File.dirname(__FILE__) + "/../config/database.yml")).result)
db_host     = db['local']['host']
db_username = db['local']['username']
db_password = db['local']['password']
db_database = db['local']['database']

dbh = Mysql.real_connect(db_host, db_username, db_password, db_database)

tables = Array[
  'addresses',
  'campaigns',
  'client_comments',
  'client_ratings',
  'comments',
  'companies',
  'contest_answers',
  'dt_clients_logos',
  'dt_designs_comments',
  'dt_entries',
  'dt_entries_votes',
  'dt_files',
  'dt_ndas',
  'dt_prizes',
  'dt_projects',
  'dt_projects_comments',
  'projects_features',
  'dt_projects_file_formats',
  'dt_projects_files',
  'dt_projects_styles',
  'dt_projects_watchers',
  'dt_projects_winners',
  'dt_users',
  'dt_winners_comments',
  'expenses',
  'fr_assignments',
  'fr_assignments_hours',
  'fr_candidates',
  'fr_candidates_comments',
  'fr_hours',
  'fr_jobs',
  'fr_jobs_files',
  'fr_jobs_skills',
  'fr_users',
  'fr_users_education',
  'fr_users_employments',
  'it_users',
  'messages',
  'notifications',
  'payment_methods',
  'payments',
  'projects',
  'portfolio',
  'provider_comments',
  'provider_ratings',
  'sessions',
  'site_comments',
  'site_ratings',
  'st_users',
  'surveys',
  'tags',
  'users',
  'users_badges',
  'users_campaigns',
  'users_codes',
  'users_skills',
  'users_subcategories',
  'users_tokens',
  'users_types',
  'vt_client_bonuses',
  'vt_contests',
  'vt_contests_participants',
  'vt_contests_shares',
  'vt_entries',
  'vt_entries_bonuses',
  'vt_entries_comments',
  'vt_entries_demographics',
  'vt_entries_ranks',
  'vt_entries_referrers',
  'vt_entries_tags',
  'vt_entries_urls',
  'vt_entries_views',
  'vt_entries_votes',
  'vt_entry_url_shares',
  'vt_pitches',
  'vt_pitches_specs',
  'vt_prizes',
  'vt_users',
  'withdrawal_methods',
  'withdrawals',
  'system_log',
  'subscriptions',
  'users_filters',
  'projects_payment_methods'
]

#print "flushing tables..."
dbh.query('FLUSH TABLES;');
#puts "OK"

tables.each do | table |
  begin
    #print "trucating #{table}... "
    res = dbh.query("TRUNCATE TABLE #{table};")
    #puts "OK"
  rescue Mysql::Error => e
     puts "Error ##{e.errno}: #{e.error}"
  end
end

dbh.close if dbh

