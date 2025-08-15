<?php
require_once 'inc/db.php';
require_once 'inc/validation.php';


class User
{
  public $first_name;
  public $last_name;
  public $email;
  public $conn;
  public function __construct($first_name, $last_name, $email)
  {
    global $conn, $errors;
    $this->first_name = $first_name;
    $this->last_name = $last_name;
    $this->email = $email;
    $this->conn = $conn;
  }


  static function getWinner()
  {
    global $conn;
    $sql = 'SELECT * FROM users ORDER BY RAND() LIMIT 1';
    $result = mysqli_query($conn, $sql);
    $users = mysqli_fetch_all($result, MYSQLI_ASSOC);
    return $users;

    mysqli_free_result($result);
    mysqli_close($conn);
  }

  public function createUser()
  {
    global $errors;
    // Reset errors first
    $errors = [
      'first_name' => '',
      'last_name' => '',
      'email' => ''
    ];

    if (empty($this->first_name)) {
      $errors['first_name'] = "First Name is Required";
    }
    if (empty($this->last_name)) {
      $errors['last_name'] = "Last Name is Required";
    }
    if (empty($this->email)) {
      $errors['email'] = "Email is Required";
    } elseif (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
      $errors['email'] = "Invalid Email";
    }

    if (!array_filter($errors)) {
      $sql = "INSERT INTO users(first_name, last_name, email) VALUES ('$this->first_name', '$this->last_name', '$this->email')";

      if (mysqli_query($this->conn, $sql)) {
        header('Location: '. $_SERVER['PHP_SELF']);
      } else {
        echo "Error: " . mysqli_error($this->conn);
      }
    }
  }
}
