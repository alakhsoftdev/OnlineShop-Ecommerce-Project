<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>Document</title>
</head>
<body>
<!DOCTYPE html>

<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Password Reset</title>
</head>
<body style="font-family: Arial, sans-serif; background-color:#f4f4f4; margin:0; padding:0;">
<table width="100%" cellpadding="0" cellspacing="0" style="padding:20px;">
<tr>
<td align="center">
<table width="500" cellpadding="0" cellspacing="0" style="background:#ffffff; padding:20px; border-radius:8px;">

<tr>
<td align="center" style="padding-bottom:20px;">
<h2 style="margin:0; color:#333;">Password Reset Request</h2>
</td>
</tr>

<tr>
<td style="color:#555; font-size:14px;">
<p>Hello <strong>{{ $mailData['name'] }}</strong>,</p>

<p>
    We received a request to reset your password. Click the button below to proceed:
</p>
</td>
</tr>

<tr>
<td align="center" style="padding:20px 0;">
<a href="{{ route('reset.page',$mailData['token']) }}"
    style="background:#007bff; color:#ffffff; padding:12px 20px; text-decoration:none; border-radius:5px; display:inline-block;">
    Reset Password
</a>
</td>
</tr>
<tr>
<td style="color:#777; font-size:13px;">
<p>
    If you did not request a password reset, please ignore this email.
</p>

<p>
    Thanks,<br>
    OnlineShop Team
</p>
</td>
</tr>

</table>
</td>
</tr>
</table>
</body>
</html>