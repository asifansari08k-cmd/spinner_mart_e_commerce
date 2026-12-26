@extends('auth.layouts.app')

@section('title', 'Login')

@section('content')
<div class="wpo-login-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <form class="wpo-accountWrapper" action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="wpo-accountInfo">
                        <div class="wpo-accountInfoHeader">
                            <a href="{{ route('home') }}"><img src="{{ asset('frontend/assets/images/logo-2.svg') }}" alt=""></a>
                            <a class="wpo-accountBtn" href="{{ route('register') }}">
                                <span class="">Create Account</span>
                            </a>
                        </div>
                        <div class="image">
                            <img src="{{ asset('frontend/assets/images/login.svg') }}" alt="">
                        </div>
                        <div class="back-home">
                            <a class="wpo-accountBtn" href="{{ route('home') }}">
                                <span class="">Back To Home</span>
                            </a>
                        </div>
                    </div>
                    <div class="wpo-accountForm form-style">
                        <div class="fromTitle">
                            <h2>Login</h2>
                            <p>Sign in to your Ashrittoys account</p>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-12">
                                <label for="phone">Mobile / WhatsApp Number</label>
                                <input type="tel" id="phone" name="phone" placeholder="Enter 10-digit mobile number" value="{{ old('phone') }}" required>
                                @error('phone') <small class="text-danger mb-md-3 mb-2 d-block">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-lg-12 col-md-12 col-12">
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input class="pwd6" id="password" type="password" placeholder="Enter Your Password" value="{{ old('password') }}" name="password">
                                    <span class="input-group-btn">
                                        <button class="btn btn-default reveal6" type="button"><i class="ti-eye"></i></button>
                                    </span>
                                </div>
                                @error('password') <small class="text-danger mb-md-3 mb-2 d-block">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-lg-12 col-md-12 col-12">
                                <div class="check-box-wrap position-relative d-flex justify-content-between align-items-center flex-wrap">
                                    <div class="form-check">
                                        <input id="remember" class="form-check-input" type="checkbox" name="remember">
                                        <label class="form-check-label" for="remember">Remember me</label>
                                    </div>

                                    <div class="forget-btn">
                                        <a href="forgot.html">Forgot Password?</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-12">
                                <button type="submit" class="wpo-accountBtn">Login</button>
                            </div>
                        </div>
                        <p class="subText">Don't have an account? <a href="{{ route('register') }}">Create free
                                account</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<style>
    @media (max-width: 767px) {
        .wpo-accountInfo .image {
            max-height: 135px;
            overflow: hidden;
            margin: 8px auto;
        }

        .wpo-accountInfo .image img {
            max-height: 135px;
            width: auto;
            max-width: 100%;
            object-fit: contain;
        }

        .wpo-accountInfo .back-home {
            display: none;
        }
    }
</style>
@endpush
