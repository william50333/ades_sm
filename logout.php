<?php
session_start();
session_destroy();
require_once 'app/bootstrap.php';
redirect('login.php');
