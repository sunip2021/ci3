<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <title>Hello, world!</title>
  </head>
  <body>
  <a class="btn btn-primary" href="<?php echo base_url().'index.php/helloajax/index' ?>" role="button">Add New</a>
  <table class="table">
  <thead>
    <tr>
      <th scope="col">Name</th>
      <th scope="col">Address</th>
      <th scope="col">Email</th>
      <th scope="col">Password</th>
      <th scope="col">DOB</th>
      <th scope="col">Country</th>
      <th scope="col">State</th>
      <th scope="col">City</th>
      <th scope="col">Gender</th>
      <th scope="col">Language</th>
      <th scope="col">Image</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody id="listRecords">
    
  </tbody>
</table>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <!-- <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script> -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    <script>
      $("document").ready(function(){
          $.ajax({
          type: "POST",
          url:"<?php echo base_url().'Helloajax/dispdata'; ?>",
          dataType: "JSON",
          success: function(data){
            // console.log(data.data1);
            var html='';
            var i;
            for(i=0; i<data.data.length; i++){
              html+='<tr>';
              html+='<td>'+data.data[i].name+'</td>';
              html+='<td>'+data.data[i].address+'</td>';
              html+='<td>'+data.data[i].email+'</td>';
              html+='<td>'+data.data[i].password+'</td>';
              html+='<td>'+data.data[i].dob+'</td>';
              html+='<td>'+data.data1[i][0].country_name+'</td>';
              html+='<td>'+data.data1[i][0].state_name+'</td>';
              html+='<td>'+data.data1[i][0].city_name+'</td>';
              html+='<td>'+data.data[i].gender+'</td>';
              html+='<td>';
              // var lan='';
              var lan=[];
              for(j=0;j<data.data2[i].length;j++)
              {
               lan.push(data.data2[i][j].lan_name);
              }
              var language=lan.join(",");
              html+=language;
              // html+=lan.replace(/(^,)|(,$)/g, "");
              html+='</td>';
              html+='<td>'
              img11="<?php echo base_url() ?>"+data.data[i].image;
              // html+=img11;
              html+='<img src="'+img11+'" alt="" width="20px">';
              html+='</td>';
              html+='<td><button class="btn btn-success" onclick="editrecord('+data.data[i].emp_id+')">Edit';
              html+='</button>';
              html+='<button class="btn btn-danger" onclick="deleterecord('+data.data[i].emp_id+')">Delete';
              html+='</button>';
              html+='</td>';
              html+='</tr>';
              }
              $('#listRecords').html(html);	

          }
        });
       
        
      });
      function editrecord(id)
        {
          var url="<?php echo base_url().'Helloajax/editdata?ep='; ?>"+id;
         
          window.location.href=url;
         
        }
        function deleterecord(id)
        {
          var url="<?php echo base_url().'Helloajax/deletedata?ep='; ?>"+id;
          window.location.href=url;
        }
    </script>
    
  </body>
</html>
