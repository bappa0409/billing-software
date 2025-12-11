("use strict");
$(document).on("click", ".delete-confirm", function () {
    let url = $(this).data("route");
    let csrf = $(this).data("csrf");

    Swal.fire({
        title: "Are you sure?",
        text: "You want to Delete Data",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Delete it!",
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: "POST",
                dataType: "json",
                url: url,
                data: {
                    _token: csrf,
                    _method: "DELETE",
                },
                success: function (data) {
                    location.reload();
                },
            });
            Swal.fire("Deleted!", "Your file has been deleted.", "success");
        }
    });
});

$(document).ready(function () {
    var storedLength = sessionStorage.getItem('dt_length') || 20;
    var table = $('#dataTable').DataTable({
        responsive: true,
        pageLength: parseInt(storedLength),
        lengthMenu: [10, 20, 50, 100]
    });
    table.on('length.dt', function (e, settings, len) {
        sessionStorage.setItem('dt_length', len);
    });
});
$(document).ready(function() {
    $('.basic-select2').select2({
        width: '100%',
    });
});

$(document).ready(function() {
    var start = moment();
    var end = moment();

    function cb(start, end) {
        $('.date-range').val(start.format('MM/DD/YYYY') + ' - ' + end.format('MM/DD/YYYY'));
    }

    $('.date-range').daterangepicker({
        startDate: start,
        endDate: end,
        ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
    }, cb);

    cb(start, end);
});

$(document).ready(function() {
    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    $('.needs-validation').each(function() {
        var form = this;
        $(form).on('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            $(form).addClass('was-validated');
        });
    });
});

$("#basic-image").change(function() {
    var input = this;

    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#image-preview').css('background-image', 'url(' + e.target.result + ')');
            $('#image-preview').hide();
            $('#image-preview').fadeIn(650);
        }
        reader.readAsDataURL(input.files[0]);
    }
});