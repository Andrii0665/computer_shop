<?php

class Html
{
    public static function options(array $items, int $selected, string $allLabel): string
    {
        $html = '<option value="0">' . htmlspecialchars($allLabel) . '</option>';

        foreach ($items as $item) {
            $isSelected = (int) $item['id'] === $selected ? ' selected' : '';

            $html .= '<option value="' . (int) $item['id'] . '"' . $isSelected . '>'
                   . htmlspecialchars($item['name']) . '</option>';
        }

        return $html;
    }
}