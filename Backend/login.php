<?php
session_start();
include_once(__DIR__ . "/config.php");

$error = "";
$msg = "";

// LOGIN
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    if (empty($username) || empty($password) || empty($role)) {
        $error = "Please enter username, password, and select a role.";
    } else {
        if ($role === "Customer") {
            $sql = "SELECT * FROM CustomerLogin WHERE Username = ?";
            $params = [$username];
        } else {
            $sql = "SELECT * FROM [User] WHERE Username = ? AND Role = ?";
            $params = [$username, $role];
        }

        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            $error = "Database query failed!";
        } else {
            $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

            if ($row) {
                $storedPass = $row['Password'];
                $isHashed = (strpos($storedPass, '$2y$') === 0 || strpos($storedPass, '$argon2') === 0);
                $valid = $isHashed ? password_verify($password, $storedPass) : ($password === $storedPass);

                if ($valid) {
                    $_SESSION['Username'] = $row['Username'];
                    $_SESSION['Role'] = $role;

                    if ($role === "Customer") {
                        $_SESSION['AccountNumber'] = $row['AccountNumber'];
                        header("Location: ../Backend/Customer/customer_dashboard.php");
                        exit;
                    }
                    if ($role === "Admin") {
                        header("Location: ../Backend/Admin/admin_dashboard.php"); 
                        exit;
                    }
                    if ($role === "MeterReader") {
                        header("Location: ../Backend/MeterReader/dashboard.php"); 
                        exit;
                    }
                    if ($role === "BillingClerk") {
                        header("Location: ../Backend/BillingClerk/billing_dashboard.php"); 
                        exit;
                    }
                    if ($role === "Manager") {
                        header("Location: ../Backend/Manager/manager_dashboard.php"); 
                        exit;
                    }
                } else {
                    $error = "Invalid username or password!";
                }
            } else {
                $error = "Invalid username or password!";
            }
        }
    }
}

