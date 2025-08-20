CREATE DATABASE IF NOT EXISTS cdss_db;
USE cdss_db;

CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id VARCHAR(20) NOT NULL,
    age INT,
    gender VARCHAR(10),
    weight FLOAT,
    height FLOAT,
    sbp INT,
    dbp INT,
    hr INT,
    diabetes TINYINT(1),
    smoking TINYINT(1),
    family_cvd TINYINT(1),
    target_organ TINYINT(1),
    hyperlipidemia TINYINT(1),
    ckd TINYINT(1),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);