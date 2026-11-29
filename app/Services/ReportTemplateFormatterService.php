<?php

namespace App\Services;

use Carbon\Carbon;

class ReportTemplateFormatterService
{
    /**
     * Render a header or footer template with hotel name and dynamic {{ date_format }} placeholders.
     *
     * Supported placeholders:
     * - {{hotel_name}} -> Hotel name
     * - {{ dd, DD MM YYYY }} (or any combination of tokens: dddd, ddd, dd, MMMM, MMM, MM, YYYY, YY, Do, DD, D)
     */
    public function render(?string $template, Carbon $date, string $hotelName): string
    {
        if ($template === null || trim($template) === '') {
            return '';
        }

        $tokenMap = [
            'dddd' => 'l',
            'ddd'  => 'D',
            'dd'   => 'l',
            'MMMM' => 'F',
            'MMM'  => 'M',
            'MM'   => 'm',
            'YYYY' => 'Y',
            'YY'   => 'y',
            'Do'   => 'jS',
            'DD'   => 'd',
            'D'    => 'j',
        ];

        $rendered = preg_replace_callback('/\{\{\s*(.*?)\s*\}\}/u', function (array $matches) use ($date, $hotelName, $tokenMap) {
            $expr = trim($matches[1]);

            if ($expr === '') {
                return '';
            }

            if (strcasecmp($expr, 'hotel_name') === 0 || strcasecmp($expr, 'hotel') === 0) {
                return $hotelName;
            }

            return preg_replace_callback(
                '/(dddd|ddd|dd|MMMM|MMM|MM|YYYY|YY|Do|DD|D)/',
                fn (array $m) => $date->format($tokenMap[$m[1]]),
                $expr
            );
        }, $template);

        return trim(str_replace(["\r\n", "\r"], "\n", $rendered ?? ''));
    }
}
