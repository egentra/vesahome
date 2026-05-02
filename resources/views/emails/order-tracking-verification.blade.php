@extends('emails.layouts.corporate')

@section('title', __('order_tracking.mail.subject'))

@section('header_right')
    {{ __('order_tracking.mail.subject') }}
@endsection

@section('headline')
    {{ __('order_tracking.mail.heading') }}
@endsection

@section('lead')
    {{ __('order_tracking.mail.intro') }}
@endsection

@section('content')
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:12px;">
        <tr>
            <td style="padding:14px 16px;color:#6b7280;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;">
                {{ __('order_tracking.mail.code_label') }}
            </td>
        </tr>
        <tr>
            <td style="padding:0 16px 16px 16px;">
                <div style="display:inline-block;padding:14px 20px;background:#ffffff;border:1px dashed #d1d5db;border-radius:10px;color:#111827;font-size:30px;font-weight:800;letter-spacing:8px;">
                    {{ $code }}
                </div>
            </td>
        </tr>
    </table>

    <div style="margin-top:14px;color:#4b5563;font-size:14px;line-height:1.7;">
        <div style="margin-bottom:8px;">{{ __('order_tracking.mail.expire') }}</div>
        <div style="margin-bottom:8px;">{{ __('order_tracking.mail.help') }}</div>
        <div style="color:#6b7280;font-size:13px;">{{ __('order_tracking.mail.ignore') }}</div>
    </div>
@endsection
