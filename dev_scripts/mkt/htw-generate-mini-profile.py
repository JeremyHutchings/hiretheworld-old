"""Outputs a mini-profile for a given set of user_id's. Outputs an html fragment as a file, plus the avatar image, for each one

Intended to be run locally, on an up to date database
to generate; not to be run on the live server.
This is for auto-generating static content, not dynamic.

"""

import sys
import os
import locale

import pymysql
import boto

import gravatar

image_path = sys.path[0] + '/../../mkt/images/avatars/'
s3_folder = 'avatars/thumbs'
profile_path = sys.path[0] + '/../../mkt/static/includes/mini-profiles/'

avatar_url = '<?=$img_path?>/avatars/'
profile_url = '/freelancer-profile/'
flag_url = '/application/images/flags/'

locale.setlocale(locale.LC_ALL, 'en_US.UTF-8')


def smart_truncate(content='', length=100, suffix='...'):
    return (content if len(content) <= length else content[:length - len(suffix)].rsplit(' ', 1)[0] + suffix)


# Get calling paramters
if len(sys.argv) < 2:
    print 'Usage: %s "\'user_name\',\'user_name\',\'user_name\',..." [description length]' % sys.argv[0]
    sys.exit(1)

user_names = sys.argv[1]

if len(sys.argv) > 2:
    description_length = int(sys.argv[2])
else:
    description_length = 150

conn = pymysql.connect(host="localhost", user="root", passwd="", db="htw")
users_cursor = conn.cursor(pymysql.cursors.DictCursor)
skills_cursor = conn.cursor(pymysql.cursors.DictCursor)

# Get user_id's for user_names passed in
users_sql = """select distinct
    users.id,
    user_name,
    lcase(users.user_name) as lcase_user_name,
    users.first_name,
    users.last_name,
    users.show_name,
    (select count(*) from users_badges where users_badges.user_id = users.id and users_badges.badge_id = 1) as `htw_approved`,
    coalesce(nullif(users.keyword_description, ''), nullif(users.about, ''), '') as description,
    users.email_address,
    users.title,
    users.private,
    users.avatar_type,
    countries.name as country_name,
    lcase(countries.code) as country_code,
    greatest(users.rating_client, users.rating_provider) as rating,
    users.hourly_rate,
    user_financial_activity.total_earned
from
    users
    inner join addresses on addresses.user_id = users.id
    inner join countries on addresses.country_id = countries.id
    inner join user_financial_activity on user_financial_activity.user_id = users.id
where
    user_name in (%s);""" % user_names

# print users_sql

users_cursor.execute(users_sql)
r_users = users_cursor.fetchall()

# print r_users

