/* Anthony, 10/20 */
/* Close all ended postings */
update fr_jobs set status = 2 where status=6;
/* Open all hired postings that accept applications */
update fr_jobs set status = 4 where status=5 and accept_applications=1;
/* Close all hired postings that don't accept applications */
update fr_jobs set status = 2 where status=5 and accept_applications=0;