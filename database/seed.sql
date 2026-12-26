-- Sample data only. The people, prices and dates below are made up.
INSERT INTO plans (id, name, price, duration_months, description, features) VALUES
(1, 'Starter', 799.00, 1, 'Try the gym one month at a time.', 'Gym floor access\nLocker use\nOne fitness orientation'),
(2, 'Momentum', 2099.00, 3, 'Three months to build a routine.', 'Everything in Starter\nGroup classes\nMonthly progress check'),
(3, 'Renewal', 7499.00, 12, 'A full year at the lowest monthly cost.', 'Everything in Momentum\nTwo coaching sessions a month\nGuest pass every quarter');

INSERT INTO members (first_name, last_name, email, phone, birthdate, plan_id, status, start_date, end_date) VALUES
('Bea', 'Santos', 'bea.santos@example.com', '09170000001', '2001-03-14', 2, 'active', CURDATE() - INTERVAL 20 DAY, CURDATE() + INTERVAL 70 DAY),
('Marco', 'Reyes', 'marco.reyes@example.com', '09170000002', '1998-07-02', 3, 'active', CURDATE() - INTERVAL 100 DAY, CURDATE() + INTERVAL 265 DAY),
('Lia', 'Cruz', 'lia.cruz@example.com', '09170000003', '2003-11-25', 1, 'pending', NULL, NULL),
('Paolo', 'Garcia', 'paolo.garcia@example.com', '09170000004', '1995-01-09', 1, 'active', CURDATE() - INTERVAL 45 DAY, CURDATE() - INTERVAL 15 DAY),
('Trisha', 'Dela Cruz', 'trisha.delacruz@example.com', '09170000005', '2000-05-30', 2, 'suspended', CURDATE() - INTERVAL 30 DAY, CURDATE() + INTERVAL 60 DAY),
('Noel', 'Bautista', 'noel.bautista@example.com', '09170000006', '1992-09-18', 3, 'pending', NULL, NULL);
