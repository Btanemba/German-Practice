@include('layouts.nav', ['communityRegistration' => true])
<div class="super_container">
    <main class="community-registration">
        <div class="community-registration-inner">
            <header class="community-registration-header">
                <a class="community-registration-brand" href="/">
                    <img src="{{ asset('images/logo2.jpg') }}" alt="">
                    <span>sprach<span>raum</span></span>
                </a>
                <a class="community-registration-back" href="/"><span aria-hidden="true">&larr;</span> {{ __('messages.community_register_back') }}</a>
            </header>

            <div class="community-registration-layout">
                <aside class="community-registration-intro">
                    <span class="community-registration-eyebrow">{{ __('messages.community_register_eyebrow') }}</span>
                    <h1>{{ __('messages.community_register_title') }} <span>{{ __('messages.community_register_title_accent') }}</span></h1>
                    <p>{{ __('messages.community_register_intro') }}</p>
                    <div class="community-registration-benefits">
                        <div><i class="fa fa-comments-o" aria-hidden="true"></i><span>{{ __('messages.community_meetups') }}</span></div>
                        <div><i class="fa fa-book" aria-hidden="true"></i><span>{{ __('messages.community_materials') }}</span></div>
                        <div><i class="fa fa-heart-o" aria-hidden="true"></i><span>{{ __('messages.community_peer_network') }}</span></div>
                    </div>
                    <div class="community-registration-info">
                        <i class="fa fa-info-circle" aria-hidden="true"></i>
                        <p>{{ __('messages.community_register_payment_info') }}</p>
                    </div>
                </aside>

                <section class="community-registration-card" aria-labelledby="registration-form-title">
                    <div class="community-registration-card-heading">
                        <span class="community-registration-card-icon"><i class="fa fa-user-plus" aria-hidden="true"></i></span>
                        <div>
                            <h2 id="registration-form-title">{{ __('messages.community_register_form_title') }}</h2>
                            <p>{{ __('messages.community_register_form_intro') }}</p>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="community-registration-alert community-registration-alert-success" role="status">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="community-registration-alert community-registration-alert-error" role="alert">
                            <strong>{{ __('messages.community_register_errors') }}</strong>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('community.register.submit') }}" class="community-registration-form">
                        @csrf
                        <fieldset>
                            <legend>{{ __('messages.community_register_personal') }}</legend>
                            <div class="community-registration-fields">
                                <div class="community-registration-field">
                                    <label for="firstName">{{ __('messages.first_name') }} <span aria-hidden="true">*</span></label>
                                    <input type="text" name="first_name" id="firstName" value="{{ old('first_name') }}" autocomplete="given-name" required>
                                </div>
                                <div class="community-registration-field">
                                    <label for="lastName">{{ __('messages.last_name') }} <span aria-hidden="true">*</span></label>
                                    <input type="text" name="last_name" id="lastName" value="{{ old('last_name') }}" autocomplete="family-name" required>
                                </div>
                                <div class="community-registration-field">
                                    <label for="email">{{ __('messages.email_address') }} <span aria-hidden="true">*</span></label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" autocomplete="email" required>
                                </div>
                                <div class="community-registration-field">
                                    <label for="phone">{{ __('messages.community_register_phone') }} <small>{{ __('messages.community_register_optional') }}</small></label>
                                    <input type="text" name="phone_number" id="phone" value="{{ old('phone_number') }}" autocomplete="tel">
                                </div>
                                <div class="community-registration-field">
                                    <label for="gender">{{ __('messages.community_register_gender') }} <span aria-hidden="true">*</span></label>
                                    <select name="gender" id="gender" required>
                                        <option value="">{{ __('messages.community_register_select_gender') }}</option>
                                        <option value="Male" @selected(old('gender') == 'Male')>{{ __('messages.community_register_male') }}</option>
                                        <option value="Female" @selected(old('gender') == 'Female')>{{ __('messages.community_register_female') }}</option>
                                        <option value="Other" @selected(old('gender') == 'Other')>{{ __('messages.community_register_other') }}</option>
                                    </select>
                                </div>
                                <div class="community-registration-field">
                                    <label for="dob">{{ __('messages.community_register_dob') }} <small>{{ __('messages.community_register_optional') }}</small></label>
                                    <input type="date" name="date_of_birth" id="dob" value="{{ old('date_of_birth') }}" autocomplete="bday">
                                </div>
                            </div>
                        </fieldset>

                        <fieldset>
                            <legend>{{ __('messages.community_register_address_heading') }} <small>{{ __('messages.community_register_optional') }}</small></legend>
                            <div class="community-registration-fields">
                                <div class="community-registration-field">
                                    <label for="address">{{ __('messages.community_register_address') }}</label>
                                    <input type="text" name="address" id="address" value="{{ old('address') }}" autocomplete="address-line1">
                                </div>
                                <div class="community-registration-field">
                                    <label for="house">{{ __('messages.community_register_house') }}</label>
                                    <input type="text" name="house_number" id="house" value="{{ old('house_number') }}" autocomplete="address-line2">
                                </div>
                                <div class="community-registration-field">
                                    <label for="postal">{{ __('messages.community_register_postal') }}</label>
                                    <input type="text" name="postal_code" id="postal" value="{{ old('postal_code') }}" autocomplete="postal-code">
                                </div>
                                <div class="community-registration-field">
                                    <label for="city">{{ __('messages.city') }}</label>
                                    <input type="text" name="city" id="city" value="{{ old('city') }}" autocomplete="address-level2">
                                </div>
                                <div class="community-registration-field community-registration-field-full">
                                    <label for="country">{{ __('messages.community_register_country') }}</label>
                                    <input type="text" name="country" id="country" value="{{ old('country') }}" autocomplete="country-name">
                                </div>
                            </div>
                        </fieldset>

                        <fieldset>
                            <legend>{{ __('messages.community_register_membership') }}</legend>
                            <div class="community-registration-field">
                                <label for="subscription">{{ __('messages.community_register_subscription') }} <span aria-hidden="true">*</span></label>
                                <select name="subscription_model" id="subscription" required>
                                    <option value="">{{ __('messages.community_register_select_plan') }}</option>
                                    <option value="1_month" @selected(old('subscription_model') == '1_month')>{{ __('messages.community_register_monthly') }} (€10)</option>
                                    <option value="3_month" @selected(old('subscription_model') == '3_month')>{{ __('messages.community_three_months') }} (€25)</option>
                                    <option value="6_month" @selected(old('subscription_model') == '6_month')>{{ __('messages.community_six_months') }} (€50)</option>
                                    <option value="1_year" @selected(old('subscription_model') == '1_year')>{{ __('messages.community_one_year') }} (€105)</option>
                                </select>
                            </div>
                        </fieldset>

                        <button class="community-registration-submit" type="submit">{{ __('messages.community_register_submit') }} <span aria-hidden="true">&rarr;</span></button>
                        <p class="community-registration-required">{{ __('messages.community_register_required') }}</p>
                    </form>
                </section>
            </div>
        </div>
    </main>

    @include('components.chat-widget')
    @include('layouts.footer')
</div>

@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'success',
                title: @json(__('messages.community_register_success_title')),
                text: @json(__('messages.community_register_success_message')),
                confirmButtonColor: '#2f70dc',
                confirmButtonText: 'OK'
            }).then(function () {
                window.location.href = '/';
            });
        });
    </script>
@endif
