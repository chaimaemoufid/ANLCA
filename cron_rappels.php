<?php
/* A lancer chaque jour (ligne de commande) :
 *   Windows (XAMPP) : C:\xampp\php\php.exe C:\xampp\htdocs\ANLCA\cron_rappels.php   (Planificateur de tâches)
 *   Linux           : 0 8 * * * php /var/www/ANLCA/cron_rappels.php                  (crontab)  */
if(php_sapi_name()!=='cli'){http_response_code(403);exit('CLI only');}
require __DIR__.'/config.php';require __DIR__.'/lib_reminders.php';
$r=reminders_send(2);echo date('Y-m-d H:i')." — à traiter : {$r['pending']}, envoyés : {$r['sent']}, échecs : {$r['failed']}\n";
