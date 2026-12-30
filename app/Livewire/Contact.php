<?php

namespace App\Livewire;

use App\Notifications\ContactMessageReceived;
use App\Notifications\NewPortfolioMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class Contact extends Component
{
    public string $name = '';
    public string $email = '';
    public string $message = '';

    // Honeypot: real people never see or fill this field, bots usually do.
    public string $website = '';

    public bool $sent = false;
    public ?string $failure = null;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'email' => ['required', 'email:rfc', 'max:120'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'Please enter your name.',
            'name.min' => 'Your name looks too short.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'message.required' => 'Please write a message.',
            'message.min' => 'Your message is too short. Please add a few more words.',
            'message.max' => 'Your message is too long (maximum 2000 characters).',
        ];
    }

    // Validates each field as soon as the visitor leaves it (wire:model.blur).
    public function updated(string $property): void
    {
        if (in_array($property, ['name', 'email', 'message'], true)) {
            $this->validateOnly($property);
        }
    }

    public function send(): void
    {
        $this->failure = null;

        // A bot filled the hidden field: pretend it worked and do nothing.
        if ($this->website !== '') {
            $this->sent = true;

            return;
        }

        // Maximum 3 messages per hour from one visitor.
        $key = 'portfolio-contact:' . request()->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $minutes = (int) ceil(RateLimiter::availableIn($key) / 60);
            $this->failure = "You have already sent a few messages. Please try again in {$minutes} minute(s).";

            return;
        }

        $data = $this->validate();
        RateLimiter::hit($key, 3600);

        // 1) Notification to you (the owner). If this fails the visitor is told to try again.
        try {
            Notification::route('mail', [config('portfolio.contact.email') => 'Portfolio'])
                ->notify(new NewPortfolioMessage($data['name'], $data['email'], $data['message'], (string) request()->ip()));
        } catch (\Throwable $e) {
            report($e);
            $this->failure = 'Sorry, your message could not be sent right now. Please try again in a moment.';
             Log::info('Portfolio contact message failed to send: ' . $e->getMessage());
            return;
        }

        // 2) Confirmation to the visitor. A failure here is logged but never shown to the visitor.
        try {
            Notification::route('mail', [$data['email'] => $data['name']])
                ->notify(new ContactMessageReceived($data['name'], $data['message']));
        } catch (\Throwable $e) {
            report($e);
        }

        $this->reset(['name', 'email', 'message']);
        $this->resetValidation();
        $this->sent = true;
    }

    public function another(): void
    {
        $this->sent = false;
    }

    public function render()
    {
        return view('livewire.contact', [
            'contact' => config('portfolio.contact'),
            'cv' => config('portfolio.cv'),
        ]);
    }
}
