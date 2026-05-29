CREATE DATABASE IF NOT EXISTS arvutiklassid
CHARACTER SET utf8mb4
COLLATE utf8mb4_estonian_ci;

USE arvutiklassid;

CREATE TABLE classroom (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    location VARCHAR(100),
    computer_count INT NOT NULL,
    CHECK (computer_count > 0)
);

CREATE TABLE user_or_group (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    type VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    CHECK (type IN ('teacher', 'group'))
);

CREATE TABLE lesson_type (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE booking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    classroom_id INT NOT NULL,
    user_or_group_id INT NOT NULL,
    lesson_type_id INT NOT NULL,
    booking_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    participant_count INT NOT NULL DEFAULT 0,
    comment TEXT,

    CONSTRAINT fk_booking_classroom
        FOREIGN KEY (classroom_id)
        REFERENCES classroom(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_booking_user
        FOREIGN KEY (user_or_group_id)
        REFERENCES user_or_group(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_booking_lesson_type
        FOREIGN KEY (lesson_type_id)
        REFERENCES lesson_type(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CHECK (end_time > start_time),
    CHECK (participant_count >= 0)
);

CREATE TABLE booking_participant (
    booking_id INT NOT NULL,
    user_or_group_id INT NOT NULL,
    role VARCHAR(50),

    PRIMARY KEY (booking_id, user_or_group_id),

    CONSTRAINT fk_participant_booking
        FOREIGN KEY (booking_id)
        REFERENCES booking(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_participant_user
        FOREIGN KEY (user_or_group_id)
        REFERENCES user_or_group(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);