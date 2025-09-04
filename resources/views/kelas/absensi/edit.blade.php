@extends('layouts.app')

@section('header')
    <h2 class="text-2xl font-bold text-gray-900 leading-tight">
        Dashboard Kelas: {{ auth()->user()->kelas }}
    </h2>
@endsection

@section('content')
<div class="max-w-4xl mx-auto mt-6 px-4">

@if (session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

@if ($errors->any())
<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
    <ul class="list-disc pl-5">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="bg-white rounded-lg shadow p-6 overflow-x-auto">
    <h1 class="text-xl font-semibold text-gray-800 mb-6 text-center">
        Edit Absensi Guru: {{ $guru->nama ?? '' }}
    </h1>

    {{-- @if (!empty($guru->no_hp))
    @php
        $noHp = preg_replace('/[^0-9]/', '', $guru->no_hp);
        if (substr($noHp, 0, 1) == '0') {
            $noHp = '62' . substr($noHp, 1);
        }
    @endphp

    <div class="mb-4 text-center">
        <label for="tanggal-kirim" class="block mb-1 font-semibold">Pilih tanggal absensi yang akan dikirim via WA:</label>
        <select id="tanggal-kirim" class="border rounded px-3 py-1 w-64 mx-auto mb-2">
            <option value="semua">Semua Tanggal</option>
            @foreach ($absensi as $absen)
                <option value="{{ \Carbon\Carbon::parse($absen->tanggal)->format('Y-m-d') }}">
                    {{ \Carbon\Carbon::parse($absen->tanggal)->format('d M Y') }} - {{ ucfirst($absen->keterangan) }}
                </option>
            @endforeach
        </select>
        <br>
        <button id="btn-kirim-wa"
            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow">
            Kirim WA ke {{ $guru->nama }}
        </button>
    </div>

@else
    <div class="mb-4 text-center text-gray-500 italic">
        Nomor WhatsApp guru belum tersedia.
    </div>
@endif --}}


    <form method="POST" action="{{ route('kelas.absensi.updateMultiple', $guru->id) }}" onsubmit="return validateForm()">
        @csrf
        @method('PUT')

        <table class="min-w-full border border-gray-300 text-sm">
            <thead class="bg-gray-100 text-gray-700 text-center">
                <tr>
                    <th class="border px-3 py-2">Tanggal</th>
                    <th class="border px-3 py-2">Keterangan</th>
                    <th class="border px-3 py-2">Alasan</th>
                    <th class="border px-3 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody id="absensi-body">
                @foreach($absensi as $index => $absen)
                <tr>
                    <td class="border px-3 py-1 text-center">
                        <input type="date" name="absensis[{{ $index }}][tanggal]"
                               value="{{ old("absensis.$index.tanggal", \Carbon\Carbon::parse($absen->tanggal)->format('Y-m-d')) }}"
                               class="w-full border rounded px-2 py-1"
                               required>
                        <input type="hidden" name="absensis[{{ $index }}][id]" value="{{ $absen->id }}">
                    </td>
                    <td class="border px-3 py-1 text-center">
                        <select name="absensis[{{ $index }}][keterangan]"
                                class="border rounded px-2 py-1 w-full"
                                onchange="toggleAlasan(this, '{{ $index }}')" required>
                            <option value="">-- Pilih --</option>
                            <option value="izin"  {{ old("absensis.$index.keterangan", $absen->keterangan) == 'izin' ? 'selected' : '' }}>Izin</option>
                            <option value="sakit" {{ old("absensis.$index.keterangan", $absen->keterangan) == 'sakit' ? 'selected' : '' }}>Sakit</option>
                            <option value="alfa"  {{ old("absensis.$index.keterangan", $absen->keterangan) == 'alfa' ? 'selected' : '' }}>Alfa</option>
                        </select>
                    </td>
                    <td class="border px-3 py-1 text-center">
                        @php
                            $alasanValue = old("absensis.$index.alasan", $absen->alasan);
                            $alasanTrimLower = strtolower(trim((string) $alasanValue));
                            $belumAlasanChecked = ($alasanTrimLower === '' || $alasanTrimLower === 'belum ada alasan');
                            $showAlasan = old("absensis.$index.keterangan", $absen->keterangan) === 'izin';
                        @endphp

<textarea name="absensis[{{ $index }}][alasan]"
id="alasan-{{ $index }}"
class="border rounded px-2 py-1 w-full"
style="{{ $showAlasan ? '' : 'display: none;' }}"
{{ $belumAlasanChecked ? 'disabled' : '' }}>{{ $alasanValue }}</textarea>

@if ($showAlasan)
<div class="mt-1 text-left" id="checkbox-container-{{ $index }}">
<label class="inline-flex items-center text-sm cursor-pointer select-none">
<input type="checkbox"
     onchange="toggleBelumAlasan(this, '{{ $index }}')"
     {{ $belumAlasanChecked ? 'checked' : '' }}
     class="form-checkbox">
<span class="ml-2">Belum Ada Alasan</span>
</label>
</div>
@endif


                    </td>
                    <td class="border px-3 py-1 text-center">
                        <button type="button"
                                onclick="submitDelete('{{ route('kelas.absensi.destroyByGuru', $guru->id) }}', '{{ \Carbon\Carbon::parse($absen->tanggal)->format('Y-m-d') }}')"
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                            Hapus
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>

            <tbody id="absensi-new-body"></tbody>
        </table>

        <div class="mt-4">
            <button type="button" onclick="addRow()" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded shadow">
                + Tambah Baris
            </button>
        </div>

        <div class="mt-6 text-right">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded shadow">
                Simpan Semua Perubahan
            </button>
        </div>
    </form>
</div>
</div>

<form id="hidden-delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
    <input type="hidden" name="tanggal" id="delete-tanggal">
</form>

<script>
    let newRowIndex = 0;

    function toggleAlasan(selectElement, index) {
    const alasanField = document.getElementById('alasan-' + index);
    let checkboxContainer = document.getElementById('checkbox-container-' + index);

    if (!alasanField) return;

    if (selectElement.value === 'izin') {
        alasanField.style.display = 'block';

        // Kalau checkbox-container belum ada → buat baru
        if (!checkboxContainer) {
            const container = document.createElement('div');
            container.className = "mt-1 text-left";
            container.id = "checkbox-container-" + index;
            container.innerHTML = `
                <label class="inline-flex items-center text-sm cursor-pointer select-none">
                    <input type="checkbox" onchange="toggleBelumAlasan(this, '${index}')" class="form-checkbox" checked>
                    <span class="ml-2">Belum Ada Alasan</span>
                </label>
            `;
            alasanField.insertAdjacentElement('afterend', container);
            checkboxContainer = container;
        }

        checkboxContainer.style.display = 'block';

        // Default centang "Belum Ada Alasan"
        const checkboxBelumAlasan = checkboxContainer.querySelector('input[type="checkbox"]');
        checkboxBelumAlasan.checked = true;
        alasanField.value = 'Belum Ada Alasan';
        alasanField.disabled = true;
    } else {
        alasanField.style.display = 'none';
        alasanField.value = '';
        alasanField.disabled = true;
        if (checkboxContainer) checkboxContainer.style.display = 'none';
    }
}


    function addRow() {
        const tbody = document.getElementById('absensi-new-body');
        const index = `new${newRowIndex++}`;

        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="border px-3 py-1 text-center">
                <input type="date" name="absensis[${index}][tanggal]"
                       class="w-full border rounded px-2 py-1"
                       required>
            </td>
            <td class="border px-3 py-1 text-center">
                <select name="absensis[${index}][keterangan]"
                        class="border rounded px-2 py-1 w-full"
                        onchange="toggleAlasan(this, '${index}')"
                        required>
                    <option value="">-- Pilih --</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                    <option value="alfa">Alfa</option>
                </select>
            </td>
            <td class="border px-3 py-1 text-center">
                <textarea name="absensis[${index}][alasan]"
                          id="alasan-${index}"
                          class="border rounded px-2 py-1 w-full"
                          style="display: none;"
                          disabled></textarea>
                <div class="mt-1 text-left" id="checkbox-container-${index}" style="display: none;">
                    <label class="inline-flex items-center text-sm cursor-pointer select-none">
                        <input type="checkbox"
                               onchange="toggleBelumAlasan(this, '${index}')"
                               class="form-checkbox">
                        <span class="ml-2">Belum Ada Alasan</span>
                    </label>
                </div>
            </td>
            <td class="border px-3 py-1 text-center">
                <button type="button"
                        onclick="removeRow(this)"
                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                    Hapus
                </button>
            </td>
        `;
        tbody.appendChild(row);
    }

    function removeRow(button) {
        const row = button.closest('tr');
        row.remove();
    }

    function submitDelete(actionUrl, tanggal) {
        if (confirm('Yakin ingin menghapus absensi pada tanggal ' + tanggal + '?')) {
            const form = document.getElementById('hidden-delete-form');
            document.getElementById('delete-tanggal').value = tanggal;
            form.action = actionUrl;
            form.submit();
        }
    }

    function validateForm() {
        const tanggalMap = new Map();
        const rows = document.querySelectorAll('#absensi-body tr, #absensi-new-body tr');

        for (const row of rows) {
            const tanggalInput = row.querySelector('input[type="date"]');
            const select = row.querySelector('select[name*="[keterangan]"]');
            const alasan = row.querySelector('textarea[name*="[alasan]"]');

            if (!tanggalInput || !tanggalInput.value) {
                alert('Tanggal wajib diisi.');
                tanggalInput.focus();
                return false;
            }

            const tanggalValue = tanggalInput.value;

            if (tanggalMap.has(tanggalValue)) {
                alert('Tanggal ' + tanggalValue + ' diinput lebih dari sekali.');
                tanggalInput.focus();
                return false;
            }

            tanggalMap.set(tanggalValue, true);

            if (select && select.value === 'izin') {
                let nameAttr = alasan.getAttribute('name');
                let matches = nameAttr.match(/absensis\[(.+?)\]\[alasan\]/);
                let index = matches ? matches[1] : null;

                let checkboxSelector = `#checkbox-container-${index} input[type="checkbox"]`;
                const checkboxBelumAlasan = document.querySelector(checkboxSelector);
                const belumAdaAlasan = checkboxBelumAlasan && checkboxBelumAlasan.checked;

                if (!belumAdaAlasan) {
                    if (!alasan || alasan.value.trim() === '') {
                        alert('Alasan harus diisi jika keterangan adalah Izin, kecuali "Belum Ada Alasan" dicentang.');
                        alasan.focus();
                        return false;
                    }
                }
            }
        }

        return true;
    }

    function toggleBelumAlasan(checkbox, index) {
        const alasanField = document.getElementById('alasan-' + index);
        if (!alasanField) return;

        if (checkbox.checked) {
            alasanField.value = 'Belum Ada Alasan';
            alasanField.disabled = true;
            alasanField.style.display = 'block';
        } else {
            alasanField.disabled = false;
            alasanField.value = '';

            const keteranganSelect = document.querySelector(`select[name="absensis[${index}][keterangan]"]`);
            if (keteranganSelect && keteranganSelect.value === 'izin') {
                alasanField.style.display = 'block';
            } else {
                alasanField.style.display = 'none';
            }
        }
    }

    // Init toggle checkbox dan textarea untuk baris existing saat load
    function initToggleForExistingRows() {
        const rows = document.querySelectorAll('#absensi-body tr');

        rows.forEach(row => {
            const selectElement = row.querySelector('select[name*="[keterangan]"]');
            const indexMatch = selectElement.name.match(/absensis\[(.+?)\]\[keterangan\]/);
            const index = indexMatch ? indexMatch[1] : null;

            const alasanField = document.getElementById('alasan-' + index);
            const checkboxContainer = document.getElementById('checkbox-container-' + index);
            const checkboxBelumAlasan = checkboxContainer ? checkboxContainer.querySelector('input[type="checkbox"]') : null;

            if (selectElement.value === 'izin') {
                if (checkboxContainer) checkboxContainer.style.display = 'block';
                if (alasanField) alasanField.style.display = 'block';

                if (alasanField) {
                    const alasanVal = alasanField.value.trim().toLowerCase();
                    if (alasanVal === '' || alasanVal === 'belum ada alasan') {
                        if (checkboxBelumAlasan) checkboxBelumAlasan.checked = true;
                        alasanField.value = 'Belum Ada Alasan';
                        alasanField.disabled = true;
                    } else {
                        if (checkboxBelumAlasan) checkboxBelumAlasan.checked = false;
                        alasanField.disabled = false;
                    }
                }
            } else {
                if (checkboxContainer) checkboxContainer.style.display = 'none';
                if (alasanField) {
                    alasanField.style.display = 'none';
                    alasanField.disabled = true;
                    alasanField.value = '';
                }
                if (checkboxBelumAlasan) checkboxBelumAlasan.checked = false;
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initToggleForExistingRows();
    });



    document.addEventListener('DOMContentLoaded', function() {
    const btnKirim = document.getElementById('btn-kirim-wa');
    if (!btnKirim) return;

    btnKirim.addEventListener('click', function() {
        const tanggalSelect = document.getElementById('tanggal-kirim');
        const tanggal = tanggalSelect ? tanggalSelect.value : null;

        if (!tanggal) {
            alert('Pilih tanggal terlebih dahulu!');
            return;
        }

        // URL untuk route kirim WA (ubah sesuai route kamu)
        const url = "{{ route('kelas.absensi.kirimWA', $guru->id) }}";

        // Persiapkan form data
        const formData = new FormData();
        formData.append('tanggal', tanggal);
        formData.append('_token', '{{ csrf_token() }}');

        fetch(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert(data.error);
                return;
            }
            if (data.wa_link) {
                window.open(data.wa_link, '_blank');
            }
        })
        .catch(() => {
            alert('Gagal membuat link WhatsApp.');
        });
    });
});


</script>
@endsection
