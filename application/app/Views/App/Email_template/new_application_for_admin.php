<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcarrera Notification</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            line-height: 1.6;
            color: #2d3748;
            background-color: #f7fafc;
        }

        .email-container {
            max-width: 650px;
            margin: 20px auto;
            background: #ffffff;
            overflow: hidden;
        }

        .top-accent {
            height: 5px;
            background: linear-gradient(to right, #086845, #0a875c, #086845);
        }

        .header {
            position: relative;
            padding: 40px;
            text-align: center;
            background: #086845;
        }

        .logo-wrapper {
            position: relative;
            z-index: 1;
            display: inline-block;
            padding: 20px 40px;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .logo {
            max-width: 150px;
            height: auto;
        }

        .content {
            position: relative;
            padding: 60px 40px 40px;
            background: white;
        }

        .notification-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .message-content {
            color: #4a5568;
            font-size: 16px;
            line-height: 1.8;
        }

        .footer {
            background: #f8faf9;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
        }

        .footer-text {
            color: #718096;
            font-size: 14px;
            margin: 5px 0;
        }

        .divider {
            width: 60px;
            height: 2px;
            background: rgba(8, 104, 69, 0.2);
            margin: 15px auto;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <div class="top-accent"></div>
        <div class="header">
            <div class="logo-wrapper">
                <img src="https://lms.upcarrera.com/assets/app/images/upcarrera_light.png" alt="Upcarrera Logo" class="logo">
            </div>
        </div>
        <div class="content" style="font-family: Arial, sans-serif; line-height: 1.5;">
            <p>Dear <?= esc($mail_data['manager_name'] ?? 'Manager') ?>,</p>

            <p>
                We would like to inform you that a new student application has been
                submitted by <strong><?= esc($mail_data['consultant_name']) ?></strong>.
            </p>

            <p>Please find the application details below:</p>

            <ul style="list-style-type:none; padding-left:0;">
                <li><strong>Student Name:</strong> <?= esc($mail_data['student_name']) ?></li>
                <li><strong>Email:</strong> <?= esc($mail_data['email']) ?></li>
                <li><strong>Phone:</strong> <?= esc($mail_data['phone']) ?></li>
                <li><strong>University:</strong> <?= esc($mail_data['university']) ?></li>
                <li><strong>Program Applied:</strong> <?= esc($mail_data['course']) ?></li>
            </ul>

            <p>
                This application is now available in the system for review by the course administrator.
                If you have any questions or wish to provide feedback regarding the application,
                please feel free to reach out.
            </p>

            <p>Best Regards,<br>upCarrera Admissions System</p>
        </div>



        <div class="footer">
            <p class="footer-text">© 2025 Upcarrera Education Pvt Ltd.</p>
            <div class="divider"></div>
            <p class="footer-text">This email was sent to <?= $mail_data['send_to'] ?></p>
        </div>
    </div>
</body>

</html>