# loop through each user, download their avatar, output it along with their mini-profile
user_count = 0
for c_user in r_users:
    user_count += 1

    # Fetch and save the users avatar, if we don't already have it
    if not os.path.exists('%s%s.png' % (image_path, c_user['lcase_user_name'])):
        if c_user['avatar_type'] == 1:
            # Fetch from Gravatar
            mime, bytes = gravatar.get_image(c_user['email_address'])
            if mime == 'image/png':
                avatar_file = open('%s%s.png' % (image_path, c_user['lcase_user_name']), "wb")
                avatar_file.write(bytes)
                avatar_file.close()
            else:
                avatar_file = open('%s%s.tmp' % (image_path, c_user['lcase_user_name']), "wb")
                avatar_file.write(bytes)
                avatar_file.close()
                os.system('convert "%s%s.tmp" "%s%s.png"' % (image_path, c_user['lcase_user_name'], image_path, c_user['lcase_user_name']))
                os.remove("%s%s.tmp" % (image_path, c_user['lcase_user_name']))

        elif c_user['avatar_type'] == 2:
            # Fetch from s3
            s3 = boto.connect_s3()
            # We need to try it with .png and with no extension, because older ones are missing an extension.
            filetype = '.png'
            key = s3.get_bucket('htw').get_key('%s/%d%s' % (s3_folder, c_user['id'], filetype))
            if not key:
                filetype = ''
                key = s3.get_bucket('htw').get_key('%s/%d%s' % (s3_folder, c_user['id'], filetype))

            if key:
                # Output avatar image to appropriate place
                key.get_contents_to_filename('%s%s.tmp' % (image_path, c_user['id']))
                # Make sure it's a .png file - quite a lot of them aren't, even through they're .png files.
                os.system('convert "%s%d.tmp" "%s%s.png"' % (image_path, c_user['id'], image_path, c_user['lcase_user_name']))
                os.remove("%s%d.tmp" % (image_path, c_user['id']))
            else:
                print 'Missing image for user %d' % (c_user['id'])
                # print '%s%s%s' % (image_path, c_user['id'], filetype)

        else:
            print "Sorry, unknown avatar type for user %d" % (c_user['id'])

    # Output the users mini-profile, if we don't already have it
    if not os.path.exists('%s%s.html' % (profile_path, c_user['lcase_user_name'])):
        if c_user['show_name']:
            output_name = c_user['first_name'] + ' ' + c_user['last_name']
        else:
            output_name = c_user['user_name']

        # Fetch their skills
        # Currently profiles don't have featured skills, so we'll do our best to approximate
        skills_sql = """select
            skills.name as skill_name
            from
            users_skills
            inner join skills on skill_id = skills.id
            where user_id = %d
            and featured = 1
            order by level
            limit 5
            ;""" % (c_user['id'])

        skills_cursor.execute(skills_sql)
        r_skills = skills_cursor.fetchall()

        hourly_rate = ''
        if c_user['hourly_rate']:
            hourly_rate = 'Hourly Rate: %s' % (locale.currency(c_user['hourly_rate'], grouping=True))

        total_earned = ''
        if c_user['total_earned']:
            total_earned = '&nbsp;&#124;&nbsp;Total Earned: %s' % (locale.currency(c_user['total_earned'], grouping=True))

        s = ''
        # s += '<div class="span-%d%s" itemscope itemtype="http://schema.org/Person">\n' % (span, last_class)
        s += '  <div class="mini-profile frame grey">\n'
        s += '    <a href="%s" itemprop="url">\n' % (profile_url + c_user['user_name'])
        s += '      <div class="avatar">\n'
        s += '        <img src="%s%s.png" alt="" class="left" itemprop="image" />\n' % (avatar_url, c_user['lcase_user_name'])

        if c_user['htw_approved']:
            s += '        <img class="approved" src="/application/images/badges/htw-approved.png" title="HiretheWorld Approved Freelancer" />\n'

        s += '      </div>\n'
        s += '      <div class="left">\n'
        s += '        <h3 itemprop="name">%s</h3>\n' % (output_name)
        s += '        <span itemprop="address" itemscope itemtype="http://schema.org/PostalAddress">\n'
        s += '          <img src="%s%s_small.png" alt="" class="flag" />\n' % (flag_url, c_user['country_code'])
        s += '          <span itemprop="addressCountry">%s</span>\n' % (c_user['country_name'])
        s += '          <p>%s%s</p>\n' % (hourly_rate, total_earned)
        s += '        </span>\n'
        s += '        <img src="/application/images/stars/stars-%d.png" alt="Rated %d Stars" class="stars" />\n' % (c_user['rating'], c_user['rating'])
        s += '      </div>\n'
        s += '      <p class="about left">%s</p>\n' % (smart_truncate(c_user['description'], description_length))
        s += '      <hr />\n'
        s += '      <h4>Featured Skills</h4>\n'
        s += '      <div class="skills">\n'

        for c_skill in r_skills:
            s += '        <a href="%s" class="action yellow small">%s</a>\n' % (profile_url + c_user['user_name'], c_skill['skill_name'])

        s += '      </div>\n'
        s += '     </a>\n'
        s += '  </div>\n'
        # s += '</div>\n'

        profile_file = open('%s%s.html' % (profile_path, c_user['lcase_user_name']), "w")
        profile_file.write(s)
        profile_file.close()


users_cursor.close()
skills_cursor.close()
conn.close()
