@extends($activeTemplate . 'layouts.frontend')
@section('content')
    @include($activeTemplate . 'sections.banner')
    @if ($sections->secs != null)
   {{-- {{ $sections}}  --}}
        {{-- @foreach (json_decode($sections->secs) as $sec)
            @include($activeTemplate . 'sections.' . $sec)
        @endforeach --}}
    @endif
@endsection
