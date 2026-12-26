@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <h2>ورود مدیر سایت</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <div class="mb-3">
                <label for="phone">شماره موبایل</label>
                <input
                    type="text"
                    name="phone"
                    id="phone"
                    value="{{ old('phone') }}"
                    class="form-control"
                    dir="ltr"
                    required
                    autofocus
                >
            </div>

            <div class="mb-3">
                <label for="password">رمز عبور</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">
                ورود به پنل مدیریت
            </button>
        </form>
    </div>
@endsection
