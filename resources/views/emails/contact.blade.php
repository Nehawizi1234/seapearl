<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; font-size:15px; color:#333;">
    <h2>New Enquiry Received</h2>
    <table cellpadding="8" cellspacing="0" style="border-collapse: collapse;">

        @if(!empty($data['name']))
        <tr><td><strong>Name:</strong></td><td>{{ $data['name'] }}</td></tr>
        @endif

        @if(!empty($data['email']))
        <tr><td><strong>Email:</strong></td><td>{{ $data['email'] }}</td></tr>
        @endif

        @if(!empty($data['phone']))
        <tr><td><strong>Phone:</strong></td><td>{{ $data['phone'] }}</td></tr>
        @endif

        @if(!empty($data['subject']))
        <tr><td><strong>Subject:</strong></td><td>{{ $data['subject'] }}</td></tr>
        @endif

        @if(!empty($data['service_type']))
        <tr><td><strong>Service Type:</strong></td><td>{{ $data['service_type'] }}</td></tr>
        @endif

        @if(!empty($data['room_type']))
        <tr><td><strong>Room Type:</strong></td><td>{{ $data['room_type'] }}</td></tr>
        @endif

        @if(!empty($data['guests']))
        <tr><td><strong>Guests:</strong></td><td>{{ $data['guests'] }}</td></tr>
        @endif

        @if(!empty($data['message']))
        <tr><td><strong>Message:</strong></td><td style="padding: 16px; font-size: 13px; color:#333; line-height:1.7; white-space: pre-wrap; font-family: 'Courier New', monospace;">
    {{ $data['message'] }}
</td></tr>
        @endif

        @if(!empty($data['source']))
        <tr><td><strong>Form Source:</strong></td><td>{{ $data['source'] }}</td></tr>
        @endif

    </table>
</body>
</html>