<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Request Approved</title>
    <style>
        body { margin: 0; padding: 0; background: #f4f7fb; font-family: Arial, sans-serif; color: #1d2433; }
        .wrapper { max-width: 600px; margin: 40px auto; }
        .header { background: linear-gradient(135deg, #14532d, #16a34a); padding: 36px 40px; border-radius: 12px 12px 0 0; text-align: center; }
        .header h1 { color: white; margin: 0; font-size: 22px; letter-spacing: 1px; }
        .header p { color: #bbf7d0; margin: 8px 0 0; font-size: 13px; }
        .body { background: white; padding: 36px 40px; }
        .badge { display: inline-block; background: #dcfce7; color: #14532d; padding: 5px 14px; border-radius: 20px; font-size: 13px; font-weight: bold; margin-bottom: 20px; }
        .info-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .info-table td { padding: 12px 16px; border-bottom: 1px solid #f0f0f0; font-size: 14px; }
        .info-table td:first-child { color: #6b7280; width: 38%; font-weight: bold; }
        .info-table td:last-child { color: #1d2433; }
        .warning-box { background: #fff7ed; border-left: 4px solid #f97316; padding: 14px 18px; border-radius: 6px; margin: 20px 0; font-size: 13px; color: #7c3d12; }
        .action-btn { display: block; text-align: center; background: linear-gradient(90deg, #14532d, #16a34a); color: white; text-decoration: none; padding: 14px 28px; border-radius: 8px; font-weight: bold; font-size: 15px; margin: 28px 0 8px; }
        .footer { background: #f9fafb; padding: 20px 40px; border-radius: 0 0 12px 12px; text-align: center; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body>
<div class="wrapper">

    <div class="header">
        <h1>Library Management System</h1>
        <p>Your request has been approved</p>
    </div>

    <div class="body">

        <span class="badge">Request Approved</span>

        <p style="font-size:15px; color:#374151;">
            Hello <strong>{{ $userBook->user->name }}</strong>, great news! Your book request has been approved.
            You can collect the book from the library.
        </p>

        <table class="info-table">
            <tr>
                <td>Book Title</td>
                <td><strong>{{ $userBook->book->title }}</strong></td>
            </tr>
            <tr>
                <td>Author</td>
                <td>{{ $userBook->book->author->name ?? 'N/A' }}</td>
            </tr>
            @if($userBook->book->category)
            <tr>
                <td>Category</td>
                <td>{{ $userBook->book->category->name }}</td>
            </tr>
            @endif
            <tr>
                <td>Issue Date</td>
                <td>{{ $userBook->issue_date }}</td>
            </tr>
            <tr>
                <td>Due Date</td>
                <td><strong style="color:#dc2626;">{{ $userBook->due_date }}</strong></td>
            </tr>
        </table>

        <div class="warning-box">
            <strong>Important:</strong> Please return the book on or before the due date
            (<strong>{{ $userBook->due_date }}</strong>).
            A fine of <strong>NRS 10 per day</strong> will be charged for every overdue day.
        </div>

        <a href="{{ url('/my-issued-books') }}" class="action-btn">
            View My Issued Books
        </a>

    </div>

    <div class="footer">
        &copy; {{ date('Y') }} Library Management System &mdash; This is an automated notification.
    </div>

</div>
</body>
</html>
