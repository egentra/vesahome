@extends('emails.layouts.corporate')

@section('title', __('mail.otp_subject'))

@section('header_right')
    {{ __('mail.otp_subject') }}
@endsection

@section('headline')
    {{ __('mail.otp_title') }}
@endsection

@section('lead')
    {{ __('mail.otp_description') }}
@endsection

@section('content')
    <div style="text-align:center;">
        <div style="display:inline-block;margin:16px 0;padding:14px 20px;background:#f9fafb;border:1px dashed #d1d5db;border-radius:10px;color:#111827;font-size:30px;font-weight:800;letter-spacing:8px;">
            {{ $otp }}
        </div>

        <div style="margin-top:8px;color:#6b7280;font-size:13px;line-height:1.7;">
            {{ __('mail.otp_expire') }}
        </div>

        <div style="margin-top:14px;color:#9ca3af;font-size:12px;line-height:1.7;">
            {{ __('mail.ignore_if_not_requested') }}
        </div>
    </div>
@endsection
