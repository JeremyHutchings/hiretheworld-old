import subprocess

def setup_module(module):
  subprocess.call(["echo 'SET FOREIGN_KEY_CHECKS=0; call selenium_truncate; SET FOREIGN_KEY_CHECKS=1;' | mysql -uroot htw_test"], shell=True)