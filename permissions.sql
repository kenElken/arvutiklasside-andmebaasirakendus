USE arvutiklassid;

CREATE USER IF NOT EXISTS 'class_admin'@'localhost' IDENTIFIED BY 'Admin123!';
CREATE USER IF NOT EXISTS 'class_viewer'@'localhost' IDENTIFIED BY 'Viewer123!';

GRANT ALL PRIVILEGES ON arvutiklassid.* TO 'class_admin'@'localhost';

GRANT SELECT ON arvutiklassid.classroom TO 'class_viewer'@'localhost';
GRANT SELECT ON arvutiklassid.user_or_group TO 'class_viewer'@'localhost';
GRANT SELECT ON arvutiklassid.lesson_type TO 'class_viewer'@'localhost';
GRANT SELECT ON arvutiklassid.booking TO 'class_viewer'@'localhost';
GRANT SELECT ON arvutiklassid.booking_participant TO 'class_viewer'@'localhost';

REVOKE DELETE ON arvutiklassid.booking FROM 'class_viewer'@'localhost';

FLUSH PRIVILEGES;