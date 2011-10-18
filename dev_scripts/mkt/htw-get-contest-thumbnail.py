"""Outputs the winning image thumbnail for contests, for use on mkt landing pages.
Includes the 'view contest' flash at the top right.

Intended to be run locally, on an up to date database
to generate; not to be run on the live server.
This is for auto-generating static content, not dynamic.

"""

import sys
import pymysql
import boto
import os

image_path    = sys.path[0] + '/../../mkt/images/how-it-works/contests/samples/'
s3_image_path =                         '/images/how-it-works/contests/samples/'
flash_path    = sys.path[0] + '/../../mkt/images/viewContest.png'

# get calling paramters
if len(sys.argv) != 2:
    print 'Usage: %s <contest_id,contest_id,contest_id,...>' % sys.argv[0]
    sys.exit(1)

contest_ids = sys.argv[1]

conn = pymysql.connect(host="localhost", user="root", passwd="", db="htw")
cursor = conn.cursor()

# Get winners for contest id list passed in
winners_sql = """select
w.project_id,
w.entry_id,
concat('dt-',lower(c.name)) as bucket
from dt_projects_winners as w
inner join dt_projects as p on w.project_id = p.id
inner join dt_project_types as t on p.project_type_id = t.id
inner join categories as c on t.category_id = c.id
where w.project_id in (%s)
and prize_rank = 1;""" % contest_ids

cursor.execute(winners_sql)
r_winners = cursor.fetchall()

#print r_winners

# loop through each contest winner, download the winning image, resize it and output it
for r_winner in r_winners:
    c_id = r_winner[0]
    c_winner_id = r_winner[1]
    c_winner_bucket = r_winner[2]

#    w_url = 'https://s3.amazonaws.com/htw/dt-identity/' + str(c_winner_id) + '.png?AWSAccessKeyId=AKIAJEQUNA5JPPDTAGTA&Expires=1313099596&Signature=R31hIMLPOSgyTrJXBdVkcFx%2FrOQ%3D'

    s3 = boto.connect_s3()
    filetype = 'png'
    key = s3.get_bucket('htw').get_key('%s/%d.%s' % (c_winner_bucket, c_winner_id, filetype))
    if not key:
        filetype = 'jpg'
        key = s3.get_bucket('htw').get_key('%s/%d.%s' % (c_winner_bucket, c_winner_id, filetype))

    if key:
        key.get_contents_to_filename('%s%s.%s' % (image_path, c_id, filetype))
        if filetype == 'jpg':
            os.system('convert "%s%s.jpg" "%s%s.png"' % (image_path, c_id, image_path, c_id))

        os.system('convert -resize 208 "%s%s.png" "%scontest_%s_thumb.png"' % (image_path, c_id, image_path, c_id))
        os.system('composite -gravity NorthEast "%s" "%scontest_%s_thumb.png" "%sview_contest_%s.png"' % (flash_path, image_path, c_id, image_path, c_id))
        os.remove("%s%s.png" % (image_path, c_id))
        os.remove("%scontest_%s_thumb.png" % (image_path, c_id))
        # todo: Upload back to Amazon
        from boto.s3.key import Key
        b = s3.get_bucket('htw-mkt')
        k = Key(b)
        k.key = '%sview_contest_%s.png' % (s3_image_path, c_id)
        k.set_contents_from_filename('%sview_contest_%s.png' % (image_path, c_id))
        k.set_acl('public-read')
    else:
        print 'Missing image %d.png|.jpg for contests %d' % (c_winner_id, c_id)

#    print '%s%s.png' % (image_path, c_winner_id)
#    print w_url

cursor.close()
conn.close()
