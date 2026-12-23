<div style="font-family: Arial, sans-serif; font-size: 15px; color: #333; line-height: 1.5;">
    <p><strong>Nieuw bericht</strong> via {{ config('site.name') }}</p>
    <p>
        Naam: {{ $request->name }}<br>
        @if ($request->company)Bedrijf: {{ $request->company }}<br>@endif
        E-mail: {{ $request->email }}<br>
        @if ($request->phone)Telefoon: {{ $request->phone }}<br>@endif
        @if ($request->subject)Onderwerp: {{ $request->subject }}<br>@endif
        @if ($request->source_url)Pagina: {{ $request->source_url }}@endif
    </p>
    <p><strong>Bericht</strong></p>
    <p>{!! nl2br(e($request->message)) !!}</p>
    <p style="color:#777; font-size:13px;">Beantwoorden kan direct: deze mail heeft {{ $request->email }} als antwoordadres.</p>
</div>
