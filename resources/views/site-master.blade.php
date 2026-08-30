<!DOCTYPE html>
<html lang="en">

@include('common.site.head')

<body>
    <div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Navbar Start -->
        @include('common.site.navbar')
        <!-- Navbar End -->


        @yield("content")
        

        <!-- Footer Start -->
         @include('common.site.footer')
        <!-- Footer End -->


        
    </div>

    @include('common.site.script')
</body>

</html>