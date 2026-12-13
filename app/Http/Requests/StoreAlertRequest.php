<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreAlertRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $price = trim((string) $this->input('target_price'));
        // "1.500,50" -> "1500.50"; "1500.50" permanece igual.
        if (str_contains($price, ',')) {
            $price = str_replace(',', '.', str_replace('.', '', $price));
        }

        $this->merge([
            'email' => strtolower(trim((string) $this->input('email'))),
            'origin' => strtoupper(trim((string) $this->input('origin'))),
            'destination' => strtoupper(trim((string) $this->input('destination'))),
            'target_price' => $price,
        ]);
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email:rfc', 'max:255'],
            'origin' => ['required', 'regex:/^[A-Z]{3}$/'],
            'destination' => ['required', 'regex:/^[A-Z]{3}$/', 'different:origin'],
            'date_from' => ['required', 'date', 'after_or_equal:today'],
            'date_to' => ['required', 'date', 'after_or_equal:date_from'],
            'target_price' => ['required', 'numeric', 'min:50', 'max:100000'],
        ];
    }

    public function messages(): array
    {
        return [
            'origin.regex' => 'Use o código IATA de 3 letras (ex.: GRU).',
            'destination.regex' => 'Use o código IATA de 3 letras (ex.: LIS).',
            'destination.different' => 'Origem e destino devem ser diferentes.',
            'date_from.after_or_equal' => 'A data inicial não pode estar no passado.',
            'date_to.after_or_equal' => 'A data final deve ser igual ou posterior à inicial.',
            'target_price.numeric' => 'Informe um valor válido, ex.: 1500,00.',
            'target_price.min' => 'O valor mínimo é R$ 50.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }
                $max = (int) config('flights.max_window_days', 92);
                $days = Carbon::parse($this->input('date_from'))->diffInDays(Carbon::parse($this->input('date_to')));
                if ($days > $max) {
                    $validator->errors()->add('date_to', "O período pode ter no máximo {$max} dias.");
                }
            },
        ];
    }
}
