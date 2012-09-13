/*********************************************************************************
 * If you change this file, remember to apply your changes to KissMetric and the
 * Google document.
 *
 * Based on
 *   https://docs.google.com/a/hiretheworld.com/document/d/1Vvrpe_Nxt_KM3UGqDqCjyzdlj7j_gvDI3JCh4v0jrqM/edit#
 * Document Date:
 *   Jun/26/2012
 ********************************************************************************/

/*********************************************************************************
 *                          CONTEST REVENUE QUERIES                              *
 ********************************************************************************/


/*********************************************************************************
Started a Contest
  Event: Billed
  Property: Purchase Type = Contest Type (Logo Design, etc...)
  Property: Amount Billed = Total Charged for contest (without add-ons)
  Property: Billing Description = Charge for Starting a Logo Design Contest
*********************************************************************************/
select
  l.user_id as KM_PERSON,
  l.id as KM_LAST_RAN,
  unix_timestamp(convert_tz(l.modified, 'America/Vancouver', 'UTC')) as KM_TIME,
  l.debit as 'billing amount',
  concat(pt.name, ' Design Contest') as 'purchase type',
  concat('Charge for Starting a ', pt.name, ' Design Contest') as 'billing description',
  l.note as 'Billing Note'
from ledger l
join projects p on l.project_id = p.project_id
join dt_project_types pt on p.project_subcategory_id = pt.id
join dt_projects dt on p.project_job_id = dt.id
join users u on u.id = l.user_id
where l.credit = 0
  and l.status = 1
  and l.type IN (0, 16,1024,1056,16384) -- default,prize,fee,commission,taxes
  and (l.x_user_id is null or l.user_id != l.x_user_id) and l.x_project_id is not null
  and l.user_id IS NOT NULL
  and (l.attr & 32768 = 0)
  and l.attr != 4 -- Do not count refunds
  and p.project_type IN (2,4) -- DESIGN AND IDEA CONTESTS
  and p.project_fraud = 0 -- exclude fraudulent projects
  and u.exclude_from_analytics = 0

  -- assuming the starting fees/payments are done before the contest is actually
  -- started (+60, in case contest is started when the payment goes through)
  and unix_timestamp(l.modified) <= unix_timestamp(dt.start_date) + 60
  -- and l.id > $KM_LAST_RAN_FOR_THIS_QUERY
;

/*********************************************************************************
Refund a Contest
  Event: Billed
  Property: Purchase Type = Contest Type (Logo Design, etc...)
  Property: Amount Billed = Total Charged for contest (without add-ons)
  Property: Billing Description = Charge for Starting a Logo Design Contest
*********************************************************************************/
select
  inv.user_id as KM_PERSON,
  inv.id as KM_LAST_RAN,
  unix_timestamp(convert_tz(inv.created, 'America/Vancouver', 'UTC')) as KM_TIME,
  inv.amt_htw as 'billing amount',
  concat(pt.name, ' Design Contest') as 'purchase type',
  concat('Refund for a ', pt.name, ' Design Contest') as 'billing description',
  inv.note as 'Billing Note'
from invoices inv
join projects p on inv.project_id = p.project_id
join dt_project_types pt on p.project_subcategory_id = pt.id
join dt_projects dt on p.project_job_id = dt.id
join users u on u.id = inv.user_id
where ((action & 0xff080002) = 0x02080002
  or (action & 0xff040002) = 0x02040002)
  and (inv.status = 1 or (inv.status & 0x00008000 > 1)) -- completed or reversed invoices only
  and u.exclude_from_analytics = 0
  and p.project_type = 2
  -- and l.id > $KM_LAST_RAN_FOR_THIS_QUERY
;

