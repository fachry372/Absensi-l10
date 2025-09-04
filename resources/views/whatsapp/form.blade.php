@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto p-4 bg-white rounded shadow">

    <h1 class="text-xl font-bold mb-4">Kirim Pesan WhatsApp</h1>

    <form action="{{ route('whatsapp.send') }}" method="POST">
        @csrf

        <label for="guru_id" class="block font-semibold mb-1">Pilih Guru</label>
        <select name="guru_id" id="guru_id" class="w-full border rounded p-2 mb-4" required>
            <option value="">-- Pilih Guru --</option>
            @foreach($gurus as $guru)
                <option value="{{ $guru->id }}">{{ $guru->nama }} - {{ $guru->no_hp }}</option>
            @endforeach
        </select>

        <label for="template" class="block font-semibold mb-1">Pilih Template Pesan</label>
        <select id="template" class="w-full border rounded p-2 mb-4" onchange="fillMessage()" >
            <option value="">-- Pilih Template --</option>
            @foreach($templates as $key => $text)
                <option value="{{ $text }}">{{ ucfirst($key) }}</option>
            @endforeach
        </select>

        <label for="message" class="block font-semibold mb-1">Pesan</label>
        <textarea name="message" id="message" class="w-full border rounded p-2 mb-4" rows="4" required></textarea>

        <button type="submit" class="bg-green-600 text-white py-2 px-4 rounded hover:bg-green-700">
            Kirim via WhatsApp
        </button>
    </form>
</div>

<script>
    function fillMessage() {
        const templateSelect = document.getElementById('template');
        const messageTextarea = document.getElementById('message');
        messageTextarea.value = templateSelect.value;
    }
</script>
@endsection
