CREATE DATABASE IF NOT EXISTS `certificate_management_system`;
USE `certificate_management_system`;

-- Admins Table with Roles
CREATE TABLE `admins` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(255) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM("super_admin", "admin", "editor") DEFAULT "editor",
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default Super Admin (password: adminpass)
INSERT INTO `admins` (`username`, `password`, `role`) VALUES
("superadmin", "$2y$10$rU7gaQNjsMUmnhykkIsVp.xhKssF5fgPGP3tTRrNk0w9jgbcKEBDW", "super_admin");

-- Users (Members) Table
CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(255) NOT NULL,
  `dob` DATE NOT NULL,
  `passport_no` VARCHAR(255) UNIQUE,
  `national_id` VARCHAR(255) UNIQUE,
  `photo` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Certificate Templates Table
CREATE TABLE `certificate_templates` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL UNIQUE,
  `description` TEXT,
  `html_content` LONGTEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default PSSR Template
INSERT INTO `certificate_templates` (`name`, `description`, `html_content`) VALUES
('PSSR Certificate', 'Personal Safety and Social Responsibilities Certificate Template', 
'<div class="certificate-container">
  <div class="header">
    <div class="logo-section">
      <img src="{{LOGO_PATH}}" alt="Logo" class="logo">
    </div>
    <div class="title-section">
      <h1>গণপ্রজাতন্ত্রী বাংলাদেশ সরকার</h1>
      <h2>GOVERNMENT OF THE PEOPLE\'S REPUBLIC OF BANGLADESH</h2>
      <h3>নৌপরিবহন মন্ত্রণালয়</h3>
      <h4>MINISTRY OF SHIPPING</h4>
      <h3>বাংলাদেশ মেরিন একাডেমি</h3>
      <h4>BANGLADESH MARINE ACADEMY</h4>
    </div>
  </div>
  
  <div class="certificate-title">
    <h2>CERTIFICATE OF PROFICIENCY</h2>
    <h3>Personal Safety and Social Responsibilities (PSSR)</h3>
  </div>
  
  <div class="content">
    <div class="photo-section">
      <img src="{{USER_PHOTO}}" alt="User Photo" class="user-photo">
    </div>
    
    <div class="details">
      <p>This is to certify that <strong>{{FULL_NAME}}</strong></p>
      <p>Date of Birth: <strong>{{DOB}}</strong></p>
      <p>Passport No: <strong>{{PASSPORT_NO}}</strong></p>
      <p>has successfully completed the course of instruction in</p>
      <p><strong>Personal Safety and Social Responsibilities (PSSR)</strong></p>
      <p>in accordance with Section A-VI/1 of the STCW Code</p>
      
      <div class="course-details">
        <p>Course Duration: <strong>{{COURSE_FROM}} to {{COURSE_TO}}</strong></p>
        <p>Institute: <strong>{{INSTITUTE_NAME}}</strong></p>
        <p>Certificate No: <strong>{{CERTIFICATE_NO}}</strong></p>
        <p>Date of Issue: <strong>{{DATE_OF_ISSUE}}</strong></p>
        <p>Valid Till: <strong>{{VALID_TILL}}</strong></p>
        <p>Application ID: <strong>{{APPLICATION_ID}}</strong></p>
        <p>CDC No: <strong>{{CDC_NO}}</strong></p>
      </div>
    </div>
  </div>
  
  <div class="footer">
    <div class="signature-section">
      <div class="prepared-by">
        <p>Prepared by: <strong>{{PREPARED_BY}}</strong></p>
      </div>
      <div class="authority-signature">
        <img src="{{SIGNATURE_PATH}}" alt="Signature" class="signature">
        <p>Principal</p>
        <p>Bangladesh Marine Academy</p>
        <img src="{{SEAL_PATH}}" alt="Official Seal" class="seal">
      </div>
    </div>
  </div>
</div>');

-- Certificates Table (one-to-many with users)
CREATE TABLE `certificates` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `template_id` INT(11) NOT NULL,
  `certificate_type` VARCHAR(255) NOT NULL,
  `certificate_no` VARCHAR(255) NOT NULL UNIQUE,
  `date_of_issue` DATE NOT NULL,
  `course_duration_from` DATE NOT NULL,
  `course_duration_to` DATE NOT NULL,
  `institute_name` VARCHAR(255) NOT NULL,
  `valid_till` DATE NOT NULL,
  `application_id` VARCHAR(255) NOT NULL UNIQUE,
  `prepared_by` VARCHAR(255) NOT NULL,
  `cdc_no` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`template_id`) REFERENCES `certificate_templates`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Signatures Table
CREATE TABLE `signatures` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `type` ENUM("signature", "seal") NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

