-- ANLCA - Gestion des courriers : base de donnees complete (structure + comptes + exemple)
-- ATTENTION : ce fichier SUPPRIME puis recree la base gestion_courriers (les anciennes donnees de CETTE base sont perdues).
SET NAMES utf8mb4;
DROP DATABASE IF EXISTS gestion_courriers;
CREATE DATABASE gestion_courriers CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_courriers;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS reviews,attachments,audit_log,courriers,users,services;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE services(id INT AUTO_INCREMENT PRIMARY KEY,name_fr VARCHAR(120) NOT NULL,name_ar VARCHAR(120) NOT NULL);
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,email VARCHAR(160) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,
 role ENUM('super_admin','chef','agent') NOT NULL DEFAULT 'agent',service_id INT NULL,active TINYINT(1) NOT NULL DEFAULT 1,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(service_id) REFERENCES services(id) ON DELETE SET NULL);
CREATE TABLE courriers(id INT AUTO_INCREMENT PRIMARY KEY,num VARCHAR(20) NOT NULL UNIQUE,type ENUM('arrive','depart') NOT NULL,date_courrier DATE NOT NULL,
 party VARCHAR(200) NOT NULL,subject VARCHAR(300) NOT NULL,service_id INT NULL,agent_id INT NULL,
 status ENUM('en_attente','transmis','en_cours','traite') NOT NULL DEFAULT 'en_attente',archive_location VARCHAR(150) NULL,due_date DATE NULL,
 linked_id INT NULL,priority ENUM('normale','urgent','tres_urgent') NOT NULL DEFAULT 'normale',confidential TINYINT(1) NOT NULL DEFAULT 0,channel VARCHAR(20) NULL,ref_ext VARCHAR(80) NULL,pages INT NULL,notes TEXT NULL,token CHAR(32) NOT NULL UNIQUE,created_by INT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,treated_at DATETIME NULL,
 INDEX(status),INDEX(date_courrier),INDEX(service_id),
 FOREIGN KEY(service_id) REFERENCES services(id) ON DELETE SET NULL,FOREIGN KEY(agent_id) REFERENCES users(id) ON DELETE SET NULL,
 FOREIGN KEY(linked_id) REFERENCES courriers(id) ON DELETE SET NULL,FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL);
CREATE TABLE attachments(id INT AUTO_INCREMENT PRIMARY KEY,courrier_id INT NOT NULL,orig_name VARCHAR(255) NOT NULL,stored_name VARCHAR(64) NOT NULL,
 mime VARCHAR(100) NOT NULL,size INT NOT NULL,FOREIGN KEY(courrier_id) REFERENCES courriers(id) ON DELETE CASCADE);
