@extends('admin.layout.master-layout')
@section('main')
   <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <form action="{{route('create.users')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="page-header">
                    <div class="page-header-left d-flex align-items-center">
                        <div class="page-header-title">
                            <h5 class="m-b-10">Users</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                            <li class="breadcrumb-item">Create</li>
                        </ul>
                    </div>
                    <div class="page-header-right ms-auto">
                        <div class="page-header-right-items">
                            <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                                <a href="javascript:void(0);" class="btn btn-light-brand successAlertMessage">
                                    <i class="feather-layers me-2"></i>
                                    <span>Save as Draft</span>
                                </a>
                                <button type="submit" class="btn btn-primary @session('success') successAlertMessage @endsession">
                                    <i class="feather-user-plus me-2"></i>
                                    <span>Create Customer</span>
                                </button>
                            </div>
                        </div>
                        <div class="d-md-none d-flex align-items-center">
                            <a href="javascript:void(0)" class="page-header-right-open-toggle">
                                <i class="feather-align-right fs-20"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- [ page-header ] end -->
                <!-- [ Main Content ] start -->
                <div class="main-content">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card border-top-0">
                                <div class="card-header p-0">
                                    <!-- Nav tabs -->
                                    <ul class="nav nav-tabs flex-wrap w-100 text-center customers-nav-tabs" id="myTab" role="tablist">
                                        <li class="nav-item flex-fill border-top" role="presentation">
                                            <a href="javascript:void(0);" class="nav-link active" data-bs-toggle="tab" data-bs-target="#profileTab" role="tab">Profile</a>
                                        </li>
                                        <li class="nav-item flex-fill border-top" role="presentation">
                                            <a href="javascript:void(0);" class="nav-link" data-bs-toggle="tab" data-bs-target="#passwordTab" role="tab">Password</a>
                                        </li>
                                        
                                    </ul>
                                </div>
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="profileTab" role="tabpanel">
                                        <div class="card-body personal-info">
                                            <div class="mb-4 d-flex align-items-center justify-content-between">
                                                <h5 class="fw-bold mb-0 me-4">
                                                    <span class="d-block mb-2">Personal Information:</span>
                                                    <span class="fs-12 fw-normal text-muted text-truncate-1-line">Following information is publicly displayed, be careful! </span>
                                                </h5>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label class="fw-semibold">Avatar: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div class="mb-4 mb-md-0 d-flex gap-4 your-brand">
                                                        <div class="wd-100 ht-100 position-relative overflow-hidden border border-gray-2 rounded">
                                                            <input class="file-upload @error('profile') is-invalid @enderror" name="profile" type="file">
                                                        </div>
                                                        <div class="d-flex flex-column gap-1">
                                                            <div class="fs-11 text-gray-500 mt-2"># Upload your prifile</div>
                                                            <div class="fs-11 text-gray-500"># Avatar size 150x150</div>
                                                            <div class="fs-11 text-gray-500"># Max upload size 2mb</div>
                                                            <div class="fs-11 text-gray-500"># Allowed file types: png, jpg, jpeg</div>
                                                        </div>
                                                        @error('profile')
                                                            <small class="text-danger">{{$message}}</small>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label for="fullnameInput" class="fw-semibold">Name: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div class="input-group">
                                                        <div class="input-group-text"><i class="feather-user"></i></div>
                                                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="fullnameInput" placeholder="Name">
                                                    </div>
                                                    @error('name')
                                                        <small class="text-danger">{{$message}}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label for="mailInput" class="fw-semibold">Email: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div class="input-group">
                                                        <div class="input-group-text"><i class="feather-mail"></i></div>
                                                        <input type="text" class="form-control @error('email') is-invalid @enderror" name="email" id="mailInput" placeholder="Email">
                                                    </div>
                                                    @error('email')
                                                        <small class="text-danger">{{$message}}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label for="usernameInput" class="fw-semibold">Username: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div class="input-group">
                                                        <div class="input-group-text"><i class="feather-link-2"></i></div>
                                                        <input type="text" class="form-control @error('username') is-invalid @enderror" name="username" id="usernameInput" placeholder="Username">
                                                    </div>
                                                    @error('username')
                                                        <small class="text-danger">{{$message}}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label for="phoneInput" class="fw-semibold">Phone: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div class="input-group">
                                                        <div class="input-group-text"><i class="feather-phone"></i></div>
                                                        <input type="text" name="phone" class="form-control" id="phoneInput" placeholder="Phone">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label for="companyInput" class="fw-semibold">Company: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div class="input-group">
                                                        <div class="input-group-text"><i class="feather-compass"></i></div>
                                                        <input type="text" name="company" class="form-control" id="companyInput" placeholder="Company">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label for="designationInput" class="fw-semibold">Designation: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div class="input-group">
                                                        <div class="input-group-text"><i class="feather-briefcase"></i></div>
                                                        <input type="text" name="designation" class="form-control" id="designationInput" placeholder="Designation">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label for="addressInput_2" class="fw-semibold">Address: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div class="input-group">
                                                        <div class="input-group-text"><i class="feather-map-pin"></i></div>
                                                        <textarea class="form-control" name="address" id="addressInput_2" cols="30" rows="3" placeholder="Address"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label for="aboutInput" class="fw-semibold">About: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div class="input-group">
                                                        <div class="input-group-text"><i class="feather-type"></i></div>
                                                        <textarea class="form-control" name="about" id="aboutInput" cols="30" rows="5" placeholder="About"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="my-0">
                                        <div class="card-body additional-info">
                                            <div class="mb-4 d-flex align-items-center justify-content-between">
                                                <h5 class="fw-bold mb-0 me-4">
                                                    <span class="d-block mb-2">Additional Information:</span>
                                                    <span class="fs-12 fw-normal text-muted text-truncate-1-line">Communication details in case we want to connect with you.</span>
                                                </h5>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label for="dateofBirth" class="fw-semibold">Date of Birth: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div class="input-group">
                                                        <div class="input-group-text"><i class="feather-calendar"></i></div>
                                                        <input class="form-control" name="dob" id="dateofBirth" placeholder="Pick date of birth">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label class="fw-semibold">Country: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    @php
                                                        $countries = [
                                                            "af" => "Afghanistan",
                                                            "ax" => "Åland Islands",
                                                            "al" => "Albania",
                                                            "dz" => "Algeria",
                                                            "as" => "American Samoa",
                                                            "ad" => "Andorra",
                                                            "ao" => "Angola",
                                                            "ai" => "Anguilla",
                                                            "aq" => "Antarctica",
                                                            "ag" => "Antigua & Barbuda",
                                                            "ar" => "Argentina",
                                                            "am" => "Armenia",
                                                            "aw" => "Aruba",
                                                            "au" => "Australia",
                                                            "at" => "Austria",
                                                            "az" => "Azerbaijan",
                                                            "bs" => "Bahamas",
                                                            "bh" => "Bahrain",
                                                            "bd" => "Bangladesh",
                                                            "bb" => "Barbados",
                                                            "by" => "Belarus",
                                                            "be" => "Belgium",
                                                            "bz" => "Belize",
                                                            "bj" => "Benin",
                                                            "bm" => "Bermuda",
                                                            "bt" => "Bhutan",
                                                            "bo" => "Bolivia",
                                                            "bq" => "Caribbean Netherlands",
                                                            "ba" => "Bosnia & Herzegovina",
                                                            "bw" => "Botswana",
                                                            "br" => "Brazil",
                                                            "bn" => "Brunei",
                                                            "bg" => "Bulgaria",
                                                            "kh" => "Cambodia",
                                                            "cm" => "Cameroon",
                                                            "ca" => "Canada",
                                                            "cn" => "China",
                                                            "co" => "Colombia",
                                                            "hr" => "Croatia",
                                                            "cz" => "Czechia",
                                                            "dk" => "Denmark",
                                                            "eg" => "Egypt",
                                                            "ee" => "Estonia",
                                                            "fi" => "Finland",
                                                            "fr" => "France",
                                                            "de" => "Germany",
                                                            "gr" => "Greece",
                                                            "hk" => "Hong Kong",
                                                            "hu" => "Hungary",
                                                            "is" => "Iceland",
                                                            "in" => "India",
                                                            "id" => "Indonesia",
                                                            "ir" => "Iran",
                                                            "iq" => "Iraq",
                                                            "ie" => "Ireland",
                                                            "il" => "Israel",
                                                            "it" => "Italy",
                                                            "jp" => "Japan",
                                                            "jo" => "Jordan",
                                                            "ke" => "Kenya",
                                                            "kr" => "South Korea",
                                                            "kw" => "Kuwait",
                                                            "my" => "Malaysia",
                                                            "mv" => "Maldives",
                                                            "mx" => "Mexico",
                                                            "np" => "Nepal",
                                                            "nl" => "Netherlands",
                                                            "nz" => "New Zealand",
                                                            "no" => "Norway",
                                                            "om" => "Oman",
                                                            "pk" => "Pakistan",
                                                            "ph" => "Philippines",
                                                            "pl" => "Poland",
                                                            "pt" => "Portugal",
                                                            "qa" => "Qatar",
                                                            "ro" => "Romania",
                                                            "ru" => "Russia",
                                                            "sa" => "Saudi Arabia",
                                                            "sg" => "Singapore",
                                                            "za" => "South Africa",
                                                            "es" => "Spain",
                                                            "lk" => "Sri Lanka",
                                                            "se" => "Sweden",
                                                            "ch" => "Switzerland",
                                                            "th" => "Thailand",
                                                            "tr" => "Turkey",
                                                            "ae" => "United Arab Emirates",
                                                            "gb" => "United Kingdom",
                                                            "us" => "United States",
                                                            "vn" => "Vietnam",
                                                            "zw" => "Zimbabwe",
                                                        ];
                                                        $states = [
                                                            "al" => "Alabama",
                                                            "ak" => "Alaska",
                                                            "as" => "American Samoa",
                                                            "az" => "Arizona",
                                                            "ar" => "Arkansas",

                                                            "um_baker"   => "Baker Island",
                                                            "ca" => "California",
                                                            "co" => "Colorado",
                                                            "ct" => "Connecticut",
                                                            "de" => "Delaware",
                                                            "dc" => "District of Columbia",
                                                            "fl" => "Florida",
                                                            "ga" => "Georgia",
                                                            "gu" => "Guam",
                                                            "hi" => "Hawaii",

                                                            "um_howland" => "Howland Island",
                                                            "id" => "Idaho",
                                                            "il" => "Illinois",
                                                            "in" => "Indiana",
                                                            "ia" => "Iowa",

                                                            "um_jarvis"   => "Jarvis Island",
                                                            "um_johnston" => "Johnston Atoll",

                                                            "ks" => "Kansas",
                                                            "ky" => "Kentucky",

                                                            "um_kingman" => "Kingman Reef",

                                                            "la" => "Louisiana",
                                                            "me" => "Maine",
                                                            "md" => "Maryland",
                                                            "ma" => "Massachusetts",
                                                            "mi" => "Michigan",

                                                            "um_midway" => "Midway Atoll",

                                                            "mn" => "Minnesota",
                                                            "ms" => "Mississippi",
                                                            "mo" => "Missouri",
                                                            "mt" => "Montana",

                                                            "um_navassa" => "Navassa Island",

                                                            "ne" => "Nebraska",
                                                            "nv" => "Nevada",
                                                            "nh" => "New Hampshire",
                                                            "nj" => "New Jersey",
                                                            "nm" => "New Mexico",
                                                            "ny" => "New York",
                                                            "nc" => "North Carolina",
                                                            "nd" => "North Dakota",
                                                            "mp" => "Northern Mariana Islands",

                                                            "oh" => "Ohio",
                                                            "ok" => "Oklahoma",
                                                            "or" => "Oregon",

                                                            "um_palmyra" => "Palmyra Atoll",

                                                            "pa" => "Pennsylvania",
                                                            "pr" => "Puerto Rico",
                                                            "ri" => "Rhode Island",
                                                            "sc" => "South Carolina",
                                                            "sd" => "South Dakota",
                                                            "tn" => "Tennessee",
                                                            "tx" => "Texas",

                                                            "um_us_outlying" => "United States Minor Outlying Islands",
                                                            "vi" => "United States Virgin Islands",

                                                            "ut" => "Utah",
                                                            "vt" => "Vermont",
                                                            "va" => "Virginia",

                                                            "um_wake" => "Wake Island",

                                                            "wa" => "Washington",
                                                            "wv" => "West Virginia",
                                                            "wi" => "Wisconsin",
                                                            "wy" => "Wyoming",
                                                        ];
                                                        $cities = [
                                                            "Akutan" => "bg-primary",
                                                            "Aleutians East Borough" => "bg-secondary",
                                                            "Aleutians West Census Area" => "bg-success",
                                                            "Anchor Point" => "bg-warning",
                                                            "Anchorage" => "bg-info",
                                                            "Anchorage Municipality" => "bg-danger",
                                                            "Badger" => "bg-dark",
                                                            "Barrow" => "bg-black",
                                                            "Bear Creek" => "bg-muted",
                                                            "Bethel" => "bg-blue",
                                                            "Bethel Census Area" => "bg-teal",
                                                            "Big Lake" => "bg-cyan",
                                                            "Bristol Bay Borough" => "bg-indigo",
                                                            "Butte" => "bg-green",
                                                            "Chevak" => "bg-red",
                                                            "City and Borough of Wrangell" => "bg-orange",
                                                            "Cohoe" => "bg-darken",
                                                            "College" => "bg-primary",
                                                            "Cordova" => "bg-warning",
                                                            "Craig" => "bg-danger",
                                                            "Deltana" => "bg-red",
                                                            "Denali Borough" => "bg-green",
                                                            "Diamond Ridge" => "bg-orange",
                                                            "Dillingham" => "bg-muted",
                                                            "Dillingham Census Area" => "bg-teal",
                                                            "Dutch Harbor" => "bg-info",
                                                            "Eagle River" => "bg-indigo",
                                                            "Eielson Air Force Base" => "bg-cyan",
                                                            "Elmendorf Air Force Base" => "bg-orange",
                                                            "Ester" => "bg-black",
                                                            "Fairbanks" => "bg-warning",
                                                            "Fairbanks North Star Borough" => "bg-green",
                                                            "Farm Loop" => "bg-indigo",
                                                            "Farmers Loop" => "bg-danger",
                                                            "Fishhook" => "bg-success",
                                                            "Fritz Creek" => "bg-teal",
                                                            "Gateway" => "bg-cyan",
                                                            "Girdwood" => "bg-black",
                                                            "Haines" => "bg-warning",
                                                            "Haines Borough" => "bg-green",
                                                            "Healy" => "bg-indigo",
                                                            "Homer" => "bg-danger",
                                                            "Hoonah-Angoon Census Area" => "bg-success",
                                                            "Hooper Bay" => "bg-teal",
                                                            "Houston" => "bg-cyan",
                                                            "Juneau" => "bg-warning",
                                                            "Kalifornsky" => "bg-black",
                                                            "Kenai" => "bg-green",
                                                            "Kenai Peninsula Borough" => "bg-danger",
                                                            "Ketchikan" => "bg-success",
                                                            "Ketchikan Gateway Borough" => "bg-indigo",
                                                            "King Cove" => "bg-teal",
                                                            "Knik-Fairview" => "bg-black",
                                                            "Kodiak" => "bg-green",
                                                            "Kodiak Island Borough" => "bg-cyan",
                                                            "Kodiak Station" => "bg-warning",
                                                            "Kotzebue" => "bg-darken",
                                                        ];
                                                        $languages = [
                                                            "Afrikaans" => "bg-primary",
                                                            "Albanian - shqip" => "bg-warning",
                                                            "Amharic - አማርኛ" => "bg-cyan",
                                                            "Arabic - العربية" => "bg-green",
                                                            "Aragonese - aragonés" => "bg-black",
                                                            "Armenian - հայերեն" => "bg-teal",
                                                            "Asturian - asturianu" => "bg-success",
                                                            "Azerbaijani - azərbaycan dili" => "bg-cyan",
                                                            "Basque - euskara" => "bg-indigo",
                                                            "Belarusian - беларуская" => "bg-teal",
                                                            "Bengali - বাংলা" => "bg-black",
                                                            "Bosnian - bosanski" => "bg-green",
                                                            "Breton - brezhoneg" => "bg-primary",
                                                            "Bulgarian - български" => "bg-warning",
                                                            "Catalan - català" => "bg-teal",
                                                            "Central Kurdish - کوردی (دەستنوسی عەرەبی)" => "bg-black",
                                                            "Chinese - 中文" => "bg-green",
                                                            "Chinese (Hong Kong) - 中文（香港）" => "bg-cyan",
                                                            "Chinese (Simplified) - 中文（简体）" => "bg-primary",
                                                            "Chinese (Traditional) - 中文（繁體）" => "bg-danger",
                                                            "Corsican" => "bg-cyan",
                                                            "Croatian - hrvatski" => "bg-black",
                                                            "Czech - čeština" => "bg-warning",
                                                            "Danish - dansk" => "bg-primary",
                                                            "Dutch - Nederlands" => "bg-teal",

                                                            "English" => "bg-danger",
                                                            "English (Australia)" => "bg-green",
                                                            "English (Canada)" => "bg-black",
                                                            "English (India)" => "bg-cyan",
                                                            "English (New Zealand)" => "bg-primary",
                                                            "English (South Africa)" => "bg-indigo",
                                                            "English (United Kingdom)" => "bg-black",
                                                            "English (United States)" => "bg-teal",

                                                            "Esperanto - esperanto" => "bg-green",
                                                            "Estonian - eesti" => "bg-cyan",
                                                            "Faroese - føroyskt" => "bg-primary",
                                                            "Filipino" => "bg-black",
                                                            "Finnish - suomi" => "bg-cyan",

                                                            "French - français" => "bg-primary",
                                                            "French (Canada) - français (Canada)" => "bg-success",
                                                            "French (France) - français (France)" => "bg-warning",
                                                            "French (Switzerland) - français (Suisse)" => "bg-black",

                                                            "Galician - galego" => "bg-primary",
                                                            "Georgian - ქართული" => "bg-teal",
                                                            "German - Deutsch" => "bg-black",
                                                            "German (Austria) - Deutsch (Österreich)" => "bg-green",
                                                            "German (Germany) - Deutsch (Deutschland)" => "bg-danger",
                                                            "German (Liechtenstein) - Deutsch (Liechtenstein)" => "bg-indigo",
                                                            "German (Switzerland) - Deutsch (Schweiz)" => "bg-cyan",

                                                            "Greek - Ελληνικά" => "bg-primary",
                                                            "Gujarati - ગુજરાતી" => "bg-teal",
                                                            "Hebrew - עברית" => "bg-cyan",
                                                            "Hindi - हिन्दी" => "bg-warning",

                                                            "Hungarian - magyar" => "bg-green",
                                                            "Icelandic - íslenska" => "bg-black",
                                                            "Indonesian - Indonesia" => "bg-danger",
                                                            "Irish - Gaeilge" => "bg-green",

                                                            "Italian - italiano" => "bg-success",
                                                            "Italian (Italy) - italiano (Italia)" => "bg-cyan",
                                                            "Italian (Switzerland) - italiano (Svizzera)" => "bg-teal",

                                                            "Japanese - 日本語" => "bg-indigo",
                                                            "Kannada - ಕನ್ನಡ" => "bg-primary",
                                                            "Korean - 한국어" => "bg-primary",
                                                            "Latvian - latviešu" => "bg-orange",

                                                            "Malayalam - മലയാളം" => "bg-green",
                                                            "Marathi - मराठी" => "bg-teal",
                                                            "Nepali - नेपाली" => "bg-danger",
                                                            "Persian - فارسی" => "bg-green",
                                                            "Portuguese - português" => "bg-teal",
                                                            "Punjabi - ਪੰਜਾਬੀ" => "bg-green",

                                                            "Russian - русский" => "bg-danger",
                                                            "Spanish - español" => "bg-orange",
                                                            "Tamil - தமிழ்" => "bg-warning",
                                                            "Telugu - తెలుగు" => "bg-success",
                                                            "Urdu - اردو" => "bg-green",
                                                            "Vietnamese - Tiếng Việt" => "bg-success",
                                                            "Welsh - Cymraeg" => "bg-primary",
                                                            "Zulu - isiZulu" => "bg-black",
                                                        ];
                                                        $currencies = [
                                                            "AFN - Afghan Afghani - ؋" => "af",
                                                            "ALL - Albanian Lek - Lek" => "al",
                                                            "DZD - Algerian Dinar - دج" => "dz",
                                                            "AOA - Angolan Kwanza - Kz" => "ao",
                                                            "ARS - Argentine Peso - $" => "ar",
                                                            "AMD - Armenian Dram - ֏" => "am",
                                                            "AWG - Aruban Florin - ƒ" => "aw",
                                                            "AUD - Australian Dollar - $" => "au",
                                                            "AZN - Azerbaijani Manat - m" => "az",
                                                            "BSD - Bahamian Dollar - B$" => "bs",
                                                            "BHD - Bahraini Dinar - .د.ب" => "bh",
                                                            "BDT - Bangladeshi Taka - ৳" => "bd",
                                                            "BBD - Barbadian Dollar - Bds$" => "bb",
                                                            "BYR - Belarusian Ruble - Br" => "by",
                                                            "BEF - Belgian Franc - fr" => "be",
                                                            "BZD - Belize Dollar - $" => "bz",
                                                            "BMD - Bermudan Dollar - $" => "bm",
                                                            "BTN - Bhutanese Ngultrum - Nu." => "bt",
                                                            "BTC - Bitcoin - ฿" => "bt",
                                                            "BOB - Bolivian Boliviano - Bs." => "bo",
                                                            "BAM - Bosnia-Herzegovina Convertible Mark - KM" => "ba",
                                                            "BWP - Botswanan Pula - P" => "bw",
                                                            "BRL - Brazilian Real - R$" => "br",
                                                            "GBP - British Pound Sterling - £" => "gb",
                                                            "BND - Brunei Dollar - B$" => "bn",
                                                            "BGN - Bulgarian Lev - Лв." => "bg",
                                                            "BIF - Burundian Franc - FBu" => "bi",
                                                            "KHR - Cambodian Riel - KHR" => "kh",
                                                            "CAD - Canadian Dollar - $" => "ca",

                                                            "EUR - Euro - €" => "eu",
                                                            "CLP - Chilean Peso - $" => "cl",
                                                            "CNY - Chinese Yuan - ¥" => "cn",
                                                            "COP - Colombian Peso - $" => "co",
                                                            "CRC - Costa Rican Colón - ₡" => "cr",
                                                            "HRK - Croatian Kuna - kn" => "hr",
                                                            "CZK - Czech Republic Koruna - Kč" => "cz",
                                                            "DKK - Danish Krone - Kr." => "dk",
                                                            "EGP - Egyptian Pound - ج.م" => "eg",
                                                            "ETB - Ethiopian Birr" => "et",
                                                            "HKD - Hong Kong Dollar - $" => "hk",
                                                            "HUF - Hungarian Forint - Ft" => "hu",
                                                            "ISK - Icelandic Króna - kr" => "is",
                                                            "INR - Indian Rupee - ₹" => "in",
                                                            "IDR - Indonesian Rupiah - Rp" => "id",
                                                            "IRR - Iranian Rial - ﷼" => "ir",
                                                            "IQD - Iraqi Dinar - د.ع" => "iq",
                                                            "ILS - Israeli New Sheqel - ₪" => "il",
                                                            "JPY - Japanese Yen - ¥" => "jp",
                                                            "KES - Kenyan Shilling - KSh" => "ke",
                                                            "KWD - Kuwaiti Dinar - ك.د" => "kw",
                                                            "KRW - South Korean Won - ₩" => "kr",
                                                            "LAK - Laotian Kip - ₭" => "la",
                                                            "LBP - Lebanese Pound - £" => "lb",
                                                            "LKR - Sri Lankan Rupee - Rs" => "lk",
                                                            "MAD - Moroccan Dirham - MAD" => "ma",
                                                            "MYR - Malaysian Ringgit - RM" => "my",
                                                            "MUR - Mauritian Rupee - ₨" => "mu",
                                                            "MXN - Mexican Peso - $" => "mx",
                                                            "NPR - Nepalese Rupee - ₨" => "np",
                                                            "NZD - New Zealand Dollar - $" => "nz",
                                                            "NGN - Nigerian Naira - ₦" => "ng",
                                                            "NOK - Norwegian Krone - kr" => "no",
                                                            "OMR - Omani Rial - .ع.ر" => "om",
                                                            "PKR - Pakistani Rupee - ₨" => "pk",
                                                            "PHP - Philippine Peso - ₱" => "ph",
                                                            "PLN - Polish Zloty - zł" => "pl",
                                                            "QAR - Qatari Rial - ق.ر" => "qa",
                                                            "RON - Romanian Leu - lei" => "ro",
                                                            "RUB - Russian Ruble - ₽" => "ru",
                                                            "SAR - Saudi Riyal - ﷼" => "sa",
                                                            "SGD - Singapore Dollar - $" => "sg",
                                                            "ZAR - South African Rand - R" => "za",
                                                            "SEK - Swedish Krona - kr" => "se",
                                                            "CHF - Swiss Franc - CHf" => "ch",
                                                            "THB - Thai Baht - ฿" => "th",
                                                            "TRY - Turkish Lira - ₺" => "tr",
                                                            "UAH - Ukrainian Hryvnia - ₴" => "ua",
                                                            "AED - United Arab Emirates Dirham - إ.د" => "ae",
                                                            "USD - US Dollar - $" => "us",
                                                            "VND - Vietnamese Dong - ₫" => "vn",
                                                            "YER - Yemeni Rial - ﷼" => "ye",
                                                            "ZMK - Zambian Kwacha - ZK" => "zm",
                                                        ];
                                                    @endphp
                                                    <select name="country" class="form-control" data-select2-selector="country">
                                                        @foreach ($countries as $key=>$item)
                                                            <option value="{{$key}}">{{$item}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label class="fw-semibold">State: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    <select name="state" class="form-control" data-select2-selector="state">
                                                        @foreach ($states as $key=>$item)
                                                            <option value="{{$key}}">{{$item}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label class="fw-semibold">City: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    <select name="city" class="form-control" data-select2-selector="city">
                                                        @foreach ($cities as $key=>$item)
                                                            <option data-city="{{$item}}" value="{{$key}}">{{$key}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label class="fw-semibold">Languages: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    <select name="language" class="form-control" data-select2-selector="language" multiple>
                                                        @foreach ($languages as $key=>$item)
                                                            <option data-language="{{$item}}" value="{{$key}}">{{$key}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label class="fw-semibold">Currency: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    <select name="currency" class="form-control" data-select2-selector="currency">
                                                        @foreach ($languages as $key=>$item)
                                                            <option data-currency="{{$item}}" value="{{$item}}">{{$key}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label class="fw-semibold">Status: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    <select name="status" class="form-control" data-select2-selector="status">
                                                        <option value="success" data-bg="bg-success" selected>Active</option>
                                                        <option value="warning" data-bg="bg-warning">Inactive</option>
                                                        <option value="danger" data-bg="bg-danger">Declined</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-0 align-items-center">
                                                <div class="col-lg-4">
                                                    <label class="fw-semibold">Privacy: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    <select name="privacy" class="form-control" data-select2-selector="privacy">
                                                        <option value="onlyme" data-icon="feather-lock">Only Me</option>
                                                        <option value="everyone" data-icon="feather-globe" selected>Everyone</option>
                                                        <option value="anonymous" data-icon="feather-users">Anonymous</option>
                                                        <option value="ifollow" data-icon="feather-user-check">People I Follow</option>
                                                        <option value="followme" data-icon="feather-eye">People Follow Me</option>
                                                        <option value="customselectever" data-icon="feather-settings">Custom Select Ever</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="passwordTab" role="tabpanel">
                                        <div class="card-body pass-info">
                                            <div class="mb-4 d-flex align-items-center justify-content-between">
                                                <h5 class="fw-bold mb-0 me-4">
                                                    <span class="d-block mb-2">Password Information:</span>
                                                    <span class="fs-12 fw-normal text-muted text-truncate-1-line">You can only change your password twice within 24 hours! </span>
                                                </h5>
                                                <a href="javascript:void(0);" class="btn btn-sm btn-light-brand">Reset</a>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label for="Input" class="fw-semibold">Password: </label>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div class="input-group">
                                                        <div class="input-group-text"><i class="feather-key"></i></div>
                                                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="Input" placeholder="Password">
                                                    </div>
                                                    @error('password')
                                                        <small class="text-danger">{{$message}}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="row mb-4 align-items-center">
                                                <div class="col-lg-4">
                                                    <label for="Input" class="fw-semibold">Password Confirm: </label>
                                                </div>
                                                <div class="col-lg-8 generate-pass">
                                                    <div class="input-group field">
                                                        <div class="input-group-text"><i class="feather-key"></i></div>
                                                        <input type="password" name="confirm_password" class="form-control password @error('confirm_password') is-invalid @enderror" id="newPassword" placeholder="Password Confirm">
                                                        <div class="input-group-text c-pointer gen-pass"><i class="feather-hash"></i></div>
                                                        <div class="input-group-text border-start bg-gray-2 c-pointer show-pass"><i></i></div>
                                                    </div>
                                                    @error('confirm_password')
                                                        <small class="text-danger">{{$message}}</small>
                                                    @enderror
                                                    <div class="progress-bar mt-2">
                                                        <div></div>
                                                        <div></div>
                                                        <div></div>
                                                        <div></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pass-hint">
                                                <p class="fw-bold">Password Requirements:</p>
                                                <ul class="fs-12 ps-1 ms-2 text-muted">
                                                    <li class="mb-1">At least one lowercase character</li>
                                                    <li class="mb-1">Minimum 8 characters long - the more, the better</li>
                                                    <li>At least one number, symbol, or whitespace character</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <!-- [ Main Content ] end -->
        </div>
    </main>
@endsection