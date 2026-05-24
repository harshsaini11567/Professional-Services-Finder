@extends('Layouts::emails.layouts.admin')

@section('email-content')

    <h2 style="font-weight: 600; font-size: 18px;">{!! trans('emails.subscription_expire_reminder.body.line1', ['user_name' => $subscription->user->name], $language) !!},</h2>

    <p >{!! trans('emails.subscription_expire_reminder.body.line2', ['plan_name' => $subscription->plan->name_en], $language) !!}</p>

    <h3>{{ trans('emails.subscription_expire_reminder.body.line3', [], $language) }}</h3>

    <ul>
        <li><strong>{{ trans('emails.subscription_expire_reminder.body.line3_a', [], $language) }}</strong> {{ $subscription->plan->translate($language)->name }}</li>
        <li><strong>{{ trans('emails.subscription_expire_reminder.body.line3_b', [], $language) }}</strong> {{ number_format($subscription->plan->price, 2) }} CHF</li>
        <li><strong>{{ trans('emails.subscription_expire_reminder.body.line3_c', [], $language) }}</strong> {{ $subscription->end_date->format(config('constant.date_format.date')) }}</li>
    </ul>

    <div class="regards" style="font-family: 'Barlow', sans-serif; color: #464B70; line-height: 10.5px; font-weight: 700; font-size: 18px; ">{{ trans('emails.regards', [], $language) }},<br><br><br> {{ trans('emails.project_name', [], $language) }}</div>

@endsection