CREATE TABLE audit_log(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NULL,action VARCHAR(40) NOT NULL,detail VARCHAR(300),ip VARCHAR(45),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE reviews(id INT AUTO_INCREMENT PRIMARY KEY,courrier_id INT NOT NULL,submitter_id INT NOT NULL,reviewer_id INT NOT NULL,message VARCHAR(300) NULL,
 decision ENUM('valide','a_corriger') NULL,comment TEXT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,answered_at DATETIME NULL,INDEX(reviewer_id),INDEX(submitter_id),
 FOREIGN KEY(courrier_id) REFERENCES courriers(id) ON DELETE CASCADE,FOREIGN KEY(submitter_id) REFERENCES users(id),FOREIGN KEY(reviewer_id) REFERENCES users(id));

INSERT INTO services(name_fr,name_ar) VALUES('Ressources Humaines','الموارد البشرية'),('Juridique','الشؤون القانونية'),('Informatique','المعلوميات'),('Budget','الميزانية');

-- Comptes (changer les mots de passe depuis la page Utilisateurs) :
--   admin@admin.ma / Admin@12345            (Super Admin)
--   chef@anlca.ma / Admin@12345    (Chef de Service - responsable)
--   employe@anlca.ma / Employe@12345        (Agent - employe)
INSERT INTO users(id,name,email,password,role,service_id) VALUES
(1,'Super Admin','admin@admin.ma','$2y$12$ABMn7xbH9Y7HN9sCbRNboeeq4mbP2VndvGmcFvnD8HlgtEUH8mgui','super_admin',NULL),
(2,'Chef de Service','chef@anlca.ma','$2y$12$ABMn7xbH9Y7HN9sCbRNboeeq4mbP2VndvGmcFvnD8HlgtEUH8mgui','chef',3),
(3,'Employe Test','employe@anlca.ma','$2y$12$C6QEDCN9l7z.6x2vPpXvouPn26UdMgWaEx7GXPqPumPFO.2uZ1.Ua','agent',3);

-- Courriers d'exemple (a supprimer si inutiles) ; les references sont lues dans les tables => aucune erreur de cle etrangere
SET @svc=(SELECT id FROM services WHERE name_fr='Informatique'),@emp=(SELECT id FROM users WHERE email='employe@anlca.ma'),@adm=(SELECT id FROM users WHERE email='admin@admin.ma');
INSERT INTO courriers(num,type,date_courrier,party,subject,service_id,agent_id,status,priority,channel,token,created_by) VALUES
('A-2026-0001','arrive','2026-11-09','Ministère de l''Éducation Nationale','Demande d''informations sur le programme annuel',@svc,@emp,'en_attente','normale','poste','5ccbd8b723c773b89bbc86d7ca903c62',@adm),
('A-2025-0001','arrive','2025-03-14','Ministère de l''Intérieur','Demande de statistiques des bénéficiaires',@svc,@emp,'traite','normale','email','b5952b9a5e28652039f791e95d1a350f',@adm),
('A-2026-0002','arrive','2026-10-02','Wilaya de Rabat','Invitation à une réunion de coordination',@svc,@emp,'en_cours','urgent','main','22304e36b6572691983b05f08d7b2aa6',@adm),
('D-2026-0001','depart','2026-11-10','Ministère de l''Éducation Nationale','Réponse à votre demande d''informations',@svc,@emp,'transmis','normale','poste','111010d5e1497d1918c0ae6e94aa1105',@adm);

-- ===== v3 (timeline, commentaires, delegation, rappels, annuaire) =====
USE gestion_courriers;

CREATE TABLE IF NOT EXISTS courrier_events(id INT AUTO_INCREMENT PRIMARY KEY,courrier_id INT NOT NULL,user_id INT NULL,action VARCHAR(30) NOT NULL,
 from_status VARCHAR(20) NULL,to_status VARCHAR(20) NULL,detail VARCHAR(300) NULL,created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,INDEX(courrier_id),
 FOREIGN KEY(courrier_id) REFERENCES courriers(id) ON DELETE CASCADE,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL);

CREATE TABLE IF NOT EXISTS comments(id INT AUTO_INCREMENT PRIMARY KEY,courrier_id INT NOT NULL,user_id INT NOT NULL,body VARCHAR(1000) NOT NULL,created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,INDEX(courrier_id),
 FOREIGN KEY(courrier_id) REFERENCES courriers(id) ON DELETE CASCADE,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE);
CREATE TABLE IF NOT EXISTS mentions(id INT AUTO_INCREMENT PRIMARY KEY,comment_id INT NOT NULL,courrier_id INT NOT NULL,user_id INT NOT NULL,seen TINYINT(1) NOT NULL DEFAULT 0,INDEX(user_id,seen),INDEX(courrier_id),
 FOREIGN KEY(comment_id) REFERENCES comments(id) ON DELETE CASCADE,FOREIGN KEY(courrier_id) REFERENCES courriers(id) ON DELETE CASCADE,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE);

CREATE TABLE IF NOT EXISTS delegations(id INT AUTO_INCREMENT PRIMARY KEY,from_user_id INT NOT NULL,to_user_id INT NOT NULL,start_date DATE NOT NULL,end_date DATE NOT NULL,created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,INDEX(to_user_id),INDEX(from_user_id),
 FOREIGN KEY(from_user_id) REFERENCES users(id) ON DELETE CASCADE,FOREIGN KEY(to_user_id) REFERENCES users(id) ON DELETE CASCADE);
ALTER TABLE reviews ADD COLUMN delegated_from INT NULL AFTER reviewer_id,ADD COLUMN answered_by INT NULL AFTER answered_at;

CREATE TABLE IF NOT EXISTS reminders_log(id INT AUTO_INCREMENT PRIMARY KEY,courrier_id INT NOT NULL,kind VARCHAR(12) NOT NULL,due_date DATE NULL,sent_to VARCHAR(255) NOT NULL,ok TINYINT(1) NOT NULL DEFAULT 0,sent_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,INDEX(courrier_id,kind),
 FOREIGN KEY(courrier_id) REFERENCES courriers(id) ON DELETE CASCADE);

CREATE TABLE IF NOT EXISTS correspondents(id INT AUTO_INCREMENT PRIMARY KEY,name_fr VARCHAR(200) NOT NULL,name_ar VARCHAR(200) NULL,kind VARCHAR(30) NOT NULL DEFAULT 'autre',city VARCHAR(80) NULL,INDEX(name_fr));
INSERT INTO correspondents(name_fr,name_ar,kind) VALUES
('Chef du Gouvernement','رئاسة الحكومة','ministere'),
('Ministère de l''Intérieur','وزارة الداخلية','ministere'),
('Ministère de l''Économie et des Finances','وزارة الاقتصاد والمالية','ministere'),
('Ministère de la Justice','وزارة العدل','ministere'),
('Ministère de l''Éducation Nationale, du Préscolaire et des Sports','وزارة التربية الوطنية والتعليم الأولي والرياضة','ministere'),
('Ministère de l''Enseignement Supérieur, de la Recherche Scientifique et de l''Innovation','وزارة التعليم العالي والبحث العلمي والابتكار','ministere'),
('Ministère de la Santé et de la Protection Sociale','وزارة الصحة والحماية الاجتماعية','ministere'),
('Ministère de la Culture','وزارة الثقافة','ministere'),
('Ministère des Habous et des Affaires Islamiques','وزارة الأوقاف والشؤون الإسلامية','ministere'),
('Ministère de la Solidarité, de l''Insertion Sociale et de la Famille','وزارة التضامن والإدماج الاجتماعي والأسرة','ministere'),
('Ministère de l''Équipement et de l''Eau','وزارة التجهيز والماء','ministere'),
('Haut-Commissariat au Plan','المندوبية السامية للتخطيط','institution'),
('Cour des Comptes','المجلس الأعلى للحسابات','institution'),
('Trésorerie Générale du Royaume','الخزينة العامة للمملكة','institution'),
('Wilaya de la région Rabat-Salé-Kénitra','ولاية جهة الرباط سلا القنيطرة','wilaya'),
('Wilaya de la région Casablanca-Settat','ولاية جهة الدار البيضاء سطات','wilaya'),
('Wilaya de la région Tanger-Tétouan-Al Hoceïma','ولاية جهة طنجة تطوان الحسيمة','wilaya'),
('Wilaya de la région Fès-Meknès','ولاية جهة فاس مكناس','wilaya'),
('Wilaya de la région Marrakech-Safi','ولاية جهة مراكش آسفي','wilaya'),
('Wilaya de la région Souss-Massa','ولاية جهة سوس ماسة','wilaya'),
('Wilaya de la région de l''Oriental','ولاية جهة الشرق','wilaya'),
('Wilaya de la région Béni Mellal-Khénifra','ولاية جهة بني ملال خنيفرة','wilaya'),
('Wilaya de la région Drâa-Tafilalet','ولاية جهة درعة تافيلالت','wilaya'),
('Académie Régionale d''Éducation et de Formation Rabat-Salé-Kénitra','الأكاديمية الجهوية للتربية والتكوين لجهة الرباط سلا القنيطرة','academie');

-- Historique des courriers deja existants (point de depart de la chronologie)
INSERT INTO courrier_events(courrier_id,user_id,action,to_status,created_at) SELECT id,created_by,'create','en_attente',created_at FROM courriers;
INSERT INTO courrier_events(courrier_id,user_id,action,from_status,to_status,created_at) SELECT id,NULL,'status','en_attente','traite',treated_at FROM courriers WHERE treated_at IS NOT NULL;
