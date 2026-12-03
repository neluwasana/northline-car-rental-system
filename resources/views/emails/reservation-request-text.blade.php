New car rental reservation request #{{ $reservation->id }}
Received: {{ $reservation->created_at->format('M j, Y g:i A') }}

CUSTOMER DETAILS
Name: {{ $reservation->customer_name }}
Email: {{ $reservation->email }}
Phone: {{ $reservation->phone }}

RENTAL DETAILS
Vehicle category: {{ $reservation->vehicle_type }}
Pickup location: {{ $reservation->pickup_location }}
Pickup date and time: {{ $reservation->pickup_at->format('M j, Y g:i A') }}
Return location: {{ $reservation->return_location }}
Return date and time: {{ $reservation->return_at->format('M j, Y g:i A') }}

CUSTOMER MESSAGE
{{ $reservation->message ?: 'No additional message was provided.' }}

This is a reservation request only. Vehicle availability has not been confirmed.
