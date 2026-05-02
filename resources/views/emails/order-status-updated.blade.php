@extends('emails.layouts.corporate')

@section('title', $statusLabel . ' • ' . $order->order_number)

@section('header_right')
    {{ $order->order_number }}
@endsection

@section('headline')
    {{ $statusLabel }}
@endsection

@section('content')
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:12px;">
        <tr>
            <td style="padding:14px 16px;color:#6b7280;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;">
                {{ __('mail.order_status.info_title') }}
            </td>
        </tr>
        <tr>
            <td style="padding:0 16px 16px 16px;color:#111827;font-size:14px;line-height:1.7;">
                <div><strong>{{ __('mail.order_status.order_no') }}:</strong> {{ $order->order_number }}</div>
                <div><strong>{{ __('mail.order_status.customer') }}:</strong> {{ $order->billing_name }}</div>
                <div><strong>{{ __('mail.order_status.email') }}:</strong> {{ $order->billing_email }}</div>
                @if($order->status === 'shipped')
                    <div style="margin-top:10px;">
                        <strong>{{ __('mail.order_status.tracking_number') }}:</strong> {{ $order->shipping_tracking_number ?: '-' }}
                    </div>
                @endif
            </td>
        </tr>
    </table>

    <div style="margin-top:14px;color:#6b7280;font-size:13px;line-height:1.7;">
        {{ __('mail.order_status.footer_note') }}
    </div>
@endsection

