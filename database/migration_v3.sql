-- ANLCA v3 : timeline, commentaires/@mentions, délégation, rappels email, annuaire des correspondants
-- A executer UNE SEULE FOIS sur une base existante (ne supprime aucune donnee).
-- (Sur une installation neuve, gestion_courriers.sql contient deja tout ceci.)
SET NAMES utf8mb4;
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
