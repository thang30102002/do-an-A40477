<html>
  <head>
    <link href="public/assets/clients/css/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="public/assets/clients/css/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  </head>
  <body>
    <div class="search_hotel">
      <form method="post" >
        <div class="form-group">
          <label for="exampleInputEmail1">Thành phố, địa điểm hoặc tên khách sạn:</label>
          <div class='form-input'>
            <i class="fas fa-map-marker-alt"></i>
            <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Nhập địa chỉ"></input>
          </div>
        
        </div>
        <div class='input-date'>
          <div class="form-group chidel-input-date">
            <label for="exampleInputPassword1">Nhận phòng:</label>
            <input type="date" class="input_date_in form-control" id="input_in_date" aria-describedby="emailHelp">
          </div>
          <div class="form-group margin-left chidel-input-date">
            
            <label for="exampleInputPassword1">Số đêm:</label>
            <select class="custom-select" id="select_number_night" onchange="displayValue()">
              <?php
                for($i=1;$i<=30;$i++){
                  echo "<option value='".$i."'>".$i." đêm</option>";
                }
              ?>
            </select>
          </div>
          <div class='form-group margin-left chidel-input-date'>
            <label for="exampleInputPassword1">Trả phòng:</label>
            <div id="result"></div>
          </div>
        </div>
        <span>
            Khách và phòng
        </span><br/>
        <div class="form-group form-input-quantity">
          <div class='input-quantity'>
            <label for="quantity_people">Người lớn:</label>
            <input type="number" var="1" id="quantity_people" name="quantity_childel" min="1" max="30">
          </div>
          <div class='input-quantity'>
            <label for="quantity_childel">Trẻ em:</label>
            <input type="number" var="0" id="quantity_childel" name="quantity_childel" min="1" max="30">
          </div>
          <div class='input-quantity'>
            <label for="quantity_childel">Phòng:</label>
            <input type="number" var="1" id="quantity_room" name="quantity_childel" min="1" max="30">
          </div>
          <div class='input-quantity'>
            
            <button type="submit" class="btn btn-primary btn-search"><i class="fas fa-search"></i>Tìm phòng</button>
          </div>
        </div>
        <div>
          
        </div>
      
        
      </form>
    </div>

            <script>
              function displayValue() {
                  // Lấy phần tử select
                  var selectElement = document.getElementById("select_number_night");

                  // Lấy giá trị của option đã chọn
                var number_night = parseInt(selectElement.value); // Chuyển đổi giá trị thành số nguyên

                  // lấy ngày đặt phòng
                  var inputDateValue = document.getElementById("input_in_date").value;

                var inputDate = new Date(inputDateValue); // Chuyển đổi giá trị thành đối tượng Date

                  // Hiển thị giá trị
                  inputDate.setDate(inputDate.getDate() + number_night);
                var days = ['Chủ Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
                var formattedDate_2 =   days[inputDate.getDay()] +" , " + ("0" + inputDate.getDate()).slice(-2) + " thg "+  ("0" + (inputDate.getMonth() + 1)).slice(-2) +" "+inputDate.getFullYear()
                //console.log("Giá trị đã chọn: " + formattedDate_2);
                document.getElementById("result").innerText = formattedDate_2;
              }
            </script>

            <script src="./src/bootstrap-input-spinner.js"></script>
            <script>
                $("input[type='number']").inputSpinner()
            </script>
  </body>
</html>