@extends('layouts.mail')
@section('content')
    <tr>
        <td style="padding: 0 40px 40px 40px;">
            <h1
                style="font-size: 28px; font-weight: bold; color: #1f2937; line-height: 1.3; margin: 0 0 30px 0; font-family: Arial, sans-serif;">
                Thank you for contacting {{ env('APP_NAME', 'our team') }}
            </h1>

            <p
                style="font-size: 16px; color: #374151; line-height: 1.6; margin: 0 0 20px 0; font-family: Arial, sans-serif;">
                Hi {{ $mail_data->user->name ?? 'there' }},
            </p>

            <p
                style="font-size: 16px; color: #374151; line-height: 1.6; margin: 0 0 20px 0; font-family: Arial, sans-serif;">
                We received your message and someone from our team will reach out shortly.
            </p>

            <p
                style="font-size: 16px; color: #374151; line-height: 1.6; margin: 0 0 30px 0; font-family: Arial, sans-serif;">
                <strong>Your message:</strong><br>
                {{ $mail_data->user->message ?? '' }}
            </p>

            <p style="font-size: 16px; color: #374151; line-height: 1.6; margin: 0; font-family: Arial, sans-serif;">
                Warm regards,<br>
                {{ env('APP_NAME', 'Our Team') }}
            </p>
        </td>
    </tr>
@endsection
