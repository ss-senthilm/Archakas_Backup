@extends('app.layout')
@section('content')
<section id="login" class="login section mt-4">
    <div class="container mt-4">
        <div class="row pt-4 mt-4">
            <div class="col-md-6 offset-md-3">
                
            <h1>Register</h1>  

            @if ($errors->any())  
                <div class="alert alert-danger">  
                    <ul>  
                        @foreach ($errors->all() as $error)  
                            <li>{{ $error }}</li>  
                        @endforeach  
                    </ul>  
                </div>  
            @endif  

            <form action="{{ route('register') }}" method="POST">  
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                </div>  

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                </div>  
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>  

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                </div>  

                <button type="submit" class="btn btn-primary">Register</button>
            </form>  

            <p>Already have an account? <a href="{{ route('login') }}">Login here</a></p>
            </div>
        </div>
    </div>
</section>
@endsection