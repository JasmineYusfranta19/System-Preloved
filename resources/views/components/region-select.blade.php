@props([
    'province' => '',
    'city' => '',
    'idPrefix' => 'region',
])

@php
    $selectedProvince = old('province', $province);
    $selectedCity = old('city', $city);
    $provinceId = $idPrefix . '_province';
    $cityId = $idPrefix . '_city';
@endphp

@once
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
@endonce

<div class="row g-3" data-region-select data-selected-province="{{ $selectedProvince }}" data-selected-city="{{ $selectedCity }}">
    <div class="col-md-6">
        <label for="{{ $provinceId }}" class="form-label fw-semibold">Provinsi <span class="text-danger">*</span></label>
        <select id="{{ $provinceId }}" name="province" class="form-select @error('province') is-invalid @enderror" required>
            <option value="">Pilih Provinsi...</option>
        </select>
        @error('province')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="{{ $cityId }}" class="form-label fw-semibold">Kota / Kabupaten <span class="text-danger">*</span></label>
        <select id="{{ $cityId }}" name="city" class="form-select @error('city') is-invalid @enderror" required disabled>
            <option value="">Pilih Kota / Kabupaten...</option>
        </select>
        @error('city')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>

@once
<script>
document.addEventListener('DOMContentLoaded', async function () {
    let wilayahData = {};
    try {
        const res = await fetch('/data/wilayah.json');
        wilayahData = await res.json();
    } catch (e) {
        console.error('Gagal memuat data wilayah:', e);
        return;
    }

    document.querySelectorAll('[data-region-select]').forEach(function (wrapper) {
        const provinceEl = wrapper.querySelector('select[name="province"]');
        const cityEl = wrapper.querySelector('select[name="city"]');
        const initProvince = wrapper.dataset.selectedProvince || '';
        const initCity = wrapper.dataset.selectedCity || '';

        const provinceOptions = Object.keys(wilayahData).map(p => ({ value: p, text: p }));

        const citySelect = new TomSelect(cityEl, {
            valueField: 'value',
            labelField: 'text',
            searchField: 'text',
            placeholder: 'Pilih Kota / Kabupaten...',
            allowEmptyOption: true,
        });
        citySelect.disable();

        const populateCities = (provinceName, selectedCityValue = '') => {
            citySelect.clear(true);
            citySelect.clearOptions();
            const cities = wilayahData[provinceName] || [];
            if (cities.length > 0) {
                citySelect.addOptions(cities.map(c => ({ value: c, text: c })));
                citySelect.enable();
                if (selectedCityValue && cities.includes(selectedCityValue)) {
                    citySelect.setValue(selectedCityValue, true);
                }
            } else {
                citySelect.disable();
            }
        };

        const provinceSelect = new TomSelect(provinceEl, {
            options: provinceOptions,
            valueField: 'value',
            labelField: 'text',
            searchField: 'text',
            placeholder: 'Pilih Provinsi...',
            allowEmptyOption: true,
            onChange: function (value) {
                populateCities(value, '');
            }
        });

        if (initProvince && wilayahData[initProvince]) {
            provinceSelect.setValue(initProvince, true);
            populateCities(initProvince, initCity);
        }
    });
});
</script>
@endonce
