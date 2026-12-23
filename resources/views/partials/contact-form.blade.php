<form action="{{ route('contact.submit') }}" method="post" class="form blok" id="contactformulier" data-submit-once>
    @csrf
    <h2 class="form__title">Stuur ons een bericht</h2>
    @if (session('contact_sent'))
        <div class="form-success" role="status">Bedankt, je bericht is verstuurd.</div>
    @endif
    @if ($errors->any())
        <div class="form-error" role="alert">Er ging iets mis. Controleer de velden met een rode rand.</div>
    @endif
    <input type="hidden" name="source_url" value="{{ $source }}">
    <div class="hp-field" aria-hidden="true"><label for="website">Website</label><input type="text" id="website" name="website" tabindex="-1" autocomplete="off"></div>
    <div class="form__row">
        <div class="field">
            <label for="name">Naam</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="150" autocomplete="name"
                @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
            @error('name')<p class="field__error" id="name-error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="company">Bedrijf <span class="label__optional">(optioneel)</span></label>
            <input type="text" id="company" name="company" value="{{ old('company') }}" maxlength="150" autocomplete="organization"
                @error('company') aria-invalid="true" aria-describedby="company-error" @enderror>
            @error('company')<p class="field__error" id="company-error">{{ $message }}</p>@enderror
        </div>
    </div>
    <div class="form__row">
        <div class="field">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="150" autocomplete="email"
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')<p class="field__error" id="email-error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="phone">Telefoon <span class="label__optional">(optioneel)</span></label>
            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" maxlength="30" autocomplete="tel"
                @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
            @error('phone')<p class="field__error" id="phone-error">{{ $message }}</p>@enderror
        </div>
    </div>
    @if ($withSubject ?? false)
        <div class="field">
            <label for="subject">Waar wil je het over hebben? <span class="label__optional">(optioneel)</span></label>
            <select id="subject" name="subject" @error('subject') aria-invalid="true" aria-describedby="subject-error" @enderror>
                <option value="">Maak een keuze</option>
                @foreach (config('site.subjects') as $subject)
                    <option value="{{ $subject }}" @selected(old('subject') === $subject)>{{ $subject }}</option>
                @endforeach
            </select>
            @error('subject')<p class="field__error" id="subject-error">{{ $message }}</p>@enderror
        </div>
    @endif
    <div class="field">
        <label for="message">Bericht</label>
        <textarea id="message" name="message" required maxlength="5000"
            @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
        @error('message')<p class="field__error" id="message-error">{{ $message }}</p>@enderror
    </div>
    <div class="form__actions">
        <button type="submit" class="btn btn-primary"><i class="ph ph-paper-plane-tilt" aria-hidden="true"></i> Versturen</button>
    </div>
</form>
