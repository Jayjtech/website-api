@extends('layouts.mail')
@section('content')
    <tr>
        <td style="padding: 0 40px 40px 40px;">
            <h1
                style="font-size: 28px; font-weight: bold; color: #1f2937; line-height: 1.3; margin: 0 0 30px 0; font-family: Arial, sans-serif;">
                Thanks for Applying to Join {{ env('APP_NAME', 'Our Team') }}
            </h1>

            <p
                style="font-size: 16px; color: #374151; line-height: 1.6; margin: 0 0 20px 0; font-family: Arial, sans-serif;">
                Hi {{ $mail_data->user->first_name ?? 'there' }},
            </p>

            <p
                style="font-size: 16px; color: #374151; line-height: 1.6; margin: 0 0 20px 0; font-family: Arial, sans-serif;">
                We have received your request to become an agent. Our team will review your information and reach out to you shortly with the next steps.
            </p>

            <p
                style="font-size: 16px; color: #374151; line-height: 1.6; margin: 0 0 20px 0; font-family: Arial, sans-serif;">
                If you have updates or additional documents to share, feel free to reply to this email at any time.
            </p>

            <p style="font-size: 16px; color: #374151; line-height: 1.6; margin: 0; font-family: Arial, sans-serif;">
                Warm regards,<br>
                {{ env('APP_NAME', 'Our Team') }}
            </p>
        </td>
    </tr>
@endsection
