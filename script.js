$(document).ready(function () {

  $("#regForm").on("submit", function (e) {
    var name = $("#name").val().trim();
    var email = $("#email").val().trim();
    var phone = $("#phone").val().trim();
    var dob = $("#dob").val();
    var gender = $("input[name='gender']:checked").val();
    var course = $("#course").val();
    var address = $("#address").val().trim();

    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    var phonePattern = /^[0-9]{10}$/;
    var msg = "";

    if (name === "") {
      msg = "Please enter your name.";
    } else if (!emailPattern.test(email)) {
      msg = "Please enter a valid email.";
    } else if (!phonePattern.test(phone)) {
      msg = "Phone number must be 10 digits.";
    } else if (dob === "") {
      msg = "Please select your date of birth.";
    } else if (!gender) {
      msg = "Please select your gender.";
    } else if (course === "") {
      msg = "Please select a course.";
    } else if (address === "") {
      msg = "Please enter your address.";
    }

    if (msg !== "") {
      e.preventDefault();          // stop form submission
      $("#error").text(msg);
    }
  });

});