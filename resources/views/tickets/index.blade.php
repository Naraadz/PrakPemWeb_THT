<x-app-layout>
<div class="max-w-4xl mx-auto mt-8">
    <h2 class="text-xl font-bold mb-4">Daftar Laporan Saya</h2>

    @foreach($tickets as $ticket)
        <div class="border p-4 mb-3">
            <h3 class="font-bold">{{ $ticket->title }}</h3>
            <p>{{ $ticket->description }}</p>
            <p>Status: {{ $ticket->status }}</p>
        </div>
    @endforeach
</div>
</x-app-layout>
