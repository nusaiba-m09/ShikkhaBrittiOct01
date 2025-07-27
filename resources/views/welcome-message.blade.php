<!DOCTYPE html>
<html>
<head>
    <title>Shikkha Britti</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            text-align: center; 
            padding: 50px;
            background: #f8f9fa;
        }
        .container { 
            max-width: 600px; 
            margin: 0 auto; 
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎓 Welcome to Shikkha Britti</h1>
        <p>Scholarship Management System</p>
        
        <div style="margin: 30px 0;">
            <a href="/register" class="btn">📝 Student Registration</a>
            <a href="/login" class="btn">🔐 Login</a>
        </div>
        
        <div style="margin-top: 40px; padding: 20px; background: #e7f3ff; border-radius: 5px;">
            <h3>🔧 For Testing Student Registration:</h3>
            <ol style="text-align: left; max-width: 400px; margin: 0 auto;">
                <li>Click "Student Registration" above</li>
                <li>Fill out the form (email and DOB are optional)</li>
                <li>Use any unique phone number</li>
                <li>When prompted for OTP, enter: <strong>12345</strong></li>
                <li>You'll be logged in automatically!</li>
            </ol>
        </div>
        
        <p style="margin-top: 30px; color: #666;">
            If you see this page, it means the application is running but there might be database connection issues with the main home page.
        </p>
    </div>
</body>
</html>
