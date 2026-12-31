<div class="session-form-fields">
    <div class="session-field">
        <label for="{{ $prefix }}-first-name">{{ __('messages.first_name') }} <span aria-hidden="true">*</span></label>
        <input id="{{ $prefix }}-first-name" name="first_name" type="text" autocomplete="given-name" required>
    </div>
    <div class="session-field">
        <label for="{{ $prefix }}-last-name">{{ __('messages.last_name') }} <span aria-hidden="true">*</span></label>
        <input id="{{ $prefix }}-last-name" name="last_name" type="text" autocomplete="family-name" required>
    </div>
    <div class="session-field session-field-wide">
        <label for="{{ $prefix }}-email">{{ __('messages.email_address') }} <span aria-hidden="true">*</span></label>
        <input id="{{ $prefix }}-email" name="email" type="email" autocomplete="email" required>
    </div>
    <div class="session-field">
        <label for="{{ $prefix }}-phone">{{ __('messages.phone_number') }} <small>{{ __('messages.community_register_optional') }}</small></label>
        <input id="{{ $prefix }}-phone" name="phone" type="tel" autocomplete="tel">
    </div>
    <div class="session-field">
        <label for="{{ $prefix }}-city">{{ __('messages.city') }} <small>{{ __('messages.community_register_optional') }}</small></label>
        <input id="{{ $prefix }}-city" name="city" type="text" autocomplete="address-level2">
    </div>
</div>
