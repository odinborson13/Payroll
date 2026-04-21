<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Payroll System</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

    <div class="container">
        <header>
            <div class="icon">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h2>Create Account</h2>
            <p>Register as a new employee</p>
        </header>

        <main>
            <form method="POST" action="register.php">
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
                    <label for="fullName">Full Name</label>
                    <input 
                        type="text" 
                        id="fullName" 
                        name="fullName" 
                        placeholder="e.g. Juan Dela Cruz" 
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="department">Department</label>
                    <select id="department" name="department" required>
                        <option value="">Select Department</option>
                        <option value="Accounting">Accounting</option>
                        <option value="HR">Human Resources</option>
                        <option value="IT">Information Technology</option>
                        <option value="Janitorial">Janitorial</option>
                        <option value="Legal">Legal</option>
                        <option value="Logistics">Logistics</option>
                        <option value="Operations">Operations</option>
                        <option value="Sales">Sales</option>
                    </select>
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

                <div class="form-group">
                    <label for="confirmPassword">Confirm Password</label>
                    <input 
                        type="password" 
                        id="confirmPassword" 
                        name="confirmPassword" 
                        required
                    >
                </div>

                <button type="submit">Create Account</button>

                <p class="note">
                    Already have an account?
                    <a href="login.php">Sign in here</a>
                </p>
            </form>
        </main>
    </div>

</body>
</html>