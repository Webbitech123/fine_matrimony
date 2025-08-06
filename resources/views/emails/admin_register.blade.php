<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful - Sahyatri Matrimony</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .content {
            padding: 20px 0;
        }
        .content p {
            margin: 0 0 15px;
        }
        .button {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            color: #fff;
            background-color: #007bff;
            text-decoration: none;
            border-radius: 5px;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Registration Successful - Sahyatri Matrimony</h1>
        </div>
        <div class="content">
            <p>Hello {{ $name }},</p>
            <p>Your profile has been successfully registered by the admin. Welcome to Sahyatri Matrimony!</p>
            <p>You can now log in to your account and start exploring matches.</p>
            <p>Click the button below to visit our website:</p>
            <p>
                <a href="{{ url('/') }}" class="button">Visit Sahyatri Matrimony</a>
            </p>
            <p>If you have any questions or need assistance, feel free to contact us.</p>
            <p>Best regards,<br>Sahyatri Matrimony Team</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Sahyatri Matrimony. All rights reserved.</p>
        </div>
    </div>
</body>
</html>