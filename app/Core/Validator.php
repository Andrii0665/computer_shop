<?php

class Validator
{
    /**
     * @param array $data  имя поля => значение (уже строки)
     * @param array $rules имя поля => список правил ('required', 'min:3', 'max:50', 'email')
     * @return array имя поля => текст первой ошибки (пустой массив, если всё верно)
     */
    public static function validate(array $data, array $rules): array
    {
        $errors = [];

        foreach ($rules as $field => $fieldRules) {
            $raw   = $data[$field] ?? '';
            $value = is_string($raw) ? $raw : '';

            foreach ($fieldRules as $rule) {
                [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);

                $error = self::check($name, $value, $param);

                if ($error !== null) {
                    $errors[$field] = $error;
                    break;
                }
            }
        }

        return $errors;
    }

    private static function check(string $rule, string $value, ?string $param): ?string
    {
        return match ($rule) {
            'required' => $value === '' ? 'This field is required.' : null,
            'min'      => mb_strlen($value) < (int) $param ? "Minimum $param characters." : null,
            'max'      => mb_strlen($value) > (int) $param ? "Maximum $param characters." : null,
            'email'    => filter_var($value, FILTER_VALIDATE_EMAIL) === false ? 'Invalid email address.' : null,
            default    => null,
        };
    }
}