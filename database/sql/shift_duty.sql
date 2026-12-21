ALTER TABLE work_times
  ADD COLUMN name VARCHAR(100) NULL,
  ADD COLUMN late_time TIME NULL,
  ADD COLUMN is_night TINYINT(1) NOT NULL DEFAULT 0,
  ADD COLUMN night_allowance DECIMAL(10,2) NOT NULL DEFAULT 0;

ALTER TABLE employees ADD COLUMN work_time_id BIGINT UNSIGNED NULL;

CREATE TABLE duty_assigns (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  employee_id BIGINT UNSIGNED NOT NULL,
  work_time_id BIGINT UNSIGNED NOT NULL,
  from_date DATE NOT NULL,
  to_date DATE NOT NULL,
  created_by VARCHAR(191) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  KEY duty_emp_date (employee_id, from_date, to_date)
);
