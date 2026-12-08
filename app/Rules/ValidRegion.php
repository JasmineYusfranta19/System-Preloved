<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidRegion implements ValidationRule
{
    public function __construct(
        protected string $type = 'province',
        protected ?string $province = null
    ) {}

    public static function loadWilayah(): array
    {
        $path = public_path('data/wilayah.json');
        if (!file_exists($path)) {
            return [];
        }

        $raw = ltrim((string) file_get_contents($path), "\xEF\xBB\xBF");
        $data = json_decode($raw, true);

        return is_array($data) ? $data : [];
    }

    public static function normalize(?string $value): string
    {
        $trimmed = trim((string) $value);
        $collapsed = preg_replace('/\s+/', ' ', $trimmed) ?? $trimmed;
        return mb_strtolower($collapsed, 'UTF-8');
    }

    public static function resolveOfficialRegion(?string $province, ?string $city): array
    {
        $wilayah = self::loadWilayah();
        $normProv = self::normalize($province);
        $normCity = self::normalize($city);

        $officialProvince = $province;
        $officialCity = $city;

        foreach ($wilayah as $provName => $cities) {
            if (self::normalize($provName) === $normProv) {
                $officialProvince = $provName;
                foreach ($cities as $cityName) {
                    if (self::normalize($cityName) === $normCity) {
                        $officialCity = $cityName;
                        break;
                    }
                }
                break;
            }
        }

        return [
            'province' => $officialProvince,
            'city' => $officialCity,
        ];
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $wilayah = self::loadWilayah();
        if (empty($wilayah)) {
            return;
        }

        $normValue = self::normalize((string) $value);

        if ($this->type === 'province') {
            foreach (array_keys($wilayah) as $provName) {
                if (self::normalize($provName) === $normValue) {
                    return;
                }
            }
            $fail('Provinsi yang dipilih tidak valid.');
            return;
        }

        $normProv = self::normalize($this->province);
        foreach ($wilayah as $provName => $cities) {
            if (self::normalize($provName) === $normProv) {
                foreach ($cities as $cityName) {
                    if (self::normalize($cityName) === $normValue) {
                        return;
                    }
                }
                break;
            }
        }

        $fail('Kota / Kabupaten tidak sesuai dengan provinsi yang dipilih.');
    }
}
