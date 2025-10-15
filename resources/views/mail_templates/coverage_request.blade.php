@extends('layouts.mail')
@section('content')
    <tr>
        <td style="padding: 0 40px 40px 40px;">
            <h1
                style="font-size: 28px; font-weight: bold; color: #1f2937; line-height: 1.3; margin: 0 0 30px 0; font-family: Arial, sans-serif;">
                New Coverage Request Received
            </h1>

            <p
                style="font-size: 16px; color: #374151; line-height: 1.6; margin: 0 0 20px 0; font-family: Arial, sans-serif;">
                A new request has been submitted with the following details:
            </p>

            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                style="font-family: Arial, sans-serif; font-size: 16px; color: #374151; line-height: 1.6; margin-bottom: 30px;">
                <tr>
                    <td style="padding: 4px 0; width: 180px; font-weight: bold;">Full Name</td>
                    <td style="padding: 4px 0;">{{ $mail_data->user->full_name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; width: 180px; font-weight: bold;">Email</td>
                    <td style="padding: 4px 0;">{{ $mail_data->user->email ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; width: 180px; font-weight: bold;">Phone</td>
                    <td style="padding: 4px 0;">{{ $mail_data->user->phone ?? 'Not provided' }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; width: 180px; font-weight: bold;">State</td>
                    <td style="padding: 4px 0;">{{ $mail_data->user->state ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; width: 180px; font-weight: bold;">Coverage Type</td>
                    <td style="padding: 4px 0;">{{ $mail_data->user->coverage_type ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; width: 180px; font-weight: bold;">Preferred Time</td>
                    <td style="padding: 4px 0;">{{ $mail_data->user->preferred_time ?? 'Not specified' }}</td>
                </tr>
            </table>

            <p
                style="font-size: 16px; color: #374151; line-height: 1.6; margin: 0 0 30px 0; font-family: Arial, sans-serif;">
                Please reach out to the requester to continue the conversation.
            </p>

            <p style="font-size: 16px; color: #374151; line-height: 1.6; margin: 0; font-family: Arial, sans-serif;">
                Regards,<br>
                Wealth creation tunnel
            </p>
        </td>
    </tr>
@endsection
