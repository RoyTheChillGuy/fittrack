<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>FitTrack</title>

  <link rel="stylesheet" href="{{asset('assets/vendors/css/vendor.bundle.base.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendors/mdi/css/materialdesignicons.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendors/jvectormap/jquery-jvectormap.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendors/flag-icon-css/css/flag-icon.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendors/owl-carousel-2/owl.carousel.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/vendors/owl-carousel-2/owl.theme.default.min.css')}}">
  <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
  <link rel="shortcut icon" href="{{asset('assets/favicon.ico')}}"/>
  

  @livewireStyles
</head>


<body>
  <div class="container-scroller">
      @include('partials.sidebar')
      
      <div class="container-fluid page-body-wrapper">
          @include('partials.navbar')
          
          <div class="main-panel">
              <div class="content-wrapper">
                  {{ $slot }}
              </div>
              
              @include('partials.footer')
          </div>
      </div>
  </div>

  <script src="{{asset('assets/vendors/js/vendor.bundle.base.js')}}"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  @livewireScripts
  
  <script src="{{asset('assets/vendors/chart.js/Chart.min.js')}}"></script>
  <script src="{{asset('assets/vendors/progressbar.js/progressbar.min.js')}}"></script>
  <script src="{{asset('assets/vendors/jvectormap/jquery-jvectormap.min.js')}}"></script>
  <script src="{{asset('assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js')}}"></script>
  <script src="{{asset('assets/vendors/owl-carousel-2/owl.carousel.min.js')}}"></script>
  <script src="{{asset('assets/js/off-canvas.js')}}"></script>
  <script src="{{asset('assets/js/hoverable-collapse.js')}}"></script>
  <script src="{{asset('assets/js/misc.js')}}"></script>
  <script src="{{asset('assets/js/settings.js')}}"></script>
  <script src="{{asset('assets/js/todolist.js')}}"></script>
  <script src="{{asset('assets/js/dashboard.js')}}"></script>
  
  @stack('scripts')
  <script>
document.addEventListener("DOMContentLoaded", () => {

    //
    //  GLOBAL SWEETALERT EVENT LISTENERS
    //

    // Success alert
    window.addEventListener("swal:success", event => {
        Swal.fire({
            icon: "success",
            title: event.detail.title || "Success",
            text: event.detail.text || "",
            confirmButtonText: "OK",
        });
    });

    // Error alert
    window.addEventListener("swal:error", event => {
        Swal.fire({
            icon: "error",
            title: event.detail.title || "Error",
            text: event.detail.text || "",
            confirmButtonText: "OK",
        });
    });

    // Warning alert
    window.addEventListener("swal:warning", event => {
        Swal.fire({
            icon: "warning",
            title: event.detail.title || "Warning",
            text: event.detail.text || "",
            confirmButtonText: "OK",
        });
    });

    //
    //  GLOBAL CONFIRM DIALOG (untuk delete / aksi bahaya lainnya)
    //
    window.addEventListener("swal:confirm", event => {
        Swal.fire({
            icon: "warning",
            title: event.detail.title || "Are you sure?",
            text: event.detail.text || "This action cannot be undone!",
            showCancelButton: true,
            confirmButtonColor: "#6366F1",
            cancelButtonColor: "#6B7280",
            confirmButtonText: event.detail.confirm || "Yes",
            cancelButtonText: event.detail.cancel || "Cancel",
        }).then((result) => {
            if (result.isConfirmed) {
                // Jalankan callback Livewire
                Livewire.dispatch(event.detail.callback, { id: event.detail.id });
            }
        });
    });

});
</script>


</body>

</html>