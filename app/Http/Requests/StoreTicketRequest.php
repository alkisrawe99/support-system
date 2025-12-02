<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ticket_type' => 'required|in:Technical Issues,Account & Billing,Product & Service,General Inquiry,Feedback & Suggestions',
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255',
            'phone'       => 'nullable|string|max:20',
            'subject'     => 'required|string|max:255',
            'message'     => 'required|string',
        ];
    }

        public function messages(): array
    {
        return [
            'ticket_type.required' => 'Please select a ticket type.',
            'ticket_type.in'       => 'Selected ticket type is invalid.',
            'name.required'        => 'Name is required.',
            'email.required'       => 'Email is required.',
            'email.email'          => 'Email must be valid.',
            'subject.required'     => 'Subject is required.',
            'message.required'     => 'Message is required.',
        ];
    }
}
