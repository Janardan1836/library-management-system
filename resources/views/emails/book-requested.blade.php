<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Book Request</title>
    <style>
        body { margin: 0; padding: 0; background: #f4f7fb; font-family: Arial, sans-serif; color: #1d2433; }
        .wrapper { max-width: 600px; margin: 40px auto; }
        .header { background: linear-gradient(135deg, #062b55, #1a56bd); padding: 36px 40px; border-radius: 12px 12px 0 0; text-align: center; }
        .header h1 { color: white; margin: 0; font-size: 22px; letter-spacing: 1px; }
        .header p { color: #aac4f0; margin: 8px 0 0; font-size: 13px; }
        .body { background: white; padding: 36px 40px; }
        .badge { display: inline-block; background: #fff0d6; color: #b45b00; padding: 5px 14px; border-radius: 20px; font-size: 13px; font-weight: bold; margin-bottom: 20px; }
        .info-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .info-table td { padding: 12px 16px; border-bottom: 1px solid #f0f0f0; font-size: 14px; }
        .info-table td:first-child { color: #6b7280; width: 38%; font-weight: bold; }
        .info-table td:last-child { color: #1d2433; }
        .action-btn { display: block; text-align: center; background: linear-gradient(90deg, #062b55, #1a56bd); color: white; text-decoration: none; padding: 14px 28px; border-radius: 8px; font-weight: bold; font-size: 15px; margin: 28px 0 8px; }
        .footer { background: #f9fafb; padding: 20px 40px; border-radius: 0 0 12px 12px; text-align: center; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body>
<div class="wrapper">

    <div class="header">
        <h1>Library Management System</h1>
        <p>Admin Notification</p>
    </div>

    <div class="body">

        <span class="badge">New Book Request</span>

        <p style="font-size:15px; color:#374151;">
            A member has submitted a new book request that requires your approval.
        </p>

        <table class="info-table">
            <tr>
                <td>Member Name</td>
                <td>{{ $userBook->user->name }}</td>
            </tr>
            <tr>
                <td>Member Email</td>
                <td>{{ $userBook->user->email }}</td>
            </tr>
            <tr>
                <td>Book Title</td>
                <td><strong>{{ $userBook->book->title }}</strong></td>
            </tr>
            <tr>
                <td>Author</td>
                <td>{{ $userBook->book->author->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td>Issue Date</td>
                <td>{{ $userBook->issue_date }}</td>
            </tr>
            <tr>
                <td>Due Date</td>
                <td>{{ $userBook->due_date }}</td>
            </tr>
            <tr>
                <td>Request Status</td>
                <td><span style="color:#b45b00; font-weight:bold;">Pending Approval</span></td>
            </tr>
        </table>

        <p style="font-size:13px; color:#6b7280;">
            Please log in to the admin panel to review and approve or decline this request.
        </p>

        <a href="{{ url('/issue-book') }}" class="action-btn">
            Review Request in Admin Panel
        </a>

    </div>

    <div class="footer">
        &copy; {{ date('Y') }} Library Management System &mdash; This is an automated notification.
    </div>

</div>
</body>
</html>
