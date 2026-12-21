<?php
require_once dirname(__DIR__) . '/inc/config.php';
logout_user();
redirect('yonetim/login.php');
