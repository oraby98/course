<?php
include './inc/user.php';
$first_name = '';
$last_name = '';
$email = '';
if (isset($_POST['submit'])) {
  $first_name = htmlspecialchars($_POST['first_name']) ?? '';
  $last_name = htmlspecialchars($_POST['last_name']) ?? '';
  $email = $_POST['email'] ?? '';


  $user = new User($first_name, $last_name, $email);
  $user->createUser();
}
