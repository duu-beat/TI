<?php

namespace App\Http\Requests\Admin;

use App\Enums\TicketPriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TicketEscalationRuleRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['category' => trim((string) $this->input('category', ''))]);
    }

    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        $rule = $this->route('ticketEscalationRule');
        $ruleId = is_object($rule) ? $rule->getKey() : $rule;
        $categoryRule = Rule::unique('ticket_escalation_rules', 'category')
            ->where(fn ($query) => $query->where('priority', $this->input('priority')))
            ->ignore($ruleId);

        return [
            'priority' => ['required', Rule::enum(TicketPriority::class)],
            'category' => ['string', 'max:50', $categoryRule],
            'escalate_after_minutes' => ['required', 'integer', 'min:1', 'max:43200'],
            'target_role' => ['required', Rule::in(['admin', 'master'])],
            'is_active' => ['boolean'],
        ];
    }
}
