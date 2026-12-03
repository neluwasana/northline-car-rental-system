<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reservation request #{{ $reservation->id }}</title>
</head>
<body style="margin:0;background:#f2f4f1;color:#142027;font-family:Arial,Helvetica,sans-serif;padding:32px 14px;">
    <main style="max-width:660px;margin:0 auto;background:#fff;border:1px solid #e4e6e3;border-radius:10px;overflow:hidden;">
        <header style="padding:25px 32px;background:#142027;color:#fff;">
            <p style="margin:0;color:#e5a47c;font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;">Northline Rentals</p>
            <h1 style="margin:9px 0 0;font-size:25px;line-height:1.3;">New reservation request</h1>
            <p style="margin:8px 0 0;color:#d5dddf;font-size:13px;">Request #{{ $reservation->id }} &middot; received {{ $reservation->created_at->format('M j, Y g:i A') }}</p>
        </header>
        <section style="padding:28px 32px;">
            <p style="margin:0 0 21px;color:#536068;font-size:14px;line-height:1.7;">A customer has requested a rental. This is a request only; vehicle availability has not been confirmed.</p>
            <h2 style="margin:0 0 9px;font-size:14px;">Customer details</h2>
            <table role="presentation" style="width:100%;border-collapse:collapse;margin-bottom:23px;">
                <tbody>
                    <tr><th align="left" style="width:36%;padding:10px 0;border-bottom:1px solid #e8ecee;color:#78838a;font-size:12px;font-weight:600;">Name</th><td style="padding:10px 0;border-bottom:1px solid #e8ecee;font-size:13px;">{{ $reservation->customer_name }}</td></tr>
                    <tr><th align="left" style="padding:10px 0;border-bottom:1px solid #e8ecee;color:#78838a;font-size:12px;font-weight:600;">Email</th><td style="padding:10px 0;border-bottom:1px solid #e8ecee;font-size:13px;">{{ $reservation->email }}</td></tr>
                    <tr><th align="left" style="padding:10px 0;border-bottom:1px solid #e8ecee;color:#78838a;font-size:12px;font-weight:600;">Phone</th><td style="padding:10px 0;border-bottom:1px solid #e8ecee;font-size:13px;">{{ $reservation->phone }}</td></tr>
                </tbody>
            </table>
            <h2 style="margin:0 0 9px;font-size:14px;">Rental details</h2>
            <table role="presentation" style="width:100%;border-collapse:collapse;margin-bottom:23px;">
                <tbody>
                    <tr><th align="left" style="width:36%;padding:10px 0;border-bottom:1px solid #e8ecee;color:#78838a;font-size:12px;font-weight:600;">Vehicle category</th><td style="padding:10px 0;border-bottom:1px solid #e8ecee;font-size:13px;">{{ $reservation->vehicle_type }}</td></tr>
                    <tr><th align="left" style="padding:10px 0;border-bottom:1px solid #e8ecee;color:#78838a;font-size:12px;font-weight:600;">Pickup location</th><td style="padding:10px 0;border-bottom:1px solid #e8ecee;font-size:13px;">{{ $reservation->pickup_location }}</td></tr>
                    <tr><th align="left" style="padding:10px 0;border-bottom:1px solid #e8ecee;color:#78838a;font-size:12px;font-weight:600;">Pickup date and time</th><td style="padding:10px 0;border-bottom:1px solid #e8ecee;font-size:13px;">{{ $reservation->pickup_at->format('M j, Y g:i A') }}</td></tr>
                    <tr><th align="left" style="padding:10px 0;border-bottom:1px solid #e8ecee;color:#78838a;font-size:12px;font-weight:600;">Return location</th><td style="padding:10px 0;border-bottom:1px solid #e8ecee;font-size:13px;">{{ $reservation->return_location }}</td></tr>
                    <tr><th align="left" style="padding:10px 0;color:#78838a;font-size:12px;font-weight:600;">Return date and time</th><td style="padding:10px 0;font-size:13px;">{{ $reservation->return_at->format('M j, Y g:i A') }}</td></tr>
                </tbody>
            </table>
            <h2 style="margin:0 0 9px;font-size:14px;">Customer message</h2>
            <div style="padding:14px 16px;border-left:3px solid #d78a5b;border-radius:3px;background:#f5f5f1;color:#324149;font-size:13px;line-height:1.7;white-space:pre-line;">{{ $reservation->message ?: 'No additional message was provided.' }}</div>
        </section>
        <footer style="padding:17px 32px;border-top:1px solid #e8ecee;color:#78838a;font-size:11px;line-height:1.6;">Reply to this email to contact the customer. This request is not a confirmed booking.</footer>
    </main>
</body>
</html>
