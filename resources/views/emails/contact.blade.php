@extends('emails.layouts.corporate')

@section('title', 'Yeni iletişim mesajı')

@section('header_right')
    İletişim Formu
@endsection

@section('headline')
    Yeni iletişim mesajı
@endsection

@section('lead')
    Web sitenizden bir mesaj alındı.
@endsection

@section('content')
    <table width="100%" cellpadding="0" cellspacing="0" style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:12px;">
        <tr>
            <td style="padding:14px 16px;color:#6b7280;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;">
                Gönderici Bilgileri
            </td>
        </tr>
        <tr>
            <td style="padding:0 16px 16px 16px;color:#111827;font-size:14px;line-height:1.7;">
                <div><strong>Ad:</strong> {{ data_get($data, 'name', '-') }}</div>
                <div><strong>E-posta:</strong> {{ data_get($data, 'email', '-') }}</div>
                <div><strong>Telefon:</strong> {{ data_get($data, 'number', '-') }}</div>
                <div><strong>Konu:</strong> {{ data_get($data, 'subject', '-') }}</div>
            </td>
        </tr>
    </table>

    <div style="margin-top:14px;">
        <div style="color:#6b7280;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;margin-bottom:8px;">
            Mesaj
        </div>
        <div style="background:#ffffff;border:1px solid #e5e7eb;border-radius:12px;padding:14px 16px;color:#111827;font-size:14px;line-height:1.7;">
            {{ data_get($data, 'Message') ?? data_get($data, 'message') ?? '-' }}
        </div>
    </div>
@endsection
