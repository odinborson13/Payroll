<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Payroll System</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

    <div class="container">
        <header>
            <div class="icon">
                <i class="fa-solid fa-user"></i>
            </div>
            <h2>Welcome Back</h2>
            <p>Sign in to your account</p>
        </header>

        <main>
            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="empId">Employee ID</label>
                    <input 
                        type="text" 
                        id="empId" 
                        name="empId" 
                        placeholder="e.g. 123-456" 
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                    >
                </div>

                <button type="submit">Sign In</button>

                <p class="note">
                    Don't have an account?
                    <a href="register.php">Register here</a>
                </p>
            </form>
        </main>
    </div>

</body>
</html>