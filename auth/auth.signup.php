<php

require '../conn/conn.php';
$name="";
$nameErr = "";
$email="";
$emailErr = ""; 
$password="";
$passwordErr = "";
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
      $hashed_password = password_hash($password, PASSWORD_DEFAULT);
      if($emailErr=="" && $passwordErr==""){
    $sql = "INSERT INTO users (email, password) VALUES ('$email', '$password')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $hashed_password);       

    if ($stmt->execute() === TRUE) {
        echo "New record created successfully";
        header("Location: ../login.html");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
}

    $stmt->close();
    $conn->close();
}
}   