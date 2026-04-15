<?php require "db.php";
    require "includes/header.php"?>

<main class ="container mt-4">
    <h2> Sign Up</h2>
    <form method="post" class="mt-3">
        <label for="username" class="form-label">Username</label>
        <input
            type="text"
            id="username"
            name="username"
            class="form-control mb-3"
            value="<?= htmlspecialchars($username ?? ''); ?>"
            required>

        <label for="email" class="form-label">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            class="form-control mb-3"
            value="<?= htmlspecialchars($email ?? ''); ?>"
            required>

        <label for="password" class="form-label">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            class="form-control mb-3"
            required>

        <label for="confirm_password" class="form-label">Confirm Password</label>
        <input
            type="password"
            id="confirm_password"
            name="confirm_password"
            class="form-control mb-4"
            require>
        <button type="submit" class="btn btn-primary" id="submitBtn">Create Account</button>
        <a href="login.php" class="btn btn-secondary">Login Instead</a>
    </form>
<?php require "includes/footer.php";

if($_SERVER['REQUEST_METHOD'] === 'POST') {
$errors= [];
$success="";

$username= trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING));
$email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

//require text fields
if($username== null ||$username === ''){
    $errors[] = "Username is required.";

}

if($email == null || $email === ''){
    $errors[] = "Email is required.";
    
}

if($password == null || $password === ''){
    $errors[] = "Password is required.";
    }

if($confirm_password == null || $confirm_password === ''){
    $errors[] = "Confirm Password is required.";
}

if(!preg_match('/[A-Za-z]/', $password)||
   !preg_match('/[0-9]/', $password)||
   strlen($password) < 8){

   $errors[]= "password must be 8 characters long and include atleast one number and one letter ";

   }

if($password !== $confirm_password){
    $errors[] = " Password must match confirm password";
}

if(empty($errors)){
    //prepare a query to find a user by username or email
    $sql = "SELECT id FROM final_exam_users WHERE username = ? OR email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username, $email]);
    $user = $stmt->fetch();
    //if username or email id is found
    if($user){
        $errors[] = "Username or email already exists.";
    }
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    // insert clause that stores user info in users table
    $sql = "INSERT INTO final_exam_users (username, email, password) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$username, $email, $hashed_password]);
    $success = "Account created successfully.";
}

if(!empty($errors)): ?>
    <div class="alert alert-danger mt-3">
        <ul>
            <?php foreach($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php elseif($success): ?>
    <div class="alert alert-success mt-3">
        <?= htmlspecialchars($success) ?>
        <br>
        <a href="login.php" class="btn btn-primary mt-3"> Go to Login </a>

</div>
<?php endif;
}?>