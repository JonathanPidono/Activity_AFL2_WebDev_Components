<x-layout title="Blog - R.A. Kartini">
    <section class="p-8">
        @foreach ($artikel as $note)
            <x-card :title="$note['judul']" :subtitle="$note['tanggal']">
                {{ $note['ringkasan'] }}
            </x-card>
        @endforeach
    </section>
</x-layout>
