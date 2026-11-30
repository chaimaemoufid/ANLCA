-- A executer UNE SEULE FOIS sur une base existante (ne supprime aucune donnee)
USE gestion_courriers;
ALTER TABLE courriers
 ADD COLUMN priority ENUM('normale','urgent','tres_urgent') NOT NULL DEFAULT 'normale' AFTER linked_id,
 ADD COLUMN confidential TINYINT(1) NOT NULL DEFAULT 0 AFTER priority,
 ADD COLUMN channel VARCHAR(20) NULL AFTER confidential,
 ADD COLUMN ref_ext VARCHAR(80) NULL AFTER channel,
 ADD COLUMN pages INT NULL AFTER ref_ext,
 ADD COLUMN notes TEXT NULL AFTER pages;