/*********************************************************************************
Upgrades at Start
  Event: Billed
  Property: Purchase Type = Contest Initial Upgrade + (Extra Prize, Blind, etc...)
  Property: Amount Billed = Total Charged
  Property: Billing Description = Charge for an Initial Contest Upgrade
*********************************************************************************/
select
  l.user_id as KM_PERSON,
  l.id as KM_LAST_RAN,
  unix_timestamp(convert_tz(l.modified, 'America/Vancouver', 'UTC')) as KM_TIME,
  l.debit as 'billing amount',
  l.note as 'Billing Note',
  "Charge for an Initial Contest Upgrade" as 'billing description',
  CONCAT('Contest Initial Upgrade', ' ',
    CASE
      WHEN l.note LIKE '%Search%' THEN 'Search Exclusion'
      WHEN l.note LIKE '%Extension%' THEN 'Extension'
      WHEN l.note LIKE '%Prize for%' THEN 'Extra Prize'
      WHEN l.note LIKE '%Promo%' THEN 'Promotion'
      WHEN l.note LIKE '%Twitter%' THEN 'Twitter'
      WHEN l.note LIKE '%Non-Disclosure%' THEN 'NDA'
      WHEN l.note LIKE '%Flexible%' THEN 'Flexible'
      WHEN l.note LIKE '%Blind%' THEN 'Blind'
      WHEN l.note LIKE '%Privacy%' THEN 'Flexible'
      WHEN l.note LIKE '%tax%' THEN 'Taxes'
      ELSE 'Contest Initial Upgrade Unknown'
    END
  ) as 'Purchase Type'
from ledger l
join projects p on l.project_id = p.project_id
join dt_projects dt on p.project_job_id = dt.id
join users u on u.id = l.user_id
where l.credit = 0
  and l.status = 1
  and (l.type IN (1040) or (l.type = 16384 and l.note like '%features tax%'))    -- options OR features tax
  and (l.x_user_id is null or l.user_id != l.x_user_id) and l.x_project_id is not null
  and l.user_id IS NOT NULL
  and (l.attr & 32768 = 0)
  and l.attr != 4 -- Do not count refunds
  and p.project_type IN (2,4) -- DESIGN AND IDEA CONTESTS
  and p.project_fraud = 0 -- exclude fraudulent projects
  and u.exclude_from_analytics = 0

  -- assuming the starting fees/payments are done before the contest is actually
  -- started (+60, in case contest is started when the payment goes through)
  and unix_timestamp(l.modified) <= unix_timestamp(dt.start_date) + 60
  -- and l.id > $KM_LAST_RAN_FOR_THIS_QUERY
;

/*********************************************************************************
Upgrades during contest
  Event: Billed
  Property: Purchase Type = Contest During Upgrade + (Extra Prize, Blind, etc...)
  Property: Amount Billed = Total Charged
  Property: Billing Description = Charge for an Upgrade During a Contest
*********************************************************************************/
select
  l.user_id as KM_PERSON,
  l.id as KM_LAST_RAN,
  unix_timestamp(convert_tz(l.modified, 'America/Vancouver', 'UTC')) as KM_TIME,
  sum(l.debit) as 'billing amount',
  l.note as 'Billing Note',
  "Charge for an Upgrade During a Contest" as 'billing description',
  CONCAT('Contest During Upgrade', ' ',
    CASE
      WHEN l.note LIKE '%Search%' THEN 'Search Exclusion'
      WHEN l.note LIKE '%Extension%' THEN 'Extension'
      WHEN l.note LIKE '%Prize for%' THEN 'Extra Prize'
      WHEN l.note LIKE '%Promo%' THEN 'Promotion'
      WHEN l.note LIKE '%Twitter%' THEN 'Twitter'
      WHEN l.note LIKE '%Non-Disclosure%' THEN 'NDA'
      WHEN l.note LIKE '%Flexible%' THEN 'Flexible'
      WHEN l.note LIKE '%Blind%' THEN 'Blind'
      WHEN l.note LIKE '%Privacy%' THEN 'Flexible'
      WHEN l.note LIKE '%commission%' THEN 'Commission'
      WHEN l.note LIKE '%tax%' THEN 'Taxes'
      WHEN l.note LIKE '%fees%' THEN 'Fees'
      ELSE 'Unknown'
    END
  ) as 'Purchase Type'
from ledger l
join projects p on l.project_id = p.project_id
join dt_projects dt on p.project_job_id = dt.id
join users u on u.id = l.user_id
where l.credit = 0
  and l.status = 1
  and l.type IN (0, 16,1024,1040,1056,16384)
  and (l.x_user_id is null or l.user_id != l.x_user_id) and l.x_project_id is not null
  and l.user_id IS NOT NULL
  and (l.attr & 32768 = 0)
  and l.attr != 4 -- Do not count refunds
  and p.project_type IN (2,4) -- DESIGN AND IDEA CONTESTS
  and p.project_fraud = 0 -- exclude fraudulent projects
  and u.exclude_from_analytics = 0

  -- assuming the starting fees/payments are done before the contest is actually
  -- started (+60, in case contest is started when the payment goes through)
  and unix_timestamp(l.modified) > unix_timestamp(dt.start_date) + 60
  -- and l.id > $KM_LAST_RAN_FOR_THIS_QUERY

  group by p.project_id, date_format(l.modified, '%Y-%m-%e')
