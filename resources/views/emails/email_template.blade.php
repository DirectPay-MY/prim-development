@extends('layouts.master-without-nav')

@section('title')
Test Email
@endsection

@section('content')
<div style="width:100%; max-width:1140px; margin:0 auto; padding:24px 12px;">
    <div style="max-width:600px; margin:0 auto; border:1px solid #dee2e6; border-radius:10px; overflow:hidden; box-shadow:0 2px 4px rgba(0,0,0,0.075); background-color:#ffffff;">
        <div style="background-color:#626ed4; color:#ffffff; text-align:center; padding:15px 16px;">
            <h3 style="margin:0; font-size:28px; font-weight:500; color:#ffffff;">
                <img src="{{ asset('assets/landing-page/img/logo-header.png') }}" alt="PRIM Logo" style="vertical-align:middle; border:0;">
            </h3>
        </div>
        <div style="padding:16px;">
            <h4 style="margin:0 0 16px; font-size:24px; font-weight:semi-bold;">{{ $emailSubject }}</h4>
            <div>{!! $content !!}</div>
            @if(isset($emailAttachments))
            <div class="mt-3">
                @foreach($emailAttachments as $file)
                <div style="background-color: #dee2e6; padding: 10px 16px; width: fit-content; border-radius: 10px; margin: 5px 0;">
                    @if(Str::startsWith($file['mime'], 'image'))
                    <i class="fas fa-image"></i>
                    @elseif(Str::startsWith($file['mime'], 'video'))
                    <i class="fas fa-video"></i>
                    @else
                    <i class="fas fa-file"></i>
                    @endif
                    <a href="{{ URL::asset($file['path']) }}" target="_blank" style="margin-left: 5px;">{{ $file['name'] }}</a>
                </div>
                @endforeach
            </div>
            @endif
        </div>
        <div style="background-color:#f7f7f7; border-top:1px solid #dee2e6; text-align:center; padding:12px 16px; font-size:14px; color:#6c757d;">
            &copy; {{ date('Y') }} PRIM. All rights reserved.
        </div>
    </div>
</div>

@unless(isset($message))
<div class="text-center">
    <a class="btn btn-primary" href="{{ route('send_email_to_user.index') }}">Kembali</a>
</div>
@endunless
@endsection