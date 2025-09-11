

<!-- BEGIN: Vendor JS-->
<script src="{{asset('')}}admin/vendors/js/vendors.min.js"></script>
<!-- BEGIN Vendor JS-->

<!-- BEGIN: Page Vendor JS-->
{{--<script src="{{asset('')}}admin/vendors/js/charts/apexcharts.min.js"></script>--}}
<script src="{{asset('')}}admin/vendors/js/extensions/toastr.min.js"></script>
<!-- END: Page Vendor JS-->

<!-- BEGIN: Theme JS-->
<script src="{{asset('')}}admin/js/core/app-menu.js"></script>
<script src="{{asset('')}}admin/js/core/app.js"></script>
<script src="{{asset('')}}admin/vendors/js/extensions/sweetalert2.all.min.js"></script>

<!-- END: Theme JS-->

<!-- BEGIN: Page JS-->
{{--<script src="{{asset('')}}admin/js/scripts/pages/dashboard-ecommerce.js"></script>--}}
<!-- END: Page JS-->

<script>
    $(window).on('load', function() {
        if (feather) {
            feather.replace({
                width: 14,
                height: 14
            });
        }
    })
</script>

<script src="https://js.pusher.com/7.2/pusher.min.js"></script>
  <script>

    // Enable pusher logging - don't include this in production
    // Pusher.logToConsole = true;

    var pusher = new Pusher('3a6ddba46afbe94b0a1b', {
      cluster: 'us2'
    });

    var channel = pusher.subscribe('create_order');
    channel.bind('Modules\\Order\\Events\\createOrder', function(data) {
        var order_id = JSON.stringify(data.order_id);
        document.getElementById('new_notification_count').innerHTML = parseInt(document.getElementById("new_notification_count").innerText) +1;

        var token = $("meta[name='csrf-token']").attr("content");
        Swal.fire({
            title: 'طلب جديد',
            text: "تم انشاء طلب جديد رقم " + order_id,
            icon: 'success',
            showCancelButton: true,
            confirmButtonText: 'الذهاب الي الطلب',
            customClass: {
                confirmButton: 'btn btn-primary',
                cancelButton: 'btn btn-outline-danger ms-1'
            },
            buttonsStyling: false
        }).then(function (result) {
            if (result.value) {
            window.location.href = window.location.origin+"/admin/orders/"+order_id;          
            }
        });
    });
  </script>

@yield('js')
