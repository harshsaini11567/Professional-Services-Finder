@extends('Layouts::emails.layouts.admin')

@section('email-content')

    {{-- TRACKING PIXEL --}}
    <img src="{{ route('track.email', $scrappedUser->uuid) }}"
         width="1" height="1" style="display:none;">

    {{-- Greeting --}}
    <h4 style="font-weight:700; font-size:18px;">
        {!! trans('emails.scrapped_user.body.line1',  [], $language) !!}
    </h4>

    {{-- Intro --}}
    <p>{!! trans('emails.scrapped_user.body.line2',  [], $language) !!}</p>

    {{-- Benefits title --}}
    <p style="font-weight:600;">
        {!! trans('emails.scrapped_user.body.line3',  [], $language) !!}
    </p>

    {{-- Benefits list --}}
    <ul style="margin-left:20px; padding-left:0;">
        <li>{!! trans('emails.scrapped_user.body.line4',  [], $language) !!}</li>
        <li>{!! trans('emails.scrapped_user.body.line5',  [], $language) !!}</li>
        <li>{!! trans('emails.scrapped_user.body.line6',  [], $language) !!}</li>
        <li>{!! trans('emails.scrapped_user.body.line7',  [], $language) !!}</li>
        <li>{!! trans('emails.scrapped_user.body.line8',  [], $language) !!}</li>
    </ul>

    {{-- Profile creation info --}}
    <p>{!! trans('emails.scrapped_user.body.line9',  [], $language) !!}</p>

    {{-- CTA title --}}
    <p style="font-weight:600;">
        {!! trans('emails.scrapped_user.body.line10',  [], $language) !!}
    </p>

        {{-- App download buttons --}}
    <p style="font-weight:600;">
        {!! trans('emails.scrapped_user.body.line17',  [], $language) !!}
    </p>

    <a href="{{ $juste_android_url }}"
       style="font-family:'Barlow',sans-serif;color:#fff;text-transform:uppercase;
              font-size:15px;line-height:13px;border-radius:5px;
              background-color:#006AF2;box-shadow:8px 6px 15px rgba(0,97,222,0.25);
              padding:12px 20px;display:inline-block;text-decoration:none;margin-bottom:27px;">
        Android App
    </a>

    &nbsp;|&nbsp;

    <a href="{{ $juste_ios_url }}"
       style="font-family:'Barlow',sans-serif;color:#fff;
              font-size:15px;line-height:13px;border-radius:5px;
              background-color:#006AF2;box-shadow:8px 6px 15px rgba(0,97,222,0.25);
              padding:12px 20px;display:inline-block;text-decoration:none;margin-bottom:27px;">
        iOS App
    </a>

    {{-- Profile access --}}
    <ul style="margin-left:20px; padding-left:0;">
        <li>{!! trans('emails.scrapped_user.body.line11',  [], $language) !!}</li>
        <li>{!! trans('emails.scrapped_user.body.line12',  [], $language) !!}</li>
        <li>{!! trans('emails.scrapped_user.body.line13',  [], $language) !!}</li>
        <li>{!! trans('emails.scrapped_user.body.line14',  [], $language) !!}</li>
    </ul>

    {{-- About your data --}}
    <p style="font-weight:600;">
        {!! trans('emails.scrapped_user.body.line15',  [], $language) !!}
    </p>
    <p>
        {!! trans('emails.scrapped_user.body.line16',  [], $language) !!}
    </p>

    {{-- Privacy policy --}}
    <p style="font-weight:600;">
            {!! trans('emails.scrapped_user.body.line18',  [], $language) !!}: <a href="https://juste.ch/" target="_blank">{!! trans('emails.scrapped_user.body.line18',  [], $language) !!}</a>
    </p>

    {{-- Removal option --}}
    <p>{!! trans('emails.scrapped_user.body.line19',  [], $language) !!}</p>
    <p>
            {!! trans('emails.scrapped_user.body.line20',  [], $language) !!}: <a href="{{ route('scrappeds.decline-invitation', $scrappedUser->uuid) }}">Remove</a>
    </p>

    <p>{!! trans('emails.scrapped_user.body.line21',  [], $language) !!}</p>

    {{-- Footer --}}
    <div style="margin-top:20px;">
        {{ trans('emails.regards',  [], $language) }},<br>
        {{ trans('emails.project_name',  [], $language) }}
    </div>

@endsection
