@extends('layouts.app')

@section('title')
    Dashboard
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Dashboard</h5>
                </div>
                <div class="ibox-content">
                    <h3>Welcome, {{ Auth::user()?->name }}!</h3>
                    <p>Mobile Shop admin panel is ready. Use the sidebar or quick links below to manage configuration.</p>
                    <a href="{{ route('category.index') }}" class="btn btn-primary btn-sm">
                        <i class="fa fa-list"></i> Manage Categories
                    </a>
                    <a href="{{ route('city.index') }}" class="btn btn-info btn-sm">
                        <i class="fa fa-map-marker"></i> Manage Cities
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
