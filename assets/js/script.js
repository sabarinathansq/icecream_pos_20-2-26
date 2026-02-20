//Password
$('.eyess').click(function () {
  if ($(this).parent().find('.form-control').attr("type") == 'password') {
    $(this).parent().find('.form-control').attr("type", "text");
    $(this).removeClass('fa-eye').addClass('fa-eye-slash');
  } else {
    $(this).parent().find('.form-control').attr("type", "password");
    $(this).addClass('fa-eye').removeClass('fa-eye-slash');
  }
});
//Image Upload
function readURL(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function (e) {
      $('.profile_dp #imagePreview').css('background-image', 'url(' + e.target.result + ')');
      $('.profile_dp #imagePreview').hide();
      $('.profile_dp #imagePreview').fadeIn(650);
      $('.profile_dp .profile_image label').css("opacity", "0");
    }
    reader.readAsDataURL(input.files[0]);
  }
}
$(".profile_dp #imageUpload").change(function () {
  readURL(this);
});
//logo 

$(".profile_dp #logo_image").change(function () {
  readURLImg(this);
});
function readURLImg(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function (e) {
      $('.profile_dp #logo_show').css('background-image', 'url(' + e.target.result + ')');
    }
    reader.readAsDataURL(input.files[0]);
  }
}
//Sign
$(".profile_dp #sign_image").change(function () {
  readURLImgSign(this);
});
function readURLImgSign(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function (e) {
      $('.profile_dp #sign_show').css('background-image', 'url(' + e.target.result + ')');
    }
    reader.readAsDataURL(input.files[0]);
  }
}
//product
$(".product_page #image").change(function () {
  readURLImgProduct(this);
});
function readURLImgProduct(input) {
  if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function (e) {
      $('.product_page #show_image').css('background-image', 'url(' + e.target.result + ')');
    }
    reader.readAsDataURL(input.files[0]);
  }
}
$('label.rq').append('<span class="text-danger ms-1">*</span>');
// Function to open the popup when the span is clicked
function openPopupdp(a) {
  const popup = document.getElementById("popup");
  popup.style.display = "block";
  val = $('#textarea_' + a).val();
  $('#popup-text').html(val);
}

// Function to close the popup when the "Close" button is clicked
function closePopupdp() {
  const popup = document.getElementById("popup");
  popup.style.display = "none";
}


toastr.options = {
  timeOut: 1500,
  extendedTimeOut: 500,
  closeButton: false,
  progressBar: true
};

