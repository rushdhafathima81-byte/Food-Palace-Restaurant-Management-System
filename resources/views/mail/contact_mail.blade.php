<!DOCTYPE html>
<html>
<head>
    <title>JVLcode Laravel Send Email</title>
</head>
<body>

    <table>
        <tr>
            <th>Name</th>
            <td>{{ $contact_data['name'] }}</td>
        </tr>

        <tr>
            <th>Email</th>
            <td>{{ $contact_data['email'] }}</td>
        </tr>

        <tr>
            <th>Subject</th>
            <td>{{ $contact_data['subject'] }}</td>
        </tr>

        <tr>
            <th>Message</th>
            <td>{{ $contact_data['message'] }}</td>
        </tr>
    </table>

    <p>Thank you</p>

</body>
</html>