<!DOCTYPE html>
<html lang="{{ $locale ?? app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>
</head>
@php
    $mailLocale = $locale ?? app()->getLocale();
    $isRtl = $mailLocale === 'ar';
    $appName = config('app.name', 'VesaHome');
    $appUrl = rtrim((string) config('app.url', ''), '/');
    $logoUrl = $logo_url ?? ($appUrl ? ($appUrl . '/images/logo-mail.png') : null);
@endphp
<body style="margin:0;padding:0;background:#f4f6f8;font-family:Arial,Helvetica,sans-serif;{{ $isRtl ? 'direction:rtl;' : '' }}">
<table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 12px;">
    <tr>
        <td align="center">
            <table width="640" cellpadding="0" cellspacing="0" style="max-width:640px;background:#ffffff;border-radius:14px;overflow:hidden;box-shadow:0 12px 30px rgba(16,24,40,0.08);">
                <tr>
                    <td style="background:linear-gradient(135deg,#0b1220,#111827);padding:24px 28px;">
                        <table width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="color:#ffffff;font-size:18px;font-weight:800;letter-spacing:0.2px;">
                                    @if($logoUrl)
                                        <img src="{{ $logoUrl }}" alt="{{ $appName }}" height="26" style="display:inline-block;vertical-align:middle;">
                                        <span style="display:inline-block;vertical-align:middle;margin-left:10px;">{{ $appName }}</span>
                                    @else
                                        {{ $appName }}
                                    @endif
                                </td>
                                <td align="{{ $isRtl ? 'left' : 'right' }}" style="color:#d1d5db;font-size:12px;">
                                    @yield('header_right')
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td style="padding:28px 28px 8px 28px;">
                        <h1 style="margin:0 0 10px 0;color:#111827;font-size:22px;line-height:1.35;font-weight:800;">
                            @yield('headline')
                        </h1>
                        @hasSection('lead')
                            <p style="margin:0;color:#4b5563;font-size:14px;line-height:1.75;">
                                @yield('lead')
                            </p>
                        @endif
                    </td>
                </tr>

                <tr>
                    <td style="padding:0 28px 22px 28px;">
                        @yield('content')
                    </td>
                </tr>

                <tr>
                    <td style="background:#f9fafb;border-top:1px solid #e5e7eb;padding:16px 20px;color:#9ca3af;font-size:12px;text-align:center;">
                        © {{ date('Y') }} {{ $appName }}. {{ __('mail.rights_reserved') }}
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>

