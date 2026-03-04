<?php
print ("user has not pressed login yet<br>");

if(!empty($_REQUEST['password'])){
    $password = test_input($_REQUEST['password']);
    $username = test_input($_REQUEST['username']);
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    //to do: store the hash in the DB
    $sql = "INSERT INTO profiles (id, username, realname, passhash, zipcode, bio, salary, preference, email, likes, role)
    VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);";
    $stmt = $conn->prepare($sql);
    if($stmt->bind_param(NULL, $username, $realname, $password_hash, $zipcode, $bio, $salary, $preference, $email, $likes, $role)) {
            print("new user added");
        
    }
    else {
        print("error: " . $stmt->error);
    }
}
$password_hash = password_hash($password, PASSWORD_DEFAULT);

print ($password_hash);
$_SESSION['username'] = $username;

if (!empty($_REQUEST['password'])) {
    $password = $_REQUEST['password'];
    $verification_of_password = password_verify($password, $password_hash);
    if ($verification_of_password) {
        print ("password is correct");
    } else {
        print ("password is incorrect");
    }
}

?>
