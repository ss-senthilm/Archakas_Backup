@extends('app.layout')
@section('css')

@endsection

@section('content')
<section id="admin" class="common section" style="font-size: 0.9em">
    <div class="container">
        <div class="row gy-4 mt-1">
            <div class="col-md-6 offset-md-3">
                <h4>Bulk Onboarding</h4>
            </div>
        </div>
        <div class="row gy-4 mt-1">
            <div class="col-md-6 offset-md-3">
                <div class="card shadow p-3 mb-5 bg-body rounded">
                    <div class="card-body">
                @if (auth()->check() && auth()->user()->is_admin == 1)
                    @session('success')
                        <div class="alert alert-success" role="alert"> 
                            {{ $value }}
                        </div>
                    @endsession
        
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Whoops!</strong> There were some problems with your input.<br><br>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('admin_bulk_onboarding_import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="file">Select Excel File:</label>
                            <input type="file" class="form-control" name="file" id="file" required>
                        </div>
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <input type="reset" name="reset" value="Reset" class="btn btn-warning reset-btn">
                            <input type="submit" name="submit" value="Import" class="btn btn-primary submit-btn">
                        </div>
                    </form>
                @else
                <div class="alert alert-danger" role="alert">
                    <h4 class="alert-heading">Access Denied</h4>
                    <p>Only Admins can access this page.</p>
                </div>
                @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('js')

@endsection
