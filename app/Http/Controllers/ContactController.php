<?php

namespace App\Http\Controllers;

use App\Mail\NewRequestMail;
use App\Models\ContactRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    /** Contactformulier onder pagina's die op de oude site een formulier hadden. */
    public function __invoke(Request $request): RedirectResponse
    {
        $back = redirect()->to(url()->previous().'#contactformulier');

        // Honeypot: bots vullen dit verborgen veld in. Doen alsof het gelukt is.
        if ($request->filled('website')) {
            return $back->with('contact_sent', true);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'company' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['nullable', Rule::in(config('site.subjects'))],
            'message' => ['required', 'string', 'max:5000'],
            'source_url' => ['nullable', 'string', 'max:255'],
        ]);

        $contact = ContactRequest::create($data);

        // Een mislukte mail mag het bericht niet laten mislukken: het staat al in de database.
        try {
            Mail::to(config('site.company.email'))->send(new NewRequestMail($contact));
        } catch (\Throwable $e) {
            report($e);
        }

        return $back->with('contact_sent', true);
    }
}
