CREATE INDEX projects_by_public_order ON projects(sort_order, id) WHERE published = 1;
CREATE INDEX services_by_public_order ON services(sort_order, id) WHERE published = 1;
CREATE INDEX consultations_new ON consultations(id) WHERE status = 'new';
CREATE INDEX rate_limits_by_bucket ON rate_limits(bucket);

CREATE TRIGGER expire_rate_limits_after_insert
AFTER INSERT ON rate_limits
BEGIN
    DELETE FROM rate_limits WHERE bucket < CAST(strftime('%s', 'now') AS INTEGER) - 86400;
END;
