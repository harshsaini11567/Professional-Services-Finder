@extends('Layouts::emails.layouts.admin')

@section('email-content')

<h2 style="font-weight: 600; font-size: 18px;">
    {!! trans('emails.master_subscription_expired_mail.body.line1', ['user_name' => $user->name], $language) !!}
</h2>

<p>
    {{ trans('emails.master_subscription_expired_mail.body.line2', [], $language) }}
</p>

<p>
    {{ trans('emails.master_subscription_expired_mail.body.line3', [], $language) }}
</p>

<p>
    {{ trans('emails.master_subscription_expired_mail.body.line4', [], $language) }}
</p>

<p>
    {{ trans('emails.master_subscription_expired_mail.body.line5', [], $language) }}
</p>

<div class="regards" style="font-family: 'Barlow', sans-serif; color: #464B70; line-height: 10.5px; font-weight: 700; font-size: 18px;">
    {{ trans('emails.regards', [], $language) }},
    <br><br><br>
    {{ trans('emails.project_name', [], $language) }}
</div>

@endsection