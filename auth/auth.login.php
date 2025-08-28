<php

session_start();
require '../conn/conn.php';
$name="";   
$nameErr = "";
$email="";
$emailErr = "";
$password="";
$passwordErr = "";
function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password']; 
//getting post array variables
    if (empty($email)) {    
        $emailErr = "Email is required";
      } else {
        $email = test_input($email);
        // check if e-mail address is well-formed
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
          $emailErr = "Invalid email format";
        }
      }
      
      if (empty($password)) {
        $passwordErr = "Password is required";
      } else {
        $password = test_input($password);
        // check if name only contains letters and whitespace
        if (!preg_match("/^[a-zA-Z-' ]*$/",$password)) {
          $passwordErr = "Only letters and white space allowed";
        }
      }
      if($emailErr=="" && $passwordErr==""){
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        // output data of each row
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // Password is correct, start a session
          
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['email'] = $row['email'];
            // Redirect to a protected page
            header("Location: ../welcome.php)
            exit();
        } else {
            // Password is incorrect
            echo "Invalid email or password.";
        }
    } else {
        // No user found with that email
        echo "Invalid email or password.";
    }
    $conn->close();

}
}       
?>