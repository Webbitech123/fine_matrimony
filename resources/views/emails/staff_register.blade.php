<!DOCTYPE html>
<html>
<head>
    <title>Staff Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            max-width: 600px;
            background: #ffffff;
            padding: 20px;
            margin: 20px auto;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        p {
            font-size: 16px;
            color: #555;
            line-height: 1.6;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        ul li {
            background: #f8f9fa;
            margin: 5px 0;
            padding: 10px;
            border-radius: 5px;
            font-size: 16px;
        }
        a {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #888;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Staff Registration</h1>
        
        <p>Dear Staff,</p>

        <p>You have been successfully registered in <strong>Matrimony</strong>.</p>

        <p><strong>Your Login Details:</strong></p>
        <ul>
            <li><strong>Username:</strong> {{ $email->user_name }}</li>
            <li><strong>Password:</strong> {{ $email->user_password }}</li>
            <li><strong>Login URL:</strong> <a href="{{ $email->login_url }}">{{ $email->login_url }}</a></li>
        </ul>

        <p>Please log in using the above credentials.</p>

        <div class="footer">
            <p><strong>Matrimony Team</strong></p>
        </div>
    </div>
</body>
</html>
