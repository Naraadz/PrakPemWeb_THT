<x-app-layout>
<div class="max-w-5xl mx-auto mt-8">
    <h2 class="text-xl font-bold mb-4">Semua Laporan (Admin)</h2>

    @foreach($tickets as $ticket)
        <div class="border p-4 mb-3">
            <h3 class="font-bold">{{ $ticket->title }}</h3>
            <p>{{ $ticket->description }}</p>

            <p>Status:
                @if($ticket->status == 'Pending')
                    <span class="bg-red-500 text-white px-2">Pending</span>
                @elseif($ticket->status == 'In Progress')
                    <span class="bg-yellow-500 text-white px-2">In Progress</span>
                @else
                    <span class="bg-green-500 text-white px-2">Resolved</span>
                @endif
            </p>

            <form action="{{ route('tickets.updateStatus', $ticket->id) }}" method="POST">
                @csrf
                <select name="status">
                    <option value="Pending">Pending</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Resolved">Resolved</option>
                </select>
                <button class="bg-blue-500 text-white px-2 py-1">Update</button>
            </form>
        </div>
    @endforeach
</div>
</x-app-layout>