;

/*********************************************************************************
 *                        FREELANCE REVENUE QUERIES                              *
 ********************************************************************************/

/*********************************************************************************
Started a Job
  Event: Billed
  Property: Purchase Type = Budget Type (Basic, Verified, Highlighted)
  Property: Amount Billed = Total Charged (Basic = $0, Verified = $0, Highlighted = $20)
  Property: Billing Description = Charge for starting a Freelance Project
*********************************************************************************/
select
  j.owner_id as KM_PERSON,
  j.id as KM_LAST_RAN,
  unix_timestamp(
    convert_tz(
      COALESCE( l.modified, p.project_date ),
      'America/Vancouver', 'UTC'
      )
    ) as KM_TIME,
  if( l.debit IS NULL, 0, l.debit) as 'billing amount',
  t.name as 'Purchase Type',
  CONCAT(
    CASE l.type
      WHEN 1024 THEN 'Fee'
      WHEN 1056 THEN 'Commission'
      WHEN 16384 THEN 'Tax'
      ELSE 'No'
    END
    ,' ',CONCAT('Charge for starting a ', t.name ,' Freelance Project')) as 'billing description'
from projects p
left join ledger l on l.project_id = p.project_id
  and l.credit = 0
  and l.status = 1
  and l.type IN (1024,1040,1056,16384)
  and (l.x_user_id is null or l.user_id != l.x_user_id) and l.x_project_id is not null
  and l.user_id IS NOT NULL
  and (l.attr & 32768 = 0)
  and l.attr != 4 -- Do not count refunds
join fr_jobs j on p.project_job_id = j.id
join users u on u.id = j.owner_id
join budget_types as t on t.id = j.budget_type_id
where p.project_type = 3
  and j.status IN (2, 4) -- open or closed
  and u.exclude_from_analytics = 0
  and (l.modified is not null or p.project_date is not null)

--  and j.id > $KM_LAST_RAN_FOR_THIS_QUERY
;

/*********************************************************************************
Payment During a Job
  Event: Billed
  Property: Purchase Type = Interim Payment
  Property: Amount Billed = Total Charged
  Property: Billing Description = Freelance Project Interim Payment
*********************************************************************************/
select
  inv.id as KM_LAST_RAN,
  inv.user_id AS KM_PERSON,
  unix_timestamp(convert_tz(inv.created, 'America/Vancouver', 'UTC')) as KM_TIME,
  inv.amt_total as "billing amount",
  "Freelance Project Interim Payment" as 'billing description',
  "Interim Payment" as "Purchase Type"
from invoices  inv
join users u on u.id = inv.user_id
where (action & 0xff080002) = 0x02000002 -- Making sure payment is not final
  and (action & 0xff040002) = 0x02000002
  and (inv.status = 1 or (inv.status & 0x00008000 > 1)) -- completed or reversed invoices only
  and u.exclude_from_analytics = 0
-- and inv.id > $KM_LAST_RAN_FOR_THIS_QUERY
;

/*********************************************************************************
Completed a Job
  Event: Billed
  Property: Purchase Type = Final Payment
  Property: Amount Billed = Total Charged
  Property: Billing Description = Freelance Project Final Payment
*********************************************************************************/
select
  inv.id as KM_LAST_RAN,
  inv.user_id AS KM_PERSON,
  unix_timestamp(convert_tz(inv.created, 'America/Vancouver', 'UTC')) as KM_TIME,
  inv.amt_total as "billing amount",
  "Freelance Project Final Payment" as 'billing description',
  "Final Payment" as "Purchase Type"
from invoices  inv
join users u on u.id = inv.user_id
where ((action & 0xff080002) = 0x02080002
  or (action & 0xff040002) = 0x02040002)
  and (inv.status = 1 or (inv.status & 0x00008000 > 1)) -- completed or reversed invoices only
  and u.exclude_from_analytics = 0
-- and inv.id > $KM_LAST_RAN_FOR_THIS_QUERY
;

