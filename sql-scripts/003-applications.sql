CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    status_id INT NOT NULL,
    company VARCHAR(255) NOT NULL,
    job_title VARCHAR(255) NOT NULL,
    location VARCHAR(255) NULL,
    employment_type ENUM('Full-time', 'Part-time', 'Contract', 'Internship') NULL,
    work_arrangement ENUM('Remote', 'On-site', 'Hybrid') NULL,
    salary DECIMAL(12, 2) NULL,
    job_url VARCHAR(255) NULL,
    descritpion TEXT NULL,
    applied_date DATE NULL,
    deadline DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);