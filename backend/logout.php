<?php
session_start();

/* مسح كل بيانات الجلسة */
$_SESSION = [];

/* تدمير الجلسة */
session_destroy();

/* منع الرجوع بالـ back */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

/* تحويل لصفحة الدخول */
header("Location: ../manager/manager_login.php");
exit;
