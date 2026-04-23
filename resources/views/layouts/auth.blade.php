@extends('layouts.app')
@section('content')
<div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner" style="max-width: 450px; margin: auto;">
            {{ $slot }}
        </div>
    </div>
</div>
@endsection
