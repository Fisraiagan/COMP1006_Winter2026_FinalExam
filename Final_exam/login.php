<?php 
require "db.php";
require "includes/header.php";

session_start(); 
?>

<main class="container mt-4">
    <h2>Login</h2>
    <form method="post" class=mt-4> 
        <label for="usernameOrEmail" class="form-label">Enter username or your userEmail</label>
    
        <input
        type="text"
        id="usernameOrEmail"
        name="usernameOrEmail"
        class="form-control mb-3"
        required>

        <label for="password" class="form-label"> Password </label>
        <input 
        type="password"
        id="password"
        name="password"
        class="form-control mb-3"
        required>

        <button type ="submit" class="btn btn-primary" id="submitBtn"> Login</button>
        <a href=" register.php" class="btn btn-secondary">Create Account</a>
    </form>
</main>
<?php
require "includes/footer.php";

if($_SERVER['REQUEST_METHOD']=== 'POST'){
$errors = [];

$usernameOrEmail = trim($_POST['usernameOrEmail']);
$password = $_POST['password'] ?? '';

if(empty($usernameOrEmail)|| empty($password)){
    $errors[] ="please enter both username/email and password ";
}else{
    //prepare a query to find a user by username or email
    $sql = "SELECT id,username,email,password FROM final_exam_users WHERE username = ? OR email = ? ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$usernameOrEmail,$usernameOrEmail]);
    $user =$stmt ->fetch(PDO::FETCH_ASSOC);   

    //if the user was found and the password matches the hashed password in the database
    if($user && password_verify($password, $user['password'])){
    //Rengerate session ID to prevent session fixation   
    session_regenerate_id(true);
       
        //sstore user info in the Session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        
        header("Location: Uploadfiles.php");
        exit();
    }else{
        $errors[] = "Invalid username/email or invalid password";
    }
}
if($errors !== ""):?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach($errors as $error):?>
                <li><?php echo htmlspecialchars($error)?></li>
                <?php endforeach?>
        </ul>
    </div>
    <?php endif;
    
}