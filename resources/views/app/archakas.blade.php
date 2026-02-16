@extends('app.layout')
@section('css')
@endsection
@section('content')
<section id="service-provider-registration" class="section">
    <div class="container">
        <div class="row gy-4 mt-4">
            <div class="col-sm-6 offset-sm-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h6>Search Archakas</h6>
                        <form method="GET" action="{{ route('list-archakas') }}" id="search-archakas-form">
                        @csrf
                        <div class="input-group mb-3">
                            <input type="number" name="postal_code" id="postal_code" class="form-control" placeholder="Search Archakas based on Pin/Postal Code" minlength="6" maxlength="6" pattern="\d{6}" value="{{ app('request')->input('postal_code') }}" required>
                            {{-- <button type="submit" class="btn btn-primary" onclick="fetchArchakas();">Search</button> --}}
                            <button type="submit" class="btn btn-primary">Search</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row gy-4 mt-2" id="archaka_panel">
            @if (isset($cstm_message))
            <div class="col-sm-6 offset-sm-3">
                <div class="card">
                    <div class="card-body text-center">
                        <h6>{{$cstm_message}}</h6>
                    </div>
                </div>
            </div>
            @else
                @if (isset($serviceproviders))
                @foreach ($serviceproviders as $sp)
                <div class="col-sm-3">
                    <div class="card small">
                        <div class="bg-dark">
                            <img class="mx-auto d-block" src="/serviceproviders/{{$sp->id}}/image" alt="Card image" style="height:250px;">
                        </div>
                        <div class="card-body mt-1 mb-0 pt-1 pb-0">
                            <h4 class="text-center">{{$sp->provider_type}}</h4>
                            <div class="fw-bold">
                                <span class="text-secondary">Name:</span> {{$sp->name_as_per_institution}}</br>
                                {{-- <span class="text-secondary">Mobile:</span> {{$sp->mobile_number}}</br>
                                <span class="text-secondary">Age:</span> {{\Carbon\Carbon::parse($sp->birth_date)->age }} Years</br> --}}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                {!! $serviceproviders->withQueryString()->links('pagination::bootstrap-5') !!}
                @endif
            @endif
        </div>
    </div>
</section>
@endsection
@section('js')
<script>
</script>
@endsection
