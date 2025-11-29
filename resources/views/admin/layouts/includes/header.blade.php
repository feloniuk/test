<header class="navbar pcoded-header navbar-expand-lg navbar-light">
    <div class="m-header header-background-color">
        <a class="mobile-menu" id="mobile-collapse1" href="javascript:"><span></span></a>
        <a href="{{ route('dashboard') }}" class="b-brand text-decoration-none">
            <span class="b-title">{{ trimWords(preference('company_name'), 17) }}</span>
        </a>
    </div>
    <a class="mobile-menu text-decoration-none" id="mobile-header" href="javascript:">
        <i class="feather icon-more-horizontal"></i>
    </a>
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav d-flex flex-row flex-wrap nav-menu {{ languageDirection() == 'ltr' ? 'float-left me-auto ms-2' : 'float-right ms-auto me-2' }}">
            <li><a href="javascript:" class="full-screen text-decoration-none {{ languageDirection() == 'ltr' ? 'ps-2' : 'pe-2' }}" onclick="javascript:toggleFullScreen()"><i class="feather icon-maximize"></i></a></li>
            <li class="nav-menu-home nav-parent">
                <a class="d-flex align-items-center hover_line text-decoration-none" href="{{ route('site.index') }}" target="_blank">
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="20" viewBox="0 0 18 20" fill="#f00" class="external-link neg-transition-scale">
                            <path class="outer" fill-rule="evenodd" clip-rule="evenodd" d="M9.76378 0.251172C9.74165 0.254334 9.71944 0.257508 9.69716 0.260691L5.60205 0.845706C4.49632 1.00364 3.57928 1.13462 2.8568 1.33266C2.09566 1.5413 1.4357 1.85254 0.921633 2.44526C0.40757 3.03798 0.192799 3.73532 0.093895 4.51832C1.43051e-05 5.26155 3.8147e-05 6.18789 6.77109e-05 7.30485V12.6952C3.8147e-05 13.8121 1.43051e-05 14.7385 0.093895 15.4817C0.192799 16.2647 0.40757 16.962 0.921633 17.5547C1.4357 18.1475 2.09566 18.4587 2.8568 18.6673C3.57928 18.8654 4.49631 18.9964 5.60203 19.1543L9.76372 19.7488C10.7075 19.8837 11.5131 19.9988 12.1614 20C12.8516 20.0012 13.5304 19.8772 14.0994 19.3838C14.6683 18.8903 14.8871 18.2359 14.9835 17.5525C15.074 16.9105 15.074 16.0967 15.0739 15.1434L15.0739 14.7727H13.1897V15.0761C13.1897 16.1154 13.1875 16.7947 13.1177 17.2893C13.0517 17.7576 12.9456 17.8903 12.8648 17.9603C12.7841 18.0303 12.6377 18.1166 12.1648 18.1158C11.6653 18.1149 10.9925 18.021 9.96363 17.874L5.9287 17.2976C4.74742 17.1288 3.94915 17.013 3.35493 16.8501C2.7863 16.6943 2.52219 16.5244 2.34508 16.3202C2.16797 16.116 2.03716 15.8305 1.96327 15.2456C1.88605 14.6343 1.8843 13.8276 1.8843 12.6344V7.36563C1.8843 6.17236 1.88605 5.36574 1.96327 4.75445C2.03716 4.16949 2.16797 3.88401 2.34508 3.67981C2.52219 3.4756 2.7863 3.30573 3.35493 3.14985C3.94915 2.98697 4.74741 2.87116 5.92869 2.7024L9.96363 2.12598C10.9925 1.979 11.6653 1.88513 12.1648 1.88424C12.6377 1.88339 12.7841 1.96965 12.8648 2.03966C12.9456 2.10967 13.0517 2.24237 13.1177 2.71066C13.1875 3.20534 13.1897 3.88457 13.1897 4.92392V5.41372H15.0739V4.92392C15.0739 4.90141 15.0739 4.87898 15.0739 4.85663C15.074 3.90333 15.074 3.08951 14.9835 2.44754C14.8871 1.76412 14.6683 1.10967 14.0994 0.616213C13.5304 0.122757 12.8516 -0.0012301 12.1614 9.16871e-06C11.5131 0.00117325 10.7075 0.116306 9.76378 0.251172Z" fill="#888" />
                            <path class="inner" fill-rule="evenodd" clip-rule="evenodd" d="M8.6857 4.7002L10.157 5.87726L7.61309 9.05719H16.9583C17.4786 9.05719 17.9004 9.47899 17.9004 9.9993C17.9004 10.5196 17.4786 10.9414 16.9583 10.9414H7.61309L10.157 14.1213L8.6857 15.2984L4.44641 9.9993L8.6857 4.7002Z" fill="#2c2c2c" />
                        </svg>
                    </span>
                    <span class="list-curent-color {{ languageDirection() == 'ltr' ? 'ms-2' : 'me-2' }}">{{ __('Visit Site') }}</span>
                </a>
            </li>
            @if (auth()->user()->role()->slug !== 'super-admin' && auth()->user()->role()->slug !== 'vendor-admin')
            <li class="{{ languageDirection() == 'ltr' ? 'ms-3' : 'me-3' }} nav-parent">
                <a class="d-flex hover_line align-items-center text-decoration-none" href="{{ route('site.dashboard') }}" target="_blank">
                    <span>
                        <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg" class="external-link neg-transition-scale">
                            <path class="outer" fill-rule="evenodd" clip-rule="evenodd" d="M3.90036 3.04616C4.39908 3.00096 5.04698 3 6 3C6.55229 3 7 2.55229 7 2C7 1.44772 6.55229 1 6 1L5.95396 1C5.05849 0.999985 4.31952 0.999972 3.71983 1.05432C3.09615 1.11085 2.52564 1.23242 2 1.5359C1.39192 1.88697 0.886973 2.39192 0.535898 3C0.232418 3.52564 0.11085 4.09615 0.0543234 4.71983C-2.83718e-05 5.31953 -1.50204e-05 6.05851 2.38419e-07 6.95399V12.0705C-3.60012e-05 13.4247 -6.65188e-05 14.5413 0.118752 15.4251C0.243496 16.3529 0.515463 17.1723 1.17157 17.8284C1.82768 18.4845 2.64711 18.7565 3.57494 18.8812C4.4587 19.0001 5.57532 19 6.92946 19H12.046C12.9415 19 13.6805 19 14.2802 18.9457C14.9039 18.8892 15.4744 18.7676 16 18.4641C16.6081 18.113 17.113 17.6081 17.4641 17C17.7676 16.4744 17.8891 15.9039 17.9457 15.2802C18 14.6805 18 13.9415 18 13.046L18 13C18 12.4477 17.5523 12 17 12C16.4477 12 16 12.4477 16 13C16 13.953 15.999 14.6009 15.9538 15.0996C15.9099 15.5846 15.8305 15.8295 15.732 16C15.5565 16.304 15.304 16.5565 15 16.732C14.8295 16.8305 14.5846 16.9099 14.0996 16.9538C13.6009 16.999 12.953 17 12 17H7C5.55752 17 4.57625 16.9979 3.84143 16.8991C3.13538 16.8042 2.80836 16.6368 2.58579 16.4142C2.36322 16.1916 2.19584 15.8646 2.10092 15.1586C2.00212 14.4237 2 13.4425 2 12V7C2 6.04698 2.00096 5.39908 2.04616 4.90036C2.09011 4.41539 2.16951 4.17051 2.26795 4C2.44349 3.69596 2.69596 3.44349 3 3.26795C3.17051 3.16951 3.41539 3.09011 3.90036 3.04616Z" fill="#888" />
                            <path class="inner" fill-rule="evenodd" clip-rule="evenodd" d="M19 0H10V2H15.5858L7.2929 10.2929C6.90237 10.6834 6.90237 11.3166 7.2929 11.7071C7.68342 12.0976 8.31658 12.0976 8.70711 11.7071L17 3.41421V9H19V0Z" fill="#2c2c2c" />
                        </svg>
                    </span>
                    <span class="{{ languageDirection() == 'ltr' ? 'ms-2' : 'me-2' }} list-curent-color">{{ __('Customer Panel') }}</span>
                </a>
            </li>
            @endif
            @if (auth()->user()->role()->slug == 'super-admin' || auth()->user()->role()->slug == 'vendor-admin')
                <li class="{{ languageDirection() == 'ltr' ? 'ms-lg-3' : 'me-lg-3' }} nav-parent">
                    <a class="d-flex align-items-center text-decoration-none hover_line" href="{{ route('vendor-dashboard') }}" target="_blank">
                        <span>
                            <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg" class="external-link neg-transition-scale">
                                <path class="outer" fill-rule="evenodd" clip-rule="evenodd" d="M3.90036 3.04616C4.39908 3.00096 5.04698 3 6 3C6.55229 3 7 2.55229 7 2C7 1.44772 6.55229 1 6 1L5.95396 1C5.05849 0.999985 4.31952 0.999972 3.71983 1.05432C3.09615 1.11085 2.52564 1.23242 2 1.5359C1.39192 1.88697 0.886973 2.39192 0.535898 3C0.232418 3.52564 0.11085 4.09615 0.0543234 4.71983C-2.83718e-05 5.31953 -1.50204e-05 6.05851 2.38419e-07 6.95399V12.0705C-3.60012e-05 13.4247 -6.65188e-05 14.5413 0.118752 15.4251C0.243496 16.3529 0.515463 17.1723 1.17157 17.8284C1.82768 18.4845 2.64711 18.7565 3.57494 18.8812C4.4587 19.0001 5.57532 19 6.92946 19H12.046C12.9415 19 13.6805 19 14.2802 18.9457C14.9039 18.8892 15.4744 18.7676 16 18.4641C16.6081 18.113 17.113 17.6081 17.4641 17C17.7676 16.4744 17.8891 15.9039 17.9457 15.2802C18 14.6805 18 13.9415 18 13.046L18 13C18 12.4477 17.5523 12 17 12C16.4477 12 16 12.4477 16 13C16 13.953 15.999 14.6009 15.9538 15.0996C15.9099 15.5846 15.8305 15.8295 15.732 16C15.5565 16.304 15.304 16.5565 15 16.732C14.8295 16.8305 14.5846 16.9099 14.0996 16.9538C13.6009 16.999 12.953 17 12 17H7C5.55752 17 4.57625 16.9979 3.84143 16.8991C3.13538 16.8042 2.80836 16.6368 2.58579 16.4142C2.36322 16.1916 2.19584 15.8646 2.10092 15.1586C2.00212 14.4237 2 13.4425 2 12V7C2 6.04698 2.00096 5.39908 2.04616 4.90036C2.09011 4.41539 2.16951 4.17051 2.26795 4C2.44349 3.69596 2.69596 3.44349 3 3.26795C3.17051 3.16951 3.41539 3.09011 3.90036 3.04616Z" fill="#888" />
                                <path class="inner" fill-rule="evenodd" clip-rule="evenodd" d="M19 0H10V2H15.5858L7.2929 10.2929C6.90237 10.6834 6.90237 11.3166 7.2929 11.7071C7.68342 12.0976 8.31658 12.0976 8.70711 11.7071L17 3.41421V9H19V0Z" fill="#2c2c2c" />
                            </svg>
                        </span>
                        <span class="{{ languageDirection() == 'ltr' ? 'ms-2' : 'me-2' }} list-curent-color">{{ __('Vendor Panel') }}</span>
                    </a>
                </li>
                <li class="{{ languageDirection() == 'ltr' ? 'ms-lg-3' : 'me-lg-3' }} nav-parent">
                    <a class="d-flex align-items-center text-decoration-none hover_line" href="{{ config('app.url') }}/security/dashboard.php" target="_blank">
                        <span>
                            <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg" class="external-link neg-transition-scale">
                                <path class="outer" fill-rule="evenodd" clip-rule="evenodd" d="M3.90036 3.04616C4.39908 3.00096 5.04698 3 6 3C6.55229 3 7 2.55229 7 2C7 1.44772 6.55229 1 6 1L5.95396 1C5.05849 0.999985 4.31952 0.999972 3.71983 1.05432C3.09615 1.11085 2.52564 1.23242 2 1.5359C1.39192 1.88697 0.886973 2.39192 0.535898 3C0.232418 3.52564 0.11085 4.09615 0.0543234 4.71983C-2.83718e-05 5.31953 -1.50204e-05 6.05851 2.38419e-07 6.95399V12.0705C-3.60012e-05 13.4247 -6.65188e-05 14.5413 0.118752 15.4251C0.243496 16.3529 0.515463 17.1723 1.17157 17.8284C1.82768 18.4845 2.64711 18.7565 3.57494 18.8812C4.4587 19.0001 5.57532 19 6.92946 19H12.046C12.9415 19 13.6805 19 14.2802 18.9457C14.9039 18.8892 15.4744 18.7676 16 18.4641C16.6081 18.113 17.113 17.6081 17.4641 17C17.7676 16.4744 17.8891 15.9039 17.9457 15.2802C18 14.6805 18 13.9415 18 13.046L18 13C18 12.4477 17.5523 12 17 12C16.4477 12 16 12.4477 16 13C16 13.953 15.999 14.6009 15.9538 15.0996C15.9099 15.5846 15.8305 15.8295 15.732 16C15.5565 16.304 15.304 16.5565 15 16.732C14.8295 16.8305 14.5846 16.9099 14.0996 16.9538C13.6009 16.999 12.953 17 12 17H7C5.55752 17 4.57625 16.9979 3.84143 16.8991C3.13538 16.8042 2.80836 16.6368 2.58579 16.4142C2.36322 16.1916 2.19584 15.8646 2.10092 15.1586C2.00212 14.4237 2 13.4425 2 12V7C2 6.04698 2.00096 5.39908 2.04616 4.90036C2.09011 4.41539 2.16951 4.17051 2.26795 4C2.44349 3.69596 2.69596 3.44349 3 3.26795C3.17051 3.16951 3.41539 3.09011 3.90036 3.04616Z" fill="#888" />
                                <path class="inner" fill-rule="evenodd" clip-rule="evenodd" d="M19 0H10V2H15.5858L7.2929 10.2929C6.90237 10.6834 6.90237 11.3166 7.2929 11.7071C7.68342 12.0976 8.31658 12.0976 8.70711 11.7071L17 3.41421V9H19V0Z" fill="#2c2c2c" />
                            </svg>
                        </span>
                        <span class="{{ languageDirection() == 'ltr' ? 'ms-2' : 'me-2' }} list-curent-color">{{ __('CoolOrca Security') }}</span>
                    </a>
                </li>
            @endif
        </ul>
        @php
            $flag = config('app.locale');
        @endphp
        <ul class="navbar-nav nav-icon {{ languageDirection() == 'ltr' ? 'ms-lg-auto ms-2 me-lg-2' : 'me-lg-auto me-2 ms-lg-2' }}">
            @php
                $languages = \App\Models\Language::getAll()->where('status', 'Active');
            @endphp

           {{-- @if (in_array('App\Http\Controllers\DashboardController@switchLanguage', $prms ?? [] ) && $languages->isNotEmpty()) --}}
                <li class="" >
                    <a class="f-20"  href="{{route('message.all')}}" role=""><i class="far fa-envelope" ></i>
                        @php
                            $count_new = \App\Models\Email::countNew();
                        @endphp
                        <span class="label label-primary pull-right">{{$count_new}}</span>
                    </a>
                </li>
                <li>
                    <div class="dropdown">
                        <a class="dropdown-toggle flag flag-icon-background flag-icon-{{ getSVGFlag($flag) }}" id="dropdown-flag" data-bs-toggle="dropdown" href="javascript:" ></a>
                        <div class="dropdown-menu dropdown-menu-right notification">
                            <div class="noti-head">
                                <h6 class="d-inline-block m-b-0">{{ __('Select Language') }}</h6>
                            </div>
                            <ul class="noti-body scroll-noti">
                                {{-- @foreach ($languages as $language)
                                    <li class="notification">
                                        <div class="media lang d-flex" id="{{ $language->short_name }}" data-shortname="{{ $language->short_name }}">
                                            <img class="img-radius" src='{{ url("datta-able/fonts/flag/flags/4x3/" . getSVGFlag($language->short_name) . ".svg") }}' alt="{{ $language->flag }}">
                                            <div class="media-body">
                                                <p><span>{{ $language->name }}</span></p>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach --}}
                                <div class="gtranslate_wrapper">
                            </ul>
                        </div>
                    </div>
                </li>
           {{-- @endif --}}
            <li class="{{ languageDirection() == 'ltr' ? 'me-2' : 'ms-2' }}">
                <div class="dropdown drp-user">
                    <a href="javascript:void(0)" class="dropdown-toggle text-decoration-none" data-bs-toggle="dropdown">
                        <i class="icon feather icon-settings {{ languageDirection() == 'ltr' ? 'ms-0' : 'me-0' }} f-20"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right profile-notification">
                        <div class="pro-head">
                            <img src="{{ Auth::user()->fileUrl() }}" class="img-radius" alt="User-Profile-Image">
                            <span>{{ Auth::user()->name }}</span>
                            {{-- @if (in_array('App\Http\Controllers\LoginController@logout', $prms ?? [] )) --}}
                                <a href="{{ route('users.logout') }}" class="dud-logout" title="Logout">
                                    <i class="feather icon-log-out"></i>
                                </a>
                            {{-- @endif --}}
                        </div>
                        <ul class="pro-body">
                            <li><a href="{{ route('users.profile') }}" class="dropdown-item text-decoration-none"><i class="feather icon-user"></i> {{ __('Profile') }}</a></li>
                            <li><a href="{{ route('users.activity') . '?userId=' . \Auth::id() }}" class="dropdown-item text-decoration-none"><i class="feather icon-activity"></i> {{ __('Login Activities') }}</a></li>
                            {{-- @if (in_array('App\Http\Controllers\LoginController@logout', $prms ?? [] )) --}}
                                <li><a href="{{ route('users.logout') }}" class="dropdown-item text-decoration-none"><i class="feather icon-lock"></i> {{ __('Sign Out') }}</a></li>
                            {{-- @endif --}}
                        </ul>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</header>
