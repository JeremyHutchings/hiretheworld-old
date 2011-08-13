#!/usr/bin/env python

"""Prompts you for a database choice, then deletes and recreates the htw symlink
 to point to that db.
 
 This allows you to switch which real database your fake htw db alias points to.

"""

import os, subprocess

if os.name == 'posix':
#    print os.listdir('/var/lib/mysql')
    print os.system('sudo ls -1F /var/lib/mysql')
#    proc = subprocess.Popen(["ls -1F /var/lib/mysql"], stdout = subprocess.PIPE, shell = True, bufsize = -1)
#    (out, err) = proc.communicate()
#    print out
elif os.name == 'nt':
    print 'Hellow Windows Guniea Pig! Please note: this code path is completetly untested and may set your computer on fire.'
    print 'It just implements what the MySQL docs say about db symlinking on Windows using fake symlinks: http://dev.mysql.com/doc/refman/5.0/en/windows-symbolic-links.html'
    print 'If this somehow turns out to work, then please remove this message. If not, please fixup, then remove this message.'
else:
    print '%: Uh..., barf?' % os.name
