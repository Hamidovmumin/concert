<ul>
    <li>
        <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
    </li>
    <li>
        <a href="{{ route('admin.concerts.create') }}"> Konsert</a>
    </li>
    <li>
        <p>🎵 Konsertlər</p>
    </li>
    <hr
    @if($sidebarConcerts->isEmpty())
        <li style="opacity:0.6;">Konsert yoxdur</li>
    @else
        <ul>
        @foreach($sidebarConcerts as $concert)
            <li>
                <a href="{{ route('admin.concerts.zones', $concert->id) }}">
                    🎤 {{ $concert->title }}
                </a>
            </li>
        @endforeach
        </ul>
    @endif
</ul>
