CREATE  OR REPLACE VIEW `reports_fr_projects_funnel` AS
SELECT
	 j . id AS id ,
	0 AS stage ,
	 j . last_change_date AS date FROM fr_jobs  j WHERE(( j . deleted  = 0)and( j . status IN (1, 3))and( j . last_change_date >'0000-00-00 00:00:00'))
UNION ALL SELECT
	 j . id AS id ,
	1 AS stage ,
	 j . publish_date AS date FROM fr_jobs  j WHERE(( j . deleted  = 0)and( j . status  NOT IN (1, 3))and( j . publish_date >'0000-00-00 00:00:00'))
UNION ALL SELECT
	 a . job_id AS id ,
	2 AS stage ,
	 j . publish_date AS date FROM( fr_jobs  j  JOIN  fr_candidates  a )WHERE(( a . job_id  =  j . id )and( j . deleted =0)and( a . status  NOT IN (1, 2, 5, 12)))
UNION ALL SELECT
	 i . job_id AS id ,
	3 AS stage ,
	 j . publish_date AS date FROM( fr_jobs   j  JOIN  fr_candidates  i )WHERE(( i . job_id  =  j . id )and( j . deleted =0)and( i . status IN(7, 8, 9, 10, 11)))
UNION ALL SELECT
	 s . job_id AS id ,
	4 AS stage ,
	 s . start_date AS date FROM fr_assignments  s WHERE( s . start_date IS NOT NULL)
 UNION ALL SELECT
	 s1 . job_id AS job_id ,
	5 AS stage ,
	 i1 . created AS date FROM(( projects   p1  JOIN  invoices   i1 )joIN fr_assignments  s1 )WHERE(( i1 . project_id  =  p1 . project_id )and( p1 . project_type =101)and( p1 . project_job_id = s1 . id ))
UNION ALL SELECT
	 s . job_id AS id ,
	6 AS stage ,
	 s . end_date AS date FROM fr_assignments  s WHERE( s . end_date IS NOT NULL);