<script>window.gtranslateSettings = {"default_language":"en","detect_browser_language":false,"url_structure":"sub_directory","wrapper_selector":".gtranslate_wrapper","native_language_names":"true","alt_flags":{"en":"usa"}}</script>
<script>
    (function () {
  var gt = window.gtranslateSettings || {};
  gt = gt[document.currentScript.getAttribute("data-gt-widget-id")] || gt;
  var lang_array_english = {
    en: "English",
    fr: "French",
    es: "Spanish",
    de: "German",
    pt: "Portuguese",
    nl: "Dutch",
    ru: "Russian",
    cs: "Czech",
    da: "Danish",
    hr: "Croatian",
    ca: "Catalan",
    et: "Estonian",
    fi: "Finnish",
    fy: "Frisian",
    el: "Greek",
    gl: "Galician",
    hu: "Hungarian",
    ga: "Irish",
    it: "Italian",
    lv: "Latvian",
    lt: "Lithuanian",
    lb: "Luxembourgish",
    mk: "Macedonian",
    no: "Norwegian",
    sv: "Swedish",
    ro: "Romanian",
    sk: "Slovak",
    sl: "Slovenian",
    gd: "Scottish Gaelic",
    sr: "Serbian",
    pl: "Polish",
    is: "Icelandic",
    af: "Afrikaans",
    sq: "Albanian",
    am: "Amharic",
    ar: "Arabic",
    hy: "Armenian",
    az: "Azerbaijani",
    eu: "Basque",
    be: "Belarusian",
    bn: "Bengali",
    bs: "Bosnian",
    bg: "Bulgarian",
    ceb: "Cebuano",
    ny: "Chichewa",
    "zh-CN": "Chinese (Simplified)",
    "zh-TW": "Chinese (Traditional)",
    co: "Corsican",
    eo: "Esperanto",
    tl: "Filipino",
    ka: "Georgian",
    gu: "Gujarati",
    ht: "Haitian Creole",
    ha: "Hausa",
    haw: "Hawaiian",
    iw: "Hebrew",
    hi: "Hindi",
    hmn: "Hmong",
    ig: "Igbo",
    id: "Indonesian",
    ja: "Japanese",
    jw: "Javanese",
    kn: "Kannada",
    kk: "Kazakh",
    km: "Khmer",
    ko: "Korean",
    ku: "Kurdish (Kurmanji)",
    ky: "Kyrgyz",
    lo: "Lao",
    la: "Latin",
    mg: "Malagasy",
    ms: "Malay",
    ml: "Malayalam",
    mt: "Maltese",
    mi: "Maori",
    mr: "Marathi",
    mn: "Mongolian",
    my: "Myanmar (Burmese)",
    ne: "Nepali",
    ps: "Pashto",
    fa: "Persian",
    pa: "Punjabi",
    sm: "Samoan",
    st: "Sesotho",
    sn: "Shona",
    sd: "Sindhi",
    si: "Sinhala",
    so: "Somali",
    su: "Sundanese",
    sw: "Swahili",
    tg: "Tajik",
    ta: "Tamil",
    te: "Telugu",
    th: "Thai",
    tr: "Turkish",
    uk: "Ukrainian",
    ur: "Urdu",
    uz: "Uzbek",
    vi: "Vietnamese",
    cy: "Welsh",
    xh: "Xhosa",
    yi: "Yiddish",
    yo: "Yoruba",
    zu: "Zulu",
  };
  var lang_array_native = {
    en: "English",
    fr: "Fran\u00e7ais",
    es: "Espa\u00f1ol",
    nl: "Nederlands",
    ru: "\u0420\u0443\u0441\u0441\u043a\u0438\u0439",
    hr: "Hrvatski",
    cs: "\u010ce\u0161tina\u200e",
    da: "Dansk",
    af: "Afrikaans",
    sq: "Shqip",
    am: "\u12a0\u121b\u122d\u129b",
    ar: "\u0627\u0644\u0639\u0631\u0628\u064a\u0629",
    hy: "\u0540\u0561\u0575\u0565\u0580\u0565\u0576",
    az: "Az\u0259rbaycan dili",
    eu: "Euskara",
    be: "\u0411\u0435\u043b\u0430\u0440\u0443\u0441\u043a\u0430\u044f \u043c\u043e\u0432\u0430",
    bn: "\u09ac\u09be\u0982\u09b2\u09be",
    bs: "Bosanski",
    bg: "\u0411\u044a\u043b\u0433\u0430\u0440\u0441\u043a\u0438",
    ca: "Catal\u00e0",
    ceb: "Cebuano",
    ny: "Chichewa",
    "zh-CN": "\u7b80\u4f53\u4e2d\u6587",
    "zh-TW": "\u7e41\u9ad4\u4e2d\u6587",
    co: "Corsu",
    eo: "Esperanto",
    et: "Eesti",
    tl: "Filipino",
    fi: "Suomi",
    fy: "Frysk",
    gl: "Galego",
    ka: "\u10e5\u10d0\u10e0\u10d7\u10e3\u10da\u10d8",
    de: "Deutsch",
    el: "\u0395\u03bb\u03bb\u03b7\u03bd\u03b9\u03ba\u03ac",
    gu: "\u0a97\u0ac1\u0a9c\u0ab0\u0abe\u0aa4\u0ac0",
    ht: "Kreyol ayisyen",
    ha: "Harshen Hausa",
    haw: "\u014clelo Hawai\u02bbi",
    iw: "\u05e2\u05b4\u05d1\u05b0\u05e8\u05b4\u05d9\u05ea",
    hi: "\u0939\u093f\u0928\u094d\u0926\u0940",
    hmn: "Hmong",
    hu: "Magyar",
    is: "\u00cdslenska",
    ig: "Igbo",
    id: "Bahasa Indonesia",
    ga: "Gaeilge",
    it: "Italiano",
    ja: "\u65e5\u672c\u8a9e",
    jw: "Basa Jawa",
    kn: "\u0c95\u0ca8\u0ccd\u0ca8\u0ca1",
    kk: "\u049a\u0430\u0437\u0430\u049b \u0442\u0456\u043b\u0456",
    km: "\u1797\u17b6\u179f\u17b6\u1781\u17d2\u1798\u17c2\u179a",
    ko: "\ud55c\uad6d\uc5b4",
    ku: "\u0643\u0648\u0631\u062f\u06cc\u200e",
    ky: "\u041a\u044b\u0440\u0433\u044b\u0437\u0447\u0430",
    lo: "\u0e9e\u0eb2\u0eaa\u0eb2\u0ea5\u0eb2\u0ea7",
    la: "Latin",
    lv: "Latvie\u0161u valoda",
    lt: "Lietuvi\u0173 kalba",
    lb: "L\u00ebtzebuergesch",
    mk: "\u041c\u0430\u043a\u0435\u0434\u043e\u043d\u0441\u043a\u0438 \u0458\u0430\u0437\u0438\u043a",
    mg: "Malagasy",
    ms: "Bahasa Melayu",
    ml: "\u0d2e\u0d32\u0d2f\u0d3e\u0d33\u0d02",
    mt: "Maltese",
    mi: "Te Reo M\u0101ori",
    mr: "\u092e\u0930\u093e\u0920\u0940",
    mn: "\u041c\u043e\u043d\u0433\u043e\u043b",
    my: "\u1017\u1019\u102c\u1005\u102c",
    ne: "\u0928\u0947\u092a\u093e\u0932\u0940",
    no: "Norsk bokm\u00e5l",
    ps: "\u067e\u069a\u062a\u0648",
    fa: "\u0641\u0627\u0631\u0633\u06cc",
    pl: "Polski",
    pt: "Portugu\u00eas",
    pa: "\u0a2a\u0a70\u0a1c\u0a3e\u0a2c\u0a40",
    ro: "Rom\u00e2n\u0103",
    sm: "Samoan",
    gd: "G\u00e0idhlig",
    sr: "\u0421\u0440\u043f\u0441\u043a\u0438 \u0458\u0435\u0437\u0438\u043a",
    st: "Sesotho",
    sn: "Shona",
    sd: "\u0633\u0646\u068c\u064a",
    si: "\u0dc3\u0dd2\u0d82\u0dc4\u0dbd",
    sk: "Sloven\u010dina",
    sl: "Sloven\u0161\u010dina",
    so: "Afsoomaali",
    su: "Basa Sunda",
    sw: "Kiswahili",
    sv: "Svenska",
    tg: "\u0422\u043e\u04b7\u0438\u043a\u04e3",
    ta: "\u0ba4\u0bae\u0bbf\u0bb4\u0bcd",
    te: "\u0c24\u0c46\u0c32\u0c41\u0c17\u0c41",
    th: "\u0e44\u0e17\u0e22",
    tr: "T\u00fcrk\u00e7e",
    uk: "\u0423\u043a\u0440\u0430\u0457\u043d\u0441\u044c\u043a\u0430",
    ur: "\u0627\u0631\u062f\u0648",
    uz: "O\u2018zbekcha",
    vi: "Ti\u1ebfng Vi\u1ec7t",
    cy: "Cymraeg",
    xh: "isiXhosa",
    yi: "\u05d9\u05d9\u05d3\u05d9\u05e9",
    yo: "Yor\u00f9b\u00e1",
    zu: "Zulu",
  };
  var default_language = gt.default_language || "auto";
  var languages = gt.languages || Object.keys(lang_array_english);
  var alt_flags = gt.alt_flags || {};
  var flag_size = gt.flag_size || 32;
  var flag_style = gt.flag_style || "2d";
  var flags_location = gt.flags_location || "https://cdn.gtranslate.net/flags/";
  var url_structure = gt.url_structure || "none";
  var custom_domains = gt.custom_domains || {};
  var horizontal_position = gt.horizontal_position || "inline";
  var vertical_position = gt.vertical_position || null;
  var native_language_names = gt.native_language_names || false;
  var detect_browser_language = gt.detect_browser_language || false;
  var wrapper_selector = gt.wrapper_selector || ".gtranslate_wrapper";
  var custom_css = gt.custom_css || "";
  var lang_array =
    (native_language_names && lang_array_native) || lang_array_english;
  var u_class =
    ".gt_container-" +
    Array.from("fn" + wrapper_selector)
      .reduce(function (h, c) {
        return 0 | (31 * h + c.charCodeAt(0));
      }, 0)
      .toString(36);
  var widget_code = "<!-- GTranslate: https://gtranslate.com -->";
  var widget_css = custom_css;
  flags_location += (flag_style == "3d" ? flag_size : "svg") + "/";
  var flag_ext = flag_style == "3d" ? ".png" : ".svg";
  function get_flag_src(lang) {
    if (!alt_flags[lang]) return flags_location + lang + flag_ext;
    else if (alt_flags[lang] == "usa")
      return flags_location + "en-us" + flag_ext;
    else if (alt_flags[lang] == "canada")
      return flags_location + "en-ca" + flag_ext;
    else if (alt_flags[lang] == "brazil")
      return flags_location + "pt-br" + flag_ext;
    else if (alt_flags[lang] == "mexico")
      return flags_location + "es-mx" + flag_ext;
    else if (alt_flags[lang] == "argentina")
      return flags_location + "es-ar" + flag_ext;
    else if (alt_flags[lang] == "colombia")
      return flags_location + "es-co" + flag_ext;
    else if (alt_flags[lang] == "quebec")
      return flags_location + "fr-qc" + flag_ext;
    else return alt_flags[lang];
  }
  function get_lang_href(lang) {
    var href = "#";
    if (url_structure == "sub_directory") {
      var gt_request_uri =
        (document.currentScript.getAttribute("data-gt-orig-url") ||
          (location.pathname.startsWith("/" + current_lang + "/") &&
            "/" + location.pathname.split("/").slice(2).join("/")) ||
          location.pathname) +
        location.search +
        location.hash;
      href =
        (lang == default_language &&
          location.protocol + "//" + location.hostname + gt_request_uri) ||
        location.protocol +
          "//" +
          location.hostname +
          "/" +
          lang +
          gt_request_uri;
    } else if (url_structure == "sub_domain") {
      var gt_request_uri =
        (document.currentScript.getAttribute("data-gt-orig-url") ||
          location.pathname) +
        location.search +
        location.hash;
      var domain =
        document.currentScript.getAttribute("data-gt-orig-domain") ||
        location.hostname;
      if (typeof custom_domains == "object" && custom_domains[lang])
        href =
          (lang == default_language &&
            location.protocol + "//" + domain + gt_request_uri) ||
          location.protocol + "//" + custom_domains[lang] + gt_request_uri;
      else
        href =
          (lang == default_language &&
            location.protocol + "//" + domain + gt_request_uri) ||
          location.protocol +
            "//" +
            lang +
            "." +
            domain.replace(/^www\./, "") +
            gt_request_uri;
    }
    return href;
  }
  widget_css += "a.glink{text-decoration:none}a.glink.gt-current-lang{}";
  var font_size = 10,
    margin_right = 3;
  if (flag_size == 24) (font_size = 15), (margin_right = 5);
  else if (flag_size == 32) (font_size = 20), (margin_right = 7);
  else if (flag_size == 48) (font_size = 24), (margin_right = 10);
  widget_css +=
    u_class +
    " a.glink span{margin-left:0.25rem;font-size:0.875rem;color:black}";
  widget_css +=
    "a.glink img{display:flex;flex-direction:column;border:0;padding:0;margin:0;opacity:1}";
  widget_css += "a.glink:hover span{color:#f37012}";
  var current_lang =
    document.querySelector("html").getAttribute("lang") || default_language;
  if (url_structure == "none") {
    var googtrans_matches = document.cookie.match(
      "(^|;) ?googtrans=([^;]*)(;|$)"
    );
    current_lang =
      (googtrans_matches && googtrans_matches[2].split("/")[2]) || current_lang;
  }
  if (!lang_array[current_lang]) current_lang = default_language;
  languages.forEach(function (lang) {
    var el_li = document.createElement("li"); // Create a <li> element
    var el_a = document.createElement("a");
    el_a.href = get_lang_href(lang);
    el_a.setAttribute("data-gt-lang", lang);
    el_a.classList.add("glink", "nturl", "notranslate");
    lang == current_lang && el_a.classList.add("gt-current-lang");
    el_li.style.cssText = "border-bottom: 1px solid black;";
    el_a.style.cssText =
      "text-decoration: none; display: flex; align-items: center;";
    var el_img = document.createElement("img");
    el_img.setAttribute("loading", "lazy");
    el_img.src = get_flag_src(lang);
    el_img.style = "width: 1.5rem; height:1rem;";
    el_img.alt = lang;
    el_a.appendChild(el_img);
    el_a.innerHTML += " <span>" + lang_array[lang] + "</span>";
    el_li.appendChild(el_a); // Add the <a> element to the <li> element
    widget_code += el_li.outerHTML + " "; // Use the <li> element in the widget_code
  });

  if (url_structure == "none") {
    widget_code += '<div id="google_translate_element2"></div>';
    widget_css +=
      "div.skiptranslate,#google_translate_element2{display:none!important}";
    widget_css += "body{top:0!important}";
    widget_css +=
      "font font{background-color:transparent!important;box-shadow:none!important;position:initial!important}";
  }
  if (horizontal_position != "inline")
    widget_code =
      '<div class="gt_switcher_wrapper" style="position:fixed;' +
      vertical_position +
      ":15px;" +
      horizontal_position +
      ':15px;z-index:999999;">' +
      widget_code +
      "</div>";
  var add_css = document.createElement("style");
  add_css.classList.add("gtranslate_css");
  add_css.textContent = widget_css;
  document.head.appendChild(add_css);
  document.querySelectorAll(wrapper_selector).forEach(function (e) {
    e.classList.add(u_class.substring(1));
    e.innerHTML += widget_code;
  });
  if (url_structure == "none") {
    function get_current_lang() {
      var keyValue = document.cookie.match("(^|;) ?googtrans=([^;]*)(;|$)");
      return keyValue ? keyValue[2].split("/")[2] : null;
    }
    function fire_event(element, event) {
      try {
        if (document.createEventObject) {
          var evt = document.createEventObject();
          element.fireEvent("on" + event, evt);
        } else {
          var evt = document.createEvent("HTMLEvents");
          evt.initEvent(event, true, true);
          element.dispatchEvent(evt);
        }
      } catch (e) {}
    }
    function load_tlib() {
      if (!window.gt_translate_script) {
        window.gt_translate_script = document.createElement("script");
        gt_translate_script.src =
          "https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit2";
        document.body.appendChild(gt_translate_script);
      }
    }
    window.doGTranslate = function (lang_pair) {
      if (lang_pair.value) lang_pair = lang_pair.value;
      if (lang_pair == "") return;
      var lang = lang_pair.split("|")[1];
      if (get_current_lang() == null && lang == lang_pair.split("|")[0]) return;
      var teCombo;
      var sel = document.getElementsByTagName("select");
      for (var i = 0; i < sel.length; i++)
        if (sel[i].className.indexOf("goog-te-combo") != -1) {
          teCombo = sel[i];
          break;
        }
      if (
        document.getElementById("google_translate_element2") == null ||
        document.getElementById("google_translate_element2").innerHTML.length ==
          0 ||
        teCombo.length == 0 ||
        teCombo.innerHTML.length == 0
      ) {
        setTimeout(function () {
          doGTranslate(lang_pair);
        }, 500);
      } else {
        teCombo.value = lang;
        fire_event(teCombo, "change");
        fire_event(teCombo, "change");
      }
    };
    window.googleTranslateElementInit2 = function () {
      new google.translate.TranslateElement(
        {
          pageLanguage: default_language,
          autoDisplay: false,
        },
        "google_translate_element2"
      );
    };
    if (current_lang != default_language) load_tlib();
    else
      document.querySelectorAll(u_class).forEach(function (e) {
        e.addEventListener("pointerenter", load_tlib);
      });
    document
      .querySelectorAll(u_class + " a[data-gt-lang]")
      .forEach(function (e) {
        e.addEventListener("click", function (evt) {
          evt.preventDefault();
          document
            .querySelectorAll(u_class + " a.gt-current-lang")
            .forEach(function (e) {
              e.classList.remove("gt-current-lang");
            });
          e.classList.add("gt-current-lang");
          doGTranslate(default_language + "|" + e.getAttribute("data-gt-lang"));
        });
      });
  }
  if (
    detect_browser_language &&
    window.sessionStorage &&
    window.navigator &&
    sessionStorage.getItem("gt_autoswitch") == null &&
    !/bot|spider|slurp|facebook/i.test(navigator.userAgent)
  ) {
    var accept_language = (
      navigator.language || navigator.userLanguage
    ).toLowerCase();
    switch (accept_language) {
      case "zh":
      case "zh-cn":
        var preferred_language = "zh-CN";
        break;
      case "zh-tw":
      case "zh-hk":
        var preferred_language = "zh-TW";
        break;
      case "he":
        var preferred_language = "iw";
        break;
      default:
        var preferred_language = accept_language.substr(0, 2);
        break;
    }
    if (
      current_lang == default_language &&
      preferred_language != default_language &&
      languages.includes(preferred_language)
    ) {
      if (url_structure == "none") {
        load_tlib();
        window.gt_translate_script.onload = function () {
          doGTranslate(default_language + "|" + preferred_language);
          document
            .querySelectorAll(u_class + " a.gt-current-lang")
            .forEach(function (e) {
              e.classList.remove("gt-current-lang");
            });
          document
            .querySelector(
              u_class + ' a[data-gt-lang="' + preferred_language + '"]'
            )
            .classList.add("gt-current-lang");
        };
      } else
        document
          .querySelectorAll(
            u_class + ' a[data-gt-lang="' + preferred_language + '"]'
          )
          .forEach(function (e) {
            location.href = e.href;
          });
    }
    sessionStorage.setItem("gt_autoswitch", 1);
  }
})();
</script>