// REGISTRATION
if (isset($_POST['register'])) {
    $accountNumber = trim($_POST['accountNumber']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username_reg']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if (empty($accountNumber) || empty($email) || empty($username) || empty($password) || empty($confirmPassword)) {
        $msg = "<span style='color:red;'>All fields are required.</span>";
    } elseif (!is_numeric($accountNumber)) {
        $msg = "<span style='color:red;'>Account Number must be a number.</span>";
    } elseif ($password !== $confirmPassword) {
        $msg = "<span style='color:red;'>Passwords do not match.</span>";
    } else {
        $accountNumber = (int)$accountNumber;
        $sql = "SELECT * FROM Customer WHERE AccountNumber = ? AND Email = ?";
        $stmt = sqlsrv_query($conn, $sql, [$accountNumber, $email]);

        if ($stmt === false) {
            $msg = "<span style='color:red;'>SQL Error: " . print_r(sqlsrv_errors(), true) . "</span>";
        } else {
            $customer = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
            if (!$customer) {
                $msg = "<span style='color:red;'>Account Number and Email do not match our records.</span>";
            } else {
                $sqlCheck = "SELECT * FROM CustomerLogin WHERE Username = ?";
                $stmtCheck = sqlsrv_query($conn, $sqlCheck, [$username]);

                if ($stmtCheck === false) {
                    $msg = "<span style='color:red;'>SQL Error: " . print_r(sqlsrv_errors(), true) . "</span>";
                } elseif (sqlsrv_fetch_array($stmtCheck, SQLSRV_FETCH_ASSOC)) {
                    $msg = "<span style='color:red;'>Username already taken. Try another.</span>";
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $sqlInsert = "INSERT INTO CustomerLogin (AccountNumber, Username, Password) VALUES (?, ?, ?)";
                    $stmtInsert = sqlsrv_query($conn, $sqlInsert, [$accountNumber, $username, $hashedPassword]);
                    if ($stmtInsert) {
                        $msg = "<span style='color:green;'>Registration successful! You can login now.</span>";
                    } else {
                        $msg = "<span style='color:red;'>SQL Error: " . print_r(sqlsrv_errors(), true) . "</span>";
                    }
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Electricity System Login</title>
<style>
/* ------------------------------- ELECTRIC/THUNDER THEME - GLOBAL --------------------------------*/
body {
    font-family: "Segoe UI", Tahoma, sans-serif;
    background: radial-gradient(circle at top, #0a0a0a, #101020);
    color: #e0e0e0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    flex-direction: column;
    position: relative;
    overflow: hidden;
}

/* Optional subtle animated electricity effect */
body::after {
    content: "";
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: repeating-linear-gradient(
        45deg,
        rgba(0,255,255,0.05) 0px,
        rgba(0,255,255,0.05) 1px,
        transparent 2px,
        transparent 4px
    );
    animation: electricMove 3s linear infinite;
    pointer-events: none;
    z-index: 0;
}
@keyframes electricMove {
    0% { transform: translate(0,0); }
    100% { transform: translate(20px,20px); }
}

/* ------------------------------- LOGO --------------------------------*/
.logo {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    margin-bottom: 20px;
    object-fit: cover;
    border: 3px solid #00ffff;
    box-shadow: 0 0 15px #00ffff, 0 0 25px #ffcc00;
    transition: transform 0.3s, box-shadow 0.3s;
    z-index: 1;
}
.logo:hover {
    transform: scale(1.1);
    box-shadow: 0 0 25px #00ffff, 0 0 35px #ffcc00;
}

/* ------------------------------- CARD SELECTION --------------------------------*/
.card-container {
    display: flex;
    gap: 50px;
    flex-wrap: wrap;
    justify-content: center;
    margin-bottom: 40px;
    z-index: 1;
}
.card {
    background: #0f0f0f;
    border: 2px solid #00ffff;
    border-radius: 15px;
    padding: 50px 35px;
    width: 260px;
    text-align: center;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 0 15px #00ffff, 0 6px 20px rgba(0,255,255,0.2);
}
.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 0 25px #00ffff, 0 12px 30px rgba(0,255,255,0.5);
    border-color: #ffcc00;
}
.card h2 {
    margin-bottom: 0;
    color: #fff;
    font-size: 24px;
    text-shadow: 0 0 8px #00ffff;
}

/* ------------------------------- LOGIN / REGISTRATION FORM --------------------------------*/
.form-container {
    background: #111;
    padding: 50px 40px;
    border-radius: 15px;
    border: 2px solid #00ffff;
    max-width: 400px;
    width: 100%;
    display: none;
    box-shadow: 0 0 25px #00ffff, 0 8px 25px rgba(0,255,255,0.2);
    z-index: 1;
    animation: fadeIn 0.5s ease-in-out;
}
.form-container.active { display: block; }

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.form-container h2 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 28px;
    color: #00ffff;
    letter-spacing: 1px;
    text-shadow: 0 0 8px #00ffff;
}

/* Labels and Inputs */
.form-container label {
    display: block;
    margin: 15px 0 5px;
    font-weight: 500;
    color: #c0c0c0;
}
.form-container input,
.form-container select {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #555;
    background: #0b0b0b;
    color: #e0e0e0;
    font-size: 16px;
    margin-bottom: 10px;
    transition: 0.3s;
}
.form-container input:focus,
.form-container select:focus {
    border-color: #ffcc00;
    outline: none;
    box-shadow: 0 0 8px #ffcc00;
}

/* Submit Button */
.form-container input[type="submit"] {
    background: #00ffff;
    color: #111;
    font-weight: bold;
    border: none;
    margin-top: 20px;
    cursor: pointer;
    padding: 14px;
    border-radius: 8px;
    width: 100%;
    font-size: 18px;
    transition: 0.3s;
    text-shadow: 0 0 5px #00ffff;
}
.form-container input[type="submit"]:hover {
    background: #ffcc00;
    transform: translateY(-2px);
    box-shadow: 0 0 15px #ffcc00;
}

/* Error / Success Messages */
.error {
    background: #cc0000;
    color: #fff;
    padding: 10px;
    text-align: center;
    margin-bottom: 15px;
    border-radius: 6px;
    text-shadow: 0 0 3px #000;
}
.msg {
    text-align: center;
    margin-bottom: 10px;
}

/* Register link */
.register-link {
    text-align:center;
    margin-top:-10px;
    margin-bottom:15px;
    display:none;
}

/* Back button */
.back-btn {
    display: block;
    margin-top: 20px;
    text-align: center;
    text-decoration: none;
    color: #fff;
    background: #222;
    padding: 12px 18px;
    border-radius: 8px;
    transition: 0.3s;
    box-shadow: 0 0 10px #00ffff;
}
.back-btn:hover {
    background: #333;
    box-shadow: 0 0 15px #ffcc00;
}

/* Responsive */
@media (max-width: 600px) {
    .card-container { flex-direction: column; gap: 30px; }
    .form-container { padding: 40px 20px; }
}
</style>
<script>
function showForm(type){
    const form = document.getElementById('formContainer');
    const roleSelect = document.getElementById('role');
    const cards = document.querySelector('.card-container');
    const registerLink = document.getElementById('registerLink');

    cards.style.display='none';
    form.classList.add('active');

    if(type==='Staff'){
        roleSelect.innerHTML=`<option value="">--Select Role--</option>
        <option value="Admin">Admin</option>
        <option value="MeterReader">Meter Reader</option>
        <option value="BillingClerk">Billing Clerk</option>
        <option value="Manager">Manager</option>`;
        registerLink.style.display='none';
    } else {
        roleSelect.innerHTML=`<option value="Customer">Customer</option>`;
        registerLink.style.display='block';
    }
}

function backToSelection(){
    const form=document.getElementById('formContainer');
    const cards=document.querySelector('.card-container');
    form.classList.remove('active');
    cards.style.display='flex';
}
function showRegister(){
    document.getElementById('loginFields').style.display='none';
    document.getElementById('registerFields').style.display='block';
}
function backToLogin(){
    document.getElementById('registerFields').style.display='none';
    document.getElementById('loginFields').style.display='block';
}
</script>
</head>
<body>
<img src="/ElectricitySystem2/Frontend/logo.png" class="logo">

<div class="card-container">
    <div class="card" onclick="showForm('Staff')"><h2>Staff Login</h2></div>
    <div class="card" onclick="showForm('Customer')"><h2>Customer Login</h2></div>
</div>

<div class="form-container" id="formContainer">

    <!-- ERROR / MSG -->
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <?php if($msg) echo "<p class='msg'>$msg</p>"; ?>

    <!-- LOGIN FORM -->
    <div id="loginFields">
    <form method="post">
        <label>Role</label>
        <select name="role" id="role" required></select>

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <input type="submit" name="login" value="Login">

        <div class="register-link" id="registerLink">
            Don't have an account? <a href="#" onclick="showRegister();return false;">Register here</a>
        </div>

        <a href="#" class="back-btn" onclick="backToSelection();return false;">Back</a>
    </form>
    </div>

    <!-- REGISTRATION FORM -->
    <div id="registerFields" style="display:none;">
    <form method="post">
        <label>Account Number</label>
        <input type="text" name="accountNumber" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Username</label>
        <input type="text" name="username_reg" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>

        <input type="submit" name="register" value="Register">

        <a href="#" class="back-btn" onclick="backToLogin();return false;">Back to Login</a>
    </form>
    </div>

</div>
</body>
</html>
