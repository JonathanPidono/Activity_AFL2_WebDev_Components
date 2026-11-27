<x-layout title="About - R.A. Kartini">
    <section class="p-8">
        @foreach ($isi as $item)
            <x-card :title="$item['File']">{{ $item['Fungsi'] }}</x-card>
        @endforeach
    </section>

    <section class="p-8">
        @foreach ($teknologi as $item)
            <x-card :title="$item['Teknologi']">{{ $item['Fungsi'] }}</x-card>
        @endforeach
    </section>

    <section class="p-8">
        @foreach ($anggota as $item)
            <x-card :title="$item['Nama']">{{ $item['Nim'] }}</x-card>
        @endforeach
    </section>
</x-layout>
