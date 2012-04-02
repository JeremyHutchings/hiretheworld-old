-- drop index ledger_report_idx on ledger;
CREATE INDEX ledger_report_idx ON ledger(status, project_id, credit);