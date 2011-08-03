Run all the files in the sql subdirectory
- files are run in alphabetical order
- file names must NOT contain a '.' UNLESS
  - it comes just before the sql extension OR
  - it is a environment-specific file

Currently recognized environment names are:
- local
- dev
- stage
- prod

The default name is 'local'.  To use this script on other
environments, supply the name as the first argument: e.g.
  db_upgrade_from_production.php dev

The files in the sql subdirectory are moved to the 'sql/done'
subdirectory after they are run - only on the 'prod' environment.
These files may be deleted from the 'sql/done' directory after a
new revision of the production branch is deployed on live.

Suggested names for .sql files are the same name as the branch, but
with _<number> suffixes if there are more than one (these will be
run in order).  i.e. <branch>_<number>.sql

Note that with the current environment names, the bare .sql
extension will always run last.  If it needs to run in a different
order, use the suggested _<number> suffix form.

Note also that if you are adding or removing a table, you may need to
edit db_clean_local.php so that it is properly cleaned for unit tests.

-------------------------------------------------------------------

After the sql files in a branch have been run on production, delete
the sql files from the branch.  Merge the deletions to master, and
then to production to prevent the sql files from being used again.
