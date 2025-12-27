<!DOCTYPE html>
<html lang="en">

@include('frontend.partials.head')

<body>

    <!-- Header Start -->
    @include('frontend.partials.header')
    <!-- Header End -->

    <!-- Navbar Start -->
    @include('frontend.partials.navbar')
    <!-- Navbar End -->


    @yield('content')

    <!-- Newsletter Start -->
    @include('frontend.partials.newsletter')
    <!-- Newsletter End -->

    <!-- Footer Start -->
    @include('frontend.partials.footer')
    <!-- Footer End -->


    @include('frontend.partials.scripts')
</body>

</html>