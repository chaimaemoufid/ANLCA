<?php
/* Mise à niveau automatique de la base (v3) : crée les tables manquantes au premier chargement.
 * => plus besoin d'importer migration_v3.sql à la main (l'import manuel reste possible, sans danger). */
function ensure_schema(PDO $pdo){
 if(($_SESSION['schema_v']??0)===3)return;
 try{
  $has=fn($t)=>(bool)$pdo->query("SHOW TABLES LIKE '$t'")->fetchColumn();
  $newEv=!$has('courrier_events');$newDir=!$has('correspondents');
  $pdo->exec("CREATE TABLE IF NOT EXISTS courrier_events(id INT AUTO_INCREMENT PRIMARY KEY,courrier_id INT NOT NULL,user_id INT NULL,action VARCHAR(30) NOT NULL,from_status VARCHAR(20) NULL,to_status VARCHAR(20) NULL,detail VARCHAR(300) NULL,created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,INDEX(courrier_id),FOREIGN KEY(courrier_id) REFERENCES courriers(id) ON DELETE CASCADE,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
  $pdo->exec("CREATE TABLE IF NOT EXISTS comments(id INT AUTO_INCREMENT PRIMARY KEY,courrier_id INT NOT NULL,user_id INT NOT NULL,body VARCHAR(1000) NOT NULL,created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,INDEX(courrier_id),FOREIGN KEY(courrier_id) REFERENCES courriers(id) ON DELETE CASCADE,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
  $pdo->exec("CREATE TABLE IF NOT EXISTS mentions(id INT AUTO_INCREMENT PRIMARY KEY,comment_id INT NOT NULL,courrier_id INT NOT NULL,user_id INT NOT NULL,seen TINYINT(1) NOT NULL DEFAULT 0,INDEX(user_id,seen),INDEX(courrier_id),FOREIGN KEY(comment_id) REFERENCES comments(id) ON DELETE CASCADE,FOREIGN KEY(courrier_id) REFERENCES courriers(id) ON DELETE CASCADE,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
  $pdo->exec("CREATE TABLE IF NOT EXISTS delegations(id INT AUTO_INCREMENT PRIMARY KEY,from_user_id INT NOT NULL,to_user_id INT NOT NULL,start_date DATE NOT NULL,end_date DATE NOT NULL,created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,INDEX(to_user_id),INDEX(from_user_id),FOREIGN KEY(from_user_id) REFERENCES users(id) ON DELETE CASCADE,FOREIGN KEY(to_user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
  $pdo->exec("CREATE TABLE IF NOT EXISTS reminders_log(id INT AUTO_INCREMENT PRIMARY KEY,courrier_id INT NOT NULL,kind VARCHAR(12) NOT NULL,due_date DATE NULL,sent_to VARCHAR(255) NOT NULL,ok TINYINT(1) NOT NULL DEFAULT 0,sent_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,INDEX(courrier_id,kind),FOREIGN KEY(courrier_id) REFERENCES courriers(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
  $pdo->exec("CREATE TABLE IF NOT EXISTS correspondents(id INT AUTO_INCREMENT PRIMARY KEY,name_fr VARCHAR(200) NOT NULL,name_ar VARCHAR(200) NULL,kind VARCHAR(30) NOT NULL DEFAULT 'autre',city VARCHAR(80) NULL,INDEX(name_fr)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
  $cols=$pdo->query('SHOW COLUMNS FROM reviews')->fetchAll(PDO::FETCH_COLUMN);
  if(!in_array('delegated_from',$cols))$pdo->exec('ALTER TABLE reviews ADD COLUMN delegated_from INT NULL AFTER reviewer_id');
  if(!in_array('answered_by',$cols))$pdo->exec('ALTER TABLE reviews ADD COLUMN answered_by INT NULL AFTER answered_at');
  if($newDir&&!(int)$pdo->query('SELECT COUNT(*) FROM correspondents')->fetchColumn()){
   $st=$pdo->prepare('INSERT INTO correspondents(name_fr,name_ar,kind) VALUES(?,?,?)');foreach(require __DIR__.'/database/seed_correspondents.php' as $r)$st->execute($r);}
  if($newEv){$pdo->exec("INSERT INTO courrier_events(courrier_id,user_id,action,to_status,created_at) SELECT id,created_by,'create','en_attente',created_at FROM courriers");
   $pdo->exec("INSERT INTO courrier_events(courrier_id,user_id,action,from_status,to_status,created_at) SELECT id,NULL,'status','en_attente','traite',treated_at FROM courriers WHERE treated_at IS NOT NULL");}
  $_SESSION['schema_v']=3;
 }catch(Throwable $e){error_log('ensure_schema: '.$e->getMessage());}
}
