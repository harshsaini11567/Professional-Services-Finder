@extends('Layouts::emails.layouts.admin')

@section('email-content')

    <h4 style="font-family: 'Barlow', sans-serif; color: #2D4379; font-weight: 700; font-size: 18px;margin-top: 0;margin-bottom: 20px;">
        {!! trans("emails.contact_support_form.body.line1",[], $language) !!}
    </h4>
    
    <p style="font-size: 18px; line-height: 25.5px; font-weight: 600; font-family: 'Nunito Sans', sans-serif; color: #464B70; margin-bottom: 27px;">{!! trans("emails.contact_support_form.body.line2",[], $language) !!}</p>
    
    <p style="font-size: 18px; line-height: 25.5px; font-weight: 600; font-family: 'Nunito Sans', sans-serif; color: #464B70;margin-bottom:1px;">{!! trans("emails.contact_support_form.body.line3", [], $language) !!}</p>

    <ul style="margin-bottom:1px; margin-top:5px;">
        <li>{!! trans("emails.contact_support_form.body.ticket",['ticket' => $ticket],$language) !!}</li>
        <li>{!! trans("emails.contact_support_form.body.line4",['name' => $authUser->name],$language) !!}</li>
        <li>{!! trans("emails.contact_support_form.body.line5",['email' => $authUser->email],$language) !!}</li>
    </ul>

    <p style="font-size: 18px; line-height: 25.5px; font-weight: 600; font-family: 'Nunito Sans', sans-serif; color: #464B70; margin-bottom:1px;">{!! trans("emails.contact_support_form.body.line6",[],$language) !!}</p>

    <p style="margin-left:15px; margin-top:5px;">{!! trans("emails.contact_support_form.body.line7", ['messageContent' => $messageContent], $language) !!}</p>
    
    <p style="font-size: 18px; line-height: 25.5px; font-weight: 600; font-family: 'Nunito Sans', sans-serif; color: #464B70; margin-bottom: 27px;">{!! trans("emails.contact_support_form.body.line8",[], $language) !!}</p>

    <div class="regards" style="font-family: 'Barlow', sans-serif; color: #2D4379; line-height: 10.5px; font-weight: 700; font-size: 18px;">
        {{ trans('emails.regards',[],$language) }},<br><br><br>
        {{ trans('emails.project_name', [], $language) }}
    </div>

@endsection
