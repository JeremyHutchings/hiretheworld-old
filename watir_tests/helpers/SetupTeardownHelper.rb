
module Test
  module Unit
    class TestSuite
      alias :old_run :run
      def run(result, &progress_block)
        old_run(result, &progress_block)
        File.open('errors.log', 'w'){|f|
          result.faults.each{|err|
            case err
              when Test::Unit::Error, Test::Unit::Failure
                f << err.test_name
                f << "\n"
              #not in log file
              when Test::Unit::Pending, Test::Unit::Notification, Test::Unit::Omission
              end
          }
        }
      end
    end
  end
end

module SetupTeardownHelper

  def windows?
    #add more platforms here if needed
    if RUBY_PLATFORM.downcase.include?("i386")
      return true
    else
      return false
    end
  end

  def prime_database

    db = YAML.load(ERB.new(File.read(File.dirname(__FILE__) + "/../config/database.yml")).result)
    db_host     = db['local_test']['host']
    db_username = db['local_test']['username']
    db_password = db['local_test']['password']
    db_database = db['local_test']['database']
    $dbh = Mysql.real_connect(db_host, db_username, db_password, db_database)
    if windows?
      directorylist = %x[echo SET FOREIGN_KEY_CHECKS=0; call selenium_truncate; SET FOREIGN_KEY_CHECKS=1; | mysql -uroot htw_test]
    else
      directorylist = %x[echo 'SET FOREIGN_KEY_CHECKS=0; call selenium_truncate; SET FOREIGN_KEY_CHECKS=1;' | mysql -uroot htw_test]
    end
  end

  def wait_for_jquery
    $b.div(:id, 'ajax-loader').wait_while_present
    $b.wait_until{ $b.execute_script('return typeof jQuery != \'undefined\' ? jQuery.active == 0 && jQuery(\':animated\').length == 0 : true') }

    if $b.div(:id, 'ajax-error').exists?
      assert_false true
    end
  end

  def wait_for_spinner
    $b.div(:id, 'working-modal').wait_while_present
    $b.wait_until{ $b.execute_script('return typeof jQuery != \'undefined\' ? jQuery.active == 0 && jQuery(\':animated\').length == 0 : true') }

    if $b.div(:id, 'ajax-error').exists?
      assert_false true
    end
  end

  def make_browser
    if windows?
      $browser = 'ie' if $browser.nil?
    else
      $browser = 'chrome' if $browser.nil?
    end
    $site = 'http://test.localhost' if $site.nil?

    if $headless
      require 'headless'
      $headless = Headless.new
      $headless.start
    end

    if $browser == 'chrome'
      $b = Watir::Browser.new :chrome
    elsif $browser == 'firefox'
      $b = Watir::Browser.new :ff
    elsif $browser == 'ie'
      $b = Watir::Browser.new :ie
    end

    jquery_check = Proc.new do
      wait_for_jquery
    end

    $b.add_checker(jquery_check)

    $timeout_length = 30

    begin
      Timeout::timeout($timeout_length)  do
      $b.goto $site
    end
    rescue Timeout::Error => e
      puts "Page load timed out: #{e}"
      retry
    end
  end

end
