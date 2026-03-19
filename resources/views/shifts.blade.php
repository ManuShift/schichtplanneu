<x-layout>
    <h1><b>Schichten für {{$shift->name}}</b> am {{ date('d.m.Y', strtotime($shift->datum)) }}</h1>

    <div class="" >
        {{$shift->beschreibung}}
    </div>

    Schichten
    <table>
        <thead>
            <th>1</th>
            <th>2</th>
            <th>3</th>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>2</td>
                <td>3</td>
            </tr>
        </tbody>
    </table>

</x-layout>
