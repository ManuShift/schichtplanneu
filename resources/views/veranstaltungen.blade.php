<x-layout>

    <h1> Veranstaltungen </h1>

    <?php


    $showlist=true;
    $showShift=true;


    ?>
    @if($showlist==true)

        @foreach($veranstaltungen as $veranstaltung)

            <div class="bg-white rounded p-4 mb-4 shadow">
                <h2 class="text-xl font-bold">{{ $veranstaltung->name }}</h2>
                <p class="text-gray-500">{{ $veranstaltung->datum }}</p>
                <p>{{ $veranstaltung->beschreibung }}</p>
                {{--<a href="/anmelden/{{ $veranstaltung->id }}" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-900">
                    Jetzt eintragen
                </a>--}}
                <a href="{{$veranstaltung->name}}" class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-900">
                    Jetzt eintragen
                </a>s
            </div>

        @endforeach

    @endif


    @if($showShift==true)


    @endif

</x-layout>
