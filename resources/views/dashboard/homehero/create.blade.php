@extends('dashboard.layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-sm-12 col-lg-6">

        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <div class="header-title">
                    <h4 class="card-title">Basic Form</h4>
                </div>
            </div>

            <div class="card-body">
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>

                <form>
                    <div class="form-group">
                        <label class="form-label" for="email">Email address:</label>
                        <input type="email" class="form-control" id="email1">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="pwd">Password:</label>
                        <input type="password" class="form-control" id="pwd">
                    </div>

                    <div class="checkbox mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="flexCheckDefault3">
                            <label class="form-check-label" for="flexCheckDefault3">
                                Remember me
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                    <button type="button" class="btn btn-danger">Cancel</button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection