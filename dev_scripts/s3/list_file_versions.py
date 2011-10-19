"""Lists the version of a given file. Expects you to pass in bucket name and file name.

Assumes s3://htw/ as the root.

"""

import sys
import boto
# from pprint import pprint

# get calling paramters
if len(sys.argv) != 3:
    print 'Usage: %s bucket_name file_name' % sys.argv[0]
    sys.exit(1)

bucket_name = sys.argv[1]
file_name = sys.argv[2]

s3 = boto.connect_s3()

print 'Name'.ljust(25), 'Id'.ljust(35), 'Size'.rjust(16), 'Last Modified'.ljust(25), 'Latest'.ljust(10), 'Deleted'.ljust(10)

for version in s3.get_bucket('htw').list_versions(prefix=bucket_name + '/' + file_name):
    # pprint(vars(version))
    print version.name.ljust(25), version.version_id.ljust(35), str(version.size).rjust(10) + ' bytes', version.last_modified.ljust(25), str(version.IsLatest).ljust(10), str(version.delete_marker).ljust(10)
