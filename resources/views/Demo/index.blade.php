@extends('main')

@section('title')
Hello DemoController
@endsection

@section('content')

{{ Aire::open()->route('demo')->post() }}

<div class="flex flex-col md:flex-row">

  {{ Aire::input('company_name', 'Company name')
    ->id('company_name')
    ->autoComplete('off')
    ->groupClass('flex-1 mr-2')
    ->defaultValue('Fnac de valence') }}

  {{-- Aire::input('family_name', 'Last/Family Name')
    ->id('family_name')
    ->autoComplete('off')
    ->groupClass('flex-1') --}}

</div>

{{-- Aire::email('email', 'Email Address') --}}

{{ Aire::submit('search') }}

{{ Aire::close() }}

@isset()
<div class="response">
    {!! $data['response'] !!}
</div>
@endisset

@endsection
