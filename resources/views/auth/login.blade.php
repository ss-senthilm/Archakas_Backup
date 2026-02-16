@extends('app.layout')
@section('content')
<section id="login" class="login section">
    <div class="container">
        <div class="row pt-4 mt-4">
            <div class="col-lg-6 col-md-6 col-sm-6 text-center mt-4">
                <p class="mt-4">Don't have an account? <a href="{{ route('registration_page') }}">Register here</a></p>
                <ul>
                    <a class="btn btn-primary btn-registration flex-md-shrink-0 w-50 mb-3" href="{{ route('registration_page') }}">Sign up</a>
                    {{-- <a class="btn btn-info btn-registration flex-md-shrink-0 w-50 mb-3" href="{{ route('registration_page') }}">Sivachariyar Onboarding</a> --}}
                    {{-- <a class="btn btn-warning btn-registration flex-md-shrink-0 w-50 mb-3" href="{{ route('registration_page') }}">Ayyangar Onboarding</a> --}}
                </ul>
                <p>To onboard as service provider, please register and onboard using the link in the top right corner</p>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6">
                <h1>Login</h1>

                @if (isset($errors) && $errors->any())  
    <div class="alert alert-danger">  
        <ul>  
            @foreach ($errors->all() as $error)  
                <li>{{ $error }}</li>  
            @endforeach  
        </ul>  
    </div>  
@endif

 

                @if (isset($message))  
                    <div class="alert alert-danger">  
                        <ul>  
                            <li>{{ $message }}</li>  
                        </ul>  
                    </div>  
                @endif  

                <form action="{{ route('login') }}" method="POST">  
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" aria-describedby="emailHelp" required>
                        <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
                    </div>  

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Login</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection