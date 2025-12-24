@extends('frontend.layouts')
@section('content')
    <section class="mb-5 banner-area about-banner">
        <div class="container">
            <div class="row justify-content-center">
                <div class="mb-4 text-center col-xl-9 col-lg-12 col-md-12">
                    <div class="breadcrum-two ">
                        <ul>
                            <li>
                                <a href="{{ route('home') }}">Home</a>
                            </li>
                            <li>
                                <i class="fa fa-chevron-right"></i>
                            </li>
                            <li>
                               Terms and Conditions
                            </li>
                        </ul>
                    </div>
                    <h1 class="banner-title">
                        Terms and Conditions</h1>
                </div>
            </div>

        </div>
    </section>
    <section class="lead-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="mb-2 col-md-12">
                    {!! $terms->text !!}
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')

@endpush
