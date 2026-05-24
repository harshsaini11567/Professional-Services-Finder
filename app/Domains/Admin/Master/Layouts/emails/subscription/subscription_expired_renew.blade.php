@extends('Layouts::emails.layouts.admin')

@section('email-content')

<h2 style="font-weight: 600; font-size: 18px;">
    {!! trans('emails.master_subscription_expired_renew_mail.body.line1', ['user_name' => $user->name], $language) !!}
</h2>

<p>
    {!! trans('emails.master_subscription_expired_renew_mail.body.line2', ['plan_name' => $plan->name], $language) !!}
</p>

<p>
    {!! trans('emails.master_subscription_expired_renew_mail.body.line3', ['expiry_date' => $endDate->format('d M Y')], $language) !!}
</p>

<p>
    {!! trans('emails.master_subscription_expired_renew_mail.body.line4', ['renewal_price' => number_format($price, 2)], $language) !!}
</p>

<p>
    {{ trans('emails.master_subscription_expired_renew_mail.body.line5', [], $language) }}
</p>

<p>
    {{ trans('emails.master_subscription_expired_renew_mail.body.line6', [], $language) }}
</p>

<p>
    {{ trans('emails.master_subscription_expired_renew_mail.body.line7', [], $language) }}
</p>

<p>
    {{ trans('emails.master_subscription_expired_renew_mail.body.line8', [], $language) }}
</p>

<div class="regards" style="font-family: 'Barlow', sans-serif; color: #464B70; line-height: 10.5px; font-weight: 700; font-size: 18px;">
    {{ trans('emails.regards', [], $language) }},
    <br><br><br>
    {{ trans('emails.project_name', [], $language) }}
</div>

@endsection