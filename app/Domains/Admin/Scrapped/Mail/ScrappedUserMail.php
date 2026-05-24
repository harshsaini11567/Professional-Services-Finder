<?php

namespace App\Domains\Admin\Scrapped\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

class ScrappedUserMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;
    public $scrappedUser;
    public $language, $juste_android_url, $juste_ios_url;
    public $privacyPolicyUrl;
    
    public function __construct($scrappedUser, $juste_ios_url, $juste_android_url)
    {
        $this->scrappedUser = $scrappedUser;
        // $this->language = $language;
        $this->juste_android_url = $juste_android_url;
        $this->juste_ios_url = $juste_ios_url;
    }

    public function build()
    {
        $city = $this->scrappedUser->city;
        $language = config('city_languages.' . $city, 'de');

        app()->setLocale($language);

        //  $this->privacyPolicyUrl = privacyPolicyUrlByLanguage($language);

        // Log::info('ScrappedUserMail language resolved', [
        //     'user_id' => $this->scrappedUser->id ?? null,
        //     'config_language' => config('city_languages.' . $this->scrappedUser->city),
        //     'city'    => $this->scrappedUser->city,
        //     'locale'  => app()->getLocale(),
        // ]);

        return $this->subject(trans('emails.scrapped_user.subject'))
            ->view('Layouts::emails.scrappedUsers.scrapped_mail')
            ->with([ 'language' => $language,]);
    }
}
