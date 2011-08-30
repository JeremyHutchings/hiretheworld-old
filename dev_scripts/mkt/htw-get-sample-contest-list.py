"""Outputs the HTML required for the content of the sample contest list

Intended to be run locally, on an up to date database
to generate the HTML content, which is then inculded
in the actual page; not to be run on the live server.
This is for auto-generating static content, not dynamic.

"""

import sys, MySQLdb

# get calling paramters
if len(sys.argv) != 2: 
    print 'Usage: %s <contest_id,contest_id,contest_id,...>' % sys.argv[0]
    sys.exit(1)

contest_ids = sys.argv[1]

conn = MySQLdb.connect (host = "localhost", user = "root", passwd = "elvnt8sk", db = "htw")
cursor = conn.cursor ()

# Get contests from id list passed in
contest_list_sql = """select 
    c.id,
    c.name,
    c.public_description as description,
    (select count(*) from dt_entries where dt_entries.project_id = c.id) as total_entries,
    (select sum(amount) from dt_prizes where dt_prizes.project_id = c.id) as total_prizes
    from dt_projects as c
    where c.id in (%s)
    order by c.id asc;""" % contest_ids

cursor.execute (contest_list_sql)
r_contests = cursor.fetchall ()

print '<table class="logo-design-projects span-24">'
print '  <thead>'
print '    <tr>'
print '    <th colspan="2" class="first">Logo Design Project</th>'
print '    <th class="prize">Prize Amounts</th>'
print '    <th class="entries">Entries</th>'
print '    </tr>'
print '  </thead>'

# loop through each contest and output each one as a row
for r_contest in r_contests:
    c_id = r_contest[0]
    c_name = r_contest[1]
    c_description = r_contest[2]
    c_entries = r_contest[3]
    c_prizes = r_contest[4]
    c_url = '/designtourney/project/%s/entries/%d' % (c_name.replace (' ', '-'), c_id)

    print '<tr>'
    print '<td class="span-2 center"><a href="%s"><img src="<?=$img_path?>/how-it-works/contests/samples/contest_%d_thumb.png" alt="" /></a></td>' % (c_url, c_id)
    print '<td class="span-16 last">'
    print '<div class="title"><a href="%s">%s</a></div>' % (c_url, c_name)
    print '<div><a href="%s">%s</a></div>' % (c_url, c_description)
    print '</td>'
    print '<td class="span-3 prize"><a href="%s">$%d</a></td>' % (c_url, c_prizes)
    print '<td class="span-3 last entries"><a href="%s">%d</a></td>' % (c_url, c_entries)
    print '</tr>'

print '</table>'
print

cursor.close ()
conn.close ()
