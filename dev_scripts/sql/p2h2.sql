/* Anthony, 10/20 */
/* Close all ended postings */
update fr_jobs set status = 2 where status=6;