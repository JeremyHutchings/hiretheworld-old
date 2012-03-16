SET RUNDB='db'

set argC=0
for %%x in (%*) do Set /A argC+=1

IF %argC%==0 GOTO :NOTEST

IF %argC% geq 2 SET RUNDB=%2;

if %RUNDB% == 'db' (
  echo DROPPING HTW_TEST DATABASE
  echo drop database IF EXISTS htw_test | mysql -uroot
  echo CREATING HTW_TEST FROM HTW
  echo create database htw_test | mysql -uroot
  mysqldump -uroot --opt --skip-comments --no-data htw > htw.sql
  mysql -uroot htw_test < htw.sql
  mysql -uroot htw_test < selenium_scripts.sql
)

if %argC% geq 3 (ruby %1 --name %3) else (ruby %1)
  
GOTO :END

:NOTEST
echo 'YOU FAIL. WHERE IS YOUR TEST NAME?';
:END