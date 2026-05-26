<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Mail</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light py-5">

    <div class="container">
        <div class="row justify-content-center">

            <div class="col-md-8">

                <div class="card shadow border-0">

                    <div class="card-header bg-dark text-white">
                        <h3 class="mb-0">New Mail Received</h3>
                    </div>

                    <div class="card-body">

                        <table class="table table-bordered">

                            <tr>
                                <th width="150">Name</th>
                                <td>{{ $mailData['name'] }}</td>
                            </tr>

                            <tr>
                                <th>Email</th>
                                <td>{{ $mailData['email'] }}</td>
                            </tr>

                            <tr>
                                <th>Subject</th>
                                <td>{{ $mailData['subject'] }}</td>
                            </tr>

                            <tr>
                                <th>Message</th>
                                <td>{{ $mailData['message'] }}</td>
                            </tr>

                        </table>

                    </div>

                    <div class="card-footer text-muted text-center">
                        This email was sent from the contact form.
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>