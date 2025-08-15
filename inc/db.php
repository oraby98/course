<?php
$conn = mysqli_connect('localhost', 'root', '', 'course');
if (!$conn) {
  echo "Connection failed: " . mysqli_connect_error();
}


