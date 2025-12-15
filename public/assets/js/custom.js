$(document).ready(function () {

  $(document).on('click', '.close-button', function (e) {
    e.preventDefault();

    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });

    var notificationId = $(this).closest('.media-body').find('.prod_id').val();

    $.ajax({
      method: "POST",
      url: "/update/notif",
      data: {
        'prod_id': notificationId,
      },
      success: function(response){
        // console.log(response);
        $( "#here" ).load(location.href + " #here" );
      }
    });
  });

  window.addEventListener('close-modal', event => {
    $('#modal-xl').modal('hide');
  });

  setInterval(() => {
    // window.location.reload();
    $( "#here" ).load(window.location.href + " #here" );
  }, 10000);


   
});