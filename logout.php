<?php require 'config.php';if(me())audit('logout');session_destroy();header('Location: login.php');
