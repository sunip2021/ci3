<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

  <title>New Registration</title>
</head>

<body>
  <div class="row">
    <div class="col-md-6">
      <div class="form-group">
        <label for="exampleInputEmail1">Name</label>
        <input type="text" class="form-control" id="name" aria-describedby="emailHelp" name="name" id="name" placeholder="Enter name">
      </div>
      <div class="form-group">
        <label for="exampleInputEmail1">Address</label>
        <input type="text" class="form-control" id="address" aria-describedby="emailHelp" name="address" id="address" placeholder="Enter address">

      </div>
      <div class="form-group">
        <label for="exampleInputEmail1">Email</label>
        <input type="email" class="form-control" id="email" aria-describedby="emailHelp" name="email" id="email" placeholder="Enter email">

      </div>
      <div class="form-group">
        <label for="exampleInputEmail1">password</label>
        <input type="password" class="form-control" id="password" aria-describedby="emailHelp" name="password" id="password" placeholder="Enter password">
      </div>
      <div class="row form-group">
        <label for="date" class="col-sm-1 col-form-label">Date Of Birth</label>
        <div class="col-sm-4">
          <div class="input-group date" id="datepicker">
            <input type="text" class="form-control" name="dob" id="dob">
            <span class="input-group-append">
              <span class="input-group-text bg-white">
                <i class="fa fa-calendar"></i>
              </span>
            </span>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label for="exampleFormControlSelect1">Country</label>
        <select class="form-control" id='sel_country'>
          <option>Select Country</option>
          <?php foreach ($data as $row) { ?>
            <option value="<?php echo $row->country_id; ?>"><?php echo $row->country_name; ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="form-group">
        <label for="exampleFormControlSelect1">State</label>
        <select class="form-control" id='sel_state'>
          <option>Select State</option>
        </select>
      </div>
      <div class="form-group">
        <label for="exampleFormControlSelect1">City</label>
        <select class="form-control" id='sel_city'>
          <option>Select City</option>
        </select>
      </div>
      <div class="form-group">
        <label for="exampleInputEmail1">Gender</label>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="gender" id="" value="male">
          <label class="form-check-label" for="inlineRadio1">Male</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="gender" id="" value="female">
          <label class="form-check-label" for="inlineRadio1">Female</label>
        </div>
      </div>


      <div class="form-group">
        <label for="exampleInputEmail1">Language Known</label>
        <?php foreach ($data1 as $row) { ?>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" id="" name="language" value="<?php echo $row->lan_id; ?>">
            <label class="form-check-label" for="inlineCheckbox1"><?php echo $row->lan_name; ?></label>
          </div>
        <?php } ?>
      </div>




      <div class="form-group">
        <label for="exampleFormControlFile1">Image</label>
        <input type="file" class="form-control-file-inline" name="upoloadfile" id="">
      </div>
      <!-- <p id="output"></p> -->
      <button id="submit" name="submit" class="btn btn-primary">Submit</button>
    </div>
  </div>

  <!-- Optional JavaScript -->
  <!-- jQuery first, then Popper.js, then Bootstrap JS -->
  <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script> -->
  <!-- <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script> -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
  <script>
    $("document").ready(function() {
      $("#sel_country").change(function() {
        var country = $("#sel_country").val();
        formdata = new FormData();
        formdata.append("country", country);
        $.ajax({
          type: "POST",
          url: "<?php echo base_url() . 'Helloajax/getState'; ?>",
          data: formdata,
          contentType: false,
          processData: false,
          dataType: "JSON",
          success: function(response) {
            // $('#sel_state').html('');
            $('#sel_state').find('option').not(':first').remove();
            $('#sel_city').find('option').not(':first').remove();
            var n = response['data'].length;
            if (n > 0) {
              for (var i = 0; i < n; i++) {
                $('#sel_state').append('<option value="' + response['data'][i].state_id + '">' + response['data'][i].state_name + '</option>');
              }
            } else {
              // $('#sel_state').html('<option value="">State not available</option>');
            }

          }
        });
      });
      $("#sel_state").change(function() {
        var state = $("#sel_state").val();
        console.log(state);
        formdata = new FormData();
        formdata.append("state", state);
        $.ajax({
          type: "POST",
          url: "<?php echo base_url() . 'Helloajax/getCity'; ?>",
          data: formdata,
          contentType: false,
          processData: false,
          dataType: "JSON",
          success: function(response) {
            $('#sel_city').find('option').not(':first').remove();
            var n = response['data'].length;
            if (n > 0) {
              for (var j = 0; j < n; j++) {
                $('#sel_city').append('<option value="' + response['data'][j].city_id + '">' + response['data'][j].city_name + '</option>');
              }
            } else {
              // $('#sel_city').html('<option value="">City not available</option>');
            }
          }
        });
      });
      $("#submit").click(function(e) {
        // e.preventDefault;
        var name = $("#name").val();
        var address = $("#address").val();
        var email = $("#email").val();
        var password = $("#password").val();
        var dob = $("#dob").val();
        var country = $("#sel_country").val();
        var state = $("#sel_state").val();
        var city = $("#sel_city").val();
        var gender = $("input[name='gender']:checked").val();
        var lan = [];
        $.each($("input[name='language']:checked"), function() {
          lan.push($(this).val());
        });
        var language = lan.join(",");
        var image = $("input[name='upoloadfile']")[0].files[0];
        // console.log(name,address,email,password,dob,country,state,city,gender,language,image);
        formdata = new FormData();
        formdata.append("name", name);
        formdata.append("address", address);
        formdata.append("email", email);
        formdata.append("password", password);
        formdata.append("dob", dob);
        formdata.append("country", country);
        formdata.append("state", state);
        formdata.append("city", city);
        formdata.append("gender", gender);
        formdata.append("language", language);
        formdata.append("uploadfile", image);
        $.ajax({
          type: "POST",
          url: "<?php echo base_url() . 'Helloajax/savedata'; ?>",
          data: formdata,
          contentType: false,
          processData: false,
          dataType: "JSON",
          success: function(data) {
            var url = "<?php echo base_url() . 'Helloajax/view'; ?>";
            window.location.href = url;
            // window.location.href("Helloajax/view");
            // $("#output").innerHTML(data.name);
            // console.log(data);
          }
        });

      });
    });
  </script>
  <script type="text/javascript">
    $(function() {
      $('#datepicker').datepicker();
    });
  </script>
</body>

</html>