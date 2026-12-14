-- setup.sql (dari P25)
CREATE DATABASE IF NOT EXISTS kampus CHARACTER
SET
  utf8mb4;

USE kampus;

DROP TABLE IF EXISTS mahasiswa;

CREATE TABLE
  mahasiswa (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL,
    nim VARCHAR(10) NOT NULL,
    email VARCHAR(50),
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  );

INSERT INTO
  mahasiswa (nama, nim, email)
VALUES
  ('Budi Santoso', '25523042', 'budi@uii.ac.id'),
  ('Ayu Lestari', '25523078', 'ayu@uii.ac.id');