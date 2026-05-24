@extends('Layouts::emails.layouts.admin')

@section('email-content')

<p>
{!! trans('emails.contact_us.body.line1', [], $language) !!}
{{ getSetting('support_name') ? getSetting('support_name') : config('constant.support.name') }},
</p>

<p>
{!! trans('emails.contact_us.body.line2', [], $language) !!}
</p>

<p>
{!! trans('emails.contact_us.body.line3', [], $language) !!}
<strong>{{ $contact->created_at->format('d M Y') }}</strong>
{!! trans('emails.contact_us.body.line4', [], $language) !!}
<strong>{{ $contact->created_at->format('H:i A') }}</strong>.
</p>

<b>{!! trans('emails.contact_us.body.line5', [], $language) !!}</b>

<ul>
    <li>
        {!! trans('emails.contact_us.body.line6', [], $language) !!}:
        {{ $contact->first_name }} {{ $contact->last_name ?? '' }}
    </li>

    <li>
        {!! trans('emails.contact_us.body.line7', [], $language) !!}:
        {{ $contact->email ?? 'N/A' }}
    </li>

    <li>
        {!! trans('emails.contact_us.body.line8', [], $language) !!}:
        {{ $contact->contact_number ?? 'N/A' }}
    </li>
</ul>

<p><b>{!! trans('emails.contact_us.body.line9', [], $language) !!}</b></p>

<p>
{{ $contact->message ?? trans('emails.contact_us.body.line10', [], $language) }}
</p>

<p><b>{!! trans('emails.contact_us.body.line11', [], $language) !!}</b></p>

<p>
{!! trans('emails.contact_us.body.line12', [], $language) !!}
</p>

<p>{!! trans('emails.contact_us.body.line13', [], $language) !!}</p>

<p>
{!! trans('emails.contact_us.body.line14', [], $language) !!}
{{ getSetting('site_title') ? getSetting('site_title') : config('app.name') }}
{!! trans('emails.contact_us.body.line15', [], $language) !!}
</p>

@endsection