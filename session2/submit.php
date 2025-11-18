<?php
session_start();
$_SESSION['flash'] = "Form submitted successfully!";
header("Location: form.php");
exit();
