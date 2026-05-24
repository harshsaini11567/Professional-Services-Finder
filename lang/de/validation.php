<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    */

    'accepted'             => 'Das Feld :attribute muss akzeptiert werden.',
    'accepted_if'          => 'Das Feld :attribute muss angenommen werden, wenn :other gleich :value ist.',
    'active_url'           => 'Das Feld :attribute muss eine gültige URL sein.',
    'after'                => 'Das Feld :attribute muss ein Datum nach dem :date sein.',
    'after_or_equal'       => 'Das Feld :attribute muss ein Datum nach oder gleich :date sein.',
    'alpha'                => 'Das Feld :attribute darf nur Buchstaben enthalten.',
    'alpha_dash'           => 'Das Feld :attribute darf nur Buchstaben, Zahlen, Bindestriche und Unterstriche enthalten.',
    'alpha_num'            => 'Das Feld :attribute darf nur Buchstaben und Zahlen enthalten.',
    'array'                => 'Das Feld :attribute muss ein Array sein.',
    'ascii'                => 'Das Feld :attribute darf nur einbyte-alphanumerische Zeichen und Symbole enthalten.',
    'before'               => 'Das Feld :attribute muss ein Datum vor dem :date sein.',
    'before_or_equal'      => 'Das Feld :attribute muss ein Datum vor oder gleich :date sein.',
    'between'              => [
        'array'   => 'Das Feld :attribute muss zwischen :min und :max Einträge haben.',
        'file'    => 'Das Feld :attribute muss zwischen :min und :max Kilobyte groß sein.',
        'numeric' => 'Das Feld :attribute muss zwischen :min und :max liegen.',
        'string'  => 'Das Feld :attribute muss zwischen :min und :max Zeichen lang sein.',
    ],
    'boolean'              => 'Das Feld :attribute muss "Ja" oder "Nein" sein.',
    'can'                  => 'Das Feld :attribute enthält einen nicht erlaubten Wert.',
    'confirmed'            => 'Die Bestätigung für :attribute stimmt nicht überein.',
    'current_password'     => 'Das Passwort ist falsch.',
    'date'                 => 'Das Feld :attribute muss ein gültiges Datum sein.',
    'date_equals'          => 'Das Feld :attribute muss ein Datum gleich :date sein.',
    'date_format'          => 'Das Feld :attribute muss dem Format :format entsprechen.',
    'decimal'              => 'Das Feld :attribute muss :decimal Dezimalstellen haben.',
    'declined'             => 'Das Feld :attribute muss abgelehnt werden.',
    'declined_if'          => 'Das Feld :attribute muss abgelehnt werden, wenn :other gleich :value ist.',
    'different'            => 'Das Feld :attribute und :other müssen sich unterscheiden.',
    'digits'               => 'Das Feld :attribute muss :digits Stellen haben.',
    'digits_between'       => 'Das Feld :attribute muss zwischen :min und :max Stellen haben.',
    'dimensions'           => 'Das Bild im Feld :attribute hat ungültige Abmessungen.',
    'distinct'             => 'Das Feld :attribute enthält einen doppelten Wert.',
    'doesnt_end_with'      => 'Das Feld :attribute darf nicht mit einem der folgenden enden: :values.',
    'doesnt_start_with'    => 'Das Feld :attribute darf nicht mit einem der folgenden beginnen: :values.',
    'email'                => 'Das Feld :attribute muss eine gültige E-Mail-Adresse sein.',
    'ends_with'            => 'Das Feld :attribute muss mit einem der folgenden enden: :values.',
    'enum'                 => 'Der ausgewählte Wert für :attribute ist ungültig.',
    'exists'               => 'Der ausgewählte Wert für :attribute ist ungültig.',
    'extensions'           => 'Das Feld :attribute muss eine Datei mit folgender Erweiterung sein: :values.',
    'file'                 => 'Das Feld :attribute muss eine Datei sein.',
    'filled'               => 'Das Feld :attribute muss einen Wert enthalten.',
    'gt' => [
        'array'   => 'Das Feld :attribute muss mehr als :value Einträge haben.',
        'file'    => 'Das Feld :attribute muss größer als :value Kilobyte sein.',
        'numeric' => 'Das Feld :attribute muss größer als :value sein.',
        'string'  => 'Das Feld :attribute muss länger als :value Zeichen sein.',
    ],
    'gte' => [
        'array'   => 'Das Feld :attribute muss mindestens :value Einträge haben.',
        'file'    => 'Das Feld :attribute muss mindestens :value Kilobyte groß sein.',
        'numeric' => 'Das Feld :attribute muss mindestens :value sein.',
        'string'  => 'Das Feld :attribute muss mindestens :value Zeichen lang sein.',
    ],
    'hex_color'            => 'Das Feld :attribute muss eine gültige hexadezimale Farbe sein.',
    'image'                => 'Das Feld :attribute muss ein Bild sein.',
    'in'                   => 'Der ausgewählte Wert für :attribute ist ungültig.',
    'in_array'             => 'Das Feld :attribute muss in :other enthalten sein.',
    'integer'              => 'Das Feld :attribute muss eine ganze Zahl sein.',
    'ip'                   => 'Das Feld :attribute muss eine gültige IP-Adresse sein.',
    'ipv4'                 => 'Das Feld :attribute muss eine gültige IPv4-Adresse sein.',
    'ipv6'                 => 'Das Feld :attribute muss eine gültige IPv6-Adresse sein.',
    'json'                 => 'Das Feld :attribute muss ein gültiger JSON-String sein.',
    'lowercase'            => 'Das Feld :attribute muss in Kleinbuchstaben sein.',
    'lt' => [
        'array'   => 'Das Feld :attribute darf nicht mehr als :value Einträge haben.',
        'file'    => 'Das Feld :attribute muss kleiner als :value Kilobyte sein.',
        'numeric' => 'Das Feld :attribute muss kleiner als :value sein.',
        'string'  => 'Das Feld :attribute muss weniger als :value Zeichen enthalten.',
    ],
    'lte' => [
        'array'   => 'Das Feld :attribute darf höchstens :value Einträge haben.',
        'file'    => 'Das Feld :attribute muss kleiner oder gleich :value Kilobyte sein.',
        'numeric' => 'Das Feld :attribute muss kleiner oder gleich :value sein.',
        'string'  => 'Das Feld :attribute muss höchstens :value Zeichen haben.',
    ],
    'mac_address'          => 'Das Feld :attribute muss eine gültige MAC-Adresse sein.',
    'max' => [
        'array'   => 'Das Feld :attribute darf nicht mehr als :max Einträge haben.',
        'file'    => 'Das Feld :attribute darf nicht größer als :max Kilobyte sein.',
        'numeric' => 'Das Feld :attribute darf nicht größer als :max sein.',
        'string'  => 'Das Feld :attribute darf nicht länger als :max Zeichen sein.',
    ],
    'max_digits'           => 'Das Feld :attribute darf nicht mehr als :max Stellen haben.',
    'mimes'                => 'Das Feld :attribute muss eine Datei des Typs: :values sein.',
    'mimetypes'            => 'Das Feld :attribute muss eine Datei des Typs: :values sein.',
    'min' => [
        'array'   => 'Das Feld :attribute muss mindestens :min Einträge haben.',
        'file'    => 'Das Feld :attribute muss mindestens :min Kilobyte groß sein.',
        'numeric' => 'Das Feld :attribute muss mindestens :min sein.',
        'string'  => 'Das Feld :attribute muss mindestens :min Zeichen lang sein.',
    ],
    'min_digits'           => 'Das Feld :attribute muss mindestens :min Stellen haben.',
    'missing'              => 'Das Feld :attribute muss fehlen.',
    'missing_if'           => 'Das Feld :attribute muss fehlen, wenn :other gleich :value ist.',
    'missing_unless'       => 'Das Feld :attribute muss fehlen, sofern nicht :other gleich :value ist.',
    'missing_with'         => 'Das Feld :attribute muss fehlen, wenn :values vorhanden ist.',
    'missing_with_all'     => 'Das Feld :attribute muss fehlen, wenn :values vorhanden sind.',
    'multiple_of'          => 'Das Feld :attribute muss ein Vielfaches von :value sein.',
    'not_in'               => 'Der ausgewählte Wert für :attribute ist ungültig.',
    'not_regex'            => 'Das Format des Feldes :attribute ist ungültig.',
    'numeric'              => 'Das Feld :attribute muss eine Zahl sein.',
    'password' => [
        'letters'         => 'Das Feld :attribute muss mindestens einen Buchstaben enthalten.',
        'mixed'           => 'Das Feld :attribute muss mindestens einen Groß- und einen Kleinbuchstaben enthalten.',
        'numbers'         => 'Das Feld :attribute muss mindestens eine Zahl enthalten.',
        'symbols'         => 'Das Feld :attribute muss mindestens ein Symbol enthalten.',
        'uncompromised'   => 'Der Wert von :attribute ist in einem Datenleck aufgetaucht. Bitte wählen Sie einen anderen.',
        'regex'           => ':attribute muss mindestens 8 Zeichen lang sein und mindestens einen Großbuchstaben, eine Zahl und ein Sonderzeichen enthalten.',
    ],
    'present'              => 'Das Feld :attribute muss vorhanden sein.',
    'present_if'           => 'Das Feld :attribute muss vorhanden sein, wenn :other gleich :value ist.',
    'present_unless'       => 'Das Feld :attribute muss vorhanden sein, sofern nicht :other gleich :value ist.',
    'present_with'         => 'Das Feld :attribute muss vorhanden sein, wenn :values vorhanden sind.',
    'present_with_all'     => 'Das Feld :attribute muss vorhanden sein, wenn :values vorhanden sind.',
    'prohibited'           => 'Das Feld :attribute ist untersagt.',
    'prohibited_if'        => 'Das Feld :attribute ist untersagt, wenn :other gleich :value ist.',
    'prohibited_unless'    => 'Das Feld :attribute ist untersagt, sofern nicht :other in :values enthalten ist.',
    'prohibits'            => 'Das Feld :attribute verbietet das Vorhandensein von :other.',
    'regex'                => 'Das Format des Feldes :attribute ist ungültig.',
    'required'             => 'Das Feld :attribute ist erforderlich.',
    'required_array_keys'  => 'Das Feld :attribute muss Einträge für folgende Schlüssel enthalten: :values.',
    'required_if'          => 'Das Feld :attribute ist erforderlich, wenn :other gleich :value ist.',
    'required_if_accepted' => 'Das Feld :attribute ist erforderlich, wenn :other akzeptiert wurde.',
    'required_unless'      => 'Das Feld :attribute ist erforderlich, sofern nicht :other in :values ist.',
    'required_with'        => 'Das Feld :attribute ist erforderlich, wenn :values vorhanden sind.',
    'required_with_all'    => 'Das Feld :attribute ist erforderlich, wenn :values vorhanden sind.',
    'required_without'     => 'Das Feld :attribute ist erforderlich, wenn :values nicht vorhanden sind.',
    'required_without_all' => 'Das Feld :attribute ist erforderlich, wenn keine der folgenden Werte vorhanden ist: :values.',
    'same'                 => 'Das Feld :attribute und :other müssen übereinstimmen.',
    'size' => [
        'array'   => 'Das Feld :attribute muss :size Einträge enthalten.',
        'file'    => 'Das Feld :attribute muss :size Kilobyte groß sein.',
        'numeric' => 'Das Feld :attribute muss :size sein.',
        'string'  => 'Das Feld :attribute muss :size Zeichen lang sein.',
    ],
    'starts_with'          => 'Das Feld :attribute muss mit einem der folgenden beginnen: :values.',
    'string'               => 'Das Feld :attribute muss ein Text sein.',
    'timezone'             => 'Das Feld :attribute muss eine gültige Zeitzone sein.',
    'unique'               => 'Der Wert für :attribute ist bereits vergeben.',
    'uploaded'             => 'Das Hochladen von :attribute ist fehlgeschlagen.',
    'uppercase'            => 'Das Feld :attribute muss in Großbuchstaben sein.',
    'url'                  => 'Das Feld :attribute muss eine gültige URL sein.',
    'ulid'                 => 'Das Feld :attribute muss ein gültiger ULID sein.',
    'uuid'                 => 'Das Feld :attribute muss ein gültiger UUID sein.',
    'invalid'              => 'Die Eingabe für :attribute ist ungültig.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'Individuelle Nachricht',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    */

    'attributes' => [],

    'service_category_image_max' => 'Die hochgeladene Datei darf :max MB nicht überschreiten.',
    'service_category_image_image' => 'Die Datei muss ein Bild sein.',
    'service_category_image_mimes' => 'Erlaubte Dateitypen sind jpeg, jpg, png.',
];